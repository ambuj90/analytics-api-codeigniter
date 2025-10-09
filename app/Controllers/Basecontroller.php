<?php

namespace App\Controllers;

use App\Models\WelcomeModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use DateTime;
use Exception;
use Psr\Log\LoggerInterface;


/**
 * Class Basecontroller
 *
 * Basecontroller provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends Basecontroller
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class Basecontroller extends Controller
{
	const server_key = "Bearer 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 ";
	public function callOpenAI1($msgs, $gpt_version)
	{
		$url = 'https://api.openai.com/v1/chat/completions';
		$headers = array(
			'Content-Type: application/json',
			'Authorization: ' . self::server_key
		);
		// gpt-3.5-turbo gpt-4
		$data = array(
			"model" => $gpt_version,
			"messages" => $msgs,
			"temperature" => 0.7
		);

		$post_fields = json_encode($data);

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);

		$result = curl_exec($ch);

		// echo $result;

		curl_close($ch);

		$responseData = json_decode($result, true);

		if (isset($responseData['choices'][0]['message']['content'])) {
			return $responseData['choices'][0]['message']['content'];
		}

		return '';
	}
	const notiTemp = [
		[
			"subject" => "Your Recurring Invoice Has Been Sent",
			"body" => "Hello [Client Name],\nWe wanted to let you know that your recurring invoice [Invoice Number] for [Amount] has been sent on [Date]. If you have any questions, feel free to contact us.\nThank you for your business!"
		],
		[
			"subject" => "Scheduled Invoice Sent",
			"body" => "Hello Your Scheduled Invoice has sent [Invoice Number]."
		],
		[
			"subject" => "Invoice Delivery Failed",
			"body" => "Hello [User Name],\nWe encountered an issue delivering your invoice [Invoice Number] to [Client Email]. Please check the email address and try resending.\nIf the issue persists, feel free to contact our support team."
		],

		[
			"subject" => "Invoice Sent",
			"body" => "Hello your invoice has sent [Invoice Number] to Client: [Client Name]"
		],
		[
			"subject" => "Payment Received",
			"body" => "Hello [User Name],\nGood news! You’ve received a payment of [Amount] from [Client Name] for invoice [Invoice Number].\nThe payment has been successfully processed and added to your account."
		],
		[
			"subject" => "New Comment on Your Proposal",
			"body" => "Hello [User Name],\nA new comment has been added to your proposal [Proposal Number].\nComment: \"[Comment Content]\"\nPlease log in to review and respond as needed."
		],

		[
			"subject" => "Proposal Sent",
			"body" => "Hello ,\nYour proposal [Proposal Number] has been sent to [Client Name]."
		],
		[
			"subject" => "Proposal Accepted",
			"body" => "Hello [User Name],\nGreat news! Your proposal [Proposal Number] has been accepted by [Client Name].\nPlease log in to view the details and proceed accordingly."
		],
		[
			"subject" => "Proposal Rejected",
			"body" => "Hello [User Name],\nSorry! Your proposal [Proposal Number] has been rejected by [Client Name].\nPlease log in to view the details and proceed accordingly."
		],

		[
			"subject" => "Proposal Delivery Failed",
			"body" => "Hello [User Name],\nWe were unable to deliver your proposal [Proposal Number] to [Client Email]. Please verify the email address and try again."
		],
		[
			"subject" => "New Comment on Project",
			"body" => "Hello [User Name],\nA new comment has been added to the project \"[Project Name].\"\nComment: \"[Comment Content]\"\nPlease log in to review and respond if necessary."
		],
		[
			"subject" => "New Post in Project",
			"body" => "Hello [User Name],\nA new post has been added to the project \"[Project Name].\"\nLog in to review and keep your project on track."
		],

		[
			"subject" => "Scheduled Proposal Sent",
			"body" => "Hello Your Scheduled Proposal has sent [Invoice Number]."
		],
		[
			"subject" => "Scheduled Purchase Order Sent",
			"body" => "Hello Your Scheduled Purchase Order has sent [Invoice Number]."
		],
		[
			"subject" => "Purchase Order Sent",
			"body" => "Hello Your Purchase Order has sent [Invoice Number]."
		],
		[
			"subject" => "Credit Memo Sent",
			"body" => "Hello Your Credit Memo has sent [Invoice Number]."
		],
		[
			"subject" => "Credit Memo Approved",
			"body" => "Hello Your Credit Memo has approved [Invoice Number]."
		],
		[
			"subject" => "Invoice from: [User Name]",
			"body" => "Hello [Client Name],\nplease check your invoice [Invoice Number] for [Amount] Date: [Date]. Please Make payment from below payment link!\n\n [Link]"
		],
		[
			"subject" => "Proposal from: [User Name]",
			"body" => "Hello [Client Name],\nplease check your Proposal [Invoice Number] please check attached link!\n\n [Link]"
		],
		[
			"subject" => "Purchase Order from: [User Name]",
			"body" => "Hello [Client Name],\nplease check your Purchase Order [Invoice Number] please check attached link!\n\n [Link]"
		],
		[
			"subject" => "Credit Memo: [User Name]",
			"body" => "Hello [Client Name],\nplease check your Credit Memo [Invoice Number] please check attached link!\n\n [Link]"
		],
		];
	

	/**
	 * Instance of the main Request object.
	 *
	 * @var CLIRequest|IncomingRequest
	 */
	protected $request;

	/**
	 * An array of helpers to be loaded automatically upon
	 * class instantiation. These helpers will be available
	 * to all other controllers that extend Basecontroller.
	 *
	 * @var array
	 */
	protected $helpers = [];

	var $ciphering = "AES-128-CTR";
	var $options = 0;
	var $encryption_iv = '1234567891011121';
	var $encryption_key = "HBHDHITESHBHTHECLAIMCONSULTANTSFSDJ334BKP2322342";

	function encrypt1($simple_string)
	{
		return openssl_encrypt(
			$simple_string,
			$this->ciphering,
			$this->encryption_key,
			$this->options,
			$this->encryption_iv
		);
	}
	function decrypt1($simple_string)
	{
		return openssl_decrypt(
			$simple_string,
			$this->ciphering,
			$this->encryption_key,
			$this->options,
			$this->encryption_iv
		);
	}



	public function check_api_auth($key_salt)
	{

		$WelcomeModel = new WelcomeModel();
		$in_data = json_decode($this->decrypt1(base64_decode($key_salt)));

		echo base64_encode($in_data);

		$ints = NULL;
		$ints['user_id'] = $in_data->user_id;
		$udt = $WelcomeModel->get_entry_single($ints, 'user_tbl');
		if ($udt != NULL && strcmp($udt["type"], "company") == 0) {
			return $udt;
		}
		return NULL;
	}

	public function up_file_bkp($file)
	{

		$destinationPath = str_replace("writable/", "", WRITEPATH) . 'uploads';
		$file_name = time() . rand(100, 999) . date('YmdHis');
		$file->move($destinationPath, $file_name);
		return "uploads/" . $file_name;
	}
	public function parseSharedStrings($sharedStrings)
	{
		// Parse shared strings XML and return an array of strings
		$sharedStringsArray = [];

		if ($sharedStrings) {
			$xml = simplexml_load_string($sharedStrings);
			foreach ($xml->si as $val) {
				$sharedStringsArray[] = (string)$val->t;
			}
		}

		return $sharedStringsArray;
	}
	public function parseSheetData($sheetData, $sharedStrings)
	{
		// Parse sheet data XML and return an array of rows and cells
		$sheetDataArray = [];

		if ($sheetData) {
			$xml = simplexml_load_string($sheetData);
			foreach ($xml->sheetData->row as $row) {
				$rowData = [];
				foreach ($row->c as $cell) {
					$cellValue = (string)$cell->v;
					if (isset($cell['t']) && $cell['t'] == 's') {
						$cellValue = isset($sharedStrings[$cellValue]) ? $sharedStrings[$cellValue] : '';
					}
					$rowData[] = $cellValue;
				}
				$sheetDataArray[] = $rowData;
			}
		}

		return $sheetDataArray;
	}
	public function getNotiTmp($pos){
		$WelcomeModel = new WelcomeModel();
		$inputs = NULL;
		$inputs["cat_type"] = "email_tmp";
		$inputs["par_cat_id"] = $pos."";
		$inputs['par_by'] =  $request->getPost('user_id');;
		$cat_dt = $WelcomeModel->get_entry_single($inputs, 'cat_tbl');
		$data = NULL;
		if($cat_dt!=NULL){
			$data["subject"] = $cat_dt["cat_name"];
			$data["body"] = $cat_dt["cat_type1"];
		}
		else{
			$data = self::notiTemp[$pos];
		}
		return $data;
	}
	function isMobile() {
		return preg_match(
			'/(android|iphone|ipad|ipod|blackberry|webos|windows phone|opera mini|iemobile|mobile)/i',
			$_SERVER['HTTP_USER_AGENT']
		);
	}
	public function callOpenAI($prompt, $gpt_version)
	{
		$url = 'https://api.openai.com/v1/chat/completions';
		$headers = array(
			'Content-Type: application/json',
			'Authorization: ' . self::server_key
		);
		// gpt-3.5-turbo gpt-4
		$data = array(
			"model" => $gpt_version,
			"messages" => array(
				array(
					"role" => "system",
					"content" => "You are a helpful assistant."
				),
				array(
					"role" => "user",
					"content" => $prompt
				)
			),
			"temperature" => 0.7
		);

		$post_fields = json_encode($data);

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);

		$result = curl_exec($ch);

		// echo $result;

		curl_close($ch);

		$responseData = json_decode($result, true);

		if (isset($responseData['choices'][0]['message']['content'])) {
			return $responseData['choices'][0]['message']['content'];
		}

		return '';
	}
	public function send_email0($to_mail, $title, $text)
	{
		try {
			$email = $this->init_ml();

			$email->setTo($to_mail);
			$email->setSubject($title);
			$email->setMessage($text);

			if ($email->send()) {
				// echo 'Email sent successfully!';
				return "true";
			} else {
				// echo 'Failed to send email.';
				// echo $email->printDebugger(['headers']);
			}
		} catch (Exception $e) {
			return "false";
		}
		return "false";
	}
	function getWebReport($web_id){
		$url = "http://pls.analytcly.ai/api/v1/stats/timeseries?site_id=" . $web_id . "&period=30d&metric=events";

		$ch = curl_init($url);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		// No POST, just GET
		curl_setopt($ch, CURLOPT_HTTPGET, true);
		// Remove CURLOPT_POSTFIELDS since GET doesn't use it
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			"Accept: application/json",
			"Authorization: Bearer jFeWPAqbVz6C1CbTnr3c_WHhMwgCyeuqRvAPnjoX9_entNxTq02RZA4RPJ1ZX_9H",
			"Content-Type: application/json"
		]);

		$response = curl_exec($ch);

		// echo $response;
		curl_close($ch);

		try {
			$responseData = json_decode($response, true);
			if ($responseData !== null && is_array($responseData)) {
				// timeseries returns an array of { date, value } objects
				return $responseData["results"];
			}
		} catch (Exception $e) {
			// handle exception if needed
		}

		return [];

	}
	function get_page_title($page_no)
	{
		if (strcmp($page_no, "product_dt") == 0) {
			return "Product";
		} else if (strcmp($page_no, "change_pass") == 0) {
			return "Change Poassword";
		} else if (strcmp($page_no, "add_address") == 0) {
			return "Add Address";
		}
		return ucfirst($page_no);
	}
	function check_login()
	{
		$session = \Config\Services::session();
		if ($session->get('ldata')) {
			return true;
		} else {
			return false;
		}
	}
	function init_ml()
	{
		$email = \Config\Services::email();
		

		// $config = [
		// 	'protocol'   => 'smtp',
		// 	'SMTPHost'   => 'itsinvoice.com',
		// 	'SMTPUser'   => 'info@itsinvoice.com',
		// 	'SMTPPass'   => 'Arpitjain@123',
		// 	'SMTPPort'   => 465, 
		// 	'SMTPCrypto' => 'ssl',
		// 	'mailType'   => 'html',
		// 	'charset'    => 'utf-8',
		// 	'newline'    => "\r\n",
		// 	'wordWrap'   => true
		// ];
		$config = [
			'protocol'   => 'smtp',
			'SMTPHost'   => 'mail.sendinvoice.co',
			'SMTPUser'   => 'info@sendinvoice.co',
			'SMTPPass'   => 'Invoice@123', 
			'SMTPPort'   => 465, 
			'SMTPCrypto' => 'ssl',
			'mailType'   => 'html', 
			'charset'    => 'utf-8', 
			'newline'    => "\r\n",  
			'wordWrap'   => true
		];

		$email->initialize($config);
		$email->setFrom('info@itsinvoice.com', 'Ai Invoice');
		return $email;
	}
	public function sendEmail($userids, $subject, $templete)
	{
		$WelcomeModel = new WelcomeModel();
		if (strcmp($templete, "forgot_pass_mail") == 0) {
			$subject = "Reset Your Password for It's Invoice";
		} else if (strcmp($templete, "inv_mail_tmp") == 0) {
			$subject = "Your Invoice";
		} else if (strcmp($templete, "invoice_mail") == 0) {
			$subject = "New Invoice";
		} else if (strcmp($templete, "quote_mail") == 0) {
			$subject = "New Quote";
		} else if (strcmp($templete, "pay_mail") == 0) {
			$subject = "Payment Update";
		} else if (strcmp($templete, "ver_email_tmp") == 0) {
			$subject = "Account Verification";
		} else if (strcmp($templete, "ver_email") == 0) {
			$subject = "Account Verification";
		}
		else if (strcmp($templete, "welcome_email") == 0) {
			$subject = "Welcome to It's Invoice – Your Smart Invoicing Partner!";
		}
		
		
		$email = $this->init_ml();
		foreach ($userids as $usr) {
			$intp = NULL;
			$intp['user_id'] = trim($usr);
			$user_dt = $WelcomeModel->get_entry_single($intp, 'user_tbl');
			if ($user_dt != NULL) {

				$intp = NULL;
				$intp['user_id'] = $user_dt["user_cre_by"];
				$user_by = $WelcomeModel->get_entry_single($intp, 'user_tbl');

				$cre_by = "";
				if ($user_by != NULL) {
					$cre_by = $user_by["fname"] . " " . $user_by["lname"];
				}
				$intp = NULL;
				$intp['user_id'] = $user_dt["user_id"];
				$key_salt = base64_encode($this->encrypt1(json_encode($intp)));
				$email->setTo($user_dt["email"]);
				$email->setSubject($subject);
				if (strcmp($templete, "invoice_mail") == 0) {
					$tmp = NULL;
					$tmp["invoice_id"] = \Config\Services::session()->get('inv_id');
					$inv_dt = $WelcomeModel->get_entry_single($tmp, 'invoice_tbl');
					$tmp2 = NULL;
					$tmp2["user_id"] = $inv_dt["invoice_client"];
					$client_dt = $WelcomeModel->get_entry_single($tmp2, 'user_tbl');


					$tmp["user_id"] = $client_dt['user_cre_by'];
					$inv_key = base64_encode($this->encrypt1(json_encode($tmp)));

					$inv_no =  $inv_dt["invoice_ref"];
					$inv_date = $inv_dt["invoice_due_date"];
					$email->setMessage(view($templete, [
						'name' => $user_dt["fname"] . " " . $user_dt["lname"],
						'email' => $user_dt["email"],
						'password' => $user_dt["password"],
						'name1' => $cre_by,
						'inv_date' => $inv_date,
						'inv_no' => $inv_no,
						'inv_key' => $inv_key,
						'ver_link' => base_url() . "admin_apis/ver_email?token=" . $key_salt
					]));
				} else if (strcmp($templete, "quote_mail") == 0) {
					$tmp = NULL;
					$tmp["quote_id"] = \Config\Services::session()->get('inv_id');
					$inv_dt = $WelcomeModel->get_entry_single($tmp, 'quote_tbl');
					$tmp2 = NULL;
					$tmp2["user_id"] = $inv_dt["quote_client"];
					$client_dt = $WelcomeModel->get_entry_single($tmp2, 'user_tbl');

					$tmp = NULL;
					$tmp["invoice_id"] = \Config\Services::session()->get('inv_id');
					$tmp["user_id"] = $client_dt['user_cre_by'];
					$inv_key = base64_encode($this->encrypt1(json_encode($tmp)));

					$inv_no =  $inv_dt["quote_ref"];
					$inv_date = $inv_dt["quote_due_date"];
					$email->setMessage(view($templete, [
						'name' => $user_dt["fname"] . " " . $user_dt["lname"],
						'email' => $user_dt["email"],
						'password' => $user_dt["password"],
						'name1' => $cre_by,
						'inv_date' => $inv_date,
						'inv_no' => $inv_no,
						'inv_key' => $inv_key,
						'ver_link' => base_url() . "admin_apis/ver_email?token=" . $key_salt
					]));
				} else if (strcmp($templete, "pay_mail") == 0) {

					$tmp = NULL;
					$tmp["pay_id"] = \Config\Services::session()->get('inv_id');
					$pay_dt = $WelcomeModel->get_entry_single($tmp, 'pay_tbl');

					$tmp = NULL;
					$tmp["invoice_id"] = $pay_dt["pay_inv"];
					$inv_dt = $WelcomeModel->get_entry_single($tmp, 'invoice_tbl');
					$tmp2 = NULL;
					$tmp2["user_id"] = $inv_dt["invoice_client"];
					$client_dt = $WelcomeModel->get_entry_single($tmp2, 'user_tbl');


					$tmp["user_id"] = $client_dt['user_cre_by'];
					$inv_key = base64_encode($this->encrypt1(json_encode($tmp)));

					$inv_no =  $inv_dt["invoice_ref"];
					$inv_date = $inv_dt["invoice_due_date"];
					$email->setMessage(view($templete, [
						'name' => $user_dt["fname"] . " " . $user_dt["lname"],
						'email' => $user_dt["email"],
						'password' => $user_dt["password"],
						'name1' => $cre_by,
						'inv_amt' => $pay_dt["pay_amt_paid"],
						'inv_amt1' => $pay_dt["pay_amt_due"],
						'inv_amt2' => $pay_dt["pay_amt"],
						'inv_no' => $inv_no,
						'inv_key' => $inv_key,
						'ver_link' => base_url() . "admin_apis/ver_email?token=" . $key_salt
					]));
				}
				
				else {
					$user_plan_dur = "";
					if(strlen($user_dt["user_plan_date"])>0){
						$user_plan_dur = date('Y-m-d', strtotime($user_dt["user_plan_date"]. ' +'.$user_dt["user_plan_dur"].' days'));
					}
					$email->setMessage(view($templete, [
						'name' => $user_dt["fname"] . " " . $user_dt["lname"],
						'email' => $user_dt["email"],
						'user_plan_name' => $user_dt["user_plan_name"],
						'user_plan_price' => $user_dt["user_plan_price"],
						'user_plan_dur' => $user_plan_dur,
						'user_plan_date' => $user_dt["user_plan_date"],
						'password' => $user_dt["password"],
						'name1' => $cre_by,
						'ver_link' => base_url() . "admin_apis/ver_email?token=" . $key_salt,
						'base_url' => base_url()
					]));
				}
				if ($email->send()) {
					// echo "Sent";
					return true;
				} else {
					// echo "Not Sent";
					return false;
				}
			}
		}
		return false;
	}

	public function sendEmail1($to_mails,$cc_mail,$bcc_mail,$uid,$pid, $subject, $templete)
	{
		$WelcomeModel = new WelcomeModel();
		if (strcmp($templete, "forgot_pass_mail") == 0) {
			$subject = "Reset Your Password for It's Invoice";
		} else if (strcmp($templete, "inv_mail_tmp") == 0) {
			$subject = "Your Invoice";
		} else if (strcmp($templete, "invoice_mail") == 0) {
			$subject = "New Invoice";
		} else if (strcmp($templete, "quote_mail") == 0) {
			$subject = "New Estimate";
		} else if (strcmp($templete, "credit_memo") == 0) {
			$subject = "New Credit Memo";
		} else if (strcmp($templete, "pay_mail") == 0) {
			$subject = "Payment Update";
		} else if (strcmp($templete, "ver_email_tmp") == 0) {
			$subject = "Account Verification";
		} else if (strcmp($templete, "ver_email") == 0) {
			$subject = "Account Verification";
		}
		else if (strcmp($templete, "welcome_email") == 0) {
			$subject = "Welcome to It's Invoice – Your Smart Invoicing Partner!";
		}
		
		
		$email = $this->init_ml();
		$intp = NULL;
			$intp['user_id'] = $uid;
			$user_dt = $WelcomeModel->get_entry_single($intp, 'user_tbl');
			if ($user_dt != NULL) {

				$intp = NULL;
				$intp['user_id'] = $user_dt["user_cre_by"];
				$user_by = $WelcomeModel->get_entry_single($intp, 'user_tbl');

				$cre_by = "";
				if ($user_by != NULL) {
					$cre_by = $user_by["fname"] . " " . $user_by["lname"];
				}
				$intp = NULL;
				$intp['user_id'] = $user_dt["user_id"];
				$key_salt = base64_encode($this->encrypt1(json_encode($intp)));
				$email->setTo($user_dt["email"]);
				if(sizeof($to_mails)>0){
					$email->setTo($to_mails);
				}
				if(sizeof($cc_mail)>0){
					$email->setCC($cc_mail);
				}
				if(sizeof($bcc_mail)>0){
					$email->setBCC($bcc_mail); 
				}
				$email->setSubject($subject);
				if (strcmp($templete, "invoice_mail") == 0) {
					$tmp = NULL;
					$tmp["invoice_id"] = $pid;
					$inv_dt = $WelcomeModel->get_entry_single($tmp, 'invoice_tbl');
					$tmp2 = NULL;
					$tmp2["user_id"] = $inv_dt["invoice_client1"];
					$client_dt = $WelcomeModel->get_entry_single($tmp2, 'user_tbl');


					$tmp["user_id"] = $client_dt['user_cre_by'];
					$inv_key = base64_encode($this->encrypt1(json_encode($tmp)));

					$inv_no =  $inv_dt["invoice_ref"];
					$inv_date = $inv_dt["invoice_due_date"];
					$email->setMessage(view("credit_memo", [
						'name' => $user_dt["fname"] . " " . $user_dt["lname"],
						'email' => $user_dt["email"],
						'password' => $user_dt["password"],
						'name1' => $cre_by,
						'inv_date' => $inv_date,
						'inv_no' => $inv_no,
						'inv_key' => $inv_key,
						'ver_link' => base_url() . "admin_apis/ver_email?token=" . $key_salt
					]));
				} else if (strcmp($templete, "quote_mail") == 0) {
					$tmp = NULL;
					$tmp["est_id"] = $pid;
					$inv_dt = $WelcomeModel->get_entry_single($tmp, 'est_tbl');
					$tmp2 = NULL;
					$tmp2["user_id"] = $inv_dt["est_client1"];
					$client_dt = $WelcomeModel->get_entry_single($tmp2, 'user_tbl');

					$tmp = NULL;
					$tmp["invoice_id"] = $pid;
					$tmp["user_id"] = $client_dt['user_cre_by'];
					$inv_key = base64_encode($this->encrypt1(json_encode($tmp)));

					$inv_no =  $inv_dt["est_id"];
					$inv_date = $inv_dt["est_date"];
					$email->setMessage(view("quote_mail", [
						'name' => $user_dt["fname"] . " " . $user_dt["lname"],
						'email' => $user_dt["email"],
						'password' => $user_dt["password"],
						'name1' => $cre_by,
						'inv_date' => $inv_date,
						'inv_no' => $inv_no,
						'inv_key' => $inv_key,
						'ver_link' => base_url() . "admin_apis/ver_email?token=" . $key_salt
					]));
				} 
				else if (strcmp($templete, "credit_memo") == 0) {
					$tmp = NULL;
					$tmp["memo_id"] = $pid;
					$inv_dt = $WelcomeModel->get_entry_single($tmp, 'memo_tbl');
					$tmp2 = NULL;
					$tmp2["user_id"] = $inv_dt["memo_client1"];
					$client_dt = $WelcomeModel->get_entry_single($tmp2, 'user_tbl');

					$tmp = NULL;
					$tmp["invoice_id"] = $pid;
					$tmp["user_id"] = $client_dt['user_cre_by'];
					$inv_key = base64_encode($this->encrypt1(json_encode($tmp)));

					$inv_no =  $inv_dt["memo_id"];
					$inv_date = $inv_dt["memo_date"];
					$email->setMessage(view("credit_memo", [
						'name' => $user_dt["fname"] . " " . $user_dt["lname"],
						'email' => $user_dt["email"],
						'password' => $user_dt["password"],
						'name1' => $cre_by,
						'inv_date' => $inv_date,
						'inv_no' => $inv_no,
						'inv_key' => $inv_key,
						'ver_link' => base_url() . "admin_apis/ver_email?token=" . $key_salt
					]));
				} 
				else if (strcmp($templete, "pay_mail") == 0) {

					$tmp = NULL;
					$tmp["pay_id"] = \Config\Services::session()->get('inv_id');
					$pay_dt = $WelcomeModel->get_entry_single($tmp, 'pay_tbl');

					$tmp = NULL;
					$tmp["invoice_id"] = $pay_dt["pay_inv"];
					$inv_dt = $WelcomeModel->get_entry_single($tmp, 'invoice_tbl');
					$tmp2 = NULL;
					$tmp2["user_id"] = $inv_dt["invoice_client"];
					$client_dt = $WelcomeModel->get_entry_single($tmp2, 'user_tbl');


					$tmp["user_id"] = $client_dt['user_cre_by'];
					$inv_key = base64_encode($this->encrypt1(json_encode($tmp)));

					$inv_no =  $inv_dt["invoice_ref"];
					$inv_date = $inv_dt["invoice_due_date"];
					$email->setMessage(view($templete, [
						'name' => $user_dt["fname"] . " " . $user_dt["lname"],
						'email' => $user_dt["email"],
						'password' => $user_dt["password"],
						'name1' => $cre_by,
						'inv_amt' => $pay_dt["pay_amt_paid"],
						'inv_amt1' => $pay_dt["pay_amt_due"],
						'inv_amt2' => $pay_dt["pay_amt"],
						'inv_no' => $inv_no,
						'inv_key' => $inv_key,
						'ver_link' => base_url() . "admin_apis/ver_email?token=" . $key_salt
					]));
				}
				
				else {
					$user_plan_dur = "";
					if(strlen($user_dt["user_plan_date"])>0){
						$user_plan_dur = date('Y-m-d', strtotime($user_dt["user_plan_date"]. ' +'.$user_dt["user_plan_dur"].' days'));
					}
					$email->setMessage(view($templete, [
						'name' => $user_dt["fname"] . " " . $user_dt["lname"],
						'email' => $user_dt["email"],
						'user_plan_name' => $user_dt["user_plan_name"],
						'user_plan_price' => $user_dt["user_plan_price"],
						'user_plan_dur' => $user_plan_dur,
						'user_plan_date' => $user_dt["user_plan_date"],
						'password' => $user_dt["password"],
						'name1' => $cre_by,
						'ver_link' => base_url() . "admin_apis/ver_email?token=" . $key_salt,
						'base_url' => base_url()
					]));
				}
				if ($email->send()) {
					// echo "Sent";
					return true;
				} else {
					// echo "Not Sent";
					return false;
				}
			}
		return false;
	}
	public function get_cat_label($type)
	{
		$resp = "Category";
		if (strcmp($type, "qr") == 0) {
			$resp = "Qr";
		} else  if (strcmp($type, "currency") == 0) {
			$resp = "Currency";
		} else  if (strcmp($type, "dis_type") == 0) {
			$resp = "Discount Type";
		} else  if (strcmp($type, "tax") == 0) {
			$resp = "Tax";
		}

		return $resp;
	}
	public function check_plan($udt)
	{
		try {
			if (
				$udt != NULL &&
				strlen($udt['user_plan_dur']) > 0 &&
				strlen($udt['user_plan_date']) > 0
			) {
				$currentDate = new DateTime();
				$previousDate = new DateTime($udt['user_plan_date']);
				$interval = $currentDate->diff($previousDate);
				$daysDifference = $interval->format('%a') . "";
				if (((int)$daysDifference) <= ((int)$udt['user_plan_dur'])) {
					return "1";
				}
			}
		} catch (Exception $e) {
		}
		return "0";
	}

	public function check_plan1($udt)
	{
		try {
			if (
				$udt != NULL &&
				strlen($udt['user_plan_dur']) > 0 &&
				strlen($udt['user_plan_date']) > 0
			) {
				$currentDate = new DateTime();
				$previousDate = new DateTime($udt['user_plan_date']);
				$interval = $currentDate->diff($previousDate);
				$daysDifference = $interval->format('%a') . "";
				$dayr = ((int)$udt['user_plan_dur']) - ((int)$daysDifference);
				if ($dayr > 0) {
					return $dayr . " Days";
				} else {
					return "0 Days";
				}
			}
		} catch (Exception $e) {
		}
		return "0 Days";
	}
	function check_login1()
	{
		$session = \Config\Services::session();
		if ($session->get('ldata1')) {
			return true;
		} else {
			return false;
		}
	}
	public function send_noti2($type, $details, $user_id)
	{
		$WelcomeModel = new WelcomeModel();
		$details['noti_user1'] = $user_id;
		$ints = NULL;
		$ints['tk_user_type'] = $type;
		$tokens = $WelcomeModel->get_entry_multiple('token_tbl', $ints, NULL, NULL, NULL, NULL, NULL);


		$tks = array();
		$tks_done = array();
		$tks_done1 = array();

		foreach ($tokens as $token) {
			if (in_array($token['token'], $tks_done1) == false) {
				$details['noti_user'] = $token['tk_user_id'];
				$details['noti_type'] = "1";
				if (sizeof($tks) > 700) {
					$noti = array(
						'registration_ids' => $tks,
						'type' => $type,
						'data' => $details
					);
					$this->send_noti($noti);
					$tks = array();
				}
				$WelcomeModel->create_entry($details, 'notification_tbl');
				array_push($tks, $token['token']);
				array_push($tks_done, $token['tk_user_id']);
				array_push($tks_done1, $token['token']);
			}
		}
		if (sizeof($tks) > 0) {
			$noti = array(
				'registration_ids' => $tks,
				'type' => $type,
				'data' => $details
			);
			$this->send_noti($noti);
		}
		return $tks_done;
	}
	public function check_min($min)
	{
		if (($min % 5) == 0) {
			return $min;
		} else {
			$min++;
			return $this->check_min($min);
		}
	}
	public function send_noti_per($users, $title, $desc)
	{
		$WelcomeModel = new WelcomeModel();
		$usr_done = [];
		if ($users != NULL && sizeof($users) > 0) {
			foreach ($users as $user_id) {
				if ($user_id != NULL && strlen($user_id) > 0) {
					if (in_array($user_id, $usr_done) == false) {
						array_push($usr_done, $user_id);
						try {
							$WelcomeModel = new WelcomeModel();

							$ndata = NULL;
							$ndata["title"] = $title;
							$ndata["desc"] = $desc;
							$ndata["noti_type"] = "1";
							$ndata["noti_user"] = $user_id;
							$ndata["noti_user1"] =  $request->getPost('user_id');;
							$ndata["datetime"] = $desc;
							$WelcomeModel->create_entry($ndata, 'notification_tbl');
						} catch (Exception $e) {
							// return "false";
						}
					}
				}
			}
		}
	}
	public function checkUsr($request)
	{
		$WelcomeModel = new WelcomeModel();
		$intp = NULL;
		$intp['user_id'] =  $request->getPost('user_id');
		$user_dt = $WelcomeModel->get_entry_single($intp, 'user_tbl');

		if($user_dt!=NULL){
			if(strcmp($user_dt['type'],"employee")==0){
				$intp = NULL;
				$intp['user_id'] = $user_dt["user_cre_by"];
				$user_dt = $WelcomeModel->get_entry_single($intp, 'user_tbl');
				if($user_dt!=NULL){
					return $user_dt["type"];
				}
			}
			else {
				return $user_dt["type"];
			}
		}

		return "user";
	}
	public function addNoti($title,$desc,$client_id,$email)
	{
		$WelcomeModel = new WelcomeModel();
	
		$details = NULL;
			$details['title'] = $title;
			$details['desc'] = $desc;
			$details['datetime'] = date('Y-m-d H:i:s');
			$details['noti_user1'] = $client_id;
			$details['noti_user'] =  $request->getPost('user_id');;
			$details['noti_type'] = "1";
			$WelcomeModel->create_entry($details, 'notification_tbl');

			

			$this->send_email_uni($title,$desc,$email);
	}
	public function send_email_uni( $title, $desc,$to_mail)
	{
		try {
			$email = $this->init_ml();

			$email->setTo($to_mail);
			$email->setSubject($title);
			$email->setMessage(view("ver_email_tmp", [
				'title' => $title,
				'desc' => $desc
			]));

			if ($email->send()) {
				// echo 'Email sent successfully!';
				return "true";
			} 
			// else {
			// 	echo 'Failed to send email.';
			// 	echo $email->printDebugger(['headers']);
			// }
		} catch (Exception $e) {
			return "false";
		}
		return "false";
	}
	public function send_email_welcome( $email1)
	{
		try {
			$WelcomeModel = new WelcomeModel();
			$ndata = NULL;
			$ndata["email"] = $email1;
			$user_dt = $WelcomeModel->get_entry_single($ndata, 'user_tbl');

			$email = $this->init_ml();

			$email->setTo($user_dt["email"]);
			$email->setSubject("Welcome to itsInvoice! Access Your Client Portal");
			$email->setMessage(view("client_email_ver", [
				'name' => $user_dt["fname"]." ".$user_dt["lname"],
				'email' => $user_dt["email"],
				'password' => $user_dt["password"]
			]));

			if ($email->send()) {
				// echo 'Email sent successfully!';
				return "true";
			} 
			// else {
				// echo 'Failed to send email.';
				// echo $email->printDebugger(['headers']);
			// }
		} catch (Exception $e) {
			return "false";
		}
		return "false";
	}

	public function getPer($amt,$total){
		if($amt>0 && $total>0){
			return round((($amt / $total) * 100), 2);

		}
		return 0;
	}

	public function addLog($desc)
	{
		$WelcomeModel = new WelcomeModel();
		$request = \Config\Services::request();
		
		$ndata = NULL;
		$ndata["ulog_txt"] = $desc;
		$ndata["ulog_datetime"] = date('Y-m-d H:i:s');
		$ndata["ulog_user"] =  $request->getPost('user_id');;
		$WelcomeModel->create_entry($ndata, 'ulog_tbl');

	}

	public function send_noti_type($utype, $sender_id, $title, $desc)
	{
		$WelcomeModel = new WelcomeModel();
		$ints = NULL;
		$ints['type'] = $utype;
		$user_list = $WelcomeModel->get_entry_multiple('user_tbl', $ints, NULL, NULL, NULL, NULL, NULL);
		foreach ($user_list as $usr) {
			$details['title'] = $title;
			$details['desc'] = $desc;
			$details['datetime'] = date('Y-m-d H:i:s');
			$details['noti_user1'] = $sender_id;
			$details['noti_user'] = $usr['user_id'];
			$details['noti_type'] = "1";
			$WelcomeModel->create_entry($details, 'notification_tbl');

			$intp = NULL;
			$intp['tk_user_id'] = $usr['user_id'];
			$token_dt = $WelcomeModel->get_entry_single($intp, 'token_tbl');
			if ($token_dt != NULL) {
				$tks = array();
				array_push($tks, $token_dt['token']);
				$noti = array(
					'registration_ids' => $tks,
					'type' => "user",
					'data' => $details
				);
				$this->send_noti($noti);
			}
		}
		return true;
	}


	public function send_noti1($token, $type, $details)
	{
		$WelcomeModel = new WelcomeModel();
		$ints = NULL;
		$ints['tk_user_type'] = $type;
		$token = $WelcomeModel->get_entry_multiple('token_tbl', $ints, NULL, NULL, NULL, NULL, NULL);


		$tks = array();
		array_push($tks, $token['token']);
		$noti = array(
			'registration_ids' => $tks,
			'type' => $type,
			'data' => $details
		);
		$this->send_noti($noti);
	}
	public function send_noti($data)
	{
		$url = 'https://fcm.googleapis.com/fcm/send';
		$server_key = "AAAAhQXAAs4:APA91bFoG-FRvFFJxK6EAsCtl6vNo9w_tXlMaAE_OFpZIMP2y2uf4wxHu-TGOJS1S-es5F7rtpsMwtEohdtPI4mvx-95PMknYLTHynQYdrNSCluBunvme6Q0-cGTbAc3KoMctSC4Bo0_";
		$headers = array(
			'Content-Type:application/json',
			'Authorization:key=' . $server_key
		);

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $this->safe_json_encode($data));
		$result = curl_exec($ch);
		if ($result === FALSE) {
			die('Oops! FCM Send Error: ' . curl_error($ch));
		}
		// echo $result . '';

		curl_close($ch);
		return $result . '';
	}
	public function utf8ize($mixed)
	{
		if (is_array($mixed)) {
			foreach ($mixed as $key => $value) {
				$mixed[$key] = $this->utf8ize($value);
			}
		} else if (is_string($mixed)) {
			return utf8_encode($mixed);
		}
		return $mixed;
	}
	public function safe_json_encode($value)
	{
		if (version_compare(PHP_VERSION, '5.4.0') >= 0) {
			$encoded = json_encode($value, JSON_PRETTY_PRINT);
		} else {
			$encoded = json_encode($value);
		}
		switch (json_last_error()) {
			case JSON_ERROR_NONE:
				return $encoded;
			case JSON_ERROR_DEPTH:
				return 'Maximum stack depth exceeded'; // or trigger_error() or throw new Exception()
			case JSON_ERROR_STATE_MISMATCH:
				return 'Underflow or the modes mismatch'; // or trigger_error() or throw new Exception()
			case JSON_ERROR_CTRL_CHAR:
				return 'Unexpected control character found';
			case JSON_ERROR_SYNTAX:
				return 'Syntax error, malformed JSON'; // or trigger_error() or throw new Exception()
			case JSON_ERROR_UTF8:
				$clean = $this->utf8ize($value);
				return $this->safe_json_encode($clean);
			default:
				return 'Unknown error'; // or trigger_error() or throw new 

		}
	}
	/**
	 * Be sure to declare properties for any property fetch you initialized.
	 * The creation of dynamic property is deprecated in PHP 8.2.
	 */
	// protected $session;

	/**
	 * Constructor.
	 */
	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		// Do Not Edit This Line
		parent::initController($request, $response, $logger);

		// Preload any models, libraries, etc, here.

		// E.g.: $this->session = \Config\Services::session();
	}
}
