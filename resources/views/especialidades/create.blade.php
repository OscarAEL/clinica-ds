<x-layouts.app>
    <div class="p-6 max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold text-blue-900">Registrar Especialidad</h1>
            <p class="text-slate-500 text-sm">Ingrese los detalles para el catálogo de la clínica.</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
            <form action="{{ route('especialidades.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-semibold mb-2 text-slate-700">Nombre de la Especialidad</label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Ej. Neurología" required>
                    @error('nombre') <span class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2 text-slate-700">Descripción</label>
                    <textarea name="descripcion" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Describa la especialidad..." required>{{ old('descripcion') }}</textarea>
                    @error('descripcion') <span class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                </div>

                <div class="pt-6 flex items-center gap-4 border-t border-slate-100">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition shadow-md">
                        Guardar Especialidad
                    </button>
                    <a href="{{ route('especialidades.index') }}" class="text-slate-500 hover:text-blue-600 font-medium text-sm transition">
                        Cancelar y Volver
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>