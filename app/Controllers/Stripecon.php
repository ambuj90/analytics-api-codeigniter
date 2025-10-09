<?php
// app/Controllers/Stripecon.php
namespace App\Controllers;

use CodeIgniter\Controller;
use GuzzleHttp\Client;

class Stripecon extends Controller
{
    private $client_id = 'pk_live_51OGFzYCM9HmYRw4RM2MstZd61FVpmvq0TOhvJt5qCPw9QtvR97BWeIg5HHvP6PjW1MKOiXWwEZRM7VLWF4UffVp800IxiP3MQ1'; // starts with ca_
    private $secret_key = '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';
    private $redirect_uri = 'http://api.sendinvoice.co/stripecon/callback';

    public function connect()
    {
        $params = http_build_query([
            'response_type' => 'code',
            'client_id'     => $this->client_id,
            'scope'         => 'read_write',
            'redirect_uri'  => $this->redirect_uri,
        ]);

        return redirect()->to("https://connect.stripe.com/oauth/authorize?$params");
    }

    public function callback()
    {
        $code = $this->request->getVar('code');

        if (!$code) {
            return "❌ Connection failed or cancelled.";
        }

        $client = new Client();

        $response = $client->post('https://connect.stripe.com/oauth/token', [
            'form_params' => [
                'client_secret' => $this->secret_key,
                'code'          => $code,
                'grant_type'    => 'authorization_code',
            ]
        ]);

        $data = json_decode($response->getBody(), true);

        // This contains the connected account ID
        $stripe_user_id = $data['stripe_user_id'] ?? null;
        $access_token   = $data['access_token'] ?? null;
        $refresh_token  = $data['refresh_token'] ?? null;

        // ✅ Store these tokens & Stripe Account ID securely in your DB for the user
        return "✅ Stripe connected! Account ID: " . $stripe_user_id;
    }
}
