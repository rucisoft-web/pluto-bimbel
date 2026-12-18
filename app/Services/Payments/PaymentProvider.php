<?php

namespace App\Services\Payments;

use App\Models\Order;
use Illuminate\Http\Request;

/** Antarmuka penyedia pembayaran yang dapat diganti (§11). Produksi menunggu pemilihan penyedia. */
interface PaymentProvider
{
    public function code(): string;

    /** Membuat sesi pembayaran; mengembalikan referensi dan URL bayar. */
    public function createCharge(Order $order): array;

    /** Memverifikasi tanda tangan webhook. */
    public function verifyWebhook(Request $request): bool;

    /** Menormalisasi payload webhook: [event_id, type(paid|failed|refunded), order_number, amount]. */
    public function parseWebhook(array $payload): array;
}
