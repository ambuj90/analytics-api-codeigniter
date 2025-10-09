<?php

namespace Config;

class QuickBooks
{
    public $clientId = 'ABZqPKHHN2IP9YoG68WisrfqGFO3HPk5ZbYnaFZBJCOhm9yv1R';
    public $clientSecret = 'HRkEn6eDYiXgOXSFvSxbKAxgpqngW804zghgHOLu';
    // public $redirectUri = 'http://localhost/my_projects/InvoicingAiTool/AiInvoiceWeb/quickbooks/callback';
    
    public $redirectUri = "https://app.itsinvoice.com/quickbooks/callback";
    public $environment = 'production'; // Use 'production' for live
}
