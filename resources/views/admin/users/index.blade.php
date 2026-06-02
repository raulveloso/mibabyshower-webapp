<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Usuarios') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="border-b py-2 px-4">Nombre</th>
                            <th class="border-b py-2 px-4">Email</th>
                            <th class="border-b py-2 px-4 text-center">Estado</th>
                            <th class="border-b py-2 px-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="border-b py-2 px-4">{{ $user->name }}</td>
                                <td class="border-b py-2 px-4">{{ $user->email }}</td>
                                <td class="border-b py-2 px-4 text-center">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $user->is_active ? 'Activo' : 'Suspendido' }}
                                    </span>
                                </td>
                                <td class="border-b py-2 px-4">
                                    <div class="flex justify-center items-center space-x-4">
                                        
                                        <a href="{{ route('admin.users.show', $user) }}" class="text-blue-500 hover:text-blue-700 text-sm font-medium transition-colors">
                                            Ver
                                        </a>
                                        
                                        <a href="{{ route('admin.users.edit', $user) }}" class="text-yellow-500 hover:text-yellow-700 text-sm font-medium transition-colors">
                                            Editar
                                        </a>
                                        
                                        <form action="{{ route('admin.users.changeStatus', $user) }}" method="POST" class="m-0 p-0 flex items-center">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-sm font-medium transition-colors {{ $user->is_active ? 'text-red-500 hover:text-red-700' : 'text-green-500 hover:text-green-700' }}">
                                                {{ $user->is_active ? 'Suspender' : 'Activar' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="m-0 p-0 flex items-center" onsubmit="return confirm('¿Estás seguro de eliminar a este usuario? Se borrarán todos sus eventos y no se puede deshacer.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-medium text-gray-500 hover:text-red-600 transition-colors">
                                                Eliminar
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $users->links() }} </div>
            </div>
        </div>
    </div>
</x-app-layout>