@extends('layouts.app', ['tittle' => 'Beranda'])

@section('content')
    <div class="mx-auto" style="max-width: 90%;">
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="card-title mb-2">Selamat Datang Admin Bimbel Belajar Yuk Jambi</h4>
                <p class="mb-0">
                    Kelola data siswa, kelas, dan pembayaran dengan mudah melalui panel admin ini.
                </p>
            </div>
        </div>

        <div class="row">
            {{-- KOTAK DATA SISWA --}}
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Data Siswa</h5>
                        <p class="card-text">
                            Lihat dan kelola data seluruh siswa yang terdaftar.
                        </p>
                        <a href="{{ route('siswa.index') }}" class="btn btn-primary btn-sm">
                            Lihat Data Siswa
                        </a>
                    </div>
                </div>
            </div>

            {{-- KOTAK DATA KELAS --}}
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Data Kelas</h5>
                        <p class="card-text">
                            Atur program, biaya, dan mata pelajaran tiap kelas.
                        </p>
                        <a href="{{ route('kelas.index') }}" class="btn btn-success btn-sm">
                            Lihat Data Kelas
                        </a>
                    </div>
                </div>
            </div>

            {{-- KOTAK DATA PEMBAYARAN --}}
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Data Pembayaran</h5>
                        <p class="card-text">
                            Pantau pembayaran SPP siswa setiap bulan.
                        </p>
                        <a href="{{ route('pembayaran.index') }}" class="btn btn-warning btn-sm">
                            Lihat Data Pembayaran
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endsection
