<?php

namespace Config;

use CodeIgniter\Config\AutoloadConfig;

class Autoload extends AutoloadConfig
{
   
    public $psr4 = [
        'Config'      => APPPATH . 'Config',
        APP_NAMESPACE => APPPATH,
        'App'         => APPPATH,
        'Stripe'      => ROOTPATH . 'vendor/stripe/stripe-php/src/',
    ];
    public $classmap = [];

    public $files = [];

    public $helpers = [];
}
