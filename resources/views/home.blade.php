@extends('layouts.admin')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Dashboard Admin</h1>

    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Siswa</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalSiswa ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- tambah card lain di sini --}}
    </div>
@endsection
