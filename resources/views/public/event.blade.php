<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baby Shower de {{ $babyShower->baby_name ?? 'Nuestro Bebé' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

    <div class="max-w-2xl mx-auto bg-white min-h-screen shadow-xl overflow-hidden">
        
        <div class="relative h-64 sm:h-80 bg-indigo-100 flex items-center justify-center">
            @if($babyShower->main_image)
                <img src="{{ asset('storage/' . $babyShower->main_image) }}" alt="Portada" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-30"></div>
            @endif
            <div class="relative z-10 text-center px-4">
                <h1 class="text-4xl sm:text-5xl font-bold text-white drop-shadow-md">
                    {{ $babyShower->baby_name ? '¡Bebé ' . $babyShower->baby_name . ' viene en camino!' : '¡Nuestro bebé viene en camino!' }}
                </h1>
            </div>
        </div>

        <div class="p-6 sm:p-10 space-y-8">
            
            @if($babyShower->welcome_message)
                <div class="text-center text-lg text-gray-700 italic">
                    "{{ $babyShower->welcome_message }}"
                </div>
            @endif

            <div class="bg-indigo-50 p-6 rounded-xl border border-indigo-100 text-center space-y-4">
                <div>
                    <h3 class="text-sm font-semibold text-indigo-800 uppercase tracking-wider">Cuándo</h3>
                    <p class="text-lg">{{ \Carbon\Carbon::parse($babyShower->event_date)->translatedFormat('l j \d\e F, Y') }} a las {{ \Carbon\Carbon::parse($babyShower->event_time)->format('H:i') }} hrs</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-indigo-800 uppercase tracking-wider">Dónde</h3>
                    <p class="text-lg font-medium">{{ $babyShower->location }}</p>
                    <p class="text-gray-600">{{ $babyShower->address }}</p>
                </div>
            </div>

            <hr class="border-gray-200">

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6">
                    <p class="font-medium">{{ session('error') }}</p>
                </div>
            @endif

            @if($gifts->count() > 0)
                <div class="mb-10">
                    <h2 class="text-2xl font-bold text-center mb-6 text-indigo-900">Mesa de Regalos</h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($gifts as $gift)
                            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden flex flex-col justify-between">
                                <div>
                                    @if($gift->image)
                                        <img src="{{ asset('storage/' . $gift->image) }}" alt="{{ $gift->name }}" class="w-full h-48 object-cover">
                                    @else
                                        <div class="w-full h-48 bg-indigo-50 flex items-center justify-center text-indigo-300">
                                            <span>Sin imagen referencial</span>
                                        </div>
                                    @endif
                                    
                                    <div class="p-4">
                                        <h3 class="text-lg font-bold text-gray-900">{{ $gift->name }}</h3>
                                        <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $gift->description }}</p>
                                        
                                        @if($gift->reference_link)
                                            <a href="{{ $gift->reference_link }}" target="_blank" class="text-xs text-indigo-600 hover:underline mt-2 inline-block">Ver tienda sugerida &rarr;</a>
                                        @endif
                                        
                                        <div class="mt-3 text-sm">
                                            <span class="text-gray-500">Disponibles: </span>
                                            <span class="font-bold text-green-600">{{ $gift->available_quantity }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-4 bg-gray-50 border-t border-gray-100">
                                    <form action="{{ route('public.event.reserve', $babyShower->slug) }}" method="POST" class="space-y-3">
                                        @csrf
                                        <input type="hidden" name="gift_id" value="{{ $gift->id }}">
                                        
                                        <div>
                                            <input type="email" name="guest_email" required placeholder="Tu correo electrónico" class="block w-full text-sm border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                            <p class="text-xs text-gray-400 mt-1">* Debes confirmar asistencia antes de reservar</p>
                                        </div>

                                        <div class="flex gap-2">
                                            @if($gift->is_unique)
                                                <input type="hidden" name="quantity" value="1">
                                            @else
                                                <input type="number" name="quantity" value="1" min="1" max="{{ $gift->available_quantity }}" class="w-20 text-sm border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                            @endif
                                            
                                            <button type="submit" class="flex-1 bg-indigo-600 text-white text-sm font-semibold py-2 px-4 rounded-md hover:bg-indigo-700 transition-colors">
                                                Reservar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <hr class="border-gray-200 mb-10">
            @endif

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md">
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <h2 class="text-2xl font-bold text-center mb-6">Confirma tu asistencia</h2>
                
                <form action="{{ route('public.event.rsvp', $babyShower->slug) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tu Nombre y Apellido *</label>
                        <input type="text" name="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Correo Electrónico (Opcional, para reservar regalos y enviarte recordatorios)</label>
                        <input type="email" name="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">¿Podrás acompañarnos? *</label>
                        <div class="flex gap-4">
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="status" value="confirmed" required class="peer sr-only">
                                <div class="text-center px-4 py-3 border border-gray-300 rounded-md peer-checked:bg-indigo-600 peer-checked:text-white peer-checked:border-indigo-600 transition-colors">
                                    Sí, asistiré
                                </div>
                            </label>
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="status" value="rejected" class="peer sr-only">
                                <div class="text-center px-4 py-3 border border-gray-300 rounded-md peer-checked:bg-red-600 peer-checked:text-white peer-checked:border-red-600 transition-colors">
                                    No podré ir
                                </div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-6 bg-gray-900 text-white py-3 rounded-md font-semibold hover:bg-gray-800 transition-colors">
                        Enviar Respuesta
                    </button>
                </form>
            </div>

        </div>
    </div>

</body>
</html>