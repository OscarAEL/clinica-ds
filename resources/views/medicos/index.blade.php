<x-layouts.app>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-extrabold text-blue-900">Listado de Personal Médico</h1>
            <a href="{{ route('medicos.create') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-medium hover:bg-blue-700 transition shadow-md text-sm">
                + Nuevo Médico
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
                        <th class="p-4 font-semibold">Médico</th>
                        <th class="p-4 font-semibold">CMP</th>
                        <th class="p-4 font-semibold">Especialidad</th>
                        <th class="p-4 font-semibold text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($medicos as $medico)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-4 font-medium text-slate-900">Dr(a). {{ $medico->nombre }} {{ $medico->apellido }}</td>
                        <td class="p-4 text-slate-500">{{ $medico->cmp }}</td>
                        {{-- Corregido: text-blue-600 para mejor contraste sobre blanco --}}
                        <td class="p-4 text-blue-600 font-semibold">{{ $medico->especialidad->nombre }}</td>
                        <td class="p-4 text-center">
                            <a href="{{ route('medicos.edit', $medico->id) }}" class="inline-flex items-center justify-center px-3 py-1 bg-white text-blue-600 border border-blue-200 rounded hover:bg-blue-50 transition text-xs font-semibold shadow-sm">
                                Editar
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        {{-- Corregido: colspan="4" porque esta tabla tiene 4 columnas --}}
                        <td colspan="4" class="p-8 text-center text-slate-500">
                            No hay personal médico registrado.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>