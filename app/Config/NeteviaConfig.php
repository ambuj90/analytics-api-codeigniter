<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class NeteviaConfig extends BaseConfig
{
    public $apiBaseUrl = 'https://sandbox.netevia.com/'; // Change for production
    public $apiKey = 'YOUR_API_KEY';
    public $apiSecret = 'YOUR_API_SECRET';
}
