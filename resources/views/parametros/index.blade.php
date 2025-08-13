<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold mb-6">Tipos de Parámetros</h2>

        @foreach ($tiposParametros as $tipo)
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">{{ $tipo->nombre }}</h3>
                    <a href="{{ route('tipos-parametros.edit', $tipo->id) }}" class="text-blue-600 hover:underline">✏️ Editar</a>
                </div>

                @if ($tipo->valores->count())
                    <ul class="list-disc pl-5">
                        @foreach ($tipo->valores as $valor)
                            <li class="flex justify-between items-center">
                                <span>{{ $valor->nombre }}</span>
                                <form action="{{ route('valores.destroy', $valor->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este valor?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">🗑️</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500">No hay valores registrados para este tipo.</p>
                @endif

                <div class="mt-4">
                    <a href="{{ route('valores.create', ['tipo_id' => $tipo->id]) }}" class="inline-flex items-center px-3 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                        ➕ Agregar Valor
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>