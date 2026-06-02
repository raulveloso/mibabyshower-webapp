<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Gift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GiftController extends Controller
{
    public function index(Request $request)
    {
        $babyShower = $request->user()->babyShowers()->first();

        if (!$babyShower) {
            return redirect()->route('organizer.babyshowers.create')->with('error', 'Debes crear tu Baby Shower primero.');
        }

        // Privacidad y Trazabilidad.
        $gifts = $babyShower->gifts()
            ->withSum('reservations', 'quantity_reserved')
            ->latest()
            ->get();

        return view('organizer.gifts.index', compact('gifts'));
    }

    public function create()
    {
        return view('organizer.gifts.create');
    }

    public function store(Request $request)
    {
        $babyShower = $request->user()->babyShowers()->first();

        // 1. Validar inputs (RF-26, RF-29, RF-30)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'reference_link' => 'nullable|url|max:255',
            'is_unique' => 'required|boolean',
            'requested_quantity' => 'required|integer|min:1',
            'category' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048', // Límite de 2MB (RF-26)
        ]);

        // 2. Aplicar lógica de negocio para Regalos Únicos vs Repetibles
        if ($validated['is_unique']) {
            $validated['requested_quantity'] = 1;
        }
        $validated['available_quantity'] = $validated['requested_quantity'];

        // 3. Procesar subida de imagen al volumen persistente
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('gifts', 'public');
        }

        // 4. Persistir en la base de datos
        $babyShower->gifts()->create($validated);

        return redirect()->route('organizer.gifts.index')->with('success', 'Regalo añadido al catálogo con éxito.');
    }

    public function edit(Gift $gift)
    {
        return view('organizer.gifts.edit', compact('gift'));
    }

    public function update(Request $request, Gift $gift)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'reference_link' => 'nullable|url|max:255',
            'is_unique' => 'required|boolean',
            'requested_quantity' => 'required|integer|min:1',
            'category' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($validated['is_unique']) {
            $validated['requested_quantity'] = 1;
        }

        // Ajustar stock disponible calculando la diferencia si cambia la cantidad total solicitada
        $diff = $validated['requested_quantity'] - $gift->requested_quantity;
        $validated['available_quantity'] = max(0, $gift->available_quantity + $diff);

        if ($request->hasFile('image')) {
            // Eliminar imagen anterior si existe para optimizar el almacenamiento del volumen
            if ($gift->image) {
                Storage::disk('public')->delete($gift->image);
            }
            $validated['image'] = $request->file('image')->store('gifts', 'public');
        }

        $gift->update($validated);

        return redirect()->route('organizer.gifts.index')->with('success', 'Regalo actualizado con éxito.');
    }

    public function destroy(Gift $gift)
    {
        if ($gift->image) {
            Storage::disk('public')->delete($gift->image);
        }
        
        $gift->delete();

        return redirect()->route('organizer.gifts.index')->with('success', 'Regalo eliminado del catálogo.');
    }
}