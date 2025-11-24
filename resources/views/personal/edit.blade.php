<x-layouts.app.sidebar title="Editar Empleado">
    <div class="p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Editar Empleado</h1>
        <p class="text-gray-600 mb-6">Actualiza la información del empleado.</p>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                <h3 class="text-sm font-medium text-red-800 mb-2">Errores en el formulario:</h3>
                <ul class="list-disc list-inside text-sm text-red-700">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('personal.update', $personal) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Información de Cuenta</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo *</label>
                        <input type="text" name="name" value="{{ old('name', $personal->user->name) }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico *</label>
                        <input type="email" name="email" value="{{ old('email', $personal->user->email) }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nueva Contraseña</label>
                        <input type="password" name="password"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="mt-1 text-xs text-gray-500">Dejar en blanco para mantener la contraseña actual</p>
                        @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar Contraseña</label>
                        <input type="password" name="password_confirmation"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Información Laboral</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Personal *</label>
                        <select name="tipo_personal" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar tipo</option>
                            @foreach($tiposPersonal as $tipo)
                                <option value="{{ $tipo->id_tipo_personal }}" {{ old('tipo_personal', $personal->tipo_personal) == $tipo->id_tipo_personal ? 'selected' : '' }}>
                                    {{ $tipo->nombre_tipo }}
                                </option>
                            @endforeach
                        </select>
                        @error('tipo_personal')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nivel Académico *</label>
                        <select name="nivel_academico" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar nivel</option>
                            <option value="Primaria" {{ old('nivel_academico', $personal->nivel_academico) == 'Primaria' ? 'selected' : '' }}>Primaria</option>
                            <option value="Secundaria" {{ old('nivel_academico', $personal->nivel_academico) == 'Secundaria' ? 'selected' : '' }}>Secundaria</option>
                            <option value="Preparatoria" {{ old('nivel_academico', $personal->nivel_academico) == 'Preparatoria' ? 'selected' : '' }}>Preparatoria</option>
                            <option value="Licenciatura" {{ old('nivel_academico', $personal->nivel_academico) == 'Licenciatura' ? 'selected' : '' }}>Licenciatura</option>
                            <option value="Maestría" {{ old('nivel_academico', $personal->nivel_academico) == 'Maestría' ? 'selected' : '' }}>Maestría</option>
                            <option value="Doctorado" {{ old('nivel_academico', $personal->nivel_academico) == 'Doctorado' ? 'selected' : '' }}>Doctorado</option>
                        </select>
                        @error('nivel_academico')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estado *</label>
                        <select name="estado" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="activo" {{ old('estado', $personal->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="pasivo" {{ old('estado', $personal->estado) == 'pasivo' ? 'selected' : '' }}>Pasivo</option>
                            <option value="inactivo" {{ old('estado', $personal->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                        @error('estado')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Antigüedad (años)</label>
                        <input type="number" name="antiguedad" value="{{ old('antiguedad', $personal->antiguedad ?? 0) }}" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Forma de Pago</label>
                        <select name="forma_pago" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar</option>
                            <option value="Transferencia" {{ old('forma_pago', $personal->forma_pago) == 'Transferencia' ? 'selected' : '' }}>Transferencia</option>
                            <option value="Efectivo" {{ old('forma_pago', $personal->forma_pago) == 'Efectivo' ? 'selected' : '' }}>Efectivo</option>
                            <option value="Cheque" {{ old('forma_pago', $personal->forma_pago) == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jornada Laboral</label>
                        <select name="jornada_laboral" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar</option>
                            <option value="Tiempo completo" {{ old('jornada_laboral', $personal->jornada_laboral) == 'Tiempo completo' ? 'selected' : '' }}>Tiempo completo</option>
                            <option value="Medio tiempo" {{ old('jornada_laboral', $personal->jornada_laboral) == 'Medio tiempo' ? 'selected' : '' }}>Medio tiempo</option>
                            <option value="Por horas" {{ old('jornada_laboral', $personal->jornada_laboral) == 'Por horas' ? 'selected' : '' }}>Por horas</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Ingreso</label>
                        <input type="date" name="fecha_ingreso" value="{{ old('fecha_ingreso', $personal->fecha_ingreso ? $personal->fecha_ingreso->format('Y-m-d') : '') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700">
                    Actualizar Empleado
                </button>
                <a href="{{ route('personal.show', $personal) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-md hover:bg-gray-50">
                    Ver Detalles
                </a>
                <a href="{{ route('personal.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-md hover:bg-gray-50">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</x-layouts.app.sidebar>
