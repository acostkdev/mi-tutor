<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>MiTutor | Tutor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="flex h-screen w-full">
    @livewire('tutor-sidebar')
    <div class="flex w-full flex-col lg:flex-row justify-center items-center gap-4 ms-20 mt-20 pt-20">
        @livewire('tutor-navbar')
        {{ $slot }}
    </div>
    @livewireScripts
</body>

</html>
