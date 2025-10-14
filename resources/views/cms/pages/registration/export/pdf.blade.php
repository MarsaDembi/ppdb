<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ $title }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 20px;
        }
        body {
            font-size: 11px;
            margin: 0;
            padding: 0;
        }
        .table-responsive {
            width: 100%;
            overflow-x: visible;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            /* min-width: 900px;  Hapus agar menyesuaikan */
            table-layout: auto;
            word-break: break-word;
            font-size: 10px;
        }
        th, td {
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
            word-break: break-word;
        }
        thead {
            background: #f2f2f2;
        }
        tr:nth-child(even) td {
            background: #f9f9f9;
        }
        tr:nth-child(odd) td {
            background: #fff;
        }
        th {
            background: #e0e0e0;
        }
        .text-center {
            text-align: center;
        }
        /* Optional: Kurangi padding jika masih terpotong */
        /* Responsive untuk PDF tidak diperlukan */
    </style>
</head>

<body>
    <h1 class="text-center">{{ $title }}</h1>
    <p>Tanggal: {{ $date }}</p>
    <div class="table-responsive">
        <table border="1" cellspacing="0" cellpadding="5">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Registrasi</th>
                    <th>Nama</th>
                    <th>Program</th>
                    <th>Status</th>
                    <th>NISN</th>
                    <th>NIK</th>
                    <th>Jenis Kelamin</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th>Nama Ayah</th>
                    <th>Nama Ibu</th>
                    <th>No Telepon</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                @if ($datas->count() < 1)
                    <tr>
                        <td colspan="15" class="text-center">Tidak ada data</td>
                    </tr>
                @else
                    @foreach ($datas as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $data->registration_number }}</td>
                            <td>{{ $data->user->name }}</td>
                            <td>{{ $data->user->profile->program == 'a' ? 'Paket A' : ($data->user->profile->program == 'b' ? 'Paket B' : 'Paket C') }}</td>
                            <td>{{ $data->status == 'pending' ? 'Pending' : ($data->status == 'accepted' ? 'Diterima' : 'Ditolak') }}</td>
                            <td>{{ $data->user->profile->nisn }}</td>
                            <td>{{ $data->user->profile->nik }}</td>
                            <td>{{ $data->user->profile->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $data->user->profile->birth_place }}</td>
                            <td>{{ $data->user->profile->birth_date }}</td>
                            <td>{{ $data->user->profile->address }}</td>
                            <td>{{ $data->user->profile->father_name }}</td>
                            <td>{{ $data->user->profile->mother_name }}</td>
                            <td>{{ $data->user->profile->phone_number }}</td>
                            <td>{{ $data->user->email }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</body>

</html>
