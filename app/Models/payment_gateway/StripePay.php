<?php

namespace App\Models\payment_gateway;

use App\Http\Requests;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

//for stripe
use Session;
use Stripe;

class StripePay extends Model
{
    use HasFactory;

    /**
     * Get Stripe secret key from config or database
     * Config takes priority for .env based configuration
     */
    protected static function getSecretKey($identifier): string
    {
        // Check config first (preferred for .env based setup)
        $configKey = config('services.stripe.secret');
        if (!empty($configKey)) {
            Log::debug('Stripe: Using secret key from config/services.php');
            return $configKey;
        }

        // Fall back to database keys
        $payment_gateway = DB::table('payment_gateways')->where('identifier', $identifier)->first();
        $keys = json_decode($payment_gateway->keys, true);

        if ($payment_gateway->test_mode == 1) {
            return $keys['secret_key'] ?? '';
        }

        return $keys['secret_live_key'] ?? '';
    }

    public static function payment_status($identifier, $transaction_keys = [])
    {
        $stripeSecretKey = self::getSecretKey($identifier);

        // Check whether stripe checkout session is not empty
        $session_id = $transaction_keys['session_id'] ?? '';
        if ($session_id != "") {

            // Set API key
            \Stripe\Stripe::setApiKey($stripeSecretKey);

            // Fetch the Checkout Session to display the JSON result on the success page
            try {
                $checkout_session = \Stripe\Checkout\Session::retrieve($session_id);
            } catch (\Exception $e) {
                $api_error = $e->getMessage();
                Log::error('Stripe: Failed to retrieve checkout session', ['error' => $api_error]);
            }

            if (empty($api_error) && $checkout_session) {
                // Retrieve the details of a PaymentIntent
                try {
                    $intent = \Stripe\PaymentIntent::retrieve($checkout_session->payment_intent);
                } catch (\Stripe\Exception\ApiErrorException $e) {
                    $api_error = $e->getMessage();
                    Log::error('Stripe: Failed to retrieve payment intent', ['error' => $api_error]);
                }

                if ($intent) {
                    // Check whether the charge is successful
                    if ($intent->status == 'succeeded') {
                        Session::put(['session_id' => $transaction_keys['session_id']]);

                        // Log successful payment with method info
                        $paymentMethodType = $intent->payment_method_types[0] ?? 'unknown';
                        Log::info('Stripe: Payment successful', [
                            'session_id' => $session_id,
                            'payment_method' => $paymentMethodType,
                            'amount' => $intent->amount,
                            'currency' => $intent->currency,
                        ]);

                        return true;
                    } else {
                        Log::warning('Stripe: Payment not succeeded', ['status' => $intent->status]);
                        return false;
                    }
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } else {
            return false;
        }
        return false;
    }

    public static function payment_create($identifier)
    {
        $payment_gateway = DB::table('payment_gateways')->where('identifier', $identifier)->first();
        $payment_details = session('payment_details');

        $products_name = '';
        foreach ($payment_details['items'] as $key => $value) :
            if ($key == 0) {
                $products_name .= $value['title'];
            } else {
                $products_name .= ', ' . $value['title'];
            }
        endforeach;

        $stripeSecretKey = self::getSecretKey($identifier);

        \Stripe\Stripe::setApiKey($stripeSecretKey);
        header('Content-Type: application/json');

        // Payment method types for Stripe Checkout
        // 'card' automatically enables Google Pay and Apple Pay on supported devices
        // 'link' enables Stripe Link for faster checkout with saved payment methods
        $paymentMethodTypes = ['card', 'link'];

        Log::info('Stripe: Creating checkout session', [
            'payment_methods' => $paymentMethodTypes,
            'amount' => $payment_details['payable_amount'],
            'currency' => $payment_gateway->currency,
        ]);

        $checkout_session = \Stripe\Checkout\Session::create([
            'payment_method_types' => $paymentMethodTypes,
            'line_items' => [
                [
                    'price_data' => [
                        'product_data' => [
                            'name' => get_phrase('Purchasing') . ' ' . $products_name,
                        ],
                        'unit_amount'  => round($payment_details['payable_amount'] * 100, 2),
                        'currency'     => $payment_gateway->currency,
                    ],
                    'quantity'   => 1,
                ],
            ],
            'mode'       => 'payment',
            'success_url' => $payment_details['success_url'] . '/' . $identifier . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $payment_details['cancel_url'],
        ]);

        Log::info('Stripe: Checkout session created', [
            'session_id' => $checkout_session->id,
            'url' => $checkout_session->url,
        ]);

        return $checkout_session->url;
    }
}
