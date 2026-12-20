<?php

namespace App;

use OpenApi\Attributes as OA;

#[OA\Info(version: '1.0.0', title: 'КиноТека')]
#[OA\SecurityScheme(securityScheme: 'bearerAuth', type: 'http', scheme: 'bearer')]
final class ApiDocumentation
{
    #[OA\Post(path: '/api/register', summary: 'Регистрация', tags: ['register'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', example: ['name' => 'Киноман', 'email' => 'viewer123@example.org', 'password' => 'TestDemo!26', 'password_confirmation' => 'TestDemo!26'])), responses: [new OA\Response(response: 201, description: 'Успех')])]
    public function operation0(): void {}

    #[OA\Post(path: '/api/login', summary: 'Вход', tags: ['login'], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', example: ['email' => 'admin@kinoteka.test', 'password' => 'your-password'])), responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation1(): void {}

    #[OA\Get(path: '/api/profile', summary: 'Профиль', tags: ['profile'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation2(): void {}

    #[OA\Get(path: '/api/pages', summary: 'Страницы', tags: ['pages'], responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation3(): void {}

    #[OA\Get(path: '/api/pages/{id}', summary: 'Страница', tags: ['pages'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation4(): void {}

    #[OA\Post(path: '/api/pages', summary: 'Создать страницу', tags: ['pages'], security: [['bearerAuth' => []]], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', example: ['title' => 'Проверка', 'url' => 'test-123', 'body' => 'Страница для проверки'])), responses: [new OA\Response(response: 201, description: 'Успех')])]
    public function operation5(): void {}

    #[OA\Put(path: '/api/pages/{id}', summary: 'Изменить страницу', tags: ['pages'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', example: ['title' => 'Проверка', 'url' => 'test-123', 'body' => 'Страница для проверки'])), responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation6(): void {}

    #[OA\Delete(path: '/api/pages/{id}', summary: 'Удалить страницу', tags: ['pages'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 204, description: 'Успех')])]
    public function operation7(): void {}

    #[OA\Get(path: '/api/genres', summary: 'Жанры', tags: ['genres'], responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation8(): void {}

    #[OA\Get(path: '/api/movies', summary: 'Каталог', tags: ['movies'], parameters: [new OA\Parameter(name: 'search', in: 'query', schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'genre', in: 'query', schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'year', in: 'query', schema: new OA\Schema(type: 'integer')), new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation9(): void {}

    #[OA\Get(path: '/api/movies/{slug}', summary: 'Карточка', tags: ['movies'], parameters: [new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation10(): void {}

    #[OA\Post(path: '/api/movies', summary: 'Создать фильм', tags: ['movies'], security: [['bearerAuth' => []]], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', example: ['title' => 'Проверка', 'slug' => 'test-123', 'year' => 2020, 'country' => 'Россия', 'director' => 'Иван', 'description' => 'Пример', 'duration_min' => 120, 'genre_ids' => [1]])), responses: [new OA\Response(response: 201, description: 'Успех')])]
    public function operation11(): void {}

    #[OA\Put(path: '/api/movies/{slug}', summary: 'Изменить фильм', tags: ['movies'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', example: ['year' => 2021])), responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation12(): void {}

    #[OA\Delete(path: '/api/movies/{slug}', summary: 'Удалить фильм', tags: ['movies'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], responses: [new OA\Response(response: 204, description: 'Успех')])]
    public function operation13(): void {}

    #[OA\Get(path: '/api/movies/{slug}/reviews', summary: 'Отзывы', tags: ['movies'], parameters: [new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation14(): void {}

    #[OA\Post(path: '/api/movies/{slug}/reviews', summary: 'Написать отзыв', tags: ['movies'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', example: ['title' => 'Фильм', 'body' => 'Стоит посмотреть этот фильм ещё раз!'])), responses: [new OA\Response(response: 201, description: 'Успех')])]
    public function operation15(): void {}

    #[OA\Put(path: '/api/reviews/{id}', summary: 'Изменить отзыв', tags: ['reviews'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', example: ['title' => 'Фильм', 'body' => 'Стоит посмотреть этот фильм ещё раз!'])), responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation16(): void {}

    #[OA\Delete(path: '/api/reviews/{id}', summary: 'Удалить отзыв', tags: ['reviews'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 204, description: 'Успех')])]
    public function operation17(): void {}

    #[OA\Put(path: '/api/movies/{slug}/rating', summary: 'Оценить', tags: ['movies'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', example: ['score' => 9])), responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation18(): void {}

    #[OA\Delete(path: '/api/movies/{slug}/rating', summary: 'Удалить оценку', tags: ['movies'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], responses: [new OA\Response(response: 204, description: 'Успех')])]
    public function operation19(): void {}

    #[OA\Post(path: '/api/movies/{slug}/favorite', summary: 'Добавить в избранное', tags: ['movies'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], responses: [new OA\Response(response: 201, description: 'Успех')])]
    public function operation20(): void {}

    #[OA\Get(path: '/api/favorites', summary: 'Избранное', tags: ['favorites'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation21(): void {}

    #[OA\Delete(path: '/api/movies/{slug}/favorite', summary: 'Убрать из избранного', tags: ['movies'], security: [['bearerAuth' => []]], parameters: [new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], responses: [new OA\Response(response: 204, description: 'Успех')])]
    public function operation22(): void {}

    #[OA\Post(path: '/api/logout', summary: 'Выход', tags: ['logout'], security: [['bearerAuth' => []]], responses: [new OA\Response(response: 200, description: 'Успех')])]
    public function operation23(): void {}
}
