# Laravel Pokedex

Aplicacao Laravel com CRUD completo de Pokemon, persistencia em banco, upload de imagens em `storage/app/public/pokemons` e interface Blade/Tailwind com visual de Pokedex moderna.

## Recursos

- CRUD completo: listar, visualizar, criar, editar e excluir Pokemon.
- Persistencia real via Eloquent na tabela `pokemons`.
- Busca por nome ou numero da Pokedex.
- Filtros por tipo e geracao.
- Ordenacao por numero, nome ou tipo.
- Upload validado de PNG, JPG e WEBP.
- Remocao automatica da imagem antiga ao substituir ou excluir um Pokemon.
- Compressao automatica quando a extensao PHP GD estiver ativa.
- Fallback visual quando nao houver imagem.
- Seeders com exemplos iniciais.

## Instalar e rodar

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Acesse `http://127.0.0.1:8000/pokemon`.

## Banco de dados

Configure o MySQL no `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_do_banco
DB_USERNAME=root
DB_PASSWORD=
```

Depois rode:

```bash
php artisan migrate:fresh --seed
```

## Imagens

As imagens enviadas pelo formulario ficam no disco publico do Laravel:

```text
storage/app/public/pokemons
```

O banco armazena apenas:

- `image_path`
- `image_filename`
- `image_url`

O link publico e gerado com `Storage::url($path)`, por isso `php artisan storage:link` e obrigatorio em ambiente local.

## Arquitetura principal

- `app/Models/Pokemon.php`: model Eloquent, casts, scopes de busca/filtro e helpers visuais.
- `app/Http/Controllers/PokemonController.php`: controller RESTful.
- `app/Http/Requests/StorePokemonRequest.php`: validacao de criacao.
- `app/Http/Requests/UpdatePokemonRequest.php`: validacao de atualizacao.
- `app/Services/PokemonImageService.php`: upload, compressao e exclusao de imagens.
- `resources/views/pokemons`: telas Blade da Pokedex.
- `resources/views/components`: componentes reutilizaveis de badge e barra de status.
- `resources/css/app.css`: estilos Tailwind customizados.
