<div class="bg-white rounded-lg shadow-md flex  w-[550px] h-[250px]">
    <!-- Línea roja al lado izquierdo -->
    <div class="w-[5px] bg-red-400 rounded-l-lg"></div>

    <div class="w-[545px] flex justify-center items-center">
        <div class ="w-[510px]">
            <div class="bg-[#FFEEEC] text-[#F5A89F] p-2 rounded-full w-max">
                <span class="font-semibold text-lg">Tomar asistencia</span>
            </div>

            <div class="mb-4">
                <label for="grupo" class="block text-sm font-medium text-gray-700">Grupo</label>
                <select id="grupo" wire:model="grupo"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <option value="Grupo A">Seleccione el grupo</option>
                    <!-- Aquí se manda los grupos que sacamos de la bd con un foreach -->
                    <!--@ foreach ($grupos as $grupo)-->
                        <!-- <option value="id del grupo">nombre del grupo</option>-->
                    <!--@ endforeach-->
                </select>
            </div>

            <div class="text-right">
                <button wire:click="guardar" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">
                    Guardar
                </button>
            </div>
        </div>
    </div>
</div>
