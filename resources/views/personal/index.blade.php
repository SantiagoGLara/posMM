<x-layouts.app.sidebar title="Gestión de Personal">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Gestión de Personal</h1>
            <a href="{{ route('personal.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Nuevo Empleado
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow">
            @if($personal->isEmpty())
                <div class="text-center py-12">
                    <svg class="h-12 w-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <h2 class="text-xl font-bold text-gray-900 mb-2">No hay empleados registrados</h2>
                    <p class="text-gray-600 mb-4">Comienza registrando el primer empleado.</p>
                    <a href="{{ route('personal.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700">
                        Registrar Primer Empleado
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Empleado</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Tipo</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Plaza</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Estado</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($personal as $p)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-semibold text-xs">
                                                {{ strtoupper(substr($p->nombre, 0, 2)) }}
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900 max-w-[150px] truncate" title="{{ $p->nombre }}">
                                                    {{ $p->nombre }}
                                                </div>
                                                <div class="text-xs text-gray-500">ID: {{ $p->id_personal }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        <div class="max-w-[150px] truncate" title="{{ $p->user->email }}">
                                            {{ $p->user->email }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap">
                                        <div class="max-w-[120px] truncate" title="{{ $p->tipoPersonal->nombre_tipo ?? 'N/A' }}">
                                            {{ $p->tipoPersonal->nombre_tipo ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if($p->plaza)
                                            <div class="text-sm text-gray-900 max-w-[150px] truncate" title="{{ $p->plaza->descripcion }}">
                                                {{ $p->plaza->descripcion }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ $p->plaza->horas_semanales }}h - ${{ number_format($p->plaza->salario_mensual, 0) }}
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400">Sin plaza</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($p->estado === 'activo') bg-green-100 text-green-800
                                            @elseif($p->estado === 'pasivo') bg-yellow-100 text-yellow-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ ucfirst($p->estado) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex flex-col sm:flex-row justify-end gap-1 sm:gap-2">
                                            <a href="{{ route('personal.show', $p) }}" class="text-blue-600 hover:text-blue-900 text-xs sm:text-sm">Ver</a>
                                            <a href="{{ route('personal.edit', $p) }}" class="text-green-600 hover:text-green-900 text-xs sm:text-sm">Editar</a>
                                            <form action="{{ route('personal.destroy', $p) }}" method="POST" class="inline"
                                                onsubmit="return confirm('¿Eliminar este empleado?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-xs sm:text-sm">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $personal->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app.sidebar>
