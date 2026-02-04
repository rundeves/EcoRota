<?php

return [
    'roles' => [
        'admin' => ['*'],
        'supervisor' => [
            'dashboard',
            'pontos_read','pontos_manage',
            'rotas_read','rotas_manage',
            'relatorios_read',
        ],
        'registador' => [
            'dashboard',
            'pontos_read','pontos_manage',
            
        ],
        'motorista' => [
            'dashboard',
            'rotas_read',
            'rotas_execute',
            'relatorios_read',
        ],
    ],
];
