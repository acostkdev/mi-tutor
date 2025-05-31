<div>
    <h3 class="text-3xl font-medium">Editar Perfil</h3>
     <div class="mt-5 p-6 bg-white font-medium relative rounded-lg shadow-[0_5px_3px_#909497] overflow-x-clip">
        <h4 class="w-fit px-7 py-1 rounded-full font-medium bg-[#D1FFAE] text-xl">Informacion general</h4>
        <div class="mt-5 grid grid-cols-3 grid-rows-3 gap-x-8">
            <div class="flex flex-col">
                <label class="ml-1 text-md font-medium">Nombre</label>
                <input value="{{ $user->nombres }}" type="text" class="py-1 px-3 rounded-lg border-gray-400 text-md font-normal"/>
            </div>

            <div class="flex flex-col ">
                <label class="ml-1 text-md font-medium">Fecha de nacimiento</label>
                <input value="{{ $user->fechaNacimiento }}" type="date" class="py-1 px-3 rounded-lg border-gray-400 text-md font-normal"/>
            </div>

            <div class="items-center flex flex-col row-span-3">
                <img class="border-double border-[8px] border-gray-500 p-px w-[200px] h-[200px] rounded-full" src="{{ asset('images/Chad.jpg') }}"/>
                <button class="mt-3 px-4 py-2 rounded-lg text-lg bg-green-200 flex items-center"><img class="w-[35px] mr-2" src="{{ asset('icons/foto-perfil.png') }}"/>Cambiar Foto</button>
            </div>

            <div class="flex flex-col">
                <label class="ml-1 text-md font-medium">Apellido paterno</label>
                <input value="{{ $user->apellidoPaterno }}" type="text" class="py-1 px-3 rounded-lg border-gray-400 text-md font-normal"/>
            </div>

            <div class="flex flex-col">
                <label class="ml-1 text-md font-medium">Genero</label>
                <select class="py-1 px-3 rounded-lg border-gray-400 text-md font-normal">
                    <option value="M">Masculino</option>
                    <option value="F">Femenino</option>
                </select>
            </div>

            <div class="flex flex-col">
                <label class="ml-1 text-md font-medium">Apellido Materno</label>
                <input value="{{ $user->apellidoMaterno }}" type="text" class="py-1 px-3 rounded-lg border-gray-400 text-md font-normal"/>
            </div>

        </div>
    </div>
</div>
