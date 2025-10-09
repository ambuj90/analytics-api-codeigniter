<?php

namespace App\Libraries;

use App\Models\WelcomeModel;
use Razorpay\Api\Api;

class RazorpayLib
{
    private $api;

    public function __construct()
    {
        $clientId = "rzp_test_Rsr8VXMNSmatOu";
        $clientSecret = "WScuAUJP0eYlND8lBZNMUCqG";
        if (\Config\Services::session()->get('ldata')) {
            $WelcomeModel = new WelcomeModel();
            $ints = NULL;
            if (strcmp(  $request->getPost('type'), "client") == 0) {
                $ints['pay_gate_by'] = \Config\Services::session()->get('ldata')['user_cre_by'];
            } else {
                $ints['pay_gate_by'] =  $request->getPost('user_id');;
            }
            $pay_gate_dt = $WelcomeModel->get_entry_single($ints, 'pay_gate_tbl');
            if ($pay_gate_dt != NULL) {
                if (
                    $pay_gate_dt["razor_key"] != NULL &&
                    strlen($pay_gate_dt["razor_key"]) > 0 &&
                    $pay_gate_dt["razor_secret"] != NULL &&
                    strlen($pay_gate_dt["razor_secret"]) > 0
                ) {
                    $clientId = $pay_gate_dt["razor_key"];
                    $clientSecret = $pay_gate_dt["razor_secret"];
                }
            }
        }

        $this->api = new Api($clientId, $clientSecret);
    }

    public function createOrder($amount, $currency = 'INR')
    {
        return $this->api->order->create([
            'receipt' => uniqid(),
            'amount' => $amount * 100,
            'currency' => $currency,
            'payment_capture' => 1,
        ]);
    }

    public function fetchPaymentDetails($paymentId)
    {
        return $this->api->payment->fetch($paymentId);
    }

    public function verifySignature($attributes)
    {
        return $this->api->utility->verifyPaymentSignature($attributes);
    }
}
