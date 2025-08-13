@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
        Crear Proyecto
    </h2>
@endsection

@section('content')
    @if ($errors->any())
        <div class="mb-4 text-red-600 dark:text-red-400">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('proyectos.store') }}" class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow-md space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            @foreach ([
                ['nombre', 'Nombre del Proyecto', 'text'],
                ['codigo', 'Código del Proyecto', 'text'],
                ['usuario_funcional', 'Usuario Funcional', 'text'],
                ['recursos', 'Recursos Asignados al Desarrollo', 'text'],
                ['avance', 'Avance (%)', 'number'],
                ['documento', 'Documento', 'text'],
                ['fecha_inicio', 'Fecha de Inicio', 'date'],
                ['fecha_fin', 'Fecha de Fin', 'date']
            ] as [$name, $label, $type])
                <div>
                    <label for="{{ $name }}" class="block font-medium text-gray-700 dark:text-gray-300">{{ $label }}</label>
                    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white shadow-sm">
                </div>
            @endforeach

            @foreach ([
                ['sistema_id', 'Sistema que Impacta', $sistemas],
                ['lider_id', 'Líder del Proyecto', $lideres],
                ['seguimiento_id', 'Líder Seguimiento por Tecnología', $seguimientos],
                ['tecnologico_id', 'Líder Tecnológico', $tecnologicos],
                ['tipo_id', 'Tipo de Proyecto', $tipos],
                ['prioridad_id', 'Prioridad', $prioridades],
                ['clasificacion_id', 'Clasificación', $clasificaciones],
                ['ambiente_id', 'Ambiente', $ambientes]
            ] as [$name, $label, $options])
                <div>
                    <label for="{{ $name }}" class="block font-medium text-gray-700 dark:text-gray-300">{{ $label }}</label>
                    <select name="{{ $name }}" id="{{ $name }}"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white shadow-sm">
                        @foreach ($options as $option)
                            <option value="{{ $option->id }}">{{ $option->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach

            <div class="col-span-2">
                <label for="observaciones" class="block font-medium text-gray-700 dark:text-gray-300">Observaciones</label>
                <textarea name="observaciones" id="observaciones" rows="4"
                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white shadow-sm"></textarea>
            </div>

            <div>
                <label for="ejecutar" class="block font-medium text-gray-700 dark:text-gray-300">Ejecutar</label>
                <select name="ejecutar" id="ejecutar"
                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white shadow-sm">
                    <option value="1">1 Semestre</option>
                    <option value="2">2 Semestres</option>
                </select>
            </div>
        </div>

        <div class="pt-6">
            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">
                Guardar Proyecto
            </button>
        </div>
    </form>
@endsection