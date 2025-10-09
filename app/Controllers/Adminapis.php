<?php

namespace App\Controllers;

use App\Models\WelcomeModel;

require_once SYSTEMPATH . '../vendor/autoload.php';

use Smalot\PdfParser\Parser;
use DateTime;
use Stripe;

/*
* Web contoller for admin panel front end
*/

class Adminapis extends Basecontroller
{
	protected $parser;
	public function __construct()
	{
		$this->parser = new Parser();
	}

	public function view_report($user_id,$web_id){

		$data = NULL;
		$data["user_id"] = $user_id;
		$data["web_id"] = "none";
		if(strcmp($web_id,"none")==0){
			$WelcomeModel = new WelcomeModel();
			$ints["web_user"] = $user_id;
    	 	$records = $WelcomeModel->get_entry_multiple('web_tbl', $ints, NULL, NULL, NULL, NULL, NULL);
			if(sizeof($records)>0){
				$data["web_id"] = $records[0]["web_id"];
			}
		}
		else{
			$data["web_id"] = $web_id;
		}

		
		$data["isMobile"] = false;
		if(preg_match('/(android|iphone|ipad|ipod|blackberry|opera mini|iemobile|mobile)/i', $_SERVER['HTTP_USER_AGENT'])){
			$data["isMobile"] = true;
		}
		else if (isset($_POST['width'])) {
			$screenWidth = htmlspecialchars($_POST['width']);
			if($screenWidth<1300){
				
				$data["isMobile"] = true;
			}
		}
		if(strcmp($data["web_id"],"none")==0){
			echo json_encode([
				"status" => true
			]);
		}
		else{
			return view('front/index1',$data);
		}
	}	
	
	
	public function check_mem()
	{
		$WelcomeModel = new WelcomeModel();
		$currentDate = date('Y-m-d');

		$invoiceWhere = ['user_plan_date <' => $currentDate];

		$overdueInvoices = $WelcomeModel->get_entry_multiple(
			'user_tbl',
			$invoiceWhere,
			NULL,
			NULL,
			[['key' => 'user_plan_date', 'value' => 'DESC']],
			NULL,
			NULL
		);

		$tmp = [];
		foreach ($overdueInvoices as $inv) {
			array_push($tmp, $inv["user_id"]);
		}
		$this->sendEmail($tmp, "Don’t Lose Your Data – Renew Your It's Invoice Subscription", "deactivation_mail");

		// 3 days ego
		$currentDate = date('Y-m-d');
		$tenDaysAgo = date('Y-m-d', strtotime('-3 days', strtotime($currentDate)));

		$invoiceWhere = ['user_plan_date <' => $tenDaysAgo, "user_plan_price" => "0"];

		$overdueInvoices = $WelcomeModel->get_entry_multiple(
			'user_tbl',
			$invoiceWhere,
			NULL,
			NULL,
			[['key' => 'user_plan_date', 'value' => 'DESC']],
			NULL,
			NULL
		);

		$tmp = [];
		foreach ($overdueInvoices as $inv) {
			array_push($tmp, $inv["user_id"]);
		}
		$this->sendEmail($tmp, "Explore the Power of It's Invoice – Free Trial in Full Swing!", "wel_mail3");

		// 3 days ego end

		// 7 days ego
		$currentDate = date('Y-m-d');
		$tenDaysAgo = date('Y-m-d', strtotime('-7 days', strtotime($currentDate)));

		$invoiceWhere = ['user_plan_date <' => $tenDaysAgo, "user_plan_price" => "0"];

		$overdueInvoices = $WelcomeModel->get_entry_multiple(
			'user_tbl',
			$invoiceWhere,
			NULL,
			NULL,
			[['key' => 'user_plan_date', 'value' => 'DESC']],
			NULL,
			NULL
		);

		$tmp = [];
		foreach ($overdueInvoices as $inv) {
			array_push($tmp, $inv["user_id"]);
		}
		$this->sendEmail($tmp, "7 Days Left – Make the Most of Your Free Trial!", "wel_mail4");

		// 7 days ego end

		// 12 days ego
		$currentDate = date('Y-m-d');
		$tenDaysAgo = date('Y-m-d', strtotime('-12 days', strtotime($currentDate)));

		$invoiceWhere = ['user_plan_date <' => $tenDaysAgo, "user_plan_price" => "0"];

		$overdueInvoices = $WelcomeModel->get_entry_multiple(
			'user_tbl',
			$invoiceWhere,
			NULL,
			NULL,
			[['key' => 'user_plan_date', 'value' => 'DESC']],
			NULL,
			NULL
		);

		$tmp = [];
		foreach ($overdueInvoices as $inv) {
			array_push($tmp, $inv["user_id"]);
		}
		$this->sendEmail($tmp, "Only 3 Days Left in Your Free Trial!", "wel_mail5");

		// 12 days ego end

		// 15 days ego
		$currentDate = date('Y-m-d');
		$tenDaysAgo = date('Y-m-d', strtotime('-15 days', strtotime($currentDate)));

		$invoiceWhere = ['user_plan_date <' => $tenDaysAgo, "user_plan_price" => "0"];

		$overdueInvoices = $WelcomeModel->get_entry_multiple(
			'user_tbl',
			$invoiceWhere,
			NULL,
			NULL,
			[['key' => 'user_plan_date', 'value' => 'DESC']],
			NULL,
			NULL
		);

		$tmp = [];
		foreach ($overdueInvoices as $inv) {
			array_push($tmp, $inv["user_id"]);
		}
		$this->sendEmail($tmp, "Final Day – Don’t Let Your Work Go to Waste!", "wel_mail6");

		// 15 days ego end
		echo json_encode($overdueInvoices);
	}
	public function purchase_plan()
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();

		$inputs = NULL;
		$inputs['plan_id'] = $request->getPost('plan_id');
		$plan_dt = $WelcomeModel->get_entry_single($inputs, 'plan_tbl');

		$inputs1 = NULL;
		$inputs1['user_id'] =  $request->getPost('user_id');

		$inputs2 = NULL;
		$inputs2['user_plan_name'] = $plan_dt['plan_title'];
		$inputs2['user_plan_price'] = $plan_dt['plan_price'];
		$inputs2['user_plan_dur'] = $plan_dt['plan_duration'];
		$inputs2['user_plan_client'] = $plan_dt['plan_client'];
		$inputs2['user_plan_date'] = date('Y-m-d');

		$WelcomeModel->update_query($inputs2, 'user_tbl', $inputs1);
		$user_dt = $WelcomeModel->get_entry_single($inputs1, 'user_tbl');

		// $tmp = NULL;
		// $tmp = [
		// 	$request->getPost('user_id')
		// ];

		// $this->sendEmail($tmp, "Welcome to " . $plan_dt['plan_title'] . " – Subscription Confirmed!", "membership_mail");

		$data['status'] = true;
		$data['type'] = "success";
		$data['success'] = "Updated";
		$data['user_dt'] = $user_dt;

		echo $this->safe_json_encode($data);
	}
	public function file_upload()
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();

		$count = (int) $request->getPost('count');

		$arr = [];

		for($x=0;$x<$count;$x++){
			if (empty($_FILES['myFile'.$x]['name'])) {
			} else {
				$file = $this->request->getFile('myFile'.$x);
					if ($file->isValid() && !$file->hasMoved()) {
						$tmp = json_decode($request->getPost('myData'.$x));
						$tmp->file = $this->up_file_bkp($file);
						array_push($arr, $tmp);
					}
			}
		}

		$data['status'] = true;
		$data['type'] = "success";
		$data['files'] = json_encode($arr);
		$data['success'] = "Updated";

		echo $this->safe_json_encode($data);
	}

	 public function get_noties()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();
        $data = NULL;
        $ints = NULL;

		$page_no = $request->getPost('page_no');
        

        $order_by = array();

        $t1['key'] = 'notification_tbl.notification_id';
        $t1['value'] = 'desc';

        array_push($order_by, $t1);

        if (
            $request->getPost('noti_user')
            && strlen($request->getPost('noti_user')) > 0
        ) {
            $ints["noti_user"] = $request->getPost('noti_user');
        }

        $likes = array();
        if (
            $request->getPost('search_key')
            && strlen($request->getPost('search_key')) > 0
        ) {
            $page_no = NULL;
            $t1 = NULL;
            $t1['key'] = 'title';
            $t1['value'] =  $request->getPost('search_key');
            array_push($likes, $t1);

            $t1 = NULL;
            $t1['key'] = 'desc';
            $t1['value'] =  $request->getPost('search_key');
            array_push($likes, $t1);

        }

        if (strcmp($page_no, "none") == 0) {
            $page_no = NULL;
        }
        $join_data = array();
      
        if(strcmp($page_no,"none")==0){
            $data['records'] = $WelcomeModel->get_entry_multiple('notification_tbl', $ints, $join_data, NULL, $order_by, $likes, NULL);
        }
        else{
            $data['records'] = $WelcomeModel->get_entry_multiple('notification_tbl', $ints, $join_data, $page_no, $order_by, $likes, NULL);
            
            $total = $WelcomeModel->get_count('notification_tbl', $ints, NULL, NULL, $likes);

            $title = "Notifications";

            $ttl = (($page_no * 10) + 10);
            if ($ttl > $total) {
                $ttl = $total;
            }

            $data['title1'] =  $title;
            $data['total1'] =  $total;
            $data['title'] =  $ttl . " / " . $total;
            $data['page_no'] = $page_no;
        }
        $data['status'] = true;
        echo $this->safe_json_encode($data);
    }
	 public function get_users()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();
        $data = NULL;
        $ints = NULL;

		$page_no = $request->getPost('page_no');
        

        $order_by = array();

        $t1['key'] = 'user_tbl.user_id';
        $t1['value'] = 'desc';

        array_push($order_by, $t1);

        if (
            $request->getPost('type')
            && strlen($request->getPost('type')) > 0
        ) {
           $ints["type"] = $request->getPost( 'type');
        }

        $likes = array();
        if (
            $request->getPost('search_key')
            && strlen($request->getPost('search_key')) > 0
        ) {
            $page_no = NULL;
            $t1 = NULL;
            $t1['key'] = 'name';
            $t1['value'] =  $request->getPost('search_key');
            array_push($likes, $t1);

            $t1 = NULL;
            $t1['key'] = 'email';
            $t1['value'] =  $request->getPost('search_key');
            array_push($likes, $t1);

			$t1 = NULL;
            $t1['key'] = 'mobile';
            $t1['value'] =  $request->getPost('search_key');
            array_push($likes, $t1);

        }

		 if (
            $request->getPost('rtype')
            && strlen($request->getPost('rtype')) > 0
			&& strcmp($request->getPost('rtype'),"1")==0
        ) {
			$ints["LENGTH(user_plan_name) >"] = 0;
		}

        if (strcmp($page_no, "none") == 0) {
            $page_no = NULL;
        }
        $join_data = array();
      
        if(strcmp($page_no,"none")==0){
            $data['records'] = $WelcomeModel->get_entry_multiple('user_tbl', $ints, $join_data, NULL, $order_by, $likes, NULL);
        }
        else{
            $data['records'] = $WelcomeModel->get_entry_multiple('user_tbl', $ints, $join_data, $page_no, $order_by, $likes, NULL);
            
            $total = $WelcomeModel->get_count('user_tbl', $ints, NULL, NULL, $likes);

            $title = "Users";

            $ttl = (($page_no * 10) + 10);
            if ($ttl > $total) {
                $ttl = $total;
            }

            $data['title1'] =  $title;
            $data['total1'] =  $total;
            $data['title'] =  $ttl . " / " . $total;
            $data['page_no'] = $page_no;
        }
        $data['status'] = true;
        echo $this->safe_json_encode($data);
    }
	public function get_user_dt()
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();
		$data = NULL;
		$data['status'] = false;
		$inputs = NULL;
		$inputs['user_id'] =  $request->getPost('user_id');

		$data['user_dt'] = $WelcomeModel->get_entry_single($inputs, 'user_tbl');
	
		if (strcmp($data['user_dt']["type"], "employee") == 0) {
			$data['user_dt']["mem"] = $this->check_plan($data['user_dt']["parent"]);
			$data['user_dt']["mem1"] = $this->check_plan1($data['user_dt']["parent"]);
		} else {
			$data['user_dt']["mem"] = $this->check_plan($data['user_dt']);
			$data['user_dt']["mem1"] = $this->check_plan1($data['user_dt']);
		}

		$data['user_dt']["isAdmin"] = $this->checkUsr($request);

		$records = $WelcomeModel->get_entry_multiple('plan_tbl', NULL, NULL, NULL, NULL, NULL, NULL);
		$data['plans'] = array();

		foreach ($records as $rec) {

			$rec['frt'] = json_decode($rec['plan_features']);

			array_push($data['plans'], $rec);
		}



	
		$data['status'] = true;
		
		echo json_encode($data);
	}
	public function get_plans()
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();
		$data = NULL;
		$data['status'] = true;

		$order_by = array();
		$t1['key'] = 'plan_tbl.plan_id';
		$t1['value'] = 'asc';
		array_push($order_by, $t1);

		$inputs = NULL;
		
		$records = $WelcomeModel->get_entry_multiple('plan_tbl', $inputs, NULL, NULL, $order_by, NULL, NULL);
		$data["records"] = [];
		foreach ($records as $ar) {
			$ar["features"] = json_decode($ar["plan_features"]);
			array_push($data["records"], $ar);
		}

		echo json_encode($data);
	}	
	public function register_now()
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();
		$ints = NULL;
		$inputs = NULL;
		$inputs['type'] = "user";
		$inputs['name'] = $request->getPost('name');
		$inputs['email'] = $request->getPost('email');
		$inputs['password'] = $request->getPost('password');
		$inputs['mobile'] = $request->getPost('mobile');
		$inputs['user_plan_name'] = "Your are On Free Plan";
		$inputs['user_plan_price'] = "0";
		$inputs['user_plan_dur'] = "15";
		$inputs['user_plan_date'] = date('Y-m-d');
		$inputs['user_cre_datetime'] = date('Y-m-d H:i:s');


		if (strlen($inputs['name']) > 0) {
			$ints = NULL;
			$ints['email'] = $inputs['email'];
			$tmp0 = $WelcomeModel->get_entry_single($ints, 'user_tbl');
			if (
				$tmp0 == NULL
			) {
				$WelcomeModel->create_entry($inputs, 'user_tbl');
				$data['user_dt'] = $WelcomeModel->getLast('user_tbl', 'user_id');

				$data['status'] = true;
				$data['type'] = "success";
				$data['success'] = "Verification Mail sent on your email please verify for login";
			} else {

				$data['status'] = false;
				$data['type'] = "danger";
				$data['success'] = "Email Already Exist";
			}
		}
		echo $this->safe_json_encode($data);
	}
	public function get_dash12()
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();
		$data = NULL;
		$data['status'] = true;
		$dash_dt = NULL;

		$inputs = NULL;
		$inputs['user_id'] =  $request->getPost('user_id');
		$dash_dt['user_dt'] = $WelcomeModel->get_entry_single($inputs, 'user_tbl');

		$dash_dt['total_revenue'] = 0.0;
		$dash_dt['total_outstanding'] = 0.0;
		$dash_dt['total_overdue'] = 0.0;
		$dash_dt['total_paid'] = 0.0;
		$dash_dt['over_invoices'] = [];

		$dash_dt['inv_cnt'] = 0;
		$dash_dt['est_cnt'] = 0;
		$dash_dt['client_cnt'] = 0;
		$dash_dt['total_cus'] = 0;
		$dash_dt['paid_cus'] = 0;
		$dash_dt['total_emp'] = 0;

		$dash_dt['draft_inv'] = 0;
		$dash_dt['sent_inv'] = 0;
		$dash_dt['open_inv'] = 0;
		$dash_dt['approved_inv'] = 0;
		$dash_dt['rej_inv'] = 0;

		$dash_dt['draft_est'] = 0;
		$dash_dt['sent_est'] = 0;
		$dash_dt['open_est'] = 0;
		$dash_dt['approved_est'] = 0;
		$dash_dt['rej_est'] = 0;

		$ints = NULL;
		$ints["type"] = "client";
		if(strcmp($dash_dt['user_dt']["type"],"admin")!=0){
			$ints["user_cre_by"] = $request->getPost('user_id');
			$ints["user_buss"] = $request->getPost('buss_id');
		}
		$dash_dt["client_cnt"] = $WelcomeModel->get_count('user_tbl', $ints, NULL, NULL, NULL);

		$ints['LENGTH(user_plan_name)>'] = 0;
		$dash_dt["paid_cus"] = $WelcomeModel->get_count('user_tbl', $ints, NULL, NULL, NULL);

		$ints = NULL;
		$ints["invite_status"] = "Accept";
		if(strcmp($dash_dt['user_dt']["type"],"admin")!=0){
			$ints["invite_by"] = $request->getPost('user_id');
		}
		$dash_dt["total_emp"] = $WelcomeModel->get_count('invite_tbl', $ints, NULL, NULL, NULL);


		$intk = NULL;
		if(strcmp($dash_dt['user_dt']["type"],"admin")!=0){
			$intk['invoice_by'] =  $request->getPost('user_id');
			$intk["invoice_buss"] = $request->getPost('buss_id');
		}
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('invoice_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "invoice_gtotal");

		$dash_dt["total_revenue"] = $inv_cnt[1]; // amt total
		$dash_dt["inv_cnt"] = $inv_cnt[0]; //count


		$intk["invoice_status"] = "Draft";
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('invoice_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "invoice_gtotal");

		$dash_dt["draft_inv"] = $inv_cnt[0]; // amt total

		$intk["invoice_status"] = "Sent";
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('invoice_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "invoice_gtotal");

		$dash_dt["sent_inv"] = $inv_cnt[0];
		$dash_dt['total_outstanding'] = $inv_cnt[1];

		$intk["invoice_status"] = "Active";
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('invoice_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "invoice_gtotal");

		$dash_dt["open_inv"] = $inv_cnt[0];

		$intk["invoice_status"] = "Approved";
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('invoice_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "invoice_gtotal");

		$dash_dt["approved_inv"] = $inv_cnt[0];

		$intk["invoice_status"] = "Approved";
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('invoice_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "invoice_gtotal");

		$dash_dt["rej_inv"] = $inv_cnt[0];

		$intk["invoice_status"] = "Paid";
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('invoice_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "invoice_gtotal");

		$dash_dt["paid_inv"] = $inv_cnt[0];
		$dash_dt["total_paid"] = $inv_cnt[1];

		$intk = NULL;
		if(strcmp($dash_dt['user_dt']["type"],"admin")!=0){
			$intk['est_by'] =  $request->getPost('user_id');
			$intk["est_buss"] = $request->getPost('buss_id');
		}
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('est_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "est_gtotal");

		// $dash_dt["total_revenue"] = $inv_cnt[1]; // amt total
		$dash_dt["est_cnt"] = $inv_cnt[0]; //count


		$intk["est_status"] = "Draft";
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('est_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "est_gtotal");

		$dash_dt["draft_est"] = $inv_cnt[0]; // amt total

		$intk["est_status"] = "Sent";
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('est_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "est_gtotal");

		$dash_dt["sent_est"] = $inv_cnt[0];

		$intk["est_status"] = "Active";
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('est_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "est_gtotal");

		$dash_dt["open_est"] = $inv_cnt[0];

		$intk["est_status"] = "Approved";
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('est_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "est_gtotal");

		$dash_dt["approved_est"] = $inv_cnt[0];

		$intk["est_status"] = "Approved";
		$inv_cnt =  $WelcomeModel->get_total_for_clmn('est_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "est_gtotal");

		$dash_dt["rej_est"] = $inv_cnt[0];

		$intk = NULL;
		if(strcmp($dash_dt['user_dt']["type"],"admin")!=0){
			$intk['invoice_by'] =  $request->getPost('user_id');
			$intk["invoice_buss"] = $request->getPost('buss_id');
		}
		$intk['DATE(invoice_due_date) <'] = date('Y-m-d');
		$records = $WelcomeModel->get_entry_multiple('invoice_tbl', $intk, NULL, "0", NULL, NULL, NULL);
		$dash_dt['over_invoices'] = [];
		foreach ($records as $rec) {
			$ints45 = NULL;
			$ints45["invoice_item_parent"] = $rec["invoice_id"];
			$rec["items"] = $WelcomeModel->get_entry_multiple('invoice_item_tbl', $ints45, NULL, NULL, NULL, NULL, NULL);
			$rec["daysOverdue"] = 0;

			$due_date = new \DateTime($rec["invoice_due_date"]);
			$today = new \DateTime(date('Y-m-d'));

			if ($today > $due_date) {
				$interval = $today->diff($due_date);
				$days_passed = $interval->days;
				$rec["daysOverdue"] = ((int) ($days_passed . ""));
			}

			array_push($dash_dt['over_invoices'], $rec);
		}

		$intk = NULL;

		$dash_dt["rep_dates"] = [];
		$dash_dt["rep_dates_inv_cnt"] = [];
		$dash_dt["rep_dates_est_cnt"] = [];


		for ($i = 0; $i < 6; $i++) {
			$dash_dt["rep_dates"][] = date("M j", strtotime("+$i days"));

			$intk = NULL;
			if(strcmp($dash_dt['user_dt']["type"],"admin")!=0){
				$intk['est_by'] =  $request->getPost('user_id');
				$intk["est_buss"] = $request->getPost('buss_id');
			}
			$intk['DATE(est_date) ='] = date('Y-m-d', strtotime("+$i days"));

			$est_cnt =  $WelcomeModel->get_total_for_clmn('est_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "est_gtotal");


			$intk = NULL;
			if(strcmp($dash_dt['user_dt']["type"],"admin")!=0){
				$intk['invoice_by'] =  $request->getPost('user_id');
				$intk['invoice_buss'] =  $request->getPost('buss_id');
			}
			$intk['DATE(invoice_date) ='] = date('Y-m-d', strtotime("+$i days"));
			// $intk['CAST(invoice_sdate AS DATETIME) ='] = date("Y-m-d", strtotime("+$i days"));;
			$inv_cnt =  $WelcomeModel->get_total_for_clmn('invoice_tbl', $intk, NULL, NULL, NULL, NULL, NULL, "invoice_gtotal");


			array_push($dash_dt["rep_dates_inv_cnt"], $inv_cnt[0]);
			array_push($dash_dt["rep_dates_est_cnt"], $est_cnt[0]);
		}


		$data["dash_dt"] = $dash_dt;
		echo json_encode($data);
	}
	public function login_now()
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();
		$inputs = NULL;
		$inputs['email'] = $request->getPost('email');
		$password = $request->getPost('password');

		$data = NULL;
		$data['status'] = false;
		$data['type'] = "danger";
		$data['success'] = "Please Enter Valid User ID";
		if (strlen($inputs['email']) > 0) {

			$tmp1 = $WelcomeModel->get_entry_single($inputs, 'user_tbl');
			if ($tmp1 != NULL) {
				if (strcmp($tmp1['password'], $password) == 0) {
					
					$data = NULL;
					$data['status'] = true;
					$data['type'] = "success";
					$data['user_dt'] = $tmp1;
					$data['success'] = "Login Successful";
				
				} else {
					$data['status'] = false;
					$data['type'] = "danger";
					$data['success'] = "Invalid Password";
				}
			} else {
				$data['status'] = false;
				$data['type'] = "danger";
				$data['success'] = "Invalid Email Address";
			}
		}

		echo $this->safe_json_encode($data);
	}
	public function forgot_now()
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();
		$inputs = NULL;
		$inputs['email'] = $request->getPost('email');

		$data = NULL;
		$data['status'] = false;
		$data['type'] = "danger";
		$data['success'] = "Please Enter Valid User ID";
		if (strlen($inputs['email']) > 0) {

			$tmp1 = $WelcomeModel->get_entry_single($inputs, 'user_tbl');
			if ($tmp1 != NULL) {
				$invc = NULL;
				$invc = [$tmp1['user_id']];
				$resp = $this->sendEmail($invc, "Forgot Password??", "forgot_pass_mail") . "";
				if ($resp) {
					$data = NULL;
					$data['status'] = true;
					$data['type'] = "success";
					$data['success'] = "Password Sent on Your Registered Email Address";
				} else {
					$data['status'] = false;
					$data['type'] = "danger";
					$data['success'] = "Email Sending Failed";
				}
			} else {
				$data['status'] = false;
				$data['type'] = "danger";
				$data['success'] = "Invalid Email Address";
			}
		}

		echo $this->safe_json_encode($data);
	}
	public function token_update($token)
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();
		$session = \Config\Services::session();
		$inputs = NULL;
		$inputs['tk_user_id'] =  $request->getPost('user_id');
		$inputs['tk_user_type'] =  $request->getPost('type');
		$inputs['tk_app_type'] = "web";

		$tmp0 = $WelcomeModel->get_entry_single($inputs, 'token_tbl');

		$inputs['token'] = base64_decode($token);

		$data['status'] = false;
		$data['message'] = "Failed";


		if ($tmp0 != NULL) {
			$inputs1 = NULL;
			$inputs1['token_id'] = $tmp0['token_id'];
			$response = $WelcomeModel->update_query($inputs, 'token_tbl', $inputs1);
			$data['status'] = true;
			$data['message'] = "Success";
		} else {
			$response = $WelcomeModel->create_entry($inputs, 'token_tbl');
			$data['status'] = true;
			$data['message'] = "Success";
		}

		echo $this->safe_json_encode($data);
	}
	public function change_pass_now()
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();
		$old_pass = $request->getPost('old_pass');
		$new_pass = $request->getPost('new_pass');
		$new_pass1 = $request->getPost('new_pass1');
		$session = \Config\Services::session();
		$inputs['password'] = $new_pass;

		$data['status'] = false;
		$data['type'] = "danger";
		$data['success'] = "Please Enter Data";

		$user_id =  $request->getPost('user_id');
		if (strlen($old_pass) > 0) {
			if (strcmp($new_pass, $new_pass1) == 0) {
				$ints['user_id'] = $user_id;
				$tmp0 = $WelcomeModel->get_entry_single($ints, 'user_tbl');
				if ($tmp0 != NULL && (strcmp($tmp0['password'], $old_pass) == 0)) {
					$response = $WelcomeModel->update_query($inputs, 'user_tbl', $ints);

					$data['status'] = true;
					$data['type'] = "success";
					$data['success'] = "Password Changed";
				} else {
					$data['status'] = false;
					$data['type'] = "danger";
					$data['success'] = "Invalid Old Password";
				}
			} else {
				$data['status'] = false;
				$data['type'] = "danger";
				$data['success'] = "Please Enter Same Passwords";
			}
		}

		echo $this->safe_json_encode($data);
	}
	public function get_user_by_id($user_id)
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();
		$ints = NULL;
		$ints['user_id'] = $user_id;
		$data = NULL;
		$data['user_dt'] = $WelcomeModel->get_entry_single($ints, 'user_tbl');

		$data['status'] = true;
		$data['type'] = "success";
		$data['success'] = "DOne";

		echo $this->safe_json_encode($data);
	}
	public function ver_email()
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();

		$in_data = json_decode($this->decrypt1(base64_decode($request->getGet('token'))));

		$ints = NULL;
		$ints['user_id'] = $in_data->user_id;

		$user_dt = $WelcomeModel->get_entry_single($ints, 'user_tbl');
		if ($user_dt != NULL) {
			$inputs = NULL;
			$inputs["verified"] = "1";
			$WelcomeModel->update_query($inputs, 'user_tbl', $ints);
			$user_dt = $WelcomeModel->get_entry_single($ints, 'user_tbl');


			$tmp = NULL;
			$tmp = [
				$user_dt["user_id"]
			];

			$this->sendEmail($tmp, "Thank You for Choosing It's Invoice!", "thanks_mail");
		}

		return redirect()->to('home1/index');
	}
	public function profile_up_now()
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();
		$user_id = $request->getPost('user_id');

		$ints = NULL;
		$ints['user_id'] = $request->getPost('user_id');

		$user_dt = $WelcomeModel->get_entry_single($ints, 'user_tbl');
		$inputs = NULL;
		$inputs['business_name'] = $request->getPost('business_name');
		$inputs['business_mobile'] = $request->getPost('business_mobile');
		$inputs['mobile'] = $request->getPost('mobile');
		$inputs['country'] = $request->getPost('country');
		$inputs['address_line1'] = $request->getPost('address_line1');
		$inputs['address_line2'] = $request->getPost('address_line2');
		$inputs['city'] = $request->getPost('city');
		$inputs['state'] = $request->getPost('state');
		$inputs['pincode'] = $request->getPost('pincode');
		$inputs['business_timezone'] = $request->getPost('business_timezone');
		$inputs['business_start_of_week'] = $request->getPost('business_start_of_week');
		$inputs['business_date_format'] = $request->getPost('business_date_format');
		$inputs['business_industry'] = $request->getPost('business_industry');

		if (empty($_FILES['image']['name'])) {
		} else {
			$file = $this->request->getFile('image');
			if ($file->isValid() && !$file->hasMoved()) {
				$inputs['image'] = $this->up_file_bkp($file);
			}
		}


		if (strlen($inputs['business_mobile']) >= 10) {
			if (strlen($inputs['business_name']) > 0) {
				if (strlen($user_id) > 0) {
					$inputs1 = NULL;
					$inputs1['user_id'] = $user_id;
					$WelcomeModel->update_query($inputs, 'user_tbl', $inputs1);

					$ints = NULL;
					$ints['user_id'] = $request->getPost('user_id');
					$user_dt = $WelcomeModel->get_entry_single($ints, 'user_tbl');

					$data['status'] = true;
					$data['type'] = "success";
					$data["user_dt"] = $user_dt;
					$data['success'] = "Profile Updated";
				}
			}
		} else {
			$data['status'] = false;
			$data['type'] = "danger";
			$data['success'] = "Invalid Mobile Number";
		}
		echo $this->safe_json_encode($data);
	}
	public function tmp456(){
		$WelcomeModel = new WelcomeModel();
		$WelcomeModel->create_tables();

		echo "done";
	}
}
