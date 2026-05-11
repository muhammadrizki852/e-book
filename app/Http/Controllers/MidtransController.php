<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Snap;
use App\Models\TransactionActivity;

class MidtransController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = false;
    }

    public function createQris(Request $request)
    {
        // Buatkan logika untuk membuat transaksi lewat QR
        // Contoh:
        $transaction = \Midtrans\Snap::create([
            'transaction_details' => [
                'order_id' => '123',
                'gross_amount' => 50000,
                'item_name' => 'Ebook',
                'description' => 'Pembelian ebook',
                'expiry_date' => date('Y-m-d', strtotime('+1 day')),
            ],
            'customer_details' => [
                'first_name' => 'John',
                'email' => 'john@example.com',
                'phone' => '081234567890',
            ],
            'callback_url' => route('midtrans.callback'),
        ]);

        return view('qr-payment', ['transaction' => $transaction]);
    }

    public function createVA(Request $request)
    {
        // Buatkan logika untuk membuat transaksi lewat VA
        // Contoh:
        $transaction = \Midtrans\Snap::create([
            'transaction_details' => [
                'order_id' => '123',
                'gross_amount' => 50000,
                'item_name' => 'Ebook',
                'description' => 'Pembelian ebook',
                'expiry_date' => date('Y-m-d', strtotime('+1 day')),
            ],
            'customer_details' => [
                'first_name' => 'John',
                'email' => 'john@example.com',
                'phone' => '081234567890',
            ],
            'callback_url' => route('midtrans.callback'),
        ]);

        return view('va-payment', ['transaction' => $transaction]);
    }

    public function callback(Request $request)
    {
        // Buatkan logika untuk menangani callback dari Midtrans
        // Contoh:
        $response = Snap::verifResponse($request->server['HTTP_X_MIDTRANS_REQUEST_ID'], $request->body);
        $transaction = $response->transaction;

        if ($response->status_code == 200) {
            // Transaksi berhasil
            // Lakukan logika untuk menyimpan status pembayaran ke database
            // Contoh:
            $transactionActivity = new TransactionActivity();
            $transactionActivity->user_id = $response->transaction->customer_details->email;
            $transactionActivity->ebook_id = $response->transaction->transaction_details->item_name;
            $transactionActivity->status = 'success';
            $transactionActivity->save();
        } else {
            // Transaksi gagal
            // Lakukan logika untuk menyimpan status pembayaran ke database
            // Contoh:
            $transactionActivity = new TransactionActivity();
            $transactionActivity->user_id = $response->transaction->customer_details->email;
            $transactionActivity->ebook_id = $response->transaction->transaction_details->item_name;
            $transactionActivity->status = 'failed';
            $transactionActivity->save();
        }

        return response()->json([
            'message' => 'Payment success'
        ]);
    }
}