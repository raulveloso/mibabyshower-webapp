<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Regalo: <span class="text-indigo-600">{{ $gift->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg border border-gray-200">
                
                <div class="p-6 text-gray-900">
                    <form action="{{ route('organizer.gifts.update', $gift) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Nombre del Regalo <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $gift->name) }}" required 
                                class="mt-1 block w-full rounded-md shadow-sm @error('name') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @enderror">
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Descripción (Opcional)</label>
                            <textarea name="description" id="description" rows="3" 
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $gift->description) }}</textarea>
                            <p class="mt-1 text-xs text-gray-500">Ejemplo: Talla 3 a 6 meses, color neutro, marca específica...</p>
                        </div>

                        <div class="mb-4 bg-gray-50 p-4 rounded-md border border-gray-200">
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Imagen Referencial</label>
                            
                            @if($gift->image)
                                <div class="mb-3 flex items-center gap-4">
                                    <img src="{{ asset('storage/' . $gift->image) }}" alt="Imagen actual" class="h-20 w-20 object-cover rounded shadow-sm border">
                                    <span class="text-sm text-gray-500">Imagen actual. Sube una nueva para reemplazarla.</span>
                                </div>
                            @endif

                            <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" 
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="mt-1 text-xs text-gray-500">Formato JPG, PNG o WEBP. Máximo 2MB.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label for="is_unique" class="block text-sm font-medium text-gray-700">Tipo de Regalo <span class="text-red-500">*</span></label>
                                <select name="is_unique" id="is_unique" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="1" {{ old('is_unique', $gift->is_unique) == 1 ? 'selected' : '' }}>Único (Ej. Cuna, Coche)</option>
                                    <option value="0" {{ old('is_unique', $gift->is_unique) == 0 ? 'selected' : '' }}>Repetible (Ej. Pañales, Toallitas)</option>
                                </select>
                            </div>

                            <div>
                                <label for="requested_quantity" class="block text-sm font-medium text-gray-700">Cantidad Solicitada <span class="text-red-500">*</span></label>
                                <input type="number" name="requested_quantity" id="requested_quantity" value="{{ old('requested_quantity', $gift->requested_quantity) }}" min="1" required 
                                    class="mt-1 block w-full rounded-md shadow-sm @error('requested_quantity') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 @enderror">
                                <p class="mt-1 text-xs text-gray-500">Si es Único, déjalo en 1.</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                            <a href="{{ route('organizer.gifts.index') }}" class="px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 transition-colors">
                                Cancelar
                            </a>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition-colors focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                Guardar Cambios
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>