<x-layouts.app>
    <div class="p-6 max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold text-blue-900">Editar Médico: {{ $medico->nombre }} {{ $medico->apellido }}</h1>
            <p class="text-slate-500 text-sm">Modifique los datos del profesional de salud.</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
            <form action="{{ route('medicos.update', $medico->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold mb-2 text-slate-700">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $medico->nombre) }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                    @error('nombre') <span class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2 text-slate-700">Apellido</label>
                    <input type="text" name="apellido" value="{{ old('apellido', $medico->apellido) }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                    @error('apellido') <span class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2 text-slate-700">CMP</label>
                    <input type="text" name="cmp" value="{{ old('cmp', $medico->cmp) }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                    @error('cmp') <span class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2 text-slate-700">Especialidad</label>
                    <select name="especialidad_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                        <option value="">-- Seleccione una especialidad --</option>
                        @foreach($especialidades as $especialidad)
                        <option value="{{ $especialidad->id }}" {{ old('especialidad_id', $medico->especialidad_id) == $especialidad->id ? 'selected' : '' }}>
                            {{ $especialidad->nombre }}
                        </option>
                        @endforeach
                    </select>
                    @error('especialidad_id') <span class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                </div>

                <div class="pt-6 flex items-center gap-4 border-t border-slate-100">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition shadow-md">
                        Actualizar Cambios
                    </button>
                    <a href="{{ route('medicos.index') }}" class="text-slate-500 hover:text-blue-600 font-medium text-sm transition">
                        Cancelar y Volver
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>