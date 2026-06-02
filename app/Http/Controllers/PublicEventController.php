<?php

namespace App\Http\Controllers;

use App\Mail\RsvpConfirmation;
use App\Mail\GiftReserved;
use App\Models\BabyShower;
use App\Models\Gift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Exception;

class PublicEventController extends Controller
{
    public function show($slug)
    {
        $babyShower = \App\Models\BabyShower::where('slug', $slug)->firstOrFail();

        if ($babyShower->status !== 'published') {
            abort(404, 'Esta página no está disponible o el evento es privado.');
        }

        // Obtener solo los regalos que aún tienen disponibilidad
        $gifts = $babyShower->gifts()->where('available_quantity', '>', 0)->get();

        return view('public.event', compact('babyShower', 'gifts'));
    }

    public function rsvp(Request $request, $slug)
    {
        $babyShower = \App\Models\BabyShower::where('slug', $slug)->firstOrFail();

        // 1. Validar la entrada de datos
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:confirmed,rejected'
        ]);

        // 2. Si el usuario ingresó un correo, verificamos si ya existe en este evento
        if (!empty($validated['email'])) {
            $existingGuest = $babyShower->guests()->where('email', $validated['email'])->first();

            if ($existingGuest) {
                // Si el correo ya existe, simplemente actualizamos su estado y nombre
                $existingGuest->update([
                    'name' => $validated['name'],
                    'status' => $validated['status']
                ]);

                return back()->with('success', '¡Hemos actualizado tu respuesta exitosamente!');
            }
        }

        // 3. Si el correo no existe, o si el usuario no dejó correo (null), creamos un registro nuevo
        $newGuest = $babyShower->guests()->create($validated);

        // 4. Como es un registro nuevo y dejó correo, enviamos la confirmación por Redis
        if (!empty($validated['email'])) {
            \Illuminate\Support\Facades\Mail::to($validated['email'])->queue(new \App\Mail\RsvpConfirmation($newGuest, $babyShower));
        }

        return back()->with('success', '¡Gracias por responder! Tu respuesta ha sido registrada.');
    }

    public function reserveGift(Request $request, $slug)
    {
        $babyShower = \App\Models\BabyShower::where('slug', $slug)->firstOrFail();

        // Validar los datos de entrada
        $request->validate([
            'gift_id' => 'required|exists:gifts,id',
            'guest_email' => 'required|email',
            'quantity' => 'required|integer|min:1'
        ]);

        // Identificar al invitado mediante su correo
        $guest = $babyShower->guests()->where('email', $request->guest_email)->first();

        if (!$guest) {
            return back()->with('error', 'No encontramos tu correo. Por favor, confirma tu asistencia en el formulario de arriba primero para poder reservar.');
        }

        try {
            // Inicializamos la variable vacía en el método principal
            $gift = null;

            // Agregamos &$gift (con el amperisand) para que los cambios dentro de la función 
            // se guarden en la variable de afuera de la transacción
            DB::transaction(function () use ($request, $guest, &$gift) {
                
                // RF-41: BLOQUEO PESIMISTA
                $gift = Gift::where('id', $request->gift_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                // RF-42: Validar disponibilidad
                if ($gift->available_quantity < $request->quantity) {
                    throw new Exception('Lo sentimos, alguien más acaba de reservar este regalo o no hay suficiente stock disponible.');
                }

                // Crear el registro en la tabla pivote de reservas
                $guest->reservations()->create([
                    'gift_id' => $gift->id,
                    'quantity_reserved' => $request->quantity
                ]);

                // Descontar la disponibilidad automáticamente
                $gift->available_quantity -= $request->quantity;
                $gift->save();
                
            }); // Fin de la transacción. Aquí se liberan los candados de MySQL y $gift conserva su valor.

            // Ahora $gift ya no está vacío aquí y se puede pasar al correo sin problemas
            if ($guest->email && $gift) {
                Mail::to($guest->email)->queue(new \App\Mail\GiftReserved($guest, $gift));
            }

            return back()->with('success', '¡Regalo reservado con éxito! Los padres te lo agradecerán.');

        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}