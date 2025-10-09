<?php

namespace App\Helpers;

class PaypalHelper
{
    private $clientId;
    private $clientSecret;
    private $baseUrl = "https://api-m.sandbox.paypal.com";

    public function __construct()
    {
        // PayPal API credentials (Sandbox or Live)
        $this->clientId = 'AWM2cLjIxumux3NGkXG11G-eMPD90cv3dgqd8Q7p9RCmC5-GrpZGu25qMAyvTW9IFsWE3NaZ9fPOa3XX'; 
        $this->clientSecret = 'EPapVls2xdsTOOxPfjPhx66xdh9uWMwsdZnYDoHDDrhoePPTOSiKF-RN1OzNDlNFZICB-lNGPifGYU7e'; 
        $this->baseUrl = 'https://api-m.sandbox.paypal.com'; // https://api-m.sandbox.paypal.com for sandbox
    }

    // Function to get an access token
    public function getAccessToken()
    {
        $url = $this->baseUrl . "/v1/oauth2/token";

        $headers = [
            'Accept: application/json',
            'Accept-Language: en_US',
        ];

        $postData = [
            'grant_type' => 'client_credentials'
        ];
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($curl, CURLOPT_USERPWD, "{$this->clientId}:{$this->clientSecret}");

        $response = curl_exec($curl);
        curl_close($curl);

        echo $response;

        if ($response) {
            $responseArray = json_decode($response, true);
            return $responseArray['access_token'];
        }

        return null;
    }

    // Generate PayPal Seller Onboarding Link
    public function generateSellerOnboardingLink($redirectUrl, $cancelUrl)
    {
        $url = $this->baseUrl . "/v2/customer/partner-referrals";

        $token = $this->getAccessToken();

        $data = [
            "partner_config_override" => [
                "return_url" => $redirectUrl,
                "return_url_description" => "Redirect after completing onboarding",
                "cancel_url" => $cancelUrl,
                "cancel_url_description" => "Redirect after canceling onboarding"
            ],
            "operations" => [
                [
                    "operation" => "API_INTEGRATION",
                    "api_integration_preference" => [
                        "rest_api_integration" => [
                            "integration_method" => "PAYPAL",
                            "integration_type" => "THIRD_PARTY"
                        ]
                    ]
                ]
            ],
            "products" => ["EXPRESS_CHECKOUT"],
            "legal_consents" => [
                [
                    "type" => "SHARE_DATA_CONSENT",
                    "granted" => true
                ]
            ]
        ];

        $headers = [
            "Content-Type: application/json",
            "Authorization: Bearer $token"
        ];

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($curl);
        curl_close($curl);


        if ($response) {
            $responseArray = json_decode($response, true);
            return $responseArray['links'][1]['href'] ?? null; // Onboarding Link
        }

        return null;
    }
}
