<x-layouts.app>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-extrabold text-blue-900">Catálogo de Especialidades</h1>
            <a href="{{ route('especialidades.create') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-medium hover:bg-blue-700 transition shadow-md text-sm">
                + Nueva Especialidad
            </a>
        </div>

        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-lg mb-6 text-sm font-medium shadow-sm">
            {{ session('success') }}
        </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
            <table class="table-auto w-full text-slate-700">
                <thead>
                    <tr class="bg-blue-50 text-left border-b border-blue-100 text-blue-800 text-sm">
                        <th class="p-4 font-semibold">Nombre</th>
                        <th class="p-4 font-semibold">Descripción</th>
                        <th class="p-4 font-semibold text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($especialidades as $especialidad)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-4 font-medium text-slate-900">{{ $especialidad->nombre }}</td>
                        <td class="p-4 text-slate-500">{{ $especialidad->descripcion }}</td>
                        <td class="p-4 text-center">
                            <a href="{{ route('especialidades.edit', $especialidad->id) }}" class="inline-flex items-center justify-center px-3 py-1 bg-white text-blue-600 border border-blue-200 rounded hover:bg-blue-50 transition text-xs font-semibold shadow-sm">
                                Editar
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-8 text-center text-slate-500">No hay especialidades registradas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>