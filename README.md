# Sistema de Receitas

Sistema web de receitas com autenticação, comentários e avaliações, desenvolvido em Laravel 12.

# Deixei rodando nesse servidor para faciliar
    http://143.198.110.41/
# Login
    email :ellington@example.com
    senha: 13245678

    email:mara@example.com
    senha: 12345678

## 🚀 Como rodar

### Pré-requisitos
- Docker e Docker Compose
- Git

### Instalação

```bash
# Clone o repositório
git clone <repo-url>
cd code-servicos-teste

cp .env.example .env

# Instala dependências PHP (gera vendor/)
docker run --rm -v "$PWD":/app -w /app composer:2 composer install

# Sobe os containers
docker compose -f compose.yaml up -d --build

# Instale as dependências
docker compose exec laravel.test npm install

# Gera key
docker compose exec laravel.test php artisan key:generate

# Execute as migrations
docker compose exec laravel.test php artisan migrate

# Build dos assets
docker compose exec laravel.test npm run build

# Adicionar os users e receitas via seed para facilitar o teste
docker compose exec laravel.test php artisan db:seed

```

Acesse: `http://localhost`

## 📋 Funcionalidades

- **CRUD de Receitas**: Criar, listar, visualizar, editar e excluir receitas
- **Autenticação**: Sistema completo de login/registro via Laravel Breeze
- **Comentários**: Usuários autenticados podem comentar receitas
- **Avaliações**: Sistema de rating (1-5 estrelas) com garantia de 1 avaliação por usuário
- **Autorização**: Apenas o autor da receita pode editar ou excluir

## 🏗️ Decisões Técnicas

### Autenticação: Laravel Breeze

Escolhi o Breeze porque é a solução mais simples  do Laravel para autenticação web. Como é apenas para teste é mais rapido pois vem com  controllers, views, rotas e middleware e um layout padrao. 


### Controllers: Form Requests e Policies

Separei validação em Form Requests porque:
1. Deixa os controllers mais limpos
2. Facilita reutilização das regras

Para autorização, usei Policies. É mais organizado que colocar lógica de permissão direto no controller.

### Performance: Evitando N+1(como pedido no teste)

 Na listagem e no detalhe, preciso mostrar:
- Média de avaliações (`ratings_avg`)
- Quantidade de avaliações (`ratings_count`)
- Autor da receita
- Comentários com seus autores

A solução foi usar eager loading e agregações do Eloquent, para evitar uma query para cada receita, outra para cada conjunto de comentários, etc:

```php
Recipe::withAvg('ratings', 'score')
    ->withCount('ratings')
    ->with('user')
    ->with(['comments' => fn($q) => $q->latest()->with('user')])
```

Isso gera queries otimizadas: uma para a média, uma para o count, uma para os users das receitas, e duas para comments + users dos comments. Total: ~5 queries independente de quantas receitas existam.

### Views: Blade + Tailwind

Usei Tailwind via Vite porque já estava configurado no projeto. As views são simples e funcionais.
O layout do Breeze já vem com navegação e estrutura, então aproveitei isso e só ajustei para remover referências ao dashboard (que não existe no projeto) e adicionar links para receitas.

### Rotas: Resource + Explicitas

Comecei usando `Route::resource()`, mas tive que separar porque:
- `index` e `show` precisam ser públicas
- `create`, `store`, `edit`, `update`, `destroy` precisam de autenticação

A solução foi usar `only()` e `except()` para separar as rotas públicas das autenticadas. Isso mantém os nomes de rotas padrão do Laravel (`recipes.index`, `recipes.create`, etc.) sem precisar definir tudo manualmente.


## 🔒 Garantias de Segurança e Regras

### Rating Único por Usuário

Garantido em duas camadas:
1. **Banco de dados**: Unique constraint em `(recipe_id, user_id)`
2. **Aplicação**: `updateOrCreate()` no controller, como não estava explicito no texto que não poderia ter alteração de notas e sim uma para cada usuario, usei essa função (se não tiver cria, se tiver atualiza).

Se por algum motivo o código falhar, o banco impede duplicatas. Se o banco falhar, o código trata graciosamente.

### Autorização

Apenas o autor da receita pode editar ou excluir. Implementado via Policy registrada no `AuthServiceProvider` . O controller usa `$this->authorize()` para verificar permissões antes de executar ações.

### Validações

Todas as validações estão em Form Requests:
- **Recipe**: title (3-120 chars), ingredients e steps obrigatórios
- **Comment**: body obrigatório
- **Rating**: score entre 1 e 5

## 🧪 Testando

### Criar uma receita
1. Faça login ou registre-se
2. Acesse "Nova Receita"
3. Preencha título, ingredientes e modo de preparo
4. Salve

### Comentar e avaliar
1. Acesse o detalhe de uma receita
2. Adicione um comentário
3. Avalie com 1-5 estrelas
4. Tente avaliar novamente - deve atualizar a avaliação anterior

### Editar/Excluir
1. Acesse uma receita que você criou
2. Você verá botões "Editar" e "Excluir"
3. Tente acessar uma receita de outro usuário - os botões não aparecem



Se tiver dúvidas sobre alguma decisão técnica, fico à disposição para explicar melhor.
