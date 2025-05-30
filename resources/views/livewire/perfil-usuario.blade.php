<div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 flex items-center space-x-8">
    <!-- Formulario -->
    <div class="flex-1">
        <!-- Título -->
        <h2 class="inline-block bg-green-100 text-green-800 font-semibold px-4 py-1 rounded-full mb-6">
            Editar información general
        </h2>

        <!-- Grid de inputs -->
        <div class="grid grid-cols-2 gap-6">
            <!-- Columna izquierda -->
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nombre</label>
                    <input wire:model.defer="name" type="text"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-300" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Apellido paterno</label>
                    <input wire:model.defer="apellido_paterno" type="text"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-300" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Apellido materno</label>
                    <input wire:model.defer="apellido_materno" type="text"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-300" />
                </div>
            </div>

            <!-- Columna derecha -->
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Fecha de nacimiento</label>
                    <input wire:model.defer="fecha_nacimiento" type="date"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-300" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Género</label>
                    <select wire:model.defer="genero"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-green-300">
                        <option value="">Selecciona...</option>
                        <option value="masculino">Masculino</option>
                        <option value="femenino">Femenino</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Avatar en la derecha -->
    <div class="w-32 h-32 flex-shrink-0">
        <img src="{{ $avatarUrl }}" alt="Avatar"
            class="w-full h-full rounded-full object-cover border-4 border-white shadow-md" />
    </div>
</div>