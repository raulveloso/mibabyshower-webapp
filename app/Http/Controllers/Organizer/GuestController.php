<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        // Obtenemos el baby shower del usuario logueado
        $babyShower = $request->user()->babyShowers()->first();

        if (!$babyShower) {
            return redirect()->route('organizer.babyshowers.create')->with('error', 'Debes crear tu Baby Shower primero.');
        }

        $guests = $babyShower->guests()->latest()->get();
        
        // Generar enlace de invitación usando el slug (RF-21)
        $invitationLink = url('/evento/' . $babyShower->slug);

        return view('organizer.guests.index', compact('babyShower', 'guests', 'invitationLink'));
    }

    public function store(Request $request)
    {
        $babyShower = $request->user()->babyShowers()->first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                // Verifica que el correo sea único, pero solo dentro de los invitados de ESTE Baby Shower
                Rule::unique('guests')->where(function ($query) use ($babyShower) {
                    return $query->where('baby_shower_id', $babyShower->id);
                })
            ],
            'status' => 'required|in:pending,confirmed,rejected'
        ], [
            'email.unique' => 'Este correo ya se encuentra registrado en tu lista de invitados.'
        ]);

        $babyShower->guests()->create($validated);

        return redirect()->route('organizer.guests.index')->with('success', 'Invitado añadido con éxito.');
    }

    public function edit(Guest $guest)
    {
        return view('organizer.guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $babyShower = $request->user()->babyShowers()->first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                // Ignora el ID del invitado actual para permitirle guardar sin cambiar su propio correo
                Rule::unique('guests')->ignore($guest->id)->where(function ($query) use ($babyShower) {
                    return $query->where('baby_shower_id', $babyShower->id);
                })
            ],
            'status' => 'required|in:pending,confirmed,rejected'
        ], [
            'email.unique' => 'Este correo ya pertenece a otro invitado de tu lista.'
        ]);

        $guest->update($validated);

        return redirect()->route('organizer.guests.index')->with('success', 'Invitado actualizado con éxito.');
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();
        return redirect()->route('organizer.guests.index')->with('success', 'Invitado eliminado.');
    }
}