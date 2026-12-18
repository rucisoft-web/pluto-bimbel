<?php

namespace App\Services\Payments;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Penyedia simulasi khusus demo/sandbox. Tidak memproses uang sungguhan. */
class SimulatedProvider implements PaymentProvider
{
    public function code(): string
    {
        return 'simulasi';
    }

    public function createCharge(Order $order): array
    {
        return ['provider_ref' => 'SIM-'.Str::upper(Str::random(10)), 'pay_url' => url('/bayar/'.$order->id)];
    }

    public static function sign(string $body): string
    {
        return hash_hmac('sha256', $body, (string) config('bimbel.payment_webhook_secret'));
    }

    public function verifyWebhook(Request $request): bool
    {
        $sig = (string) $request->header('X-Pluto-Signature');
        $ts = (int) $request->header('X-Pluto-Timestamp');
        if (! $sig || abs(time() - $ts) > 600) {
            return false; // batas waktu pesan
        }

        return hash_equals(self::sign($ts.'.'.$request->getContent()), $sig);
    }

    public function parseWebhook(array $payload): array
    {
        return ['event_id' => (string) ($payload['event_id'] ?? ''), 'type' => (string) ($payload['type'] ?? ''), 'order_number' => (string) ($payload['order_number'] ?? ''), 'amount' => (int) ($payload['amount'] ?? 0)];
    }

    /** Membuat body+header webhook bertanda tangan (dipakai halaman bayar simulasi, seeder, dan tes). */
    public static function buildWebhook(string $eventId, string $type, Order $order): array
    {
        $body = json_encode(['event_id' => $eventId, 'type' => $type, 'order_number' => $order->number, 'amount' => $order->total_minor]);
        $ts = time();

        return [$body, ['X-Pluto-Timestamp' => (string) $ts, 'X-Pluto-Signature' => self::sign($ts.'.'.$body), 'Content-Type' => 'application/json']];
    }
}
