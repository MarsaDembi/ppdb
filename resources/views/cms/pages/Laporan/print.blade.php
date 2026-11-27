<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Peserta {{ strtoupper($program ?? 'Semua Program') }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background: #f2f2f2; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: right; margin-bottom: 10px;">
        <button onclick="window.print()">🖨️ Print Sekarang</button>
    </div>

    <h3 style="text-align:center">
        Laporan Peserta Didik Baru 
        @if($program)
            (Paket {{ strtoupper($program) }})
        @else
            (Semua Program)
        @endif
    </h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Registrasi</th>
                <th>Nama</th>
                <th>Program</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($datas as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->registration_number }}</td>
                    <td>{{ $d->user->name ?? '-' }}</td>
                    <td>
                        @if ($d->user->profile->program == 'a') Paket A
                        @elseif ($d->user->profile->program == 'b') Paket B
                        @else Paket C
                        @endif
                    </td>
                    <td>{{ ucfirst($d->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada data peserta.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
