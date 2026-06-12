<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clínica D.S. - Bienvenidos</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-slate-50 text-slate-800 scroll-smooth">

    <nav class="bg-white shadow-sm border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center shadow-md shadow-blue-200">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 10.5V20a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-9.5m14 0a2 2 0 0 0-2-3H7a2 2 0 0 0-2 3m14 0V4a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v3.5M9 12h6m-6 4h6" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-slate-900 tracking-tight">Clínica <span class="text-blue-600">D.S.</span></span>
                </div>

                <div class="hidden md:flex items-center gap-6">
                    <a href="#inicio" class="text-sm font-medium text-blue-600 hover:text-blue-700 transition">Inicio</a>
                    <a href="#nosotros" class="text-sm font-medium text-slate-500 hover:text-blue-600 transition">Nosotros</a>
                    <a href="#servicios" class="text-sm font-medium text-slate-500 hover:text-blue-600 transition">Especialidades</a>
                    <a href="#contacto" class="text-sm font-medium text-slate-500 hover:text-blue-600 transition">Contacto</a>
                </div>

                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                    @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-4 h-10 font-medium text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition shadow-sm">
                        Mi Panel Administrativo
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition">
                        Ingresar
                    </a>
                    @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 h-10 font-medium text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition shadow-sm">
                        Registrarse
                    </a>
                    @endif
                    @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <header id="inicio" class="relative bg-white py-24 border-b border-slate-100 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 mb-6">
                    🏥 Salud Digital de Vanguardia
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-none mb-6">
                    Tu bienestar en manos profesionales, <span class="text-blue-600 block">a un solo clic de distancia.</span>
                </h1>
                <p class="text-lg text-slate-500 leading-relaxed mb-10 max-w-2xl">
                    Bienvenido a la plataforma web oficial de la Clínica D.S. Aquí podrás solicitar tus citas médicas[cite: 194], conocer nuestra infraestructura en tiempo real y acceder a tu historial de consultas de forma inmediata.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 h-12 font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition shadow-md shadow-blue-100">
                        Reservar Cita Médica [cite: 194]
                    </a>
                    <a href="#servicios" class="inline-flex items-center justify-center px-6 h-12 font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                        Conocer Especialidades
                    </a>
                </div>
            </div>
        </div>
    </header>

    <section id="nosotros" class="py-20 bg-slate-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 tracking-tight mb-6">Sobre Clínica D.S.</h2>
                    <p class="text-slate-600 leading-relaxed mb-4">
                        Somos una institución médica comprometida con la innovación tecnológica y la excelencia clínica. Nuestro propósito es conectar de manera transparente a pacientes con los mejores especialistas de la región[cite: 120].
                    </p>
                    <p class="text-slate-600 leading-relaxed">
                        A través de este portal, garantizamos una asignación eficiente de turnos de atención [cite: 204], un control riguroso de la capacidad de nuestros consultorios médicos [cite: 470] y una experiencia cómoda y segura para toda tu familia.
                    </p>
                </div>
                <div class="bg-blue-600 h-64 rounded-2xl shadow-xl flex items-center justify-center p-8 text-white relative overflow-hidden">
                    <div class="z-10 text-center">
                        <h4 class="text-4xl font-extrabold mb-2">100% Digital</h4>
                        <p class="text-blue-100 text-sm">Olvídate de las colas. Gestiona tu salud desde cualquier dispositivo.</p>
                    </div>
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-blue-500 rounded-full opacity-50"></div>
                </div>
            </div>
        </div>
    </section>

    <section id="servicios" class="py-20 bg-white border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl mb-4">
                    Nuestra Red de Atención Centralizada
                </h2>
                <p class="text-lg text-slate-500">
                    Módulos operativos completamente integrados para optimizar los flujos de salud del negocio[cite: 496].
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-2xl border border-slate-100 shadow-sm bg-slate-50">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Especialidades Médicas</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Atendemos múltiples ramas como Cardiología, Pediatría, Ginecología y Dermatología[cite: 196]. Cada servicio está administrado de forma independiente para tu seguridad.
                    </p>
                </div>

                <div class="p-8 rounded-2xl border border-slate-100 shadow-sm bg-slate-50">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Staff de Médicos</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Médicos colegiados vinculados directamente con sus respectivas competencias clínicas[cite: 120, 196]. Consultores de alta confianza a tu entera disposición.
                    </p>
                </div>

                <div class="p-8 rounded-2xl border border-slate-100 shadow-sm bg-slate-50">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Consultorios y Sedes</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Control físico preciso de salas y consultorios distribuidos por pisos para evitar congestión[cite: 460, 474]. Espacios modernos, equipados y desinfectados.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="contacto" class="py-20 bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-4">¿Necesitas ayuda inmediata?</h2>
            <p class="text-slate-400 mb-8 max-w-xl mx-auto">Comunícate con nuestra central de atención al cliente o visítanos directamente en nuestro complejo principal.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-8 text-sm">
                <div>
                    <span class="block font-semibold text-blue-400 mb-1">📍 Dirección Física</span>
                    <span class="text-slate-300">Av. Javier Prado Este 1120, Lima</span>
                </div>
                <div>
                    <span class="block font-semibold text-blue-400 mb-1">📞 Central Telefónica</span>
                    <span class="text-slate-300">(01) 445-8900</span>
                </div>
                <div>
                    <span class="block font-semibold text-blue-400 mb-1">✉️ Correo Soporte</span>
                    <span class="text-slate-300">soporte@clinicads.com.pe</span>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-400">
        <p>&copy; 2026 Clínica D.S. Todos los derechos reservados. Desarrollado con PHP y Laravel Framework.</p>
    </footer>

</body>

</html>