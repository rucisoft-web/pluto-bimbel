<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentWebhookController extends Controller
{
    public function __invoke(Request $request, BillingService $billing)
    {
        $r = $billing->handleWebhook($request);
        $ok = $r['status'] < 300;

        return response()->json($ok ? ['outcome' => $r['outcome']] : ['code' => strtoupper($r['outcome']), 'message' => 'Webhook ditolak: '.$r['outcome'], 'field_errors' => [], 'request_id' => (string) Str::ulid()], $r['status']);
    }
}
