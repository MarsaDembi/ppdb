<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;

class PaymentController extends Controller
{
    /**
     * Halaman utama pembayaran user
     */
    public function index()
    {
        $user = Auth::user();
        $registration = Registration::with(['payment'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Ambil pembayaran terakhir
        $payment = Payment::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->first();

        $registrationFee = config('midtrans.registration_fee', 150000);

        return view('cms.pages.payment.index', compact('registration', 'payment', 'registrationFee'));
    }

    /**
     * Buat transaksi baru & ambil Snap Token dari Midtrans
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $registration = Registration::where('user_id', $user->id)->firstOrFail();

        // Jika sudah bayar, tolak
        if ($registration->payment_status === 'paid') {
            Alert::info('Info', 'Pembayaran sudah lunas.');
            return redirect()->route('payment.index');
        }

        $amount = (int) config('midtrans.registration_fee', 150000);
        $serverKey = config('midtrans.server_key');

        if (empty($serverKey) || str_contains($serverKey, 'XXXX')) {
            return response()->json([
                'error' => 'MIDTRANS_SERVER_KEY belum dikonfigurasi di file .env. Silakan isi key Midtrans Sandbox/Production Anda, atau gunakan tombol Simulasi Pembayaran untuk testing lokal.'
            ], 422);
        }

        // Buat order ID unik
        $orderId = 'PPDB-' . $registration->registration_number . '-' . time();

        try {
            // Hapus payment pending lama jika ada
            Payment::where('user_id', $user->id)
                ->where('status', 'pending')
                ->delete();

            // Simpan payment baru
            $payment = Payment::create([
                'user_id'         => $user->id,
                'registration_id' => $registration->id,
                'order_id'        => $orderId,
                'amount'          => $amount,
                'status'          => 'pending',
            ]);

            // Request Snap Token ke Midtrans
            $snapToken = $this->getMidtransSnapToken($payment, $user, $amount);

            // Simpan token
            $payment->update(['snap_token' => $snapToken]);

            return response()->json([
                'snap_token' => $snapToken,
                'order_id'   => $orderId,
                'client_key' => config('midtrans.client_key'),
            ]);

        } catch (\Throwable $th) {
            Log::error('Midtrans create payment error: ' . $th->getMessage());
            return response()->json(['error' => 'Gagal membuat transaksi: ' . $th->getMessage()], 500);
        }
    }

    /**
     * Callback dari Snap.js setelah pembayaran berhasil/gagal di frontend
     * (bukan webhook server-to-server)
     */
    public function finish(Request $request)
    {
        $orderId       = $request->input('order_id');
        $status        = $request->input('transaction_status');
        $paymentType   = $request->input('payment_type');

        $payment = Payment::where('order_id', $orderId)->first();

        if (!$payment) {
            Alert::error('Error', 'Data pembayaran tidak ditemukan.');
            return redirect()->route('payment.index');
        }

        // Status dari Snap callback
        if (in_array($status, ['settlement', 'capture'])) {
            $this->markAsPaid($payment, $request->all());
            Alert::success('Berhasil', 'Pembayaran berhasil! Silakan upload berkas persyaratan.');
            return redirect()->route('file.index');
        } elseif ($status === 'pending') {
            Alert::warning('Menunggu', 'Pembayaran sedang diproses. Silakan selesaikan pembayaran sesuai instruksi.');
            return redirect()->route('payment.index');
        } else {
            $payment->update(['status' => $status ?? 'failure']);
            Alert::error('Gagal', 'Pembayaran tidak berhasil. Silakan coba lagi.');
            return redirect()->route('payment.index');
        }
    }

    /**
     * Simulasi pembayaran untuk testing lokal saat key Midtrans belum diisi
     */
    public function simulate(Request $request)
    {
        if (config('midtrans.is_production')) {
            abort(403, 'Simulasi tidak tersedia di mode production.');
        }

        $user = Auth::user();
        $registration = Registration::where('user_id', $user->id)->firstOrFail();

        if ($registration->payment_status === 'paid') {
            Alert::info('Info', 'Pembayaran sudah lunas.');
            return redirect()->route('payment.index');
        }

        $amount = (int) config('midtrans.registration_fee', 150000);
        $orderId = 'SIM-PPDB-' . $registration->registration_number . '-' . time();

        DB::transaction(function () use ($user, $registration, $amount, $orderId) {
            Payment::where('user_id', $user->id)
                ->where('status', 'pending')
                ->delete();

            Payment::create([
                'user_id' => $user->id,
                'registration_id' => $registration->id,
                'order_id' => $orderId,
                'amount' => $amount,
                'status' => 'settlement',
                'payment_type' => 'simulasi_lokal',
                'paid_at' => now(),
            ]);

            $registration->update(['payment_status' => 'paid']);
        });

        Alert::success('Berhasil', 'Simulasi pembayaran berhasil! Silakan upload berkas persyaratan.');
        return redirect()->route('file.index');
    }

    /**
     * Webhook / Server Notification dari Midtrans (otomatis, tanpa user action)
     * Route harus dikecualikan dari CSRF: routes/web.php atau VerifyCsrfToken middleware
     */
    public function notification(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $data      = $request->all();

        // Verifikasi signature Midtrans
        $signatureKey = $data['order_id'] . $data['status_code'] . $data['gross_amount'] . $serverKey;
        $signature    = hash('sha512', $signatureKey);

        if ($signature !== $data['signature_key']) {
            Log::warning('Midtrans: invalid signature for order ' . ($data['order_id'] ?? 'unknown'));
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $payment = Payment::where('order_id', $data['order_id'])->first();

        if (!$payment) {
            Log::warning('Midtrans: payment not found for order ' . $data['order_id']);
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $transactionStatus = $data['transaction_status'];
        $fraudStatus       = $data['fraud_status'] ?? null;

        Log::info('Midtrans notification: order=' . $data['order_id'] . ' status=' . $transactionStatus);

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $payment->update(['status' => 'capture', 'midtrans_response' => $data]);
            } elseif ($fraudStatus === 'accept') {
                $this->markAsPaid($payment, $data);
            }
        } elseif ($transactionStatus === 'settlement') {
            $this->markAsPaid($payment, $data);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $payment->update([
                'status'            => $transactionStatus,
                'midtrans_response' => $data,
            ]);
        } elseif ($transactionStatus === 'pending') {
            $payment->update([
                'status'            => 'pending',
                'payment_type'      => $data['payment_type'] ?? null,
                'va_number'         => $this->extractVaNumber($data),
                'bank'              => $data['va_numbers'][0]['bank'] ?? ($data['permata_va_number'] ? 'permata' : null),
                'midtrans_response' => $data,
            ]);
        }

        return response()->json(['message' => 'OK']);
    }

    // ─────────────────────────── Helper Methods ───────────────────────────

    /**
     * Tandai pembayaran sebagai lunas & update registration
     */
    private function markAsPaid(Payment $payment, array $data): void
    {
        DB::transaction(function () use ($payment, $data) {
            $payment->update([
                'status'            => $data['transaction_status'] ?? 'settlement',
                'payment_type'      => $data['payment_type'] ?? null,
                'transaction_id'    => $data['transaction_id'] ?? null,
                'va_number'         => $this->extractVaNumber($data),
                'bank'              => $data['va_numbers'][0]['bank'] ?? null,
                'paid_at'           => now(),
                'midtrans_response' => $data,
            ]);

            // Update payment_status di tabel registrations
            Registration::where('id', $payment->registration_id)
                ->update(['payment_status' => 'paid']);
        });
    }

    /**
     * Ekstrak nomor Virtual Account dari respons Midtrans
     */
    private function extractVaNumber(array $data): ?string
    {
        if (!empty($data['va_numbers']) && is_array($data['va_numbers'])) {
            return $data['va_numbers'][0]['va_number'] ?? null;
        }
        if (!empty($data['permata_va_number'])) {
            return $data['permata_va_number'];
        }
        if (!empty($data['bill_key'])) {
            return $data['bill_key'];
        }
        return null;
    }

    /**
     * Minta Snap Token dari Midtrans API
     */
    private function getMidtransSnapToken(Payment $payment, $user, int $amount): string
    {
        $serverKey = config('midtrans.server_key');
        $isProduction = config('midtrans.is_production', false);
        $baseUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $profile = $user->profile;

        $payload = [
            'transaction_details' => [
                'order_id'     => $payment->order_id,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
                'phone'      => $profile->phone ?? '',
            ],
            'item_details' => [
                [
                    'id'       => 'PPDB-FEE',
                    'price'    => $amount,
                    'quantity' => 1,
                    'name'     => 'Biaya Pendaftaran PPDB',
                ],
            ],
            'enabled_payments' => [
                'bca_va', 'bni_va', 'bri_va', 'mandiri_clickpay',
                'permata_va', 'other_va', 'gopay', 'shopeepay', 'qris',
            ],
            'callbacks' => [
                'finish' => route('payment.finish'),
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->connectTimeout(8)
            ->timeout(15)
            ->post($baseUrl, $payload);

        if ($response->failed()) {
            Log::error('Midtrans Snap error: ' . $response->body());
            throw new \RuntimeException('Gagal menghubungi Midtrans: ' . $response->body());
        }

        return $response->json('token');
    }
}
