<x-guest-layout>
    <div class="flex flex-col lg:flex-row gap-6 p-4">
        <div class="w-full lg:w-2/3 flex flex-col items-center justify-center gap-6 ">
                @livewire('tutor-datos-generales-card')
                @livewire('tutor-guia-rapida-card')
        </div>

        <div class="w-full lg:w-1/3">
            <div class="bg-white rounded-lg shadow-md p-4">
                @livewire('tutor-informacion-card')
            </div>
        </div>
    </div>
</x-guest-layout>

