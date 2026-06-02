<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Perfil de: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Información de la Cuenta</h3>
                <p><strong>Nombre:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Estado:</strong> {{ $user->is_active ? 'Activo' : 'Suspendido' }}</p>
                <p><strong>Fecha de registro:</strong> {{ $user->created_at->format('d/m/Y') }}</p>
                
                <div class="mt-6">
                    <a href="{{ route('admin.users.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded shadow hover:bg-gray-600">
                        Volver a la lista
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>