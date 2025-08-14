<?php $asaasStandard = app('Webkul\Asaas\Payment\Standard'); ?>

<body>
    You will be redirected to the Asaas website in a few seconds.

    <form action="{{ $asaasStandard->getRedirectUrl() }}" id="asaas_standard_checkout" method="POST">
        <input type="submit" value="Click here if you are not redirected within 10 seconds...">

        @foreach ($asaasStandard->getFormFields() as $name => $value)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}" />
        @endforeach
    </form>

    <script type="text/javascript">
        document.getElementById("asaas_standard_checkout").submit();
    </script>
</body>