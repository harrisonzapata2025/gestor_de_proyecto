<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Valores para: {{ $tipoParametro->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- Mensaje de éxito --}}
                    @if(session('success'))
                        <div class="mb-4 text-green-600 dark:text-green-400">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Formulario para agregar valor --}}
                    <form action="{{ route('tipos-parametros.valores.store', $tipoParametro->id) }}" method="POST" class="mb-6">
                        @csrf
                        <div class="flex items-center gap-4">
                            <div class="w-full">
                                <label for="valor" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nuevo Valor</label>
                                <input type="text" name="valor" id="valor" required
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white">
                            </div>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Agregar Valor
                            </button>
                        </div>
                        @error('valor')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </form>

                    {{-- Tabla de valores --}}
                    @if($tipoParametro->valores->count())
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Valor</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($tipoParametro->valores as $valor)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $valor->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $valor->valor }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>No hay valores registrados para este parámetro.</p>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>