<?php

namespace Webkul\Asaas\Http\Controllers;

use Illuminate\Http\Request;
use Webkul\Checkout\Facades\Cart;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Sales\Transformers\OrderResource;
use Webkul\Asaas\Payment\Asaas;

class StandardController extends Controller
{
    protected $orderRepository;
    protected $asaasPayment;

    public function __construct(
        OrderRepository $orderRepository,
        Asaas $asaasPayment
    ) {
        $this->orderRepository = $orderRepository;
        $this->asaasPayment    = $asaasPayment;
    }

    /**
     * Redireciona para o Asaas
     */
    public function redirect()
    {
        $cart = Cart::getCart();

        if (! $cart) {
            return redirect()->route('shop.checkout.cart.index')
                ->with('error', 'Carrinho não encontrado.');
        }

        // Cria cobrança no Asaas
        $charge = $this->asaasPayment->createCharge($cart, [
            'cart_id' => $cart->id // metadata para webhook
        ]);

        $invoiceUrl = $charge['invoiceUrl'] ?? null;

        // Retorna view que redireciona automaticamente para o Asaas
        return view('asaas::standard-redirect', compact('invoiceUrl'));
    }

    /**
     * Cancelamento do pagamento
     */
    public function cancel()
    {
        session()->flash('error', 'Pagamento cancelado no Asaas.');
        return redirect()->route('shop.checkout.cart.index');
    }

    /**
     * Pagamento concluído (retorno manual)
     */
    public function success()
    {
        $cart = Cart::getCart();

        if (! $cart) {
            return redirect()->route('shop.checkout.cart.index')
                ->with('error', 'Carrinho não encontrado.');
        }

        // Cria pedido no Bagisto somente agora
        $orderData = (new OrderResource($cart))->jsonSerialize();
        $order = $this->orderRepository->create($orderData);

        // Desativa o carrinho
        Cart::deActivateCart();

        session()->flash('order_id', $order->id);

        return redirect()->route('shop.checkout.onepage.success');
    }

    /**
     * Webhook do Asaas
     */
    public function ipn(Request $request)
    {
        $this->asaasPayment->handleWebhook($request->all());
        return response()->json(['status' => 'ok']);
    }
}
