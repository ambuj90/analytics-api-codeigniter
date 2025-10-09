<?php

namespace App\Controllers;

use App\Models\WelcomeModel;
use Exception;

class Analyticscon extends Basecontroller
{
    private $baseUrl = "http://pls.analytcly.ai/api/v1/stats";
    private $apiKey  = "jFeWPAqbVz6C1CbTnr3c_WHhMwgCyeuqRvAPnjoX9_entNxTq02RZA4RPJ1ZX_9H"; // replace with your API key
    public function get_ana_report()
    {
        $WelcomeModel = new WelcomeModel();
        $request = \Config\Services::request();
        $data['status'] = false;

        $filter_val = "&period=30d";
        if($request->getPost('filter_val') && strlen($request->getPost('filter_val'))>0){
             if(strcmp($request->getPost('filter_val'),"today")==0){
                    $filter_val = "&period=1d";
                 }
                 else if(strcmp($request->getPost('filter_val'),"last_7_days")==0){
                    $filter_val = "&period=7d";
                 }
                 else if(strcmp($request->getPost('filter_val'),"last_month")==0){
                    $filter_val = "&period=30d";
                 }
                 else if(strcmp($request->getPost('filter_val'),"last_12_months")==0){
                    $filter_val = "&period=12mo";
                 }
                 else if(strcmp($request->getPost('filter_val'),"custom")==0 &&
                 $request->getPost('from') && $request->getPost('to') &&
                 strlen($request->getPost('from'))>0 && strlen($request->getPost('to'))>0){
                    $from = $request->getPost('from');
                    $to = $request->getPost('to');
                    $filter_val = "";
                    $filter_val = "&period=start={$from}&end={$to}";
                 }
        }

        $inputs['web_id'] = $request->getPost('web_id');
        $web_dt = $WelcomeModel->get_entry_single($inputs, 'web_tbl');

        if ($web_dt != NULL) {
            $site_id = $web_dt["web_link"];


            $data['report_dt'] = [
                // Overview metrics for titles
                "overview" => [
                    "unique_visitors" => $this->fetch("aggregate?site_id={$site_id}{$filter_val}&metric=visitors")['results']['visitors']['value'] ?? 0,
                    "total_visits"    => $this->fetch("aggregate?site_id={$site_id}{$filter_val}&metric=visits")['results']['visitors']['value'] ?? 0,
                    "total_pageviews" => $this->fetch("aggregate?site_id={$site_id}{$filter_val}&metric=pageviews")['results']['visitors']['value'] ?? 0,
                    "views_per_visit" => $this->fetch("aggregate?site_id={$site_id}{$filter_val}&metric=pageviews_per_visit")['results']['visitors']['value'] ?? 0,
                    "bounce_rate"     => $this->fetch("aggregate?site_id={$site_id}{$filter_val}&metric=bounce_rate")['results']['visitors']['value'] ?? 0,
                    "visit_duration"  => $this->fetch("aggregate?site_id={$site_id}{$filter_val}&metric=visit_duration")['results']['visitors']['value'] ?? 0,
                ],

                // Realtime visitors
                "realtime_visitors" => $this->fetch("realtime/visitors?site_id={$site_id}") ?? 0,

                // Top sources
                "sources" => $this->fetch("breakdown?site_id={$site_id}{$filter_val}&property=visit:source&metric=visitors")['results'] ?? [],
                "sources_pageviews" => $this->fetch("breakdown?site_id={$site_id}{$filter_val}&property=visit:source&metric=pageviews")['results'] ?? [],

                // Top pages
                "sources1" => $this->fetch("breakdown?site_id={$site_id}{$filter_val}&property=event:page&metric=visitors")['results'] ?? [],
                "sources1_pageviews" => $this->fetch("breakdown?site_id={$site_id}{$filter_val}&property=event:page&metric=pageviews")['results'] ?? [],

                // Users by country
                "countries" => $this->fetch("breakdown?site_id={$site_id}{$filter_val}&property=visit:country&metric=visitors")['results'] ?? [],

                // Devices / browsers
                "devices" => $this->fetch("breakdown?site_id={$site_id}{$filter_val}&property=visit:browser&metric=visitors")['results'] ?? [],

                // Timeseries data
                "timeseries_events" => $this->fetch("timeseries?site_id={$site_id}{$filter_val}&metric=events")['results'] ?? [],
                "timeseries_pageviews" => $this->fetch("timeseries?site_id={$site_id}{$filter_val}&metric=pageviews")['results'] ?? [],
            ];




            $data['status'] = true;
        }

        echo json_encode($data);
    }

    private function fetch($endpoint)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "{$this->baseUrl}/{$endpoint}");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer {$this->apiKey}",
            "Accept: application/json"
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }
}
