<x-layouts.app.sidebar title="Registrar Empleado">
    <div class="p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Registrar Nuevo Empleado</h1>
        <p class="text-gray-600 mb-6">Completa la información del nuevo empleado.</p>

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

        <form action="{{ route('personal.store') }}" method="POST">
            @csrf

            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Información de Cuenta</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña *</label>
                        <input type="password" name="password" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar Contraseña *</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Información Laboral</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Personal *</label>
                        <select name="tipo_personal" id="tipo_personal" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar tipo</option>
                            @foreach($tiposPersonal as $tipo)
                                <option value="{{ $tipo->id_tipo_personal }}" data-nombre="{{ $tipo->nombre_tipo }}" {{ old('tipo_personal') == $tipo->id_tipo_personal ? 'selected' : '' }}>
                                    {{ $tipo->nombre_tipo }}
                                </option>
                            @endforeach
                        </select>
                        @error('tipo_personal')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nivel Académico *</label>
                        <select name="nivel_academico" id="nivel_academico" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar nivel</option>
                            <option value="Primaria" {{ old('nivel_academico') == 'Primaria' ? 'selected' : '' }}>Primaria</option>
                            <option value="Secundaria" {{ old('nivel_academico') == 'Secundaria' ? 'selected' : '' }}>Secundaria</option>
                            <option value="Preparatoria" {{ old('nivel_academico') == 'Preparatoria' ? 'selected' : '' }}>Preparatoria</option>
                            <option value="Licenciatura" {{ old('nivel_academico') == 'Licenciatura' ? 'selected' : '' }}>Licenciatura</option>
                            <option value="Maestría" {{ old('nivel_academico') == 'Maestría' ? 'selected' : '' }}>Maestría</option>
                            <option value="Doctorado" {{ old('nivel_academico') == 'Doctorado' ? 'selected' : '' }}>Doctorado</option>
                        </select>
                        @error('nivel_academico')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div id="plaza_selector_container" style="display: none;" class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Plaza Asignada *</label>
                        <select name="fk_plaza" id="fk_plaza" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Primero selecciona tipo de personal y nivel académico</option>
                        </select>
                        <p id="plaza_info" class="mt-1 text-xs text-gray-500"></p>
                        @error('fk_plaza')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Antigüedad (años)</label>
                        <input type="number" name="antiguedad" value="{{ old('antiguedad', 0) }}" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Forma de Pago</label>
                        <select name="forma_pago" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar</option>
                            <option value="Transferencia" {{ old('forma_pago') == 'Transferencia' ? 'selected' : '' }}>Transferencia</option>
                            <option value="Efectivo" {{ old('forma_pago') == 'Efectivo' ? 'selected' : '' }}>Efectivo</option>
                            <option value="Cheque" {{ old('forma_pago') == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jornada Laboral</label>
                        <select name="jornada_laboral" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar</option>
                            <option value="Tiempo completo" {{ old('jornada_laboral') == 'Tiempo completo' ? 'selected' : '' }}>Tiempo completo</option>
                            <option value="Medio tiempo" {{ old('jornada_laboral') == 'Medio tiempo' ? 'selected' : '' }}>Medio tiempo</option>
                            <option value="Por horas" {{ old('jornada_laboral') == 'Por horas' ? 'selected' : '' }}>Por horas</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Ingreso</label>
                        <input type="date" name="fecha_ingreso" value="{{ old('fecha_ingreso', date('Y-m-d')) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700">
                    Registrar Empleado
                </button>
                <a href="{{ route('personal.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-md hover:bg-gray-50">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tipoPersonalSelect = document.getElementById('tipo_personal');
            const nivelAcademicoSelect = document.getElementById('nivel_academico');
            const plazaSelectorContainer = document.getElementById('plaza_selector_container');
            const plazaSelect = document.getElementById('fk_plaza');
            const plazaInfo = document.getElementById('plaza_info');

            function cargarPlazas() {
                const tipoPersonal = tipoPersonalSelect.value;
                const nivelAcademico = nivelAcademicoSelect.value;
                const tipoNombre = tipoPersonalSelect.options[tipoPersonalSelect.selectedIndex]?.dataset?.nombre;

                // Verificar si el tipo es Honorarios (no requiere plaza)
                if (tipoNombre && tipoNombre.toLowerCase().includes('honorario')) {
                    plazaSelectorContainer.style.display = 'none';
                    plazaSelect.removeAttribute('required');
                    plazaSelect.value = '';
                    plazaInfo.textContent = 'El personal por honorarios no requiere plaza asignada.';
                    plazaInfo.classList.add('text-gray-500');
                    return;
                }

                if (!tipoPersonal || !nivelAcademico) {
                    plazaSelectorContainer.style.display = 'none';
                    plazaSelect.removeAttribute('required');
                    return;
                }

                // Mostrar el contenedor
                plazaSelectorContainer.style.display = 'block';
                plazaSelect.setAttribute('required', 'required');

                // Limpiar opciones actuales
                plazaSelect.innerHTML = '<option value="">Cargando plazas...</option>';
                plazaInfo.textContent = '';

                // Hacer petición AJAX
                fetch(`/admin/api/plazas-disponibles?nivel_academico=${nivelAcademico}&tipo_personal=${tipoPersonal}`)
                    .then(response => response.json())
                    .then(plazas => {
                        plazaSelect.innerHTML = '<option value="">Seleccionar plaza</option>';

                        if (plazas.length === 0) {
                            plazaSelect.innerHTML = '<option value="">No hay plazas disponibles</option>';
                            plazaInfo.textContent = 'No se encontraron plazas activas para este nivel académico y tipo de personal.';
                            plazaInfo.classList.add('text-yellow-600');
                        } else {
                            plazas.forEach(plaza => {
                                const option = document.createElement('option');
                                option.value = plaza.id_plaza;
                                option.textContent = `${plaza.descripcion} - ${plaza.horas_semanales}h - $${parseFloat(plaza.salario_mensual).toLocaleString('es-MX', {minimumFractionDigits: 2})}`;
                                plazaSelect.appendChild(option);
                            });
                            plazaInfo.textContent = `${plazas.length} plaza(s) disponible(s)`;
                            plazaInfo.classList.remove('text-yellow-600');
                        }
                    })
                    .catch(error => {
                        console.error('Error al cargar plazas:', error);
                        plazaSelect.innerHTML = '<option value="">Error al cargar plazas</option>';
                        plazaInfo.textContent = 'Error al cargar las plazas disponibles.';
                        plazaInfo.classList.add('text-red-600');
                    });
            }

            // Escuchar cambios en los selectores
            tipoPersonalSelect.addEventListener('change', cargarPlazas);
            nivelAcademicoSelect.addEventListener('change', cargarPlazas);

            // Mostrar info de la plaza seleccionada
            plazaSelect.addEventListener('change', function() {
                if (plazaSelect.value) {
                    const selectedOption = plazaSelect.options[plazaSelect.selectedIndex];
                    plazaInfo.textContent = `Plaza seleccionada: ${selectedOption.textContent}`;
                    plazaInfo.classList.remove('text-yellow-600', 'text-red-600');
                    plazaInfo.classList.add('text-green-600');
                }
            });
        });
    </script>
    @endpush
</x-layouts.app.sidebar>
