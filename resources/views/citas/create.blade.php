<x-layouts.app>
    <div class="p-6 max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-2 text-white">Proceso Principal: Reserva de Cita Médica</h1>
        <p class="text-gray-400 text-sm mb-6">Complete el flujo seleccionando su especialidad, médico de preferencia y el horario disponible.</p>

        {{-- Alerta de éxito integrada si se recarga la página --}}
        @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500 text-emerald-400 p-3 rounded mb-4 text-sm">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('citas.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1 text-white">1. Seleccione Especialidad Médica</label>
                {{-- AGREGADO: id="select-especialidad" para el script --}}
                <select id="select-especialidad" class="border rounded p-2 w-full bg-zinc-800 text-white border-zinc-700 focus:outline-none">
                    <option value="">-- Seleccione una rama médica --</option>
                    @foreach($especialidades as $especialidad)
                    <option value="{{ $especialidad->id }}">{{ $especialidad->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-white">2. Seleccione Médico Especialista</label>
                {{-- MODIFICADO: id="select-medico" para que el script lo manipule dinámicamente --}}
                <select name="medico_id" id="select-medico" class="border rounded p-2 w-full bg-zinc-800 text-white border-zinc-700 focus:outline-none">
                    <option value="">-- Seleccione al profesional de salud --</option>
                    @foreach($medicos as $medico)
                    {{-- AGREGADO: data-especialidad para el filtro rápido nativo en JavaScript --}}
                    <option value="{{ $medico->id }}" data-especialidad="{{ $medico->especialidad_id }}">
                        Dr(a). {{ $medico->nombre }} {{ $medico->apellido }} ({{ $medico->especialidad->nombre }})
                    </option>
                    @endforeach
                </select>
                @error('medico_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-white">3. Seleccione Fecha de Atención</label>
                <input type="date" name="fecha" min="{{ date('Y-m-d') }}" class="border rounded p-2 w-full bg-zinc-800 text-white border-zinc-700 focus:outline-none">
                @error('fecha') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-white">4. Seleccione Turno / Horario Disponible</label>
                <select name="hora" class="border rounded p-2 w-full bg-zinc-800 text-white border-zinc-700 focus:outline-none">
                    <option value="">-- Seleccione una hora disponible --</option>
                    <option value="08:00 AM">08:00 AM - 08:30 AM (Mañana)</option>
                    <option value="09:30 AM">09:30 AM - 10:00 AM (Mañana)</option>
                    <option value="03:00 PM">03:00 PM - 03:30 PM (Tarde)</option>
                    <option value="04:30 PM">04:30 PM - 05:00 PM (Tarde)</option>
                </select>
                @error('hora') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 flex items-center gap-4">
                <button type="submit" class="bg-blue-500 text-white px-5 py-2.5 rounded font-semibold hover:bg-blue-600 transition shadow-md shadow-blue-900/20">
                    Confirmar y Reservar Cita
                </button>
                <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white font-medium text-sm transition">
                    Regresar al Panel
                </a>
            </div>
        </form>
    </div>

    {{-- SCRIPT SÚPER LIMPIO DE FILTRADO ASÍNCRONO NATIVO --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectEspecialidad = document.getElementById('select-especialidad');
            const selectMedico = document.getElementById('select-medico');
            // Clonamos todas las opciones originales de médicos para poder filtrar de forma limpia
            const todasLasOpciones = Array.from(selectMedico.options);

            selectEspecialidad.addEventListener('change', function() {
                const idSeleccionado = this.value;

                // Limpiamos el combo de médicos dejando solo la opción por defecto
                selectMedico.innerHTML = '';
                selectMedico.appendChild(todasLasOpciones[0]);

                // Si se seleccionó una especialidad, filtramos los médicos correspondientes
                if (idSeleccionado) {
                    todasLasOpciones.forEach(option => {
                        if (option.getAttribute('data-especialidad') === idSeleccionado) {
                            selectMedico.appendChild(option.cloneNode(true));
                        }
                    });
                } else {
                    // Si vuelve a la opción vacía, restauramos todos los médicos
                    todasLasOpciones.forEach((option, index) => {
                        if (index > 0) selectMedico.appendChild(option.cloneNode(true));
                    });
                }
            });
        });
    </script>
</x-layouts.app>