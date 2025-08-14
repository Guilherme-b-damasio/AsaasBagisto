<?php

namespace Webkul\Asaas\Http\Controllers;

use Illuminate\Http\Request;
use Webkul\Checkout\Repositories\CartRepository;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Sales\Transformers\OrderResource;
use Webkul\Asaas\Payment\Asaas;
use Webkul\Checkout\Facades\Cart;

class CheckoutController extends Controller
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
        // Retorna view que redireciona automaticamente para o Asaas
        return view('asaas::redirect');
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
