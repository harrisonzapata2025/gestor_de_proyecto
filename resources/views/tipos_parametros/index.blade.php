<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            Tipos de Parámetros y sus Valores
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto space-y-6">
            @foreach($tiposParametros as $tipo)
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $tipo->nombre }}
                        </h3>
                        <a href="{{ route('tipos_parametros.edit', $tipo->id) }}"
                           class="text-sm text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-medium">
                            ✏️ Editar
                        </a>
                    </div>

                    @if($tipo->valores->count())
                        <ul class="space-y-2 mb-4">
                            @foreach($tipo->valores as $valor)
                                <li class="flex justify-between items-center bg-gray-50 dark:bg-gray-700 px-4 py-2 rounded-md">
                                    <span class="text-gray-800 dark:text-gray-100">{{ $valor->valor }}</span>
                                    <form action="{{ route('tipos_parametros.valores.destroy', [$tipo->id, $valor->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('¿Eliminar este valor?')"
                                                class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium">
                                            🗑️ Eliminar
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">No hay valores registrados para este tipo.</p>
                    @endif

                    <form action="{{ route('tipos_parametros.valores.store', $tipo->id) }}" method="POST" class="flex items-center gap-4">
                        @csrf
                        <input type="text" name="valor" placeholder="Nuevo valor"
                               class="flex-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-md">
                            ➕ Agregar Valor
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>