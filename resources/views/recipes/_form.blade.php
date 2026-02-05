<div class="space-y-6">
    <div>
        <x-input-label for="title" :value="__('Título')" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $recipe->title ?? '')" required autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('title')" />
    </div>

    <div>
        <x-input-label for="description" :value="__('Descrição')" />
        <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $recipe->description ?? '') }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('description')" />
    </div>

    <div>
        <x-input-label for="ingredients" :value="__('Ingredientes')" />
        <textarea id="ingredients" name="ingredients" rows="6" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('ingredients', $recipe->ingredients ?? '') }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('ingredients')" />
    </div>

    <div>
        <x-input-label for="steps" :value="__('Modo de Preparo')" />
        <textarea id="steps" name="steps" rows="8" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('steps', $recipe->steps ?? '') }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('steps')" />
    </div>
</div>
