<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Receita') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('recipes.update', $recipe) }}">
                        @csrf
                        @method('PUT')
                        @include('recipes._form', ['recipe' => $recipe])
                        <div class="flex items-center gap-4 mt-6">
                            <x-primary-button>{{ __('Atualizar Receita') }}</x-primary-button>
                            <a href="{{ route('recipes.show', $recipe) }}" class="text-gray-600 hover:text-gray-900">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
