@php
use Webkul\Checkout\Facades\Cart;
@endphp

@if (request()->routeIs('shop.checkout.onepage.index')
&& (bool) core()->getConfigData('sales.paymentmethods.asaas.active'))

@php
$order = Cart::getCart();
$asaasPayment = app('Webkul\Asaas\Payment\Asaas');
$charge = $asaasPayment->createCharge($order);
$invoiceUrl = $charge['invoiceUrl'] ?? null;
@endphp

@pushOnce('scripts')
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        let invoiceUrl = "{{ $invoiceUrl }}";
        if (invoiceUrl) {
            // redireciona automaticamente
            window.location.href = invoiceUrl;
        } else {
            console.error('Erro ao gerar pagamento Asaas.');
        }
    });
</script>
@endPushOnce

<div class="asaas-button-container">
    @if($invoiceUrl)
    <a href="{{ $invoiceUrl }}" class="btn btn-primary">
        Pagar com Asaas
    </a>
    @else
    <span class="text-red">Não foi possível gerar o pagamento.</span>
    @endif
</div>
@endif