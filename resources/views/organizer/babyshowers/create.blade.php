<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Nuevo Baby Shower') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('organizer.babyshowers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <h3 class="text-lg font-medium border-b pb-2">Datos del Evento</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium">Fecha del Evento</label>
                                <input type="date" name="event_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Hora</label>
                                <input type="time" name="event_time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium">Lugar / Salón</label>
                                <input type="text" name="location" placeholder="Ej: Salón de Eventos Los Pinos" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium">Mensaje de Bienvenida</label>
                                <textarea name="welcome_message" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                            </div>
                        </div>

                        <h3 class="text-lg font-medium border-b pb-2 mt-6">Datos del Bebé (Opcional)</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium">Nombre del Bebé</label>
                                <input type="text" name="baby_name" placeholder="Dejar en blanco si es sorpresa" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div class="mb-4">
                                <label for="slug" class="block text-sm font-medium text-gray-700">Enlace Personalizado (Opcional)</label>
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                        {{ request()->getHttpHost() }}/
                                    </span>
                                    <input type="text" name="slug" id="slug" value="{{ old('slug') }}" 
                                        class="flex-1 min-w-0 block w-full px-3 py-2 rounded-none rounded-r-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                                        placeholder="ejemplo-ana-y-carlos">
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Si lo dejas en blanco, generaremos uno seguro basado en el nombre del bebé.</p>
                                
                                @error('slug')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Sexo</label>
                                <select name="baby_gender" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="Sorpresa">Sorpresa / Por revelar</option>
                                    <option value="Niño">Niño</option>
                                    <option value="Niña">Niña</option>
                                </select>
                            </div>
                        </div>

                        <h3 class="text-lg font-medium border-b pb-2 mt-6">Configuración</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium">Estado de la página</label>
                                <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="hidden">Oculto (Borrador)</option>
                                    <option value="published">Publicado</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Imagen Principal</label>
                                <input type="file" name="main_image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>
                        </div>

                        <div class="flex justify-end mt-6">
                            <x-primary-button>
                                {{ __('Guardar y Crear Baby Shower') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>