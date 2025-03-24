<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MiTutor - Estudiante</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar-expanded {
            width: 240px;
            align-items: flex-start; /* Alinea a la izquierda cuando está expandido */
            padding-left: 1rem; /* Agrega padding izquierdo para mejorar la apariencia */
        }
        .sidebar-collapsed {
            width: 64px;
            align-items: center; /* Mantiene centrado cuando está colapsado */
        }
    </style>
</head>
<body class="bg-[#EFF3F4]">
    <div class="flex min-h-screen">
        <!-- Sidebar del estudiante -->
        <aside id="sidebar" class="bg-white shadow-md flex flex-col py-4 transition-all duration-50 sidebar-collapsed">
            <!-- Hamburger menu -->
            <div class="mb-8 w-full flex justify-center sidebar-hamburger">
                <button id="sidebarToggle" class="focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
            
            <!-- Home icon (blue circle) -->
            <a href="{{ route('estudiante.inicio') }}" class="menu-item p-2 mb-4 rounded-full bg-blue-200 text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="menu-text hidden ml-3">Inicio</span>
            </a>
            
            <!-- User profile icon -->
            <a href="#" class="menu-item p-2 mb-4 text-gray-700 hover:bg-[#7693ff]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="menu-text hidden ml-3 text-[#fff]">Mi Información</span>
            </a>
            
            <!-- Book icon -->
            <a href="#" class="menu-item p-2 mb-4 text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span class="menu-text hidden ml-3">Examen Vocación</span>
            </a>
            
            <!-- Document icon -->
            <a href="#" class="menu-item p-2 mb-4 text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="menu-text hidden ml-3">Cuaderno Actividades</span>
            </a>
            
            <!-- Calendar icon -->
            <a href="#" class="menu-item p-2 mb-4 text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="menu-text hidden ml-3">Citas</span>
            </a>
            
            <!-- Logout/Exit icon at the bottom -->
            <div class="mt-auto w-full sidebar-bottom">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="menu-item p-2 text-gray-700 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="menu-text hidden ml-3">Cerrar Sesión</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Contenido principal -->
        <div class="flex-1 flex flex-col">
            <!-- Header personalizado -->
            <header class="flex items-center justify-between bg-transparent p-4">
                <h1 class="flex items-center">
                    <img src="{{ asset('images/logoEstudiante.png') }}" alt="MiTutor" class="h-8">
                </h1>
                
                <div class="relative inline-block text-left">
                    <button class="flex items-center space-x-2 bg-[#86A0FE] p-2 rounded-3xl shadow-sm hover:bg-[#7C93E5] focus:outline-none" id="userMenuButton" aria-expanded="true" aria-haspopup="true">
                        <img src="{{ Auth::user()->profile_photo_url }}" alt="Foto de usuario" class="w-8 h-8 rounded-full">
                        <span class="text-[#fff]">{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                
                    <!-- Menú desplegable -->
                    <div class="absolute right-0 mt-2 w-48 bg-white border rounded-md shadow-lg z-50 hidden" id="userMenuDropdown">
                        <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            Mi información
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Slot de contenido dinámico -->
            <main class="p-4">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Script para manejar el toggle del sidebar y el menú de usuario -->
    <script>
        // Esperar a que el DOM esté completamente cargado
        document.addEventListener('DOMContentLoaded', function() {
            // Seleccionar elementos relevantes
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const menuTexts = document.querySelectorAll('.menu-text');
            const menuItems = document.querySelectorAll('.menu-item');
            const sidebarHamburger = document.querySelector('.sidebar-hamburger');
            const sidebarBottom = document.querySelector('.sidebar-bottom');
            const userMenuButton = document.getElementById('userMenuButton');
            const userMenuDropdown = document.getElementById('userMenuDropdown');
            
            // Función para expandir/colapsar el sidebar
            sidebarToggle.addEventListener('click', function() {
                // Toggle para la clase de ancho del sidebar
                sidebar.classList.toggle('sidebar-collapsed');
                sidebar.classList.toggle('sidebar-expanded');
                
                // Si está expandido, mostrar los textos y cambiar los estilos de los menús
                const isExpanded = sidebar.classList.contains('sidebar-expanded');
                
                // Ajustar elementos del menú
                menuItems.forEach(item => {
                    if (isExpanded) {
                        item.classList.add('flex', 'items-center', 'w-full');
                        item.classList.remove('justify-center');
                        // Asegurarse de que estén alineados a la izquierda
                        item.style.justifyContent = 'flex-start';
                    } else {
                        item.classList.remove('flex', 'items-center', 'w-full');
                        item.classList.add('justify-center');
                        // Centrar el icono cuando está colapsado
                        item.style.justifyContent = 'center';
                    }
                });
                
                // Mostrar u ocultar textos
                menuTexts.forEach(text => {
                    if (isExpanded) {
                        text.classList.remove('hidden');
                    } else {
                        text.classList.add('hidden');
                    }
                });
                
                // Ajustar alineación del botón hamburguesa
                if (isExpanded) {
                    sidebarHamburger.style.justifyContent = 'flex-start';
                    sidebarHamburger.style.paddingLeft = '1rem';
                    sidebarBottom.style.paddingLeft = '1rem';
                } else {
                    sidebarHamburger.style.justifyContent = 'center';
                    sidebarHamburger.style.paddingLeft = '0';
                    sidebarBottom.style.paddingLeft = '0';
                    sidebarBottom.style.alignItems = 'center';
                }
            });
            
            // Toggle para el menú de usuario
            if (userMenuButton && userMenuDropdown) {
                userMenuButton.addEventListener('click', function() {
                    userMenuDropdown.classList.toggle('hidden');
                });
                
                // Cerrar el menú al hacer clic fuera
                document.addEventListener('click', function(event) {
                    if (!userMenuButton.contains(event.target) && !userMenuDropdown.contains(event.target)) {
                        userMenuDropdown.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>