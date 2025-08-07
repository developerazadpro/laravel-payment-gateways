<?php

namespace App\Http\Controllers\Gateways;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalPaymentController extends Controller
{
    protected $provider;

    public function __construct()
    {
        $this->provider = new PayPalClient();
        $this->provider->setApiCredentials(config('paypal'));
        $this->provider->getAccessToken();
    }

    public function index()
    {
        return view('gateways.paypal.index');
    }

    public function createTransaction(Request $request)
    {
        $order = $this->provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('paypal.success'),
                "cancel_url" => route('paypal.cancel'),
            ],
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $request->amount ?? "10.00",
                    ]
                ]
            ]
        ]);

        if (isset($order['id']) && $order['status'] === 'CREATED') {
            foreach ($order['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect()->away($link['href']);
                }
            }
        }

        return redirect()->route('gateways.paypal.cancel')->with('error', 'Something went wrong.');

    }

    public function successTransaction(Request $request)
    {
        $response = $this->provider->capturePaymentOrder($request->token);

        if (isset($response['status']) && $response['status'] === 'COMPLETED') {
            // TODO: Store transaction in DB, update user/order status etc.
            return view('gateways.paypal.success', compact('response'));
        }

        return redirect()->route('gateways.paypal.cancel')->with('error', 'Payment not successful.');
    }

    public function cancelTransaction()
    {
        return view('gateways.paypal.cancel');
    }
}
