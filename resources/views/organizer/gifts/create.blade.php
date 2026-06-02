<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Añadir Regalo al Catálogo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('organizer.gifts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Nombre del Regalo *</label>
                            <input type="text" name="name" required placeholder="Ej: Coche de paseo, Set de pañales Recién Nacido" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Categoría</label>
                            <input type="text" name="category" placeholder="Ej: Transporte, Vestimenta, Higiene" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Enlace de Referencia (Tienda sugerida)</label>
                            <input type="url" name="reference_link" placeholder="https://tienda.com/producto" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipo de Regalo</label>
                            <select name="is_unique" id="is_unique" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="1">Regalo Único (Solo un invitado lo puede regalar)</option>
                                <option value="0">Regalo Repetible (Múltiples invitados pueden aportar)</option>
                            </select>
                        </div>

                        <div id="quantity_container" class="hidden">
                            <label class="block text-sm font-medium text-gray-700">Cantidad Solicitada *</label>
                            <input type="number" name="requested_quantity" id="requested_quantity" value="1" min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Descripción / Detalles específicos</label>
                            <textarea name="description" rows="3" placeholder="Ej: Color neutro, talla M, o marcas preferidas..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Imagen Referencial (RF-26)</label>
                            <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                    </div>

                    <div class="flex justify-end gap-4 mt-6">
                        <a href="{{ route('organizer.gifts.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                            Cancelar
                        </a>
                        <x-primary-button>
                            Guardar Regalo
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        document.getElementById('is_unique').addEventListener('change', function () {
            const container = document.getElementById('quantity_container');
            const input = document.getElementById('requested_quantity');
            if (this.value === '0') {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
                input.value = 1;
            }
        });
    </script>
</x-app-layout>