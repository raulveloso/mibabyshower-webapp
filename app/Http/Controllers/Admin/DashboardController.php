<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\BabyShower;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Métricas Globales de la Plataforma
        $stats = [
            'total_users' => User::count(),
            'total_events' => BabyShower::count(),
            'active_events' => BabyShower::where('status', 'published')->count(),
            'total_guests' => \App\Models\Guest::count(),
            'total_gifts' => \App\Models\Gift::count(),
        ];

        // Listado de todos los eventos con los datos del usuario organizador
        $events = BabyShower::with('user')->latest()->get();

        return view('admin.dashboard', compact('stats', 'events'));
    }

    // Control de estados
    public function changeEventStatus(Request $request, BabyShower $babyShower)
    {
        $validated = $request->validate([
            'status' => 'required|in:published,hidden,closed'
        ]);

        $babyShower->update(['status' => $validated['status']]);

        return back()->with('success', 'El estado del evento ha sido actualizado exitosamente por el administrador.');
    }
}