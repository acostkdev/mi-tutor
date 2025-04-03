<div class="bg-gray-100 min-h-screen p-6">
    <!-- Nota superior -->
    <div class="max-w-6xl mx-auto mb-4">
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded-md text-sm font-medium">
            Nota: Si requiere modificar su CURP, contacte al administrador del sistema.
        </div>
    </div>

    <div class="max-w-6xl mx-auto space-y-6">
        <!-- Tarjeta: Información general -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-blue-400 bg-blue-50 px-4 py-2 rounded-lg mb-6 inline-block">Editar información general</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Columna izquierda -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Nombre</label>
                        <input type="text" value="Saul" class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Apellido paterno</label>
                        <input type="text" value="Romero" class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Apellido materno</label>
                        <input type="text" value="Cruz" class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <!-- Columna derecha -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Fecha de nacimiento</label>
                        <input type="text" value="23/12/2003" class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Género</label>
                        <select class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option>Masculino</option>
                            <option>Femenino</option>
                            <option>Otro</option>
                        </select>
                    </div>
                    <div class="flex justify-center items-start mt-6">
                        <div class="text-center">
                            <img src="https://via.placeholder.com/150" class="w-32 h-32 rounded-full object-cover mx-auto mb-2">
                            <button class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-1 text-sm rounded">Editar foto</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta: Información adicional -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-blue-400 bg-blue-50 px-4 py-2 rounded-lg mb-6 inline-block">Editar información adicional</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Columna izquierda -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Teléfono</label>
                        <input type="text" value="4434227563" class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Estado civil</label>
                        <select class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option>Soltero</option>
                            <option>Casado</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Email</label>
                        <input type="email" value="saulromero200323@gmail.com" class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <!-- Columna derecha -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Municipio</label>
                        <input type="text" value="Morelia" class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Estado</label>
                        <select class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option>Michoacán</option>
                            <option>Otro</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Calle y número</label>
                        <input type="text" value="Paseo del ébano 282" class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Código postal</label>
                        <input type="text" value="58110" class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 font-medium">Colonia</label>
                        <input type="text" value="Prados verdes" class="w-full mt-1 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de acción -->
        <div class="max-w-6xl mx-auto flex justify-end gap-3 pt-4">
            <button onclick="window.location='{{ route('mi-informacionE') }}'" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded">
                Regresar
            </button>

            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
        </div>
    </div>
</div>
