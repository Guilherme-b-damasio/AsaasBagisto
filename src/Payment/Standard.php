<?php

namespace Webkul\Asaas\Payment;

class Standard extends Asaas
{
    /**
     * Código do método de pagamento.
     */
    protected $code = 'asaas_standard';

    /**
     * Retorna a URL de redirect (chama o CheckoutController)
     */
    public function getRedirectUrl()
    {
        return route('asaas.checkout.redirect');
    }

    /**
     * Retorna a URL do webhook/IPN
     */
    public function getIPNUrl()
    {
        return route('asaas.checkout.ipn');
    }

    /**
     * Campos do "form" de pagamento (espelhando PayPal)
     * Aqui podemos colocar resumo do pedido ou apenas info para debug
     */
    public function getFormFields()
    {
        $cart = $this->getCart();

        $fields = [
            'invoice'       => $cart->id,
            'currency_code' => $cart->cart_currency_code,
            'amount'        => $cart->sub_total,
            'tax'           => $cart->tax_total,
            'shipping'      => $cart->selected_shipping_rate ? $cart->selected_shipping_rate->price : 0,
            'discount'      => $cart->discount_amount,
            'customer_email' => $cart->customer_email,
        ];

        return $fields;
    }
}
