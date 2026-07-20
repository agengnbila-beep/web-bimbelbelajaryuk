@extends('layouts.admin')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Detail Kelas</h1>

        <div class="card shadow-lg border-0 rounded">
            <div class="card-body">

                {{-- Nama / Kode Kelas --}}
                <h5 class="mb-3 text-primary font-weight-bold">
                    {{ $kelas->nama_kelas ?? $kelas->kode_kelas }}
                </h5>

                {{-- Info Kelas --}}
                <table class="table table-striped table-bordered table-hover mb-4">
                    <tr>
                        <th style="width: 30%" class="text-muted">Kategori Kelas</th>
                        <td class="text-dark">:
                            {{ optional($kelas->kategori)->nama ?? ($kelas->program ?? '-') }}
                        </td>
                    </tr>

                    <tr>
                        <th class="text-muted">Mapel</th>
                        <td class="text-dark">:
                            @php
                                // Pastikan mapel yang disimpan sebagai array
                                $mapel = $kelas->mapel ?? [];
                                if (!is_array($mapel)) {
                                    $mapel = json_decode($mapel, true); // Jika disimpan sebagai JSON
                                }
                                // Gabungkan nama mapel menjadi satu string dengan koma sebagai pemisah
                                $mapelFormatted = !empty($mapel) ? implode(', ', $mapel) : '-';
                            @endphp
                            {{ $mapelFormatted }}
                        </td>
                    </tr>

                    <tr>
                        <th class="text-muted">Pertemuan</th>
                        <td class="text-dark">:
                            {{ ($kelas->pertemuan_per_bulan ?? 10) . 'x pertemuan' }}
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Durasi</th>
                        <td class="text-dark">:
                            @if ($kelas->durasi !== null)
                                {{ $kelas->durasi }} menit
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                </table>

                <hr class="my-4">

                {{-- Daftar Siswa --}}
                <h4 class="text-primary mb-3">Daftar Nama Siswa</h4>
                @if ($siswas->isEmpty())
                    <p class="text-muted mb-0">Belum ada siswa dalam kelas ini.</p>
                @else
                    <ul class="list-unstyled">
                        @foreach ($siswas as $s)
                            <li class="mb-2"><i class="fas fa-user text-primary"></i> {{ $s->nama_lengkap }}</li>
                        @endforeach
                    </ul>
                @endif

                <div class="mt-4">
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .table {
            border-radius: 8px;
        }

        .table th {
            background-color: #f8f9fa;
            color: #495057;
            font-weight: 600;
        }

        .table td {
            color: #6c757d;
        }

        .table-striped tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        .text-muted {
            color: #6c757d !important;
        }

        .text-primary {
            color: #007bff !important;
        }

        .font-weight-bold {
            font-weight: 700;
        }

        .btn-outline-primary {
            border-color: #007bff;
            color: #007bff;
        }

        .btn-outline-primary:hover {
            background-color: #007bff;
            color: white;
        }

        hr.my-4 {
            border-top: 1px solid #dee2e6;
        }
    </style>
@endpush
