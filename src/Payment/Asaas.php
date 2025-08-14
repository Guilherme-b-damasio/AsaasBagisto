<?php

namespace Webkul\Asaas\Payment;

use Webkul\Payment\Payment\Payment;
use Illuminate\Support\Facades\Http;

class Asaas extends Payment
{
    /**
     * Retorna a URL para redirecionamento após o pagamento.
     */
    public function getRedirectUrl()
    {
        // Retorne a URL desejada ou null se não houver redirecionamento
        return null;
    }
    /**
     * Código do método de pagamento (mesmo do paymentmethods.php)
     */
    protected $code = 'asaas';

    /**
     * URL base da API do Asaas
     */
    protected function getBaseUrl()
    {
        $sandbox = core()->getConfigData('sales.paymentmethods.asaas.sandbox');

        return $sandbox
            ? 'https://sandbox.asaas.com/api/v3'
            : 'https://api.asaas.com/v3';
    }

    /**
     * Chave de API
     */
    protected function getApiKey()
    {
        return core()->getConfigData('sales.paymentmethods.asaas.api_key');
    }

    /**
     * Criar cobrança no Asaas
     */
    public function createCharge($order)
    {
        $customerName  = $order->customer_first_name . ' ' . $order->customer_last_name;
        $customerEmail = $order->customer_email;
        $amount        = $order->grand_total;

        $payload = [
            'customer'   => $this->getOrCreateCustomer($customerName, $customerEmail),
            'billingType' => 'PIX', // ou 'BOLETO', 'CREDIT_CARD'
            'value'      => $amount,
            'dueDate'    => now()->addDays(3)->format('Y-m-d'),
            'description' => 'Pedido #' . $order->id,
        ];

        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
            'access_token'  => $this->getApiKey(),
        ])->post($this->getBaseUrl() . '/payments', $payload);

        return $response->json();
    }

    /**
     * Criar ou obter cliente no Asaas
     */
    protected function getOrCreateCustomer($name, $email)
    {
        $check = Http::withHeaders([
            'Accept'       => 'application/json',
            'access_token' => $this->getApiKey(),
        ])->get($this->getBaseUrl() . '/customers', [
            'email' => $email
        ])->json();

        if (!empty($check['data']) && count($check['data']) > 0) {
            return $check['data'][0]['id'];
        }

        $create = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
            'access_token'  => $this->getApiKey(),
        ])->post($this->getBaseUrl() . '/customers', [
            'name'  => $name,
            'email' => $email,
        ])->json();

        return $create['id'] ?? null;
    }

    /**
     * Processar pagamento (exemplo de integração)
     */
    public function processPayment($order)
    {
        $charge = $this->createCharge($order);

        if (!empty($charge['invoiceUrl'])) {
            // apenas retorna a URL, controller fará o redirect
            return $charge['invoiceUrl'];
        }

        return null; // ou lançar exceção se quiser
    }

    /**
     * Processa webhook do Asaas
     */
    public function handleWebhook(array $payload)
    {
        $event   = $payload['event'] ?? null;
        $payment = $payload['payment'] ?? null;

        if (!$event || !$payment || !isset($payment['description'])) {
            return false;
        }

        if (preg_match('/Pedido #(\d+)/', $payment['description'], $matches)) {
            $orderId = $matches[1];

            $orderRepository = app(\Webkul\Sales\Repositories\OrderRepository::class);
            $order = $orderRepository->find($orderId);

            if ($order) {
                switch ($event) {
                    case 'PAYMENT_CONFIRMED':
                    case 'PAYMENT_RECEIVED':
                        $orderRepository->update(['status' => 'processing'], $orderId);
                        break;
                    case 'PAYMENT_REFUNDED':
                        $orderRepository->update(['status' => 'refunded'], $orderId);
                        break;
                }
            }
        }

        return true;
    }
}
