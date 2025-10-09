<?php

namespace App\Controllers;

use App\Models\WelcomeModel;
use App\Services\GoogleService;
use CodeIgniter\Controller;
use Google_Service_Calendar;

class GoogleLoginController extends Basecontroller
{
    private $googleService;
    
    public function __construct()
    {
        $this->googleService = new GoogleService();
    }

    public function login()
    {
        // Redirect user to Google login page
        return redirect()->to($this->googleService->getAuthUrl());
    }

    public function callback()
    {
        $code = $this->request->getVar('code');
        
        if (!$code) {
            return redirect()->to('/google-login')->with('error', 'Authentication failed!');
        }

        $token = $this->googleService->authenticate($code);
        \Config\Services::session()->set('google_access_token', $token);
        $userInfo = $this->googleService->getUserInfo($token);
        
        $WelcomeModel = new WelcomeModel();

        $inputs = NULL;
		$inputs['email'] = $userInfo->email;

        $user_dt = $WelcomeModel->get_entry_single($inputs, 'user_tbl');
        if($user_dt==NULL){
            $inputs['type'] = "company";
            $inputs['fname'] = $userInfo->name;
            $inputs['password'] = "123456";
            $inputs['user_plan_name'] = "Your are On Free Plan";
            $inputs['user_plan_price'] = "0";
            $inputs['user_plan_dur'] = "15";
            $inputs['user_plan_date'] = date('Y-m-d');
            $inputs['user_cre_datetime'] = date('Y-m-d H:i:s');
            $inputs['user_cre_by'] = "1";
            // $inputs['verified'] = "1";


            $WelcomeModel->create_entry($inputs, 'user_tbl');
            $user_dt = $WelcomeModel->getLast('user_tbl', 'user_id');

           
        }
        // echo json_encode($inputs);
        // echo json_encode($user_dt);
        // if(strcmp($user_dt["type"],"company")==0){
            $inputs = NULL;
            $inputs["cat_type"] = "email_tmp";
            $inputs['par_by'] = $user_dt['user_id'];
            $quote_dt = $WelcomeModel->get_entry_single($inputs, 'cat_tbl');
            if($quote_dt==NULL){
                $arr = self::notiTemp;
                $cnt = 0;
                foreach($arr as $ar){
                    $inputs = NULL;
                    $inputs["cat_name"] = $ar["subject"];
                    $inputs["cat_type"] = "email_tmp";
                    $inputs["cat_type2"] = $user_dt["type"];
                    $inputs['par_by'] = $user_dt['user_id'];
                    $quote_dt = $WelcomeModel->get_entry_single($inputs, 'cat_tbl');
                    if($quote_dt==NULL){
                        $inputs["cat_type1"] = $ar["body"];
                        $inputs["par_cat_id"] = $cnt."";
                        $inputs['par_by'] = $user_dt['user_id'];
                        $WelcomeModel->create_entry($inputs, 'cat_tbl');
                       
                    }
                }
            }
        // }

        // \Config\Services::session()->set('ldata', $user_dt);

        return redirect()->to('https://app.sendinvoice.co/login?user='.$user_dt['user_id']);
        // return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
