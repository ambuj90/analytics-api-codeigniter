<?php

namespace App\Libraries;

use App\Models\WelcomeModel;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripeLib
{
    public function __construct()
    {
        $apiKey = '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';
          // Replace with your Stripe Secret Key


        Stripe::setApiKey($apiKey);
    }

    public function createCheckoutSession($amount, $currency = 'USD', $successUrl, $cancelUrl)
    {
        // Create a new Checkout Session
        return Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => $currency,
                    'product_data' => [
                        'name' => 'Your Product Name',  // Replace with your product name
                    ],
                    'unit_amount' => $amount * 100,  // Amount in cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
        ]);
    }
}
