<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    public function notifikasi(Request $request, MidtransService $midtrans)
    {
        $d = $request->all();

        $tandaTangan = hash(
            'sha512',
            ($d['order_id'] ?? '') . ($d['status_code'] ?? '') . ($d['gross_amount'] ?? '') . config('services.midtrans.server_key')
        );

        if (! hash_equals($tandaTangan, (string) ($d['signature_key'] ?? ''))) {
            return response()->json(['pesan' => 'Tanda tangan tidak valid'], 403);
        }

        $midtrans->sinkron(
            $d['order_id'],
            $d['transaction_status'] ?? '',
            $d['fraud_status'] ?? null,
            $d['payment_type'] ?? null,
        );

        return response()->json(['pesan' => 'OK']);
    }
}