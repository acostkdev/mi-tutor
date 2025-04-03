<div class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Left Side - Special Needs Form -->
        <div class="bg-white rounded-lg shadow-md p-6" x-data="{
            disability: '', illness: '', condition: ''
        }">
            <h2 class="text-lg font-medium text-blue-400 bg-blue-50 py-2 px-4 rounded-lg mb-6">Necesidad especial</h2>

            <!-- Pregunta 1 -->
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">¿Cuenta con alguna discapacidad?</label>
                <select x-model="disability" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">--Seleccione una opción--</option>
                    <option value="Sí">Sí</option>
                    <option value="No">No</option>
                </select>
            </div>
            <div class="mb-4" x-show="disability === 'Sí'" x-transition>
                <label class="block text-gray-700 mb-2">¿Cuál?</label>
                <textarea class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="Explique aquí..."></textarea>
            </div>

            <!-- Pregunta 2 -->
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">¿Usted tiene alguna enfermedad?</label>
                <select x-model="illness" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">--Seleccione una opción--</option>
                    <option value="Sí">Sí</option>
                    <option value="No">No</option>
                </select>
            </div>
            <div class="mb-4" x-show="illness === 'Sí'" x-transition>
                <label class="block text-gray-700 mb-2">¿Cuál?</label>
                <textarea class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="Explique aquí..."></textarea>
            </div>

            <!-- Pregunta 3 -->
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">¿Usted tiene alguna condición especial?</label>
                <select x-model="condition" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">--Seleccione una opción--</option>
                    <option value="Sí">Sí</option>
                    <option value="No">No</option>
                </select>
            </div>
            <div class="mb-4" x-show="condition === 'Sí'" x-transition>
                <label class="block text-gray-700 mb-2">¿Cuál?</label>
                <textarea class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="Explique aquí..."></textarea>
            </div>

            <!-- Botón Guardar -->
            <div class="text-right">
                <button class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded">
                    Guardar
                </button>
            </div>
        </div>

        <!-- Right Side - General Information -->
        <div class="space-y-4">
            <!-- General Info Card -->
            <div class="bg-white rounded-lg shadow-md p-6 relative">
                <div class="absolute top-3 right-3 bg-blue-500 text-white py-1 px-3 rounded-full text-sm font-semibold">
                    MATRICULA: 01
                </div>

                <h2 class="text-lg font-medium text-blue-400 bg-blue-50 py-2 px-4 rounded-lg mb-6 mt-7">Mi información general</h2>

                <div class="flex flex-wrap md:flex-nowrap">
                    <div class="w-full md:w-2/3 space-y-2 mb-4 md:mb-0">
                        <div><span class="font-semibold">Nombre:</span> Saul</div>
                        <div><span class="font-semibold">Apellido paterno:</span> Romero</div>
                        <div><span class="font-semibold">Apellido materno:</span> Cruz</div>
                        <div><span class="font-semibold">Fecha de nacimiento:</span> 23/12/2003</div>
                        <div><span class="font-semibold">Género:</span> Masculino</div>
                        <div><span class="font-semibold">CURP:</span> ROCS031223HMNMRLA1</div>
                        <div><span class="font-semibold">Tutor asignado:</span> Aurelio Amaury Coria Ramirez</div>
                        <div>
                            <span class="font-semibold">Necesidad especial:</span>
                            <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded text-xs uppercase font-bold">No</span>
                        </div>
                    </div>

                    <div class="w-full md:w-1/3 flex justify-center items-start">
                        <div class="w-32 h-32 overflow-hidden rounded-full">
                            <img src="https://via.placeholder.com/150" alt="Foto de perfil" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-right">
                    <a href="{{ route('mi-informacionEe') }}">
                        <button class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-semibold py-1 px-3 rounded text-sm">
                            Editar datos
                        </button>
                    </a>
                </div>
            </div>

            <!-- Additional Info Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-medium text-blue-400 bg-blue-50 py-2 px-4 rounded-lg mb-6">Información adicional</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <div><span class="font-semibold">Teléfono:</span> 4434227563</div>
                        <div><span class="font-semibold">Estado civil:</span> Soltero</div>
                        <div><span class="font-semibold">Email:</span> saulromero200323@gmail.com</div>
                        <div><span class="font-semibold">Municipio:</span> Morelia</div>
                    </div>
                    <div class="space-y-2">
                        <div><span class="font-semibold">Estado:</span> Michoacán</div>
                        <div><span class="font-semibold">Calle y número:</span> Paseo del ébano 282</div>
                        <div><span class="font-semibold">Código postal:</span> 58110</div>
                        <div><span class="font-semibold">Colonia:</span> Prados verdes</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alpine.js (agrega esto si aún no lo tienes) -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
