<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $babyShower = $request->user()->babyShowers()->first();

        // Si aún no ha creado el evento, lo enviamos al formulario vacío
        if (!$babyShower) {
            return view('dashboard', ['stats' => null, 'babyShower' => null, 'activities' => collect()]);
        }

        // 1. MÉTRICAS ESTADÍSTICAS (RF-55 al RF-61)
        $giftsRequested = $babyShower->gifts()->sum('requested_quantity');
        $giftsAvailable = $babyShower->gifts()->sum('available_quantity');
        $giftsReserved = $giftsRequested - $giftsAvailable;

        $stats = [
            'total_guests' => $babyShower->guests()->count(),
            'confirmed_guests' => $babyShower->guests()->where('status', 'confirmed')->count(),
            'pending_guests' => $babyShower->guests()->where('status', 'pending')->count(),
            'rejected_guests' => $babyShower->guests()->where('status', 'rejected')->count(),
            
            'total_gifts' => $babyShower->gifts()->count(),
            'gifts_requested' => $giftsRequested,
            'gifts_reserved' => $giftsReserved,
            'gifts_progress' => $giftsRequested > 0 ? round(($giftsReserved / $giftsRequested) * 100) : 0,
        ];

        // 2. FEED DE ACTIVIDAD ANÓNIMA (RF-62)
        // A. Obtener las últimas 5 respuestas de invitados
        $recentGuests = $babyShower->guests()->latest('updated_at')->take(5)->get()->map(function ($guest) {
            $statusText = $guest->status === 'confirmed' ? 'confirmó su asistencia' : ($guest->status === 'rejected' ? 'declinó la invitación' : 'se ha registrado y está pendiente');
            $icon = $guest->status === 'confirmed' ? 'text-green-500' : 'text-gray-500';
            return [
                'type' => 'rsvp',
                'message' => "Un invitado $statusText.",
                'date' => $guest->updated_at,
                'color' => $icon
            ];
        });

        // B. Obtener las últimas 5 reservas de regalos (buscando por los IDs de los regalos de este evento)
        $giftIds = $babyShower->gifts()->pluck('id');
        $recentReservations = Reservation::whereIn('gift_id', $giftIds)
            ->with('gift')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($res) {
                return [
                    'type' => 'gift',
                    'message' => "Alguien ha reservado {$res->quantity_reserved}x {$res->gift->name}.",
                    'date' => $res->created_at,
                    'color' => 'text-indigo-500'
                ];
            });

        // Unir ambas colecciones, ordenarlas por fecha descendente y tomar las 6 más recientes
        $activities = $recentGuests->concat($recentReservations)->sortByDesc('date')->take(6);

        return view('dashboard', compact('babyShower', 'stats', 'activities'));
    }
}