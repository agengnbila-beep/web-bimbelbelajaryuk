<!DOCTYPE html>
<html>

<head>
    <style>
        @page {
            margin: 25px 25px 35px 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 8px;
        }

        .header h1 {
            font-size: 16px;
            margin: 0;
            text-transform: uppercase;
        }

        .header p {
            font-size: 10px;
            margin: 2px 0 0 0;
        }

        .meta {
            font-size: 10px;
            margin-top: 6px;
            margin-bottom: 4px;
        }

        .meta table {
            width: 100%;
        }

        .meta td {
            padding: 2px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        th,
        td {
            border: 0.7px solid #000;
            padding: 4px 6px;
        }

        thead th {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .text-center {
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 1px 6px;
            font-size: 9px;
            border-radius: 10px;
            border: 0.5px solid transparent;
        }

        .badge-aktif {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }

        .badge-nonaktif {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
    </style>

    <link rel="icon" type="image/png" href="{{ asset('bimbel.png') }}">
    <meta charset="utf-8">
    <title>Laporan Data Siswa Bimbel Belajar Yuk</title>
</head>

<body>
    <div class="header">
        <h1>Laporan Data Siswa</h1>
        <h1>Bimbel Belajar Yuk Jambi</h1>
    </div>

    {{-- Info kecil di atas tabel --}}
    <div class="meta">
        @php
            $tglMulai = request('tgl_mulai');
            $tglSelesai = request('tgl_selesai');

            $rangeText = '-';
            if ($tglMulai && $tglSelesai) {
                $rangeText =
                    \Carbon\Carbon::parse($tglMulai)->format('d-m-Y') .
                    ' s/d ' .
                    \Carbon\Carbon::parse($tglSelesai)->format('d-m-Y');
            } elseif ($tglMulai) {
                $rangeText = 'Mulai ' . \Carbon\Carbon::parse($tglMulai)->format('d-m-Y');
            } elseif ($tglSelesai) {
                $rangeText = 'Sampai ' . \Carbon\Carbon::parse($tglSelesai)->format('d-m-Y');
            }
        @endphp

        <table>
            <tr>
                <td>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</td>
                <td style="text-align:right;">Total Siswa: {{ count($siswas) }}</td>
            </tr>
            <tr>
                <td colspan="2">
                    Rentang Tanggal Mendaftar: <strong>{{ $rangeText }}</strong>
                </td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 26%">Nama Siswa</th>
                <th style="width: 16%">No Handphone</th>
                <th style="width: 16%">Tanggal Mendaftar</th>
                <th style="width: 12%">Kategori</th>
                <th style="width: 15%">Hari &amp; Jam Bimbel</th>
                <th style="width: 10%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($siswas as $i => $siswa)
                @php
                    $namaKategori = $siswa->kategori_program ?: '-';
                    $hari = $siswa->hari_bimbel ? ucfirst($siswa->hari_bimbel) : '-';
                    $jam = $siswa->jam_mulai ? \Carbon\Carbon::parse($siswa->jam_mulai)->format('H:i') : '00:00';

                    $noHp = optional($siswa->pendaftaran)->no_hp ?? '-';

                    // ✅ tanggal mendaftar (pendaftaran.created_at)
                    $tglMendaftar = optional($siswa->pendaftaran)->created_at
                        ? \Carbon\Carbon::parse(optional($siswa->pendaftaran)->created_at)->format('d-m-Y H:i')
                        : '-';

                    $status = strtolower($siswa->status_siswa ?? '');
                    $badgeClass = $status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif';
                @endphp

                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $siswa->nama_lengkap }}</td>
                    <td>{{ $noHp }}</td>
                    <td class="text-center">{{ $tglMendaftar }}</td>
                    <td>{{ $namaKategori }}</td>
                    <td>{{ $hari }}, {{ $jam }} WIB</td>
                    <td class="text-center">
                        <span class="badge {{ $badgeClass }}">
                            {{ ucfirst($siswa->status_siswa) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
