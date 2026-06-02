<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center w-full">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Catálogo de Regalos') }}
            </h2>
            
            <div>
                <a href="{{ route('organizer.gifts.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 font-bold text-sm shadow">
                    + Añadir Regalo
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if($gifts->isEmpty())
                <div class="bg-white p-6 text-center shadow sm:rounded-lg text-gray-500">
                    Aún no has añadido regalos a tu catálogo. ¡Comienza agregando los primeros artículos que necesitas!
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($gifts as $gift)
                        <div class="bg-white rounded-lg shadow overflow-hidden flex flex-col justify-between border border-gray-100">
                            <div>
                                @if($gift->image)
                                    <img src="{{ asset('storage/' . $gift->image) }}" alt="{{ $gift->name }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">
                                        <span class="text-sm">Sin imagen referencial</span>
                                    </div>
                                @endif
                                
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-lg font-bold text-gray-900 truncate flex-1">{{ $gift->name }}</h3>
                                        @if($gift->category)
                                            <span class="ml-2 px-2 py-0.5 text-xs bg-gray-100 text-gray-600 rounded-full">{{ $gift->category }}</span>
                                        @endif
                                    </div>

                                    <p class="text-gray-600 text-sm line-clamp-2 mb-3">{{ $gift->description ?? 'Sin descripción.' }}</p>
                                    
                                    <div class="text-xs space-y-2 text-gray-500 mt-4">
                                        <div class="flex justify-between items-end">
                                            <div>
                                                <div>Solicitados: <span class="font-semibold text-gray-800">{{ $gift->requested_quantity }}</span></div>
                                                <div>Disponibles: <span class="font-semibold text-green-600">{{ $gift->available_quantity }}</span></div>
                                            </div>
                                            
                                            @php
                                                $totalReserved = $gift->reservations_sum_quantity_reserved ?? 0;
                                                $progressPercentage = $gift->requested_quantity > 0 
                                                    ? min(100, ($totalReserved / $gift->requested_quantity) * 100) 
                                                    : 0;
                                            @endphp
                                            
                                            <div class="text-right">
                                                <span class="text-indigo-600 font-bold text-sm">{{ $totalReserved }}</span>
                                                <span class="text-gray-400"> / {{ $gift->requested_quantity }} reservados</span>
                                            </div>
                                        </div>

                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500" style="width: {{ $progressPercentage }}%"></div>
                                        </div>

                                        @if($totalReserved > 0)
                                            @php
                                                // Verificamos si el evento ya fue cerrado por el admin
                                                $eventoCerrado = Auth::user()->babyShowers()->first()->status === 'closed';
                                            @endphp

                                            @if($eventoCerrado)
                                                <div class="mt-3 p-2 bg-green-50 border border-green-200 rounded-md">
                                                    <p class="text-xs font-bold text-green-800 mb-1">🎁 Regalado por:</p>
                                                    <ul class="text-xs text-green-700 list-disc list-inside">
                                                        @foreach($gift->reservations as $reservation)
                                                            <li>
                                                                {{ $reservation->guest->name }} 
                                                                @if($gift->type === 'repeatable') 
                                                                    ({{ $reservation->quantity }} un.)
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @else
                                                <div class="mt-2 text-center py-1 bg-purple-50 rounded text-purple-700 font-medium flex items-center justify-center gap-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                                    </svg>
                                                    ¡Regaladores en secreto!
                                                </div>
                                            @endif
                                        @endif
                                        </div>
                                </div>
                            </div>

                            <div class="p-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3 text-sm">
                                <a href="{{ route('organizer.gifts.edit', $gift) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Editar</a>
                                <form action="{{ route('organizer.gifts.destroy', $gift) }}" method="POST" onsubmit="return confirm('¿Eliminar este regalo del catálogo?');" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>