<?php

namespace Webkul\Asaas\Http\Controllers;

use Illuminate\Http\Request;
use Webkul\Sales\Repositories\OrderRepository;
use Illuminate\Support\Facades\Log;

class WebhookController
{
    protected $orderRepository;

    public function __construct(OrderRepository $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    /**
     * Recebe notificações do Asaas
     */
    public function handle(Request $request)
    {
        // Log do payload para debug (remover depois)
        Log::info('Asaas Webhook:', $request->all());

        $event = $request->input('event');
        $payment = $request->input('payment');

        if (!$payment || !isset($payment['description'])) {
            return response()->json(['status' => 'invalid'], 400);
        }

        // Aqui uso a descrição para recuperar o ID do pedido
        if (preg_match('/Pedido #(\d+)/', $payment['description'], $matches)) {
            $orderId = $matches[1];
            $order = $this->orderRepository->find($orderId);

            if ($order) {
                if ($event === 'PAYMENT_CONFIRMED') {
                    $this->orderRepository->update(['status' => 'processing'], $orderId);
                } elseif ($event === 'PAYMENT_RECEIVED') {
                    $this->orderRepository->update(['status' => 'pending_payment'], $orderId);
                } elseif ($event === 'PAYMENT_REFUNDED') {
                    $this->orderRepository->update(['status' => 'refunded'], $orderId);
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
