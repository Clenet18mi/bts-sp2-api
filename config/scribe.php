<?php

use Knuckles\Scribe\Extracting\Strategies;

return [
    'title' => 'Vinilify API Documentation',
    'description' => "API REST pour les applications Vinilify Web (gestionnaires), Vinilify Bureau (personnel médiathèque) et Vinilify Mobile (utilisateurs)",

    'base_url' => null,

    'routes' => [
        [
            'match' => [
                'prefixes' => ['api/*'],
                'domains' => ['*'],
                'versions' => ['v1'],
            ],
            'include' => [
            ],

            'exclude' => [
            ],
        ],
    ],

    'type' => 'laravel',

    'theme' => 'default',

    'static' => [
        'output_path' => 'public/docs',
    ],

    'laravel' => [
        'add_routes' => true,
        'docs_url' => '/docs',
        'assets_directory' => null,
        'middleware' => [],
    ],

    'external' => [
        'html_attributes' => []
    ],

    'try_it_out' => [
        'enabled' => true,
        'base_url' => null,
        'use_csrf' => false,
        'csrf_url' => '/sanctum/csrf-cookie',
    ],

    'auth' => [
        'enabled' => true,
        'default' => true,
        'in' => 'bearer',
        'name' => 'Authorization',
        'use_value' => env('SCRIBE_AUTH_KEY'),
        'placeholder' => '{VOTRE_TOKEN}',
        'extra_info' => 'Vous pouvez récupérer votre token en visitant votre tableau de bord et en cliquant sur <b>Générer un token API</b>.',
    ],

    'intro_text' => <<<INTRO
Cette documentation vise à fournir toutes les informations dont vous avez besoin pour travailler avec notre API Vinilify.

Vinilify est un système de gestion de vinyles qui permet de moderniser et rationaliser la gestion des vinyles, des prêts et des retours au sein d'une médiathèque. L'API dessert trois plateformes :
- <b>Vinilify Web</b> : Pour les gestionnaires (administration complète)
- <b>Vinilify Bureau</b> : Pour le personnel de la médiathèque (gestion quotidienne)
- <b>Vinilify Mobile</b> : Pour les utilisateurs (recherche, réservation et gestion des prêts)

<aside>Au fur et à mesure que vous faites défiler, vous verrez des exemples de code pour travailler avec l'API dans différents langages de programmation dans la zone sombre à droite (ou comme partie du contenu sur mobile). Vous pouvez changer le langage utilisé avec les onglets en haut à droite (ou depuis le menu de navigation en haut à gauche sur mobile).</aside>
INTRO
    ,

    'example_languages' => [
        'php',
        'bash',
        'javascript',
        'python'
    ],

    'postman' => [
        'enabled' => true,

        'overrides' => [
        ],
    ],

    'openapi' => [
        'enabled' => true,

        'overrides' => [
        ],
    ],

    'groups' => [
        'default' => 'Endpoints',
        'order' => [
            'Authentification',
            'Gestionnaires',
            'Personnel',
            'Utilisateurs',
            'Vinyles',
            'Prêts',
            'Évaluations',
            'Statistiques',
        ],
    ],

    'logo' => '../vinilify_logo_light.png',

    'last_updated' => 'Dernière Màj: {date:F j, Y}',

    'examples' => [
        'faker_seed' => null,
        'models_source' => ['factoryCreate', 'factoryMake', 'databaseFirst'],
    ],

    'strategies' => [
        'metadata' => [
            Strategies\Metadata\GetFromDocBlocks::class,
            Strategies\Metadata\GetFromMetadataAttributes::class,
        ],
        'urlParameters' => [
            Strategies\UrlParameters\GetFromLaravelAPI::class,
            Strategies\UrlParameters\GetFromUrlParamAttribute::class,
            Strategies\UrlParameters\GetFromUrlParamTag::class,
        ],
        'queryParameters' => [
            Strategies\QueryParameters\GetFromFormRequest::class,
            Strategies\QueryParameters\GetFromInlineValidator::class,
            Strategies\QueryParameters\GetFromQueryParamAttribute::class,
            Strategies\QueryParameters\GetFromQueryParamTag::class,
        ],
        'headers' => [
            Strategies\Headers\GetFromHeaderAttribute::class,
            Strategies\Headers\GetFromHeaderTag::class,
            [
                'override',
                [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ]
            ]
        ],
        'bodyParameters' => [
            Strategies\BodyParameters\GetFromFormRequest::class,
            Strategies\BodyParameters\GetFromInlineValidator::class,
            Strategies\BodyParameters\GetFromBodyParamAttribute::class,
            Strategies\BodyParameters\GetFromBodyParamTag::class,
        ],
        'responses' => [
            Strategies\Responses\UseResponseAttributes::class,
            Strategies\Responses\UseTransformerTags::class,
            Strategies\Responses\UseApiResourceTags::class,
            Strategies\Responses\UseResponseTag::class,
            Strategies\Responses\UseResponseFileTag::class,
            [
                Strategies\Responses\ResponseCalls::class,
                [
                    'only' => ['GET *'],
                    'config' => [
                        'app.debug' => false,
                    ],
                ]
            ]
        ],
        'responseFields' => [
            Strategies\ResponseFields\GetFromResponseFieldAttribute::class,
            Strategies\ResponseFields\GetFromResponseFieldTag::class,
        ],
    ],

    'database_connections_to_transact' => [config('database.default')],

    'fractal' => [
        'serializer' => null,
    ],

    'routeMatcher' => \Knuckles\Scribe\Matching\RouteMatcher::class,
];
