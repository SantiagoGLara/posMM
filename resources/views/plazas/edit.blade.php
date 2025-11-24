<x-layouts.app.sidebar title="Editar Plaza">
    <div class="p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Editar Plaza</h1>
        <p class="text-gray-600 mb-6">Modifica la información de la plaza laboral.</p>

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

        <form action="{{ route('plazas.update', $plaza) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Información de la Plaza</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Descripción de la Plaza *</label>
                        <input type="text" name="descripcion" value="{{ old('descripcion', $plaza->descripcion) }}" required
                            placeholder="Ej: Plaza Docente - Matemáticas"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('descripcion')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nivel Académico Requerido *</label>
                        <select name="nivel_academico" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar nivel</option>
                            @foreach($nivelesAcademicos as $nivel)
                                <option value="{{ $nivel }}" {{ old('nivel_academico', $plaza->nivel_academico) == $nivel ? 'selected' : '' }}>
                                    {{ $nivel }}
                                </option>
                            @endforeach
                        </select>
                        @error('nivel_academico')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Personal *</label>
                        <select name="fk_tipo_personal" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar tipo</option>
                            @foreach($tiposPersonal as $tipo)
                                <option value="{{ $tipo->id_tipo_personal }}" {{ old('fk_tipo_personal', $plaza->fk_tipo_personal) == $tipo->id_tipo_personal ? 'selected' : '' }}>
                                    {{ $tipo->nombre_tipo }}
                                </option>
                            @endforeach
                        </select>
                        @error('fk_tipo_personal')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Horas Semanales *</label>
                        <input type="number" name="horas_semanales" value="{{ old('horas_semanales', $plaza->horas_semanales) }}" required min="4" max="40" step="1"
                            placeholder="Entre 4 y 40 horas"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="mt-1 text-xs text-gray-500">Rango permitido: 4 a 40 horas semanales</p>
                        @error('horas_semanales')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Salario Mensual *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">$</span>
                            <input type="number" name="salario_mensual" value="{{ old('salario_mensual', $plaza->salario_mensual) }}" required min="0" step="0.01"
                                placeholder="0.00"
                                class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        @error('salario_mensual')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="activa" value="1" {{ old('activa', $plaza->activa) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Plaza activa</span>
                        </label>
                        <p class="mt-1 text-xs text-gray-500">Las plazas activas están disponibles para asignación</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700">
                    Actualizar Plaza
                </button>
                <a href="{{ route('plazas.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-md hover:bg-gray-50">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</x-layouts.app.sidebar>
