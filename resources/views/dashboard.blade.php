<x-layouts.app>
    <div class="p-6">

        {{-- ALERTA DE ÉXITO --}}
        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-lg mb-6 text-sm flex items-center gap-2 shadow-sm">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        @endif

        {{-- ========================================== --}}
        {{-- 1. VISTA EXCLUSIVA PARA EL ADMINISTRADOR --}}
        {{-- ========================================== --}}
        @if(auth()->user()->rol == 'administrador')
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-blue-900 mb-2">Panel de Administración</h1>
            <p class="text-slate-500">Bienvenido Administrador. Gestione los catálogos de la Clínica D.S.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white border border-blue-100 rounded-xl p-6 shadow-sm flex flex-col items-center text-center hover:shadow-md hover:border-blue-300 transition-all">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-slate-800 mb-2">Especialidades</h2>
                <p class="text-sm text-slate-500 mb-6">Gestione las ramas médicas.</p>
                <a href="{{ route('especialidades.index') }}" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition">Ir a Especialidades</a>
            </div>

            <div class="bg-white border border-blue-100 rounded-xl p-6 shadow-sm flex flex-col items-center text-center hover:shadow-md hover:border-emerald-300 transition-all">
                <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-slate-800 mb-2">Médicos</h2>
                <p class="text-sm text-slate-500 mb-6">Catálogo del personal de salud.</p>
                <a href="{{ route('medicos.index') }}" class="w-full bg-emerald-600 text-white font-semibold py-2 rounded-lg hover:bg-emerald-700 transition">Ir a Médicos</a>
            </div>

            <div class="bg-white border border-blue-100 rounded-xl p-6 shadow-sm flex flex-col items-center text-center hover:shadow-md hover:border-purple-300 transition-all">
                <div class="w-16 h-16 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-slate-800 mb-2">Consultorios</h2>
                <p class="text-sm text-slate-500 mb-6">Infraestructura y espacios.</p>
                <a href="{{ route('sedes.index') }}" class="w-full bg-purple-600 text-white font-semibold py-2 rounded-lg hover:bg-purple-700 transition">Ir a Sedes</a>
            </div>
        </div>


        {{-- ========================================== --}}
        {{-- 2. VISTA EXCLUSIVA PARA EL DOCTOR --}}
        {{-- ========================================== --}}
        @elseif(auth()->user()->rol == 'doctor')
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-blue-900 mb-2">Panel del Médico</h1>
            <p class="text-slate-500">Bienvenido Doctor(a) {{ auth()->user()->name }}.</p>
        </div>

        <div class="bg-white border border-blue-100 rounded-xl p-10 text-center shadow-sm">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-50 text-blue-600 rounded-full mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 mb-2">Gestión de Horarios</h2>
            <p class="text-slate-500 max-w-lg mx-auto">Este es el espacio designado para su Proceso Secundario. Próximamente podrá definir aquí sus turnos y disponibilidades.</p>
        </div>


        {{-- ========================================== --}}
        {{-- 3. VISTA EXCLUSIVA PARA EL PACIENTE --}}
        {{-- ========================================== --}}
        @else
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-extrabold text-blue-900">Mis Citas Médicas</h1>
            <a href="{{ route('citas.create') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-medium hover:bg-blue-700 transition shadow-md text-sm">
                + Solicitar Nueva Cita
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
            <table class="table-auto w-full text-slate-700">
                <thead>
                    <tr class="bg-blue-50 text-left border-b border-blue-100 text-blue-800 text-sm">
                        <th class="p-4 font-semibold">Médico Especialista</th>
                        <th class="p-4 font-semibold">Especialidad</th>
                        <th class="p-4 font-semibold text-center">Fecha</th>
                        <th class="p-4 font-semibold text-center">Horario</th>
                        <th class="p-4 font-semibold text-center">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($citas as $cita)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-4 font-medium text-slate-900">Dr(a). {{ $cita->medico->nombre }} {{ $cita->medico->apellido }}</td>
                        <td class="p-4 text-slate-500">{{ $cita->medico->especialidad->nombre }}</td>
                        <td class="p-4 text-center">{{ date('d/m/Y', strtotime($cita->fecha)) }}</td>
                        <td class="p-4 text-center text-blue-600 font-medium">{{ $cita->hora }}</td>
                        <td class="p-4 text-center">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700 border border-amber-200">
                                {{ $cita->estado }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-slate-500">Usted no registra citas médicas programadas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endif

    </div>
</x-layouts.app>