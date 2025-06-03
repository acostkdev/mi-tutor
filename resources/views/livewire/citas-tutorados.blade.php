<div class="min-h-screen p-6">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow p-6">
        <!-- Encabezado del mes con flechas -->
        <div class="flex justify-between items-center mb-4">
            <button wire:click="mesAnterior" class="text-gray-500 hover:text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <h2 class="text-xl font-semibold text-gray-800 uppercase">{{ strtoupper($mesActual) }}</h2>
            <button wire:click="mesSiguiente" class="text-gray-500 hover:text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        <!-- Lista de citas -->
        <div class="space-y-3">
            @for ($i = 1; $i <= 7; $i++)
                <div class="flex justify-between items-center bg-[#86A0FE] text-white px-4 py-2 rounded-lg">
                    <div class="text-sm">
                        Cita psicológica, en el aula D2 con el dr. Jorge Ramos.
                    </div>
                    <div class="text-sm">
                        Lunes, 02 {{ strtoupper($mesActual) }}. 11:30AM-1:30PM
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>
