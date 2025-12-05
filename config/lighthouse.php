<?php

return [
    'route_name' => 'graphql',
    'route_enable_get' => true,
    'route_enable_post' => true,
    'route_prefix' => '',
    'route_domain' => null,
    'schema_path' => 'graphql/schema.graphql',
    'controller' => \Nuwave\Lighthouse\Support\Http\Controllers\GraphQLController::class,
    'middleware' => [],
    'route' => [
        'uri' => '/graphql',
        'name' => 'graphql',
        'prefix' => '',
        'domain' => null,
        'middleware' => ['web'],
    ],
];

