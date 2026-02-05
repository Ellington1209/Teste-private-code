<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Receitas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @auth
                <div class="mb-6">
                    <a href="{{ route('recipes.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Nova Receita
                    </a>
                </div>
            @endauth

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @forelse($recipes as $recipe)
                        <div class="mb-6 pb-6 border-b border-gray-200 last:border-b-0">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold">
                                        <a href="{{ route('recipes.show', $recipe) }}" class="text-gray-900 hover:text-gray-600">
                                            {{ $recipe->title }}
                                        </a>
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Por {{ $recipe->user->name }} • {{ $recipe->created_at->format('d/m/Y') }}
                                    </p>
                                    @if($recipe->description)
                                        <p class="text-gray-700 mt-2">{{ Str::limit($recipe->description, 150) }}</p>
                                    @endif
                                </div>
                                <div class="ml-4 text-right">
                                    <div class="text-sm text-gray-600">
                                        <span class="font-semibold">{{ number_format($recipe->ratings_avg_score ?? 0.0, 1) }}</span> ⭐
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $recipe->ratings_count ?? 0 }} avaliações
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600">Nenhuma receita encontrada.</p>
                    @endforelse

                    <div class="mt-6">
                        {{ $recipes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
