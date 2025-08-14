<?php

return [
    [
        'key'    => 'sales.payment_methods.asaas',
        'name'   => 'Asaas',
        'info'   => 'Configurações do gateway de pagamento Asaas.',
        'sort'   => 1,
        'fields' => [
            [
                'name'          => 'active',
                'title'         => 'Ativar',
                'type'          => 'boolean',
                'default_value' => false,
            ],
            [
                'name'          => 'title',
                'title'         => 'Título',
                'type'          => 'text',
                'default_value' => 'Asaas',
            ],
            [
                'name'          => 'description',
                'title'         => 'Descrição',
                'type'          => 'textarea',
                'default_value' => 'Pagamento via Asaas - Pix, Boleto e Cartão.',
            ],
            [
                'name'          => 'api_key',
                'title'         => 'API Key',
                'type'          => 'password',
                'default_value' => '',
                'info'          => 'Chave da API do Asaas. Use chave de sandbox para testes.',
            ],
            [
                'name'          => 'sandbox',
                'title'         => 'Modo Sandbox',
                'type'          => 'boolean',
                'default_value' => true,
            ],
        ],
    ],
];
