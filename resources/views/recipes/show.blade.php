<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $recipe->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('recipes.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    ← Voltar
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-sm text-gray-600">
                                    Por <span class="font-semibold">{{ $recipe->user->name }}</span> • {{ $recipe->created_at->format('d/m/Y H:i') }}
                                </p>
                                <div class="mt-2 text-sm text-gray-600">
                                    <span class="font-semibold">{{ number_format($recipe->ratings_avg_score ?? 0, 1) }}</span> ⭐
                                    <span class="ml-2">{{ $recipe->ratings_count ?? 0 }} avaliações</span>
                                </div>
                            </div>
                            @can('update', $recipe)
                                <div class="flex gap-2">
                                    <a href="{{ route('recipes.edit', $recipe) }}" class="inline-flex items-center px-3 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                        Editar
                                    </a>
                                    <form method="POST" action="{{ route('recipes.destroy', $recipe) }}" onsubmit="return confirm('Tem certeza que deseja excluir esta receita?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                                            Excluir
                                        </button>
                                    </form>
                                </div>
                            @endcan
                        </div>

                        @if($recipe->description)
                            <p class="text-gray-700 mb-4">{{ $recipe->description }}</p>
                        @endif

                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-2">Ingredientes</h3>
                            <div class="whitespace-pre-line text-gray-700">{{ $recipe->ingredients }}</div>
                        </div>

                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-2">Modo de Preparo</h3>
                            <div class="whitespace-pre-line text-gray-700">{{ $recipe->steps }}</div>
                        </div>
                    </div>

                    @auth
                        <div class="border-t border-gray-200 pt-6 mt-6">
                            <h3 class="text-lg font-semibold mb-4">Avaliar Receita</h3>
                            <form method="POST" action="{{ route('recipes.ratings.store', $recipe) }}" class="mb-6">
                                @csrf
                                <div class="flex items-center gap-4">
                                    <select name="score" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                        <option value="">Selecione...</option>
                                        <option value="1">1 ⭐</option>
                                        <option value="2">2 ⭐</option>
                                        <option value="3">3 ⭐</option>
                                        <option value="4">4 ⭐</option>
                                        <option value="5">5 ⭐</option>
                                    </select>
                                    <x-primary-button>Avaliar</x-primary-button>
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('score')" />
                            </form>

                            <h3 class="text-lg font-semibold mb-4">Adicionar Comentário</h3>
                            <form method="POST" action="{{ route('recipes.comments.store', $recipe) }}">
                                @csrf
                                <div>
                                    <textarea name="body" rows="3" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required placeholder="Escreva seu comentário..."></textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('body')" />
                                </div>
                                <div class="mt-4">
                                    <x-primary-button>Comentar</x-primary-button>
                                </div>
                            </form>
                        </div>
                    @endauth

                    <div class="border-t border-gray-200 pt-6 mt-6">
                        <h3 class="text-lg font-semibold mb-4">Comentários ({{ $recipe->comments->count() }})</h3>
                        @forelse($recipe->comments as $comment)
                            <div class="mb-4 pb-4 border-b border-gray-100 last:border-b-0">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">{{ $comment->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $comment->created_at->format('d/m/Y H:i') }}</p>
                                        <p class="text-gray-700 mt-2">{{ $comment->body }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-600">Nenhum comentário ainda.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
