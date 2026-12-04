# Analytics SaaS: CodeIgniter 4 REST API

The backend for a **website-analytics and appointment-booking SaaS** (frontend: [PlausibleFront](https://github.com/ambuj90/PlausibleFront)). It's a PHP / CodeIgniter 4 REST API covering authentication, membership plans and payments, analytics reports, AI chat and notifications.

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter_4-EF4223?logo=codeigniter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Stripe](https://img.shields.io/badge/Stripe-635BFF?logo=stripe&logoColor=white)
![PayPal](https://img.shields.io/badge/PayPal-00457C?logo=paypal&logoColor=white)
![OpenAI](https://img.shields.io/badge/OpenAI-412991?logo=openai&logoColor=white)

## What it does

| Area | Controllers / routes |
| --- | --- |
| **Auth and users** | `admin_apis/register_now`, `login_now`, `forgot_now`, `change_pass_now`, `ver_email`, `profile_up_now`, `get_users`, plus Google login (`GoogleLoginController`) |
| **Plans and payments** | `Plancon`, `admin_apis/purchase_plan`, Stripe Checkout (`stripe/redirectToPaymentGateway`, `handlePaymentResponse`, `cancelPayment`) and Stripe / PayPal connect callbacks |
| **Analytics** | `Analyticscon`, `web/report/:site/:range` reports and a dashboard summary |
| **AI chat** | `Chatcon`: conversations and messages, with replies generated through the OpenAI Chat Completions API |
| **Notifications and files** | `get_noties`, `file_upload` |

## Architecture

```mermaid
flowchart LR
  FE[Vue 3 dashboard] -->|REST| CI[CodeIgniter 4 controllers]
  CI --> DB[(MySQL)]
  CI --> ST[Stripe]
  CI --> PP[PayPal]
  CI --> OA[OpenAI]
  CI --> GA[Google OAuth]
```

## Setup

```bash
composer install       # vendor/ is also committed
# edit .env: database.*, app.baseURL and your API keys
php spark serve        # http://localhost:8080
```

> Keep every key (Stripe, PayPal, OpenAI, Google) in `.env`, never in controllers.

Built on the [CodeIgniter 4](https://codeigniter.com) framework (MIT).

---

Backend built by [Ambuj Sharma](https://ambujsharma.com)
