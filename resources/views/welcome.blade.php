<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MiBabyShower - Organiza tu evento perfecto</title>
    
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 text-gray-800 font-sans selection:bg-indigo-100 selection:text-indigo-900">

    <nav class="absolute w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <x-application-logo class="h-10 w-auto text-gray-900" />
                </div>

                @if (Route::has('login'))
                    <div class="hidden md:flex items-center space-x-4">
                        @auth
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-indigo-600 font-semibold transition-colors">Panel Global</a>
                            @else
                                <a href="{{ route('organizer.dashboard') }}" class="text-gray-600 hover:text-indigo-600 font-semibold transition-colors">Mi Dashboard</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600 font-semibold transition-colors">Iniciar Sesión</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-full font-semibold hover:bg-indigo-700 shadow-md hover:shadow-lg transition-all">
                                    Crear mi evento gratis
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <div class="relative bg-gradient-to-b from-indigo-50 via-white to-white pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
            
            <span class="inline-block py-1 px-3 rounded-full bg-indigo-100 text-indigo-700 text-sm font-semibold mb-6">
                🎉 La forma más inteligente de celebrar
            </span>

            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight mb-8">
                Organiza tu Baby Shower <br class="hidden md:block" /> 
                <span class="text-indigo-600">sin estrés y con magia</span>
            </h1>
            
            <p class="mt-4 max-w-2xl text-lg md:text-xl text-gray-600 mx-auto mb-10">
                Crea tu evento en minutos, gestiona tu lista de invitados fácilmente y diseña un catálogo interactivo donde las sorpresas se mantienen ocultas hasta el gran día.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                @auth
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('organizer.dashboard') }}" class="bg-indigo-600 text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-indigo-700 shadow-lg hover:shadow-xl transition-all">
                        Ir a mi Panel de Control
                    </a>
                @else
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-indigo-700 shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-1">
                        Comenzar ahora
                    </a>
                    <a href="{{ route('login') }}" class="bg-white text-gray-800 border-2 border-gray-200 px-8 py-4 rounded-full font-bold text-lg hover:border-indigo-600 hover:text-indigo-600 transition-all">
                        Ya tengo una cuenta
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Todo lo que necesitas en un solo lugar</h2>
                <p class="mt-4 text-gray-600">Nos encargamos de la logística para que tú te enfoques en disfrutar.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100 hover:shadow-lg transition-shadow">
                    <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Gestión de Invitados</h3>
                    <p class="text-gray-600">Comparte tu enlace público. Tus invitados podrán confirmar asistencia (RSVP) directamente desde su celular sin necesidad de descargar apps.</p>
                </div>

                <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100 hover:shadow-lg transition-shadow">
                    <div class="w-14 h-14 bg-pink-100 text-pink-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Catálogo Inteligente</h3>
                    <p class="text-gray-600">Agrega regalos únicos (como la cuna) o repetibles (como pañales). El sistema ajusta el inventario automáticamente para evitar regalos duplicados.</p>
                </div>

                <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100 hover:shadow-lg transition-shadow">
                    <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Sorpresa Garantizada</h3>
                    <p class="text-gray-600">La identidad de quién reservó qué regalo se mantiene 100% oculta. Los nombres solo se revelarán cuando cierres el evento o llegue el gran día.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white border-t border-gray-200 py-10 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-500 text-sm">
            <p>&copy; {{ date('Y') }} MiBabyShower. Plataforma diseñada para celebrar momentos únicos.</p>
        </div>
    </footer>

</body>
</html>