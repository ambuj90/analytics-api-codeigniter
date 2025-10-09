<?php

namespace App\Controllers;

use App\Models\WelcomeModel;
use Exception;

class Webcon extends Basecontroller
{
    public function create_web_now()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();

        // jFeWPAqbVz6C1CbTnr3c_WHhMwgCyeuqRvAPnjoX9_entNxTq02RZA4RPJ1ZX_9H
        $inputs = [];
        $inputs['web_link']     = $request->getPost('web_link');
        $inputs['web_script']   = $request->getPost('web_script');
        $inputs['web_timezone']   = $request->getPost('web_timezone');
        $inputs['web_user']     = $request->getPost('web_user');
        $inputs['web_datetime'] = date('Y-m-d H:i:s');

        if (strlen($inputs['web_link']) > 0) {
            
                $url = "http://pls.analytcly.ai/api/v1/sites";
                $data1 = [
                    "domain" => $request->getPost('web_link'),
                    "tracker_script_configuration" => [
                        "property1" => "value1"
                    ]
                ];

                $payload = json_encode($data1);

                $ch = curl_init($url);

                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "Accept: application/json",
                    "Authorization: Bearer jFeWPAqbVz6C1CbTnr3c_WHhMwgCyeuqRvAPnjoX9_entNxTq02RZA4RPJ1ZX_9H",
                    "Content-Type: application/json",
                    "Content-Length: " . strlen($payload)
                ]);

                $response = curl_exec($ch);
                curl_close($ch);
                try{
                    $responseData = json_decode($response, true);
                    if($responseData!=NULL){
                         if (isset($responseData['domain']) && isset($responseData['timezone'])) {
                            if(strcmp($responseData['domain'],$request->getPost('web_link'))==0){
                                $WelcomeModel->create_entry($inputs, 'web_tbl');
                                // $data['web_dt'] = $WelcomeModel->getLast('web_tbl', 'web_id');
                                $data = NULL;
                                $data['status'] = true;
                                $data['type']   = "success";
                                $data['success'] = "Website Added";
                            }
                         }
                    }
                } catch (Exception $e) {

                }

        }

        echo $this->safe_json_encode($data);
    }

    public function del_web()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();

        $ints['web_id'] = $request->getPost('web_id');
        $WelcomeModel->del_entry($ints, 'web_tbl');

        $data['status'] = true;
        echo $this->safe_json_encode($data);
    }

    public function del_web_all()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();

        $data['status'] = false;
        $data['type']   = "danger";
        $data['success'] = "Please Select Entries";

        $claims = $request->getPost('web_ids');
        $arr = [];

        if (strpos($claims, ',') !== false) {
            $arr = explode(",", $claims);
        } else {
            if (strlen($claims) > 0) {
                array_push($arr, $claims);
            }
        }

        foreach ($arr as $web_id) {
            $ints1['web_id'] = $web_id;
            $WelcomeModel->del_entry($ints1, 'web_tbl');
        }

        if (count($arr) > 0) {
            $data['status'] = true;
            $data['type']   = "success";
            $data['success'] = "Deleted";
        }

        echo $this->safe_json_encode($data);
    }

    public function get_web_by_id()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();
        $data['status'] = false;

        $inputs = NULL;
        $inputs['web_id'] = $request->getPost('web_id');
        $data['web_dt'] = $WelcomeModel->get_entry_single($inputs, 'web_tbl');

        if( $request->getPost('user_id') && strlen( $request->getPost('user_id'))>0){
            $inputs = NULL;
            $inputs['user_id'] = $request->getPost('user_id');
            $data['user_dt'] = $WelcomeModel->get_entry_single($inputs, 'user_tbl');
        }

        if ($data['web_dt'] != NULL) {
            $data['status'] = true;
        }

        echo json_encode($data);
    }

    public function get_web_all()
    {
        $WelcomeModel = new WelcomeModel();
        $data['status']  = true;
        $data['records'] = $WelcomeModel->get_entry_multiple('web_tbl', NULL, NULL, NULL, NULL, NULL, NULL);

        echo $this->safe_json_encode($data);
    }

    public function get_web_list()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();

        $data = [];
        $ints = [];
          if ($request->getPost('web_user') && strlen($request->getPost('web_user')) > 0) {
            $ints["web_user"] = $request->getPost('web_user');
          }

        $page_no = $request->getPost('page_no');

        $order_by = [];
        $order_by[] = ['key' => 'web_tbl.web_id', 'value' => 'desc'];

        $likes = [];
        if ($request->getPost('search_key') && strlen($request->getPost('search_key')) > 0) {
            $page_no = NULL;

            $search = $request->getPost('search_key');

            $likes[] = ['key' => 'web_link',   'value' => $search];
            $likes[] = ['key' => 'web_script', 'value' => $search];
            $likes[] = ['key' => 'web_user',   'value' => $search];
        }

        if (strcmp($page_no, "none") == 0) {
            $page_no = NULL;
        }

        $join_data = [];

        if ($page_no === NULL) {
            $records = $WelcomeModel->get_entry_multiple('web_tbl', $ints, $join_data, NULL, $order_by, $likes, NULL);
        } else {
            $records = $WelcomeModel->get_entry_multiple('web_tbl', $ints, $join_data, $page_no, $order_by, $likes, NULL);

            $total = $WelcomeModel->get_count('web_tbl', $ints, NULL, NULL, $likes);

            $title = "web entries";
            $ttl = (($page_no * 10) + 10);
            if ($ttl > $total) {
                $ttl = $total;
            }

            $data['title1'] = $title;
            $data['total1'] = $total;
            $data['title']  = $ttl . " / " . $total;
            $data['page_no'] = $page_no;
        }

        $data['records'] = [];
        foreach($records as $rec){
            $rec["visitors"] = 0;

            $rstlc = $this->getWebReport($rec["web_link"]);
            // $rec["rstlc"] = $rstlc;
            foreach($rstlc as $rec1){
                $rec["visitors"] = $rec["visitors"] + $rec1["visitors"];
            }
            array_push($data['records'], $rec);
        }

        $data['status']  = true;
        echo $this->safe_json_encode($data);
    }
}
