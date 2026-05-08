<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;


class PaymentController extends Controller
{
    public function prosesPembayaran(Request $request)
    {

        $total = $request->input('total_harga');
        if (!$total) {
        return response()->json(['status' => 'error', 'message' => 'Data total_harga tidak diterima Laravel'], 400);
    }

    
    
        try {
            Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            Config::$isProduction = false;
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => 'ORDER-' . time(),
                    'gross_amount' => (int) $request->total_harga,
                ],
            ];

            $snapToken = Snap::getSnapToken($params);
            return response()->json(['status' => 'success', 'snap_token' => $snapToken], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}
            
}