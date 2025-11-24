<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Sistema RH') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            @keyframes blob {
                0%, 100% { transform: translate(0, 0) scale(1); }
                25% { transform: translate(20px, -20px) scale(1.1); }
                50% { transform: translate(-20px, 20px) scale(0.9); }
                75% { transform: translate(20px, 20px) scale(1.05); }
            }
            .animate-blob {
                animation: blob 10s infinite;
            }
            .animation-delay-2000 {
                animation-delay: 2s;
            }
            .animation-delay-4000 {
                animation-delay: 4s;
            }
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }
            .animate-float {
                animation: float 6s ease-in-out infinite;
            }
        </style>
    </head>
    <body class="antialiased bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">
        <!-- Decorative background elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>
        </div>

        <div class="relative min-h-screen flex flex-col">
            <!-- Header / Navigation -->
            @if (Route::has('login'))
                <header class="w-full py-6 px-6 md:px-12">
                    <nav class="max-w-7xl mx-auto flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl shadow-lg">
                                <x-app-logo-icon class="w-8 h-8 text-white" />
                            </div>
                            <span class="text-xl font-bold bg-gradient-to-r from-blue-700 to-blue-900 bg-clip-text text-transparent">
                                {{ config('app.name', 'Sistema RH') }}
                            </span>
                        </div>

                        <div class="flex items-center space-x-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="px-6 py-2.5 text-blue-700 hover:text-blue-900 font-medium transition-colors duration-200">
                                    Iniciar sesión
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                                        Registrarse
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </nav>
                </header>
            @endif

            <!-- Hero Section -->
            <main class="flex-1 flex items-center justify-center px-6 py-12">
                <div class="max-w-6xl mx-auto">
                    <div class="grid md:grid-cols-2 gap-12 items-center">
                        <!-- Left Content -->
                        <div class="space-y-8">
                            <div class="space-y-4">
                                <h1 class="text-5xl md:text-6xl font-bold text-blue-900 leading-tight">
                                    Sistema de
                                    <span class="block bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">
                                        Recursos Humanos
                                    </span>
                                </h1>
                                <p class="text-xl text-gray-600 leading-relaxed">
                                    Gestiona el talento de tu organización de forma eficiente y profesional. Control total sobre empleados, nóminas y procesos administrativos.
                                </p>
                            </div>

                            <!-- Features -->
                            <div class="space-y-4">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0 w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mt-1">
                                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">Gestión de Empleados</h3>
                                        <p class="text-gray-600 text-sm">Control completo de la información del personal</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0 w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mt-1">
                                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">Control de Asistencia</h3>
                                        <p class="text-gray-600 text-sm">Seguimiento preciso de horarios y ausencias</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0 w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mt-1">
                                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">Gestión de Nóminas</h3>
                                        <p class="text-gray-600 text-sm">Cálculo automático y reportes detallados</p>
                                    </div>
                                </div>
                            </div>

                            <!-- CTA Buttons -->
                            <div class="flex flex-col sm:flex-row gap-4">
                                @guest
                                    <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 text-center">
                                        Comenzar ahora
                                    </a>
                                    <a href="{{ route('login') }}" class="px-8 py-4 bg-white hover:bg-gray-50 text-blue-700 font-semibold rounded-lg border-2 border-blue-200 hover:border-blue-300 transition-all duration-200 text-center">
                                        Iniciar sesión
                                    </a>
                                @else
                                    <a href="{{ url('/dashboard') }}" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 text-center">
                                        Ir al Dashboard
                                    </a>
                                @endguest
                            </div>
                        </div>

                        <!-- Right Visual -->
                        <div class="hidden md:block">
                            <div class="relative animate-float">
                                <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-blue-600 rounded-3xl blur-3xl opacity-20"></div>
                                <div class="relative bg-white rounded-3xl shadow-2xl p-8 space-y-6">
                                    <!-- Mock Dashboard Card -->
                                    <div class="flex items-center justify-between pb-6 border-b border-gray-200">
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900">Panel de Control</h3>
                                            <p class="text-sm text-gray-500">Vista general del sistema</p>
                                        </div>
                                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                            </svg>
                                        </div>
                                    </div>

                                    <!-- Stats -->
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="bg-blue-50 rounded-xl p-4">
                                            <div class="text-3xl font-bold text-blue-700">150</div>
                                            <div class="text-sm text-gray-600 mt-1">Empleados</div>
                                        </div>
                                        <div class="bg-green-50 rounded-xl p-4">
                                            <div class="text-3xl font-bold text-green-700">98%</div>
                                            <div class="text-sm text-gray-600 mt-1">Asistencia</div>
                                        </div>
                                    </div>

                                    <!-- Progress Bars -->
                                    <div class="space-y-4">
                                        <div>
                                            <div class="flex justify-between text-sm mb-2">
                                                <span class="text-gray-600">Nómina procesada</span>
                                                <span class="text-gray-900 font-medium">85%</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-gradient-to-r from-blue-500 to-blue-700 h-2 rounded-full" style="width: 85%"></div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="flex justify-between text-sm mb-2">
                                                <span class="text-gray-600">Documentos completados</span>
                                                <span class="text-gray-900 font-medium">92%</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-gradient-to-r from-blue-500 to-blue-700 h-2 rounded-full" style="width: 92%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="w-full py-6 px-6 md:px-12 border-t border-blue-100 bg-white/50 backdrop-blur-sm">
                <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center text-sm text-gray-600">
                    <div>
                        &copy; {{ date('Y') }} Sistema de Recursos Humanos. Todos los derechos reservados.
                    </div>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="hover:text-blue-700 transition-colors">Términos</a>
                        <a href="#" class="hover:text-blue-700 transition-colors">Privacidad</a>
                        <a href="#" class="hover:text-blue-700 transition-colors">Contacto</a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
