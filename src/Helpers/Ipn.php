<?php

namespace Webkul\Asaas\Helpers;

use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Sales\Repositories\InvoiceRepository;

class Ipn
{
    protected $orderRepository;
    protected $invoiceRepository;

    public function __construct(
        OrderRepository $orderRepository,
        InvoiceRepository $invoiceRepository
    ) {
        $this->orderRepository   = $orderRepository;
        $this->invoiceRepository = $invoiceRepository;
    }

    /**
     * Processa o webhook enviado pelo Asaas
     *
     * @param array $payload
     * @return void
     */
    public function processIpn(array $payload)
    {
        $payment = $payload['payment'] ?? null;
        $event   = $payload['event'] ?? null;

        if (!$payment || !$event || !isset($payment['description'])) {
            return;
        }

        // Extrai o ID do pedido a partir da descrição: "Pedido #123"
        if (preg_match('/Pedido #(\d+)/', $payment['description'], $matches)) {
            $orderId = $matches[1];
            $order   = $this->orderRepository->find($orderId);

            if (!$order) {
                return;
            }

            switch ($event) {
                case 'PAYMENT_CONFIRMED':
                case 'PAYMENT_RECEIVED':
                    $this->orderRepository->update(['status' => 'processing'], $orderId);

                    if ($order->canInvoice()) {
                        $this->invoiceRepository->create(['order_id' => $order->id]);
                    }
                    break;

                case 'PAYMENT_REFUNDED':
                    $this->orderRepository->update(['status' => 'refunded'], $orderId);
                    break;
            }
        }
    }
}
