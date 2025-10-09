<?php

namespace App\Controllers;

use App\Models\WelcomeModel;

class Plancon extends Basecontroller
{


    public function create_plan_now()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();
        $plan_id = $request->getPost('plan_id');

        $inputs = NULL;
        $inputs['plan_title'] = $request->getPost('plan_title');
        $inputs['plan_price'] = $request->getPost('plan_price');
        $inputs['plan_duration'] = $request->getPost('plan_duration');
        $inputs['plan_desc'] = $request->getPost('plan_desc');
        $inputs['plan_curr'] = $request->getPost('plan_curr');
        $inputs['plan_inv'] = $request->getPost('plan_inv');
        $inputs['plan_client'] = $request->getPost('plan_client');
        $inputs['plan_type'] = $request->getPost('plan_type');
        $inputs['plan_features'] = $request->getPost('plan_features');
        $inputs['plan_datetime'] = date('Y-m-d H:i:s');

        if (empty($_FILES['plan_img']['name'])) {
		} else {
			$input = $this->validate([
				'file' => [
					'uploaded[plan_img]',
					'mime_in[plan_img,image/jpg,image/jpeg,image/png,image/gif]',
					'max_size[plan_img,1024]'
				]
			]);
            
			if (!$input) {
				
			} else {
				$img = $this->request->getFile('plan_img');
				$img->move(str_replace("writable\\", "", WRITEPATH) . 'uploads');
				$inputs['plan_img']  = "uploads/" . $img->getName();
			}
		}

        if (strlen($inputs['plan_title']) > 0) {
            if (strlen($plan_id) > 0) {
                $inputs1['plan_id'] = $plan_id;
                $WelcomeModel->update_query($inputs, 'plan_tbl', $inputs1);

                $intp = NULL;
                $intp['plan_id'] = $plan_id;
                $data['cat_dt'] = $WelcomeModel->get_entry_single($intp, 'plan_tbl');

                $data['status'] = true;
                $data['type'] = "success";
                $data['success'] = "plan Updated";
            } else {
                $WelcomeModel->create_entry($inputs, 'plan_tbl');
                $data['cat_dt'] = $WelcomeModel->getLast('plan_tbl', 'plan_id');

                $data['status'] = true;
                $data['type'] = "success";
                $data['success'] = "plan Created";
            }
        }

        echo $this->safe_json_encode($data);
    }

    public function del_plan()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();

        $ints = NULL;
        $ints['plan_id'] = $request->getPost('plan_id');
        $WelcomeModel->del_entry($ints, 'plan_tbl');

        $data = NULL;
        $data['status'] = true;

        echo $this->safe_json_encode($data);
    }


    public function del_plan_all()
    {

        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();
        $data = NULL;
        $data['status'] = false;
        $data['type'] = "danger";
        $data['success'] = "Please Select Categories";
        $claims = $request->getPost('plan_ids');
        $arr = array();
        if (strpos($claims, ',') !== false) {
            $arr = explode(",", $claims);
        } else {
            array_push($arr, $claims);
        }

        foreach ($arr as $plan_id) {
            $ints1 = NULL;
            $ints1['plan_id'] = $plan_id;

            $WelcomeModel->del_entry($ints1, 'plan_tbl');
        }

        $data['status'] = true;
        $data['type'] = "success";
        $data['success'] = "Deleted";
        echo $this->safe_json_encode($data);
    }
    public function get_plan_by_id()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();
        $data = NULL;
        $data['status'] = false;

        $inputs = NULL;
        $inputs['plan_id'] = $request->getPost('plan_id');
        $data['plan_dt'] = $WelcomeModel->get_entry_single($inputs, 'plan_tbl');
        if ($data['plan_dt'] != NULL) {
            $data['status'] = true;
        }
        echo json_encode($data);
    }

    public function get_plan_all()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();
        $data = NULL;
        $data['status'] = true;
        $data['records'] = $WelcomeModel->get_entry_multiple('plan_tbl', NULL, NULL, NULL, NULL, NULL, NULL);

        echo $this->safe_json_encode($data);
    }

    public function get_plan_list()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();
        $data = NULL;
        $ints = NULL;

        $page_no = $request->getPost('page_no');
        
        $inputs1 = NULL;
		$inputs1['user_id'] = $request->getPost('user_id');
        $my_dt = $WelcomeModel->get_entry_single($inputs1, 'user_tbl');

        $order_by = array();

        $t1['key'] = 'plan_tbl.plan_id';
        $t1['value'] = 'desc';

        array_push($order_by, $t1);

        if (
            $request->getPost('plan_type')
            && strlen($request->getPost('plan_type')) > 0
        ) {
            $ints["plan_type"] = $request->getPost('plan_type');
        }

        $likes = array();
        if (
            $request->getPost('search_key')
            && strlen($request->getPost('search_key')) > 0
        ) {
            $page_no = NULL;
            $t1 = NULL;
            $t1['key'] = 'plan_title';
            $t1['value'] =  $request->getPost('search_key');
            array_push($likes, $t1);

            $t1 = NULL;
            $t1['key'] = 'plan_price';
            $t1['value'] =  $request->getPost('search_key');
            array_push($likes, $t1);

            $t1 = NULL;
            $t1['key'] = 'plan_duration';
            $t1['value'] =  $request->getPost('search_key');
            array_push($likes, $t1);

            $t1 = NULL;
            $t1['key'] = 'plan_type';
            $t1['value'] =  $request->getPost('search_key');
            array_push($likes, $t1);
        }

        if (strcmp($page_no, "none") == 0) {
            $page_no = NULL;
        }
        $join_data = array();
      
        if(strcmp($page_no,"none")==0){
            $records = $WelcomeModel->get_entry_multiple('plan_tbl', $ints, $join_data, NULL, $order_by, $likes, NULL);
            $data['records'] = [];
            foreach($records as $rec){
                $rec["frt"] = json_decode($rec["plan_features"]);
                $rec["my_plan"] = 0;
                if(strcmp($my_dt["user_plan_name"],$rec["plan_title"])==0){
                    $rec["my_plan"] = 1;
                }
                array_push($data['records'], $rec);
            }
        }
        else{
            $records = $WelcomeModel->get_entry_multiple('plan_tbl', $ints, $join_data, $page_no, $order_by, $likes, NULL);
            $data['records'] = [];
            foreach($records as $rec){
                $rec["frt"] = json_decode($rec["plan_features"]);
                $rec["my_plan"] = 0;
                if(strcmp($my_dt["user_plan_name"],$rec["plan_title"])==0){
                    $rec["my_plan"] = 1;
                }
                array_push($data['records'], $rec);
            }
            $total = $WelcomeModel->get_count('plan_tbl', $ints, NULL, NULL, $likes);

            $title = "plans";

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
}
