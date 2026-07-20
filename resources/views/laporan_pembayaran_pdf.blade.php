<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Pembayaran Bimbel Belajar Yuk</title>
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

        .text-right {
            text-align: right;
        }

        .badge {
            display: inline-block;
            padding: 1px 6px;
            font-size: 9px;
            border-radius: 10px;
            border: 0.5px solid transparent;
        }

        .badge-diterima {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }

        .badge-pending {
            background: #fff3cd;
            border-color: #ffc107;
            color: #856404;
        }

        .badge-ditolak {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Laporan Pembayaran</h1>
        <h1>Bimbel Belajar Yuk</h1>
        <p>Rekap transaksi pembayaran siswa bimbel</p>
    </div>

    @php
        $tanggalAwal = request('tanggal_awal');
        $tanggalAkhir = request('tanggal_akhir');
        $bulan = request('bulan');
        $statusReq = request('status');

        $rangeText = '-';
        if ($tanggalAwal && $tanggalAkhir) {
            $rangeText =
                \Carbon\Carbon::parse($tanggalAwal)->format('d-m-Y') .
                ' s/d ' .
                \Carbon\Carbon::parse($tanggalAkhir)->format('d-m-Y');
        } elseif ($tanggalAwal) {
            $rangeText = 'Mulai ' . \Carbon\Carbon::parse($tanggalAwal)->format('d-m-Y');
        } elseif ($tanggalAkhir) {
            $rangeText = 'Sampai ' . \Carbon\Carbon::parse($tanggalAkhir)->format('d-m-Y');
        }

        $bulanText = $bulan ? \Carbon\Carbon::create()->month((int) $bulan)->translatedFormat('F') : '-';
        $statusText = $statusReq ?: '-';
    @endphp

    <div class="meta">
        <table>
            <tr>
                <td>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</td>
                <td style="text-align:right;">Total Transaksi: {{ count($pembayarans) }}</td>
            </tr>

            {{-- ✅ tampilkan hasil filter --}}
            <tr>
                <td colspan="2">
                    Filter:
                    Status <strong>{{ $statusText }}</strong>,
                    Bulan <strong>{{ $bulanText }}</strong>,
                    Rentang Tanggal <strong>{{ $rangeText }}</strong>
                </td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:15%">Tanggal</th>
                <th style="width:25%">Nama Siswa</th>
                <th style="width:17%">Program</th>
                <th style="width:15%">Total Bayar</th>
                <th style="width:10%">Metode</th>
                <th style="width:5%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pembayarans as $i => $p)
                @php
                    $pendaftaran = $p->pendaftaran;
                    $siswa = optional($pendaftaran)->siswa;
                    $user = optional($pendaftaran)->user;
                    $kategori = optional($pendaftaran)->kategori;

                    $namaSiswa = optional($siswa)->nama_lengkap ?? (optional($user)->name ?? '-');

                    $program =
                        optional($kategori)->nama ??
                        (optional($kategori)->nama_kategori ??
                            (optional($siswa)->kategori_program ??
                                (optional($pendaftaran)->program ?? ($p->program ?? '-'))));

                    $total = $p->jumlah_bayar ?? ($p->total_bayar ?? ($p->total ?? 0));

                    $statusLower = strtolower($p->status ?? '');
                    $badgeClass =
                        $statusLower === 'diterima'
                            ? 'badge-diterima'
                            : ($statusLower === 'pending'
                                ? 'badge-pending'
                                : 'badge-ditolak');
                @endphp

                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($p->created_at)->format('d-m-Y H:i') }}</td>
                    <td>{{ $namaSiswa }}</td>
                    <td>{{ $program }}</td>
                    <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $p->metode_pembayaran ?? '-' }}</td>
                    <td class="text-center">
                        {{-- ✅ tampilkan status rapih (bukan lowercase) --}}
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($statusLower) }}</span>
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
