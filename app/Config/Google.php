<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Google extends BaseConfig
{
    public $clientID = '633434496873-rps9cactg5vs091g71ira6v4pui1mmiu.apps.googleusercontent.com';
    public $clientSecret = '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';
    // public $redirectUri = 'http://localhost/my_projects/WebBuilder/callback';
    public $redirectUri = 'https://api.sendinvoice.co/google/auth/callback';
    public $scopes = ['email', 'profile'];
}
