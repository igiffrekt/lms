@php
    $model = $payment_details['success_method']['model_name'];

    if ($model == 'InstructorPayment') {
        $payment_keys = DB::table('users')
            ->where('id', $payment_details['items'][0]['id'])
            ->value('paymentkeys');

        $keys = isset($payment_keys) ? json_decode($payment_keys) : null;

        if ($payment_gateway->test_mode == 1) {
            $public_key = $public_live_key = '';
            if ($keys) {
                $key = $keys->stripe->public_key;
                $key = $keys->stripe->public_live_key;
            }
        } else {
            $secret_key = $secret_live_key = '';
            if ($keys) {
                $key = $keys->stripe->secret_live_key;
                $key = $keys->stripe->secret_key;
            }
        }

        if ($key == '') {
            $msg = get_phrase('This payment gateway is not configured.');
        }
    } else {
        $payment_keys = json_decode($payment_gateway->keys, true);
        $key = '';

        if ($payment_keys != '') {
            if ($payment_gateway->status == 1) {
                if ($payment_gateway->test_mode == 1) {
                    $key = $payment_keys['secret_key'];
                } else {
                    $key = $payment_keys['secret_live_key'];
                }
                if ($key == '') {
                    $msg = get_phrase('This payment gateway is not configured.');
                }
            } else {
                $msg = get_phrase('Admin denied transaction through this gateway.');
            }
        } else {
            $msg = get_phrase('This payment gateway is not configured.');
        }
    }
@endphp



@if ($key != '')
    <div class="stripe-payment-info mb-3">
        <p class="text-muted small mb-2">
            <i class="bi bi-credit-card me-1"></i>
            {{ get_phrase('Fizetes bankkartya, Google Pay vagy Apple Pay segitsegevel') }}
        </p>
        <p class="text-muted small">
            <i class="bi bi-info-circle me-1"></i>
            {{ get_phrase('A fizetesi lehetosegek az On eszkozzetol fuggoen jelennek meg') }}
        </p>
    </div>

    <a href="{{ route('payment.create', $payment_gateway->identifier) }}" class="btn btn-primary py-2 px-3 stripe-pay-btn" id="stripePayBtn">
        <span class="btn-text">{{ get_phrase('Pay by Stripe') }}</span>
        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
    </a>

    <script>
        document.getElementById('stripePayBtn').addEventListener('click', function(e) {
            var btn = this;
            btn.querySelector('.btn-text').classList.add('d-none');
            btn.querySelector('.spinner-border').classList.remove('d-none');
            btn.classList.add('disabled');
        });
    </script>
@else
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none;">
        <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
        </symbol>
    </svg>

    <div class="alert alert-danger d-flex align-items-center" role="alert">
        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
            <use xlink:href="#exclamation-triangle-fill" />
        </svg>
        <div class="payment_err_msg">
            <b>{{ get_phrase('Opps!') }}</b> {{ $msg }}<br>
            {{ get_phrase('Try another gateway.') }}
        </div>
    </div>
@endif
