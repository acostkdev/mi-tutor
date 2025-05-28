<x-guest-layout>
    <div class="flex flex-col justify-center lg:flex-row gap-6 p-4">
        <div class="w-full lg:w-1/2 flex  flex-col items-center justify-center gap-6 ">
            @livewire('tutor-datos-generales-card')
            @livewire('tutor-guia-rapida-card')
        </div>

        <div class="w-full lg:w-1/3">
            @livewire('tutor-informacion-card')
        </div>
    </div>
</x-guest-layout>
