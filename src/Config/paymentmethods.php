<?php

return [
    'asaas' => [
        'code'          => 'asaas',
        'title'         => 'Asaas',
        'description'   => 'Pague via Asaas PIX/Boleto',
        'class'         => 'Webkul\Asaas\Payment\Asaas',
        'active'        => true,
        'sandbox'       => true,
        'api_key'       => env('ASAAS_API_KEY'),
        'sort'          => 5,
    ],
    'asaas_standard' => [
        'code'             => 'asaas_standard',
        'title'            => 'Asaas Standard',
        'description'      => 'Asaas Standard',
        'class'            => 'Webkul\Asaas\Payment\Standard',
        'sandbox'          => true,
        'active'           => true,
        'api_key'       => env('ASAAS_API_KEY'),
        'sort'          => 6,
    ],
];
