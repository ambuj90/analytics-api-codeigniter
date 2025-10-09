<?php

namespace Config;

class HubSpot
{
    public $clientId = '922709a5-7c77-4684-bdad-2ebf12ac61e6';
    public $clientSecret = 'dde32ad6-5019-4cb9-8f7b-708e36b258ab';
    // public $redirectUri = 'http://localhost/my_projects/InvoicingAiTool/AiInvoiceWeb/hubspot/callback'; // Replace with your callback URL
    public $scopes = 'contacts crm.lists crm.objects.contacts';
    public $redirectUri = "https://itsinvoice.com/AiInvoiceWeb/hubspot/callback";
    public $baseAuthUrl = 'https://app.hubspot.com/oauth/authorize';
    public $tokenUrl = 'https://api.hubapi.com/oauth/v1/token';
}
