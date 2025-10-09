<?php
// app/Controllers/Paypalcon.php
namespace App\Controllers;

use CodeIgniter\Controller;
use GuzzleHttp\Client;

class Paypalcon extends Controller
{
    private $client_id     = 'Actij1GvT6ovtYTFWKgGiWWthYIaYrXF3hEqNY5VtxG3ax7Te_O0OcehOSiI_m7S8r95KpbfDL80_wwy
Secret: EONq5SmhrtyM1qME2NnrZyzh6eY176I_QiTioC1SCBEd4ADoRQvx33iZBnJ34PDZ7bgsIiprrCfbDzBD';
    private $client_secret = 'EONq5SmhrtyM1qME2NnrZyzh6eY176I_QiTioC1SCBEd4ADoRQvx33iZBnJ34PDZ7bgsIiprrCfbDzBD';
    private $redirect_uri  = 'http://api.sendinvoice.co/paypalcon/callback';

    public function connect()
    {
        $query = http_build_query([
            'client_id'     => $this->client_id,
            'response_type' => 'code',
            'scope'         => 'openid profile https://uri.paypal.com/services/paypalattributes https://uri.paypal.com/services/invoicing',
            'redirect_uri'  => $this->redirect_uri,
        ]);

        // return redirect()->to("https://www.sandbox.paypal.com/signin/authorize?$query");
        return redirect()->to("https://www.paypal.com/signin/authorize?$query");
    }

    public function callback()
    {
        $code = $this->request->getVar('code');

        if (!$code) {
            return "❌ Authorization failed. No code received.";
        }

        $client = new Client();

        // $purl = "https://api.sandbox.paypal.com/v1/oauth2/token";
        $purl = "https://api.paypal.com/v1/oauth2/token";

        $response = $client->post($purl, [
            'auth' => [$this->client_id, $this->client_secret],
            'form_params' => [
                'grant_type' => 'authorization_code',
                'code'       => $code,
                'redirect_uri' => $this->redirect_uri,
            ]
        ]);

        
        $data = json_decode($response->getBody(), true);

        // Tokens from PayPal
        $access_token  = $data['access_token'] ?? null;
        $refresh_token = $data['refresh_token'] ?? null;

        // ✅ Store tokens in your DB for this user
        return "✅ PayPal connected! Access Token: " . $access_token;
    }
}
