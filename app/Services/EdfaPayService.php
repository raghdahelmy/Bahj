<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;

class EdfaPayService
{
    public function initiatePayment(Payment $payment)
    {
        $user = $payment->user;
        $payerIp = request()->ip();

        $merchantId  = trim(env('EDFA_PAY_MERCHANT_KEY'));
        $password    = trim(env('EDFA_PAY_PASSWORD'));
        $callbackUrl = trim(env('EDFAPAY_CALLBACK_URL'));
        $currency    = 'SAR';
        $amount      = number_format($payment->amount, 2, '.', '');
        $orderId     = $payment->id;
        $description = 'Payment #' . $payment->id;

        // 🔒 إنشاء الهاش
        $hashInput = strtoupper($orderId . $amount . $currency . $description . $password);
        $hash = sha1(md5($hashInput));

        $payload = [
            'action'            => 'SALE',
            'merchant_id'       => $merchantId,
            'order_id'          => $orderId,
            'order_amount'      => $amount,
            'order_currency'    => $currency,
            'order_description' => $description,
            'req_token'         => 'N',
            'auth'              => 'N',
            'payer_first_name'  => explode(' ', $user->name)[0] ?? 'Customer',
            'payer_last_name'   => explode(' ', $user->name)[1] ?? 'User',
            'payer_email'       => $user->email ?? 'noemail@example.com',
            'payer_phone'       => $user->phone ?? '0000000000',
            'payer_country'     => 'SA',
            'payer_city'        => 'Riyadh',
            'payer_ip'          => $payerIp,
            'callback_url'      => $callbackUrl,  // السيرفر يرجع هنا  
             'term_url_3ds'        => env('EDFAPAY_RETURN_URL'), // العميل يرجع
            'hash'              => $hash,
        ];

        try {
            Log::info('📤 Sending EdfaPay Request:', $payload);

            $response = Http::asForm()->post(env('EDFAPAY_PAYMENT_URL'), $payload);

            Log::info('📥 EdfaPay Response:', $response->json() ?? []);

            if ($response->successful() && isset($response['redirect_url'])) {
                $payment->update([
                    'status' => 'pending',
                    'meta' => json_encode($response->json(), JSON_UNESCAPED_UNICODE),
                ]);
                return $response['redirect_url'];
            }

            $payment->update(['status' => 'failed']);
            return null;

        } catch (\Throwable $e) {
            Log::error('❌ EdfaPay Exception: ' . $e->getMessage());
            $payment->update(['status' => 'failed']);
            return null;
        }
    }
}
