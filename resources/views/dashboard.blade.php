<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel General') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(!$babyShower)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">¡Bienvenido a tu plataforma de organización!</h3>
                    <p class="text-gray-500 mb-4">El primer paso es configurar los detalles de tu evento para generar tu enlace único.</p>
                    <a href="{{ route('organizer.babyshowers.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        Crear mi Baby Shower
                    </a>
                </div>
            @else
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Asistencia Confirmada</p>
                            <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['confirmed_guests'] }} <span class="text-sm font-normal text-gray-400">/ {{ $stats['total_guests'] }} invitados</span></h3>
                        </div>
                        <div class="mt-4 text-xs text-gray-500 flex gap-3">
                            <span>Pendientes: {{ $stats['pending_guests'] }}</span>
                            <span>Rechazados: {{ $stats['rejected_guests'] }}</span>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Regalos Reservados</p>
                            <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['gifts_reserved'] }} <span class="text-sm font-normal text-gray-400">/ {{ $stats['gifts_requested'] }} artículos</span></h3>
                        </div>
                        <div class="mt-4">
                            <div class="w-full bg-gray-200 rounded-full h-1.5">
                                <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ $stats['gifts_progress'] }}%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">{{ $stats['gifts_progress'] }}% de la lista cubierta</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Tipos de Regalos en Lista</p>
                            <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_gifts'] }}</h3>
                        </div>
                        
                        <a href="{{ route('organizer.gifts.index') }}" class="p-3 bg-blue-50 rounded-full text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-colors duration-200" title="Ver Catálogo de Regalos">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                            </svg>
                        </a>
                    </div>

                    <div class="bg-indigo-600 p-6 rounded-xl shadow-sm flex flex-col justify-center text-white text-center">
                        <p class="text-sm font-medium text-indigo-100 mb-2">Estado: {{ ucfirst($babyShower->status) }}</p>
                        <a href="{{ route('public.event.show', $babyShower->slug) }}" target="_blank" class="inline-block px-4 py-2 bg-white text-indigo-600 font-semibold rounded-md shadow hover:bg-gray-50 transition">
                            Ver Página Pública &rarr;
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-medium text-gray-900">Actividad Reciente</h3>
                        <p class="text-sm text-gray-500">Actualizaciones de tus invitados de forma anónima para no arruinar las sorpresas.</p>
                    </div>
                    <div class="p-6">
                        @if($activities->isEmpty())
                            <p class="text-gray-500 text-center py-4">Aún no hay actividad. ¡Comparte tu enlace para empezar!</p>
                        @else
                            <ul class="space-y-4">
                                @foreach($activities as $activity)
                                    <li class="flex items-start gap-4">
                                        <div class="mt-1 {{ $activity['color'] }}">
                                            @if($activity['type'] === 'gift')
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                            @else
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900">{{ $activity['message'] }}</p>
                                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($activity['date'])->diffForHumans() }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

            @endif
        </div>
    </div>
</x-app-layout>