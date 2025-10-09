<?php
 namespace App\Libraries;

use App\Models\WelcomeModel;
use PayPal\Api\Payer;
 use PayPal\Api\Item;
 use PayPal\Api\ItemList;
 use PayPal\Api\Details;
 use PayPal\Api\Amount;
 use PayPal\Api\Transaction;
 use PayPal\Api\RedirectUrls;
 use PayPal\Api\Payment;
 use PayPal\Api\PaymentExecution;
 use PayPal\Rest\ApiContext;
 use PayPal\Auth\OAuthTokenCredential;
 
 class PaypalLib
 {
     private $apiContext;
 
     public function __construct()
     {
        
        $clientId = "Actij1GvT6ovtYTFWKgGiWWthYIaYrXF3hEqNY5VtxG3ax7Te_O0OcehOSiI_m7S8r95KpbfDL80_wwy";
        $clientSecret = "EONq5SmhrtyM1qME2NnrZyzh6eY176I_QiTioC1SCBEd4ADoRQvx33iZBnJ34PDZ7bgsIiprrCfbDzBD";

        if(\Config\Services::session()->get('ldata')){
            $WelcomeModel = new WelcomeModel();  
            $ints = NULL;
            if(strcmp(  $request->getPost('type'),"client")==0){
                $ints['pay_gate_by'] = \Config\Services::session()->get('ldata')['user_cre_by'];
            }
            else {
                $ints['pay_gate_by'] =  $request->getPost('user_id');;
            }
            $pay_gate_dt = $WelcomeModel->get_entry_single($ints, 'pay_gate_tbl');
            if($pay_gate_dt!=NULL){
                if(
                    $pay_gate_dt["paypal_key"]!=NULL &&
                    strlen($pay_gate_dt["paypal_key"])>0 &&
                    $pay_gate_dt["paypal_secret"]!=NULL &&
                    strlen($pay_gate_dt["paypal_secret"])>0
                ){
                    $clientId = $pay_gate_dt["paypal_key"];
                    $clientSecret = $pay_gate_dt["paypal_secret"];
                }
            }
        }
         $this->apiContext = new ApiContext(
             new OAuthTokenCredential($clientId, $clientSecret)
         );
 
         $this->apiContext->setConfig([
             'mode' => 'sandbox',  // or 'live' for production
             'http.ConnectionTimeOut' => 30,
             'log.LogEnabled' => false,
             'log.FileName' => '',
             'log.LogLevel' => 'FINE',
             'validation.level' => 'log',
             'cache.enabled' => true,
         ]);
     }
 
     public function createPayment($amount, $currency, $returnUrl, $cancelUrl)
     {
         $payer = new Payer();
         $payer->setPaymentMethod('paypal');
 
         $item = new Item();
         $item->setName('Your Product Name')
             ->setCurrency($currency)
             ->setQuantity(1)
             ->setPrice($amount);
 
         $itemList = new ItemList();
         $itemList->setItems([$item]);
 
         $details = new Details();
         $details->setSubtotal($amount);
 
         $amountObj = new Amount();
         $amountObj->setCurrency($currency)
             ->setTotal($amount)
             ->setDetails($details);
 
         $transaction = new Transaction();
         $transaction->setAmount($amountObj)
             ->setItemList($itemList)
             ->setDescription('Payment description')
             ->setInvoiceNumber(uniqid());
 
         $redirectUrls = new RedirectUrls();
         $redirectUrls->setReturnUrl($returnUrl)
             ->setCancelUrl($cancelUrl);
 
         $payment = new Payment();
         $payment->setIntent('sale')
             ->setPayer($payer)
             ->setRedirectUrls($redirectUrls)
             ->setTransactions([$transaction]);
 
         try {
             $payment->create($this->apiContext);
         } catch (\Exception $ex) {
             throw new \Exception('Failed to create PayPal payment: ' . $ex->getMessage());
         }
 
         return $payment;
     }
 
     public function executePayment($paymentId, $payerId)
     {
         $payment = Payment::get($paymentId, $this->apiContext);
         $execution = new PaymentExecution();
         $execution->setPayerId($payerId);
 
         try {
             $result = $payment->execute($execution, $this->apiContext);
         } catch (\Exception $ex) {
             throw new \Exception('Failed to execute PayPal payment: ' . $ex->getMessage());
         }
 
         return $result;
     }
 }
 