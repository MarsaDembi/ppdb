@extends('cms.layouts.main', ['title' => 'Pembayaran'])

@section('content')
    <div class="page-header">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="mb-0 font-medium">Pembayaran Biaya Pendaftaran</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item" aria-current="page">Pembayaran</li>
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7">

            {{-- ── Status Pembayaran ───────────────────────────────────────── --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Status Pembayaran</h5>
                </div>
                <div class="card-body">
                    @if ($registration->payment_status === 'paid')
                        {{-- Sudah Lunas --}}
                        <div class="flex items-center gap-3 p-3 bg-success-50 rounded-lg border border-success-200">
                            <i class="feather icon-check-circle text-success-500 text-[32px]"></i>
                            <div>
                                <p class="font-semibold text-success-700 text-lg">Pembayaran Lunas ✓</p>
                                <p class="text-muted text-sm">
                                    Dibayar pada:
                                    {{ $payment && $payment->paid_at ? $payment->paid_at->format('d M Y, H:i') : '-' }}
                                </p>
                                @if ($payment && $payment->payment_type)
                                    <p class="text-muted text-sm">
                                        Metode: <span class="font-semibold text-uppercase">{{ str_replace('_', ' ', $payment->payment_type) }}</span>
                                        @if ($payment->bank) via <strong>{{ strtoupper($payment->bank) }}</strong> @endif
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('file.index') }}" class="btn btn-primary">
                                <i class="feather icon-upload mr-1"></i> Lanjut Upload Berkas
                            </a>
                        </div>

                    @elseif ($payment && $payment->status === 'pending')
                        {{-- Menunggu Pembayaran --}}
                        <div class="flex items-center gap-3 p-3 bg-warning-50 rounded-lg border border-warning-200">
                            <i class="feather icon-clock text-warning-500 text-[32px]"></i>
                            <div>
                                <p class="font-semibold text-warning-700 text-lg">Menunggu Pembayaran</p>
                                <p class="text-muted text-sm">Silakan selesaikan pembayaran sesuai metode yang dipilih.</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button id="btn-pay" class="btn btn-warning" onclick="openSnap()">
                                <i class="feather icon-credit-card mr-1"></i> Lanjutkan Pembayaran
                            </button>
                        </div>

                    @else
                        {{-- Belum Bayar --}}
                        <div class="flex items-center gap-3 p-3 bg-info-50 rounded-lg border border-info-200">
                            <i class="feather icon-info text-info-500 text-[32px]"></i>
                            <div>
                                <p class="font-semibold text-info-700 text-lg">Belum Melakukan Pembayaran</p>
                                <p class="text-muted text-sm">Lakukan pembayaran biaya pendaftaran untuk melanjutkan proses PPDB.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ── Rincian Pembayaran ──────────────────────────────────────── --}}
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Rincian Biaya</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <td class="text-muted">Nomor Pendaftaran</td>
                                <td class="font-semibold">{{ $registration->registration_number }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Biaya Pendaftaran</td>
                                <td class="font-semibold text-primary">
                                    Rp {{ number_format($registrationFee, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Status Pembayaran</td>
                                <td>
                                    @php
                                        $pStatus = $registration->payment_status;
                                        $badge = match($pStatus) {
                                            'paid'    => ['success', 'Lunas'],
                                            'pending' => ['warning', 'Pending'],
                                            default   => ['secondary', 'Belum Bayar'],
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badge[0] }}">{{ $badge[1] }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    @if ($registration->payment_status !== 'paid')
                        <hr>
                        @php
                            $midtransConfigured = !empty(config('midtrans.server_key')) && !str_contains(config('midtrans.server_key'), 'XXXX');
                        @endphp

                        @if (!$midtransConfigured)
                            <div class="alert alert-warning mb-3" role="alert">
                                <strong>Midtrans belum dikonfigurasi:</strong> Key Midtrans di <code>.env</code> masih placeholder.
                                Anda bisa mengisi <code>MIDTRANS_SERVER_KEY</code> &amp; <code>MIDTRANS_CLIENT_KEY</code> di <code>.env</code>,
                                atau gunakan tombol <strong>Simulasi Pembayaran</strong> di bawah untuk testing lokal.
                            </div>
                        @endif

                        <p class="text-muted text-sm mb-3">
                            Pembayaran dilakukan melalui <strong>Midtrans</strong> — mendukung Transfer Bank (BCA, BNI, BRI, Mandiri),
                            QRIS, GoPay, ShopeePay, dan lainnya.
                        </p>
                        <button id="btn-bayar" class="btn btn-primary btn-lg w-full" onclick="startPayment()">
                            <i class="feather icon-credit-card mr-2"></i>
                            Bayar Sekarang — Rp {{ number_format($registrationFee, 0, ',', '.') }}
                        </button>

                        @if (!config('midtrans.is_production'))
                            <form action="{{ route('payment.simulate') }}" method="POST" class="mt-2">
                                @csrf
                                <button type="submit" class="btn btn-outline-success w-full">
                                    <i class="feather icon-check-circle mr-2"></i>
                                    Simulasi Bayar Lunas (Mode Testing)
                                </button>
                            </form>
                        @endif

                        <div id="loading" class="text-center mt-3 hidden">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Memuat...</span>
                            </div>
                            <p class="text-muted text-sm mt-2">Menghubungi server pembayaran…</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- ── Panduan ─────────────────────────────────────────────────────── --}}
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Panduan Pembayaran</h5>
                </div>
                <div class="card-body">
                    <ol class="list-decimal list-inside space-y-2 text-sm text-muted">
                        <li>Klik tombol <strong>"Bayar Sekarang"</strong>.</li>
                        <li>Pilih metode pembayaran yang diinginkan (VA Bank, QRIS, GoPay, dll).</li>
                        <li>Ikuti instruksi yang muncul di jendela pembayaran.</li>
                        <li>Setelah berhasil, status akan otomatis diperbarui.</li>
                        <li>Lanjutkan ke halaman <strong>Upload Berkas</strong>.</li>
                    </ol>
                    <hr>
                    <p class="text-sm text-muted">
                        <i class="feather icon-shield text-success-500"></i>
                        Pembayaran dijamin aman oleh Midtrans & dienkripsi SSL.
                    </p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span class="badge bg-secondary">BCA VA</span>
                        <span class="badge bg-secondary">BNI VA</span>
                        <span class="badge bg-secondary">BRI VA</span>
                        <span class="badge bg-secondary">Mandiri</span>
                        <span class="badge bg-secondary">QRIS</span>
                        <span class="badge bg-secondary">GoPay</span>
                        <span class="badge bg-secondary">ShopeePay</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('custom-scripts')
{{-- Midtrans Snap.js --}}
@php
    $midtransUrl = config('midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
    $clientKey = config('midtrans.client_key');
@endphp
<script src="{{ $midtransUrl }}" data-client-key="{{ $clientKey }}"></script>

<script>
    // Jika ada snap_token dari sesi sebelumnya (status pending)
    @if ($payment && $payment->snap_token && $registration->payment_status !== 'paid')
    var existingSnapToken = "{{ $payment->snap_token }}";
    @else
    var existingSnapToken = null;
    @endif

    function startPayment() {
        const btn = document.getElementById('btn-bayar');
        const loading = document.getElementById('loading');

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        if (loading) loading.classList.remove('hidden');

        // Jika ada token lama, langsung pakai
        if (existingSnapToken) {
            openSnapWithToken(existingSnapToken);
            btn.disabled = false;
            btn.innerHTML = '<i class="feather icon-credit-card mr-2"></i>Bayar Sekarang';
            if (loading) loading.classList.add('hidden');
            return;
        }

        // Buat transaksi baru
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "{{ csrf_token() }}";

        fetch("{{ route('payment.create') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            }
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<i class="feather icon-credit-card mr-2"></i>Bayar Sekarang — Rp {{ number_format($registrationFee, 0, ',', '.') }}';
            if (loading) loading.classList.add('hidden');

            if (data.error) {
                alert(data.error);
                return;
            }
            existingSnapToken = data.snap_token;
            openSnapWithToken(data.snap_token);
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = '<i class="feather icon-credit-card mr-2"></i>Bayar Sekarang — Rp {{ number_format($registrationFee, 0, ',', '.') }}';
            if (loading) loading.classList.add('hidden');
            alert('Gagal menghubungi server. Silakan coba lagi.');
            console.error(err);
        });
    }

    function openSnap() {
        if (existingSnapToken) {
            openSnapWithToken(existingSnapToken);
        } else {
            startPayment();
        }
    }

    function openSnapWithToken(token) {
        if (typeof window.snap === 'undefined') {
            alert('Midtrans Snap.js belum termuat. Pastikan MIDTRANS_CLIENT_KEY di .env valid dan koneksi internet aktif, atau gunakan tombol Simulasi Bayar Lunas.');
            return;
        }
        window.snap.pay(token, {
            onSuccess: function(result) {
                // Kirim ke server untuk update status
                window.location.href = "{{ route('payment.finish') }}?order_id=" + result.order_id
                    + "&transaction_status=" + result.transaction_status
                    + "&payment_type=" + (result.payment_type || '');
            },
            onPending: function(result) {
                window.location.href = "{{ route('payment.finish') }}?order_id=" + result.order_id
                    + "&transaction_status=pending"
                    + "&payment_type=" + (result.payment_type || '');
            },
            onError: function(result) {
                window.location.href = "{{ route('payment.finish') }}?order_id=" + result.order_id
                    + "&transaction_status=failure";
            },
            onClose: function() {
                // User menutup popup tanpa bayar
                console.log('Snap ditutup tanpa pembayaran');
            }
        });
    }
</script>
@endpush
