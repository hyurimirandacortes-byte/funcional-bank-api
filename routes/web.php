<?php

use Illuminate\Support\Facades\Route;
use Nuwave\Lighthouse\Http\GraphQLController;

Route::get('/', function () {
    return ['message' => 'Funcional Bank API'];
});

Route::post('/graphql', GraphQLController::class);
Route::get('/graphql', GraphQLController::class);
