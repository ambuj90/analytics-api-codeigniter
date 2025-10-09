<?php

namespace App\Controllers;

use App\Libraries\StripeLib;
use App\Models\WelcomeModel;

class Stripecontroller extends Basecontroller
{
    protected $stripe;

    public function __construct()
    {
        $this->stripe = new StripeLib();
    }

    // 1. Request Payment API - Redirect to Stripe Checkout
    public function redirectToPaymentGateway()
    { // Amount in USD or other currency
        $session1 = \Config\Services::session();
        $WelcomeModel = new WelcomeModel();
       
      
            $ints = NULL;
            $ints["plan_id"] = $this->request->getGet('amount');
            $uid =  $this->request->getGet('uid');
            $currency = strtoupper($this->request->getGet('curr'));
            $inv_dt = $WelcomeModel->get_entry_single($ints, 'plan_tbl');
            $session1->set('plan', $this->request->getGet('amount'));
            $session1->set('uid', $this->request->getGet('uid'));
            $amount = $inv_dt["plan_price"];
        
        // Set your desired currency
        $successUrl = base_url('stripe/handlePaymentResponse') . '?session_id={CHECKOUT_SESSION_ID}';  // URL to handle payment response
        $cancelUrl = base_url('stripe/cancelPayment');  // URL if payment is canceled

        try {
            // Create Stripe Checkout Session
            $session = $this->stripe->createCheckoutSession($amount, $currency, $successUrl, $cancelUrl);

            $session1->set('ord45', $session['id']);

            // Redirect to Stripe Checkout
            return redirect()->to($session->url);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    // 2. Handle Payment Response API - Stripe redirects here after payment
    public function handlePaymentResponse()
    {
        $WelcomeModel = new WelcomeModel();
        $sessionId = $this->request->getGet('session_id');
        $session = \Config\Services::session();

      
            $ints = NULL;
            $ints["plan_id"] = $session->get('plan');
            $plan_dt = $WelcomeModel->get_entry_single($ints, 'plan_tbl');
            $uid = $session->get('uid');
            if (!$sessionId) {
                $invc = NULL;
				$invc = [$uid];
				$resp = $this->sendEmail($invc, "Pay Failed", "pay_fail_mail") . "";
                $session->set('alert_msg', "Payment failed or was canceled.");

                return redirect()->to('home1/index');
            }
    
            try {
                // Retrieve the session to verify the payment status
                $session = \Stripe\Checkout\Session::retrieve($sessionId);
    
                if ($session->payment_status == 'paid') {
                    if ($session != NULL) {
                        $inputs1 = NULL;
                        $inputs1['user_id'] = $uid;
                        
                        
                        $inputs2 = NULL;
                        $inputs2['user_plan_name'] = $plan_dt['plan_title'];
                        $inputs2['user_plan_price'] = $plan_dt['plan_price'];
                        $inputs2['user_plan_dur'] = $plan_dt['plan_duration'];
                        $inputs2['user_plan_client'] = $plan_dt['plan_client'];
                        $inputs2['user_plan_date'] = date('Y-m-d');
                        
                        $WelcomeModel->update_query($inputs2, 'user_tbl', $inputs1);
                        
                        $invc = NULL;
                        $invc = [$uid];
                        $resp = $this->sendEmail($invc, "Subs", "subs_con_mail") . "";

                         $invc = NULL;
                        $invc = [$uid];
                        $resp = $this->sendEmail($invc, "Subs", "acc_upgrade_mail") . "";

                        $session1 = \Config\Services::session();
                        $session1->set('alert_msg', "Membership Purchased.");
                        return redirect()->to('home1/index');
                    }
                } else {
                    $invc = NULL;
                    $invc = [$uid];
                    $resp = $this->sendEmail($invc, "Pay Failed", "pay_fail_mail") . "";
                    $session = \Config\Services::session();
                    $session->set('alert_msg', "Payment failed or was canceled.");
                    return redirect()->to('home1/index');
                }
            } catch (\Exception $e) {
                $invc = NULL;
				$invc = [$uid];
				$resp = $this->sendEmail($invc, "Pay Failed", "pay_fail_mail") . "";
                $session->set('alert_msg', "Payment failed or was canceled.");
                return redirect()->to('home1/index');
            }
        
    }

    // 3. Cancel Payment API - Stripe redirects here if payment is canceled
    public function cancelPayment()
    {
        $invc = NULL;
        $invc = [\Config\Services::session()->get('ldata1')['user_id']];
        $resp = $this->sendEmail($invc, "Pay Failed", "pay_fail_mail") . "";
        return $this->response->setJSON(['status' => 'error', 'message' => 'Payment was canceled.']);
    }
}
