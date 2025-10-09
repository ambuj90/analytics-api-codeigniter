<?php

namespace App\Services;

use DateTime;
use Google_Client;
use Google_Service_Oauth2;


class GoogleService
{
    private $client;

    public function __construct()
    {
        $config = config('Google');

        $this->client = new Google_Client();
        $this->client->setClientId($config->clientID);
        $this->client->setClientSecret($config->clientSecret);
        $this->client->setRedirectUri($config->redirectUri);
        $this->client->setScopes($config->scopes);
        $this->client->setAccessType('offline'); // For refresh tokens
    }
    public function getAuthUrl()
    {
        return $this->client->createAuthUrl();
    }

    public function authenticate($code)
    {
        $this->client->fetchAccessTokenWithAuthCode($code);
        return $this->client->getAccessToken();
    }

    public function getClient()
    {
        return $this->client;
    }

    public function getUserInfo($token)
    {
        $this->client->setAccessToken($token);
        $oauth2 = new Google_Service_Oauth2($this->client);
        return $oauth2->userinfo->get();
    }
}
