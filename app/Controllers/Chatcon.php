<?php

namespace App\Controllers;

use App\Models\WelcomeModel;

class Chatcon extends Basecontroller
{

    public function index()
    {
        return redirect()->to("admin/login");
    }

     public function delete_chat($conv_id)
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();
        $ints = NULL;
        $ints['conv_id'] = $conv_id;
        $WelcomeModel->del_entry($ints, 'conv_tbl');

        $data = NULL;
        $data['status'] = true;
        echo $this->safe_json_encode($data);
    }

    public function get_last_conv()
    {
        $request = \Config\Services::request();
        $WelcomeModel = new WelcomeModel();

        $order_by = array();
        $t1['key'] = 'conv_tbl.timestamp';
        $t1['value'] = 'desc';
        array_push($order_by, $t1);

        $inputs = NULL;
        $inputs['conv_user1'] = $request->getPost('user_id');
        $inputs['conv_user2'] = "Bot";
        $inputs['conv_type'] = $request->getPost('web_id');
        $records = $WelcomeModel->get_entry_multiple('conv_tbl', $inputs, NULL, "0", $order_by, NULL, NULL);
          
        if(sizeof($records)<=0){
            $inputs = NULL;
            $inputs['conv_user1'] = $request->getPost('user_id');
            $inputs['conv_user2'] = "Bot";
            $inputs['conv_type'] = $request->getPost('web_id');
            $inputs['conv_last_msg_datetime'] = date('Y-m-d H:i:s');
            $inputs['conv_cre_datetime'] = date('Y-m-d H:i:s');
            $inputs['timestamp'] = strtotime(date('Y-m-d H:i:s'));
            $WelcomeModel->create_entry($inputs, 'conv_tbl');
            $data["conv_dt"] = $WelcomeModel->getLast('conv_tbl', 'conv_id');
        }
        else{
            $data["conv_dt"] = $records[0];
        }

        $data['status'] = true;
        $data['type'] = "success";
        $data['success'] = "Conversation Created";
        echo $this->safe_json_encode($data);
    }

    public function create_conv_now()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();

        $inputs = NULL;
        $inputs['conv_user1'] = $request->getPost('user_id');
        $inputs['conv_user2'] = "Bot";
        $inputs['conv_type'] = $request->getPost('web_id');
        $inputs['conv_last_msg_datetime'] = date('Y-m-d H:i:s');
        $inputs['conv_cre_datetime'] = date('Y-m-d H:i:s');
        $inputs['timestamp'] = strtotime(date('Y-m-d H:i:s'));
        $WelcomeModel->create_entry($inputs, 'conv_tbl');

        $data["conv_dt"] = $WelcomeModel->getLast('conv_tbl', 'conv_id');
        $data['status'] = true;
        $data['type'] = "success";
        $data['success'] = "Conversation Created";
        echo $this->safe_json_encode($data);
    }

    public function send_msg()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();

        $inputs = NULL;
        $inputs['msg_user'] = $request->getPost('user_id');
        $inputs['msg_conv'] = $request->getPost('msg_conv');
        $inputs['msg_user1'] = "Bot";
        $inputs['msg_txt'] = $request->getPost('msg_txt');
        $inputs['msg_type'] = "text";
        $inputs['msg_status'] = "Sent";
        $inputs['msg_datetime'] = date('Y-m-d H:i:s');


        if (strlen($inputs['msg_txt']) > 0) {

            $WelcomeModel->create_entry($inputs, 'msg_tbl');
            $data["msg_dt"] = $WelcomeModel->getLast('msg_tbl', 'msg_id');

            $inputs = NULL;
            $inputs['conv_last_msg'] = $request->getPost('msg_txt');
            $inputs['conv_last_msg_datetime'] = date('Y-m-d H:i:s');
            $inputs['timestamp'] = strtotime(date('Y-m-d H:i:s'));
            $inputs['conv_last_msg_by'] = $request->getPost('user_id');

            $inputs1 = NULL;
            $inputs1['conv_id'] = $request->getPost('msg_conv');
            $WelcomeModel->update_query($inputs, 'conv_tbl', $inputs1);

            $data['status'] = true;
            $data['type'] = "success";
            $data['success'] = "Message Sent";
        }

        echo $this->safe_json_encode($data);
    }

    public function get_ai_msg()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();

        $data = NULL;
        $data['status'] = false;
        $data['type'] = "danger";
        $data['success'] = "Failed";

        $inputs = NULL;
        $inputs['msg_id'] = $request->getPost('msg_id');
        $msg_dt = $WelcomeModel->get_entry_single($inputs, 'msg_tbl');
        
        if($msg_dt!=NULL){

            $inputs = NULL;
            $inputs['conv_id'] = $msg_dt['msg_conv'];
            $conv_dt = $WelcomeModel->get_entry_single($inputs, 'conv_tbl');

            $inputs = NULL;
            $inputs['web_id'] = $conv_dt['conv_type'];
            $web_dt = $WelcomeModel->get_entry_single($inputs, 'web_tbl');


            $mdata = [
                "website"=> $web_dt["web_link"],
                "timzone"=> $web_dt["web_timezone"],
                "analytics_data"=> json_decode($request->getPost(index: 'analytics_data')),
            ];
           
            
           $prompt = "You are Analytically, an AI-powered analytics assistant for website traffic data.";

            $prompt .= "\n\nUser Query: " . $msg_dt['msg_txt'];

            $prompt .= "\n\nAnalytics Data: " . json_encode($mdata);

            $prompt .= "\n\nAbout the Platform:";
            $prompt .= "\n1. 'Analytically' receives website traffic data in JSON format containing metrics such as:";
            $prompt .= "\n   - Unique visitors, total visits, pageviews, views per visit, bounce rate, visit duration";
            $prompt .= "\n   - Top sources, channels, campaigns";
            $prompt .= "\n   - Entry pages and exit pages";
            $prompt .= "\n   - Visitor locations (countries, regions, cities)";
            $prompt .= "\n   - Devices, browsers, and operating systems";
            $prompt .= "\n   - Goal conversions";

            $prompt .= "\n\nGuidelines for AI Response:";
            $prompt .= "\n1. Analyze the JSON data thoroughly.";
            $prompt .= "\n2. Answer user questions about website analytics in clear, simple, and helpful language.";
            $prompt .= "\n3. Provide insights, comparisons, and recommendations, not just raw numbers.";
            $prompt .= "\n   - Example: <br>Most of your traffic comes from Google (65%). Focus on SEO improvements to gain more visitors.";
            $prompt .= "\n   - Example: <br>Mac users make up 36% of visits. Ensure your site runs smoothly on Safari to improve retention.";
            $prompt .= "\n4. Correlate metrics where possible (e.g., high bounce rate on a specific entry page or differences between devices).";
            $prompt .= "\n5. Always provide actionable insights that are valuable for decision-making.";

            $prompt .= "\n\nResponse Format:";
            $prompt .= "\n- Start with a short summary (1-2 sentences).";
            $prompt .= "\n- Provide a detailed explanation with insights.";
            $prompt .= "\n- Include optional recommendations if relevant.";
            $prompt .= "\n- Do NOT output raw JSON.";
            $prompt .= "\n- Use plain text and <br> tags for line breaks. Do not use markdown, asterisks, or backticks.";

            $prompt .= "\n\nIf a user asks an unrelated question:";
            $prompt .= "\n- Politely remind them that this assistant only provides answers based on the provided website analytics data, and encourage them to ask a relevant question.";

            $response = $this->callOpenAI($prompt,"gpt-3.5-turbo");
            if($response!=NULL && strlen($response)>0){
                $inputs = NULL;
                $inputs['msg_user'] = $msg_dt["msg_user"];
                $inputs['msg_conv'] = $msg_dt["msg_conv"];
                $inputs['msg_user1'] = $msg_dt["msg_user"];
                $inputs['msg_txt'] = $response."";
                $inputs['msg_type'] = "text";
                $inputs['msg_status'] = "Sent";
                $inputs['msg_datetime'] = date('Y-m-d H:i:s');
                $WelcomeModel->create_entry($inputs, 'msg_tbl');

                $inputs = NULL;
                $inputs['conv_last_msg'] = $response."";
                $inputs['conv_last_msg_datetime'] = date('Y-m-d H:i:s');
                $inputs['timestamp'] = strtotime(date('Y-m-d H:i:s'));
                $inputs['conv_last_msg_by'] = $msg_dt["msg_user"];

                $inputs1 = NULL;
                $inputs1['conv_id'] = $msg_dt["msg_conv"];
                $WelcomeModel->update_query($inputs, 'conv_tbl', $inputs1);
            }
            // bot call end

            $data = NULL;
            $data['status'] = true;
            $data['type'] = "success";
            $data['msg_dt'] = $msg_dt;
            $data['success'] = "Message Sent";
        }
        echo $this->safe_json_encode($data);
    }


    public function get_convs($page_no)
    {
            $WelcomeModel = new WelcomeModel();
            $request = \Config\Services::request();
            $data = NULL;
            $ints = NULL;
            $ints['conv_user1'] = $request->getPost('user_id');

            $order_by = array();

            $t1['key'] = 'conv_tbl.timestamp';
            $t1['value'] = 'desc';

            array_push($order_by, $t1);

            $likes = array();
            // $t1 = NULL;
            // $t1['key'] = 'conv_user1';
            // $t1['value'] =  $request->getPost('user_id');
            // array_push($likes, $t1);


            $join_data = array();
            
            if (strcmp($page_no, "none") == 0) {
                $data['records'] = $WelcomeModel->get_entry_multiple('conv_tbl', $ints, $join_data, NULL, $order_by, $likes, NULL);
            } else {
                $data['records'] = $WelcomeModel->get_entry_multiple('conv_tbl', $ints, $join_data, $page_no, $order_by, $likes, NULL);


                $total = $WelcomeModel->get_count('conv_tbl', $ints, NULL, NULL, $likes);

                $ttl = (($page_no * 10) + 10);
                if ($ttl > $total) {
                    $ttl = $total;
                }

                $data['title1'] =  $total . "";
                $data['title'] =  $ttl . " / " . $total;
                $data['page_no'] = $page_no;
            }

            $data['status'] = true;
            echo $this->safe_json_encode($data);
        
    }

    public function get_msgs($page_no)
    {
            $WelcomeModel = new WelcomeModel();
            $request = \Config\Services::request();

            $data = NULL;
            $ints = NULL;
            $ints['msg_conv'] =  $request->getPost('conv_id');


            $order_by = array();
            $t1['key'] = 'msg_tbl.msg_id';
            $t1['value'] = 'desc';
            array_push($order_by, $t1);

            $likes = array();

            $join_data = array();
            $t2 = NULL;
            $t2['key'] = 'user_tbl';
            $t2['value'] = 'user_tbl.user_id = msg_tbl.msg_user';
            array_push($join_data, $t2);


            if (strcmp($page_no, "none") == 0) {
                $data['records'] = $WelcomeModel->get_entry_multiple('msg_tbl', $ints, $join_data, NULL, $order_by, $likes, NULL);
            } else {
                $data['records'] = $WelcomeModel->get_entry_multiple('msg_tbl', $ints, $join_data, $page_no, $order_by, $likes, NULL);
                $data['page_no'] = $page_no;
            }

            $data['records'] = array_reverse($data['records']);
            $data['ldata1'] = $request->getPost('user_id');
            $data['status'] = true;
            echo $this->safe_json_encode($data);
        
    }
}
