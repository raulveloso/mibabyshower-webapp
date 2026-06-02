<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\BabyShower;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BabyShowerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Retorna la vista con el formulario vacío [cite: 66]
        return view('organizer.babyshowers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Lógica del Slug Personalizado
        // Si el usuario escribió un slug, lo formateamos (quitamos espacios, ñ, etc.)
        // Si lo dejó en blanco, intentamos generarlo a partir del nombre del bebé.
        // Si tampoco hay nombre del bebé, usamos un texto genérico.
        if ($request->filled('slug')) {
            $slug = Str::slug($request->slug);
        } elseif ($request->filled('baby_name')) {
            $slug = Str::slug($request->baby_name);
        } else {
            $slug = 'baby-shower-' . Str::random(4); 
        }

        // Reemplazamos el valor en el request para que pase por la validación
        $request->merge(['slug' => $slug]);

        // 2. Validar los datos del formulario (Ahora incluimos la validación estricta del slug)
        $validated = $request->validate([
            'slug'            => 'required|string|max:255|unique:baby_showers,slug',
            'event_date'      => 'nullable|date',
            'event_time'      => 'nullable|date_format:H:i',
            'location'        => 'nullable|string|max:255',
            'address'         => 'nullable|string|max:255',
            'welcome_message' => 'nullable|string',
            'description'     => 'nullable|string',
            'baby_name'       => 'nullable|string|max:255', 
            'due_date'        => 'nullable|date',
            'baby_gender'     => 'nullable|string|in:Niño,Niña,Sorpresa',
            'status'          => 'required|in:published,hidden,closed', 
            'main_image'      => 'nullable|image|max:2048', 
        ], [
            // Mensaje en español si el organizador elige un enlace que ya existe
            'slug.unique' => 'Este enlace personalizado ya está siendo utilizado. Por favor, escribe uno diferente.'
        ]);

        // 3. Procesar la subida de imagen si existe
        if ($request->hasFile('main_image')) {
            $validated['main_image'] = $request->file('main_image')->store('babyshowers', 'public');
        }

        // 4. Asignar el evento al usuario logueado y guardar en la base de datos
        $request->user()->babyShowers()->create($validated);

        // 5. Redirigir al panel con un mensaje de éxito
        return redirect()->route('organizer.dashboard')->with('success', 'Baby Shower creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}