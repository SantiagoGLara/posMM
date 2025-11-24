<x-layouts.app.sidebar title="Detalles del Empleado">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Detalles del Empleado</h1>
            <div class="flex gap-2">
                <a href="{{ route('personal.edit', $personal) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Editar
                </a>
                <a href="{{ route('personal.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-md hover:bg-gray-50">
                    Volver al Listado
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            {{-- Tarjeta de Perfil --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="text-center">
                    <div class="mx-auto h-24 w-24 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-3xl mb-4">
                        {{ strtoupper(substr($personal->nombre, 0, 2)) }}
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-2">{{ $personal->nombre }}</h2>
                    <p class="text-sm text-gray-600 mb-1">ID: {{ $personal->id_personal }}</p>
                    <p class="text-sm text-gray-600 mb-4">{{ $personal->user->email }}</p>

                    <span class="inline-block px-3 py-1 text-sm font-medium bg-blue-100 text-blue-800 rounded-full mb-4">
                        {{ $personal->tipoPersonal->nombre_tipo ?? 'N/A' }}
                    </span>

                    <div class="pt-4 border-t border-gray-200">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-600">Estado:</span>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                @if($personal->estado === 'activo') bg-green-100 text-green-800
                                @elseif($personal->estado === 'pasivo') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($personal->estado) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Información de Cuenta --}}
            <div class="bg-white p-6 rounded-lg shadow lg:col-span-2">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Información de Cuenta</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Nombre Completo</p>
                        <p class="font-medium text-gray-900">{{ $personal->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Correo Electrónico</p>
                        <p class="font-medium text-gray-900">{{ $personal->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Rol del Sistema</p>
                        <p class="font-medium text-gray-900">{{ ucfirst($personal->user->role) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Fecha de Registro</p>
                        <p class="font-medium text-gray-900">{{ $personal->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Información Laboral --}}
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Información Laboral</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tipo de Personal</p>
                    <p class="font-medium text-gray-900">{{ $personal->tipoPersonal->nombre_tipo ?? 'No asignado' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Nivel Académico</p>
                    <p class="font-medium text-gray-900">{{ $personal->nivel_academico }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Antigüedad</p>
                    <p class="font-medium text-gray-900">{{ $personal->antiguedad ?? 0 }} años</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Forma de Pago</p>
                    <p class="font-medium text-gray-900">{{ $personal->forma_pago ?? 'No especificado' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jornada Laboral</p>
                    <p class="font-medium text-gray-900">{{ $personal->jornada_laboral ?? 'No especificado' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Fecha de Ingreso</p>
                    <p class="font-medium text-gray-900">{{ $personal->fecha_ingreso ? $personal->fecha_ingreso->format('d/m/Y') : 'No especificado' }}</p>
                </div>
            </div>
        </div>

        {{-- Características Especiales del Tipo de Personal --}}
        @if($personal->tipoPersonal && $personal->tipoPersonal->caracteristicas_especiales)
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Características del Tipo de Personal</h2>
                <div class="prose max-w-none">
                    @if(is_array($personal->tipoPersonal->caracteristicas_especiales))
                        <ul class="list-disc list-inside">
                            @foreach($personal->tipoPersonal->caracteristicas_especiales as $caracteristica)
                                <li class="text-gray-700">{{ $caracteristica }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-700">{{ $personal->tipoPersonal->caracteristicas_especiales }}</p>
                    @endif
                </div>
            </div>
        @endif

        {{-- Zona de Peligro --}}
        <div class="bg-white p-6 rounded-lg shadow border-2 border-red-200">
            <h2 class="text-xl font-bold text-red-900 mb-4">Zona de Peligro</h2>
            <p class="text-sm text-gray-600 mb-4">Esta acción es irreversible. Se eliminará tanto el empleado como su cuenta de usuario.</p>
            <form action="{{ route('personal.destroy', $personal) }}" method="POST" class="inline"
                onsubmit="return confirm('¿Estás seguro de eliminar este empleado? Esta acción no se puede deshacer.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white font-medium rounded-md hover:bg-red-700">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Eliminar Empleado
                </button>
            </form>
        </div>
    </div>
</x-layouts.app.sidebar>
