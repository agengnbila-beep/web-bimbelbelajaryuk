<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PendaftaranController extends Controller
{
    public function create()
    {
        $kategoris = Kategori::all();

        return view('pendaftaran_create', [
            'kategoris' => $kategoris,
        ]);
    }

    public function store(Request $request)
    {
        // VALIDASI DASAR
        $validator = Validator::make($request->all(), [
            // Data siswa utama
            'nama_lengkap'  => ['required', 'string', 'max:255'],
            'ttl'           => ['required', 'string', 'max:255'],
            'alamat'        => ['required', 'string'],
            'kelas'         => ['required', 'string', 'max:100'],
            'asal_sekolah'  => ['required', 'string', 'max:255'],
            'no_hp'         => ['required', 'string', 'max:20'],
            'kategori_id'   => ['required', 'exists:kategoris,id'],
            'mata_pelajaran'   => ['required', 'array', 'min:1'],
            'mata_pelajaran.*' => ['in:math,english,science,calistung'],

            // Jadwal bimbel
            'hari_bimbel'   => ['required', Rule::in(['senin','selasa','rabu','kamis','jumat','sabtu'])],
            // tidak pakai date_format karena beda browser, cukup pastikan pola jam:mm
            'jam_mulai'     => ['required', 'regex:/^\d{1,2}:\d{2}$/'],

            // Data orang tua
            'nama_ayah'     => ['nullable', 'string', 'max:255'],
            'nama_ibu'      => ['nullable', 'string', 'max:255'],
            'nama_wali'     => ['nullable', 'string', 'max:255'],
            'pekerjaan_ayah'  => ['nullable', 'string', 'max:255'],
            'pekerjaan_ibu'   => ['nullable', 'string', 'max:255'],
            'pekerjaan_wali'  => ['nullable', 'string', 'max:255'],

            // Multi siswa
            'jumlah_siswa'   => ['required', 'integer', 'min:1', 'max:10'],
            'nama_anggota'   => ['nullable', 'array'],
            'nama_anggota.*' => ['nullable', 'string', 'max:255'],
        ], [
            'hari_bimbel.required'  => 'Hari bimbel wajib dipilih.',
            'jam_mulai.required'    => 'Jam mulai wajib diisi.',
            'jam_mulai.regex'       => 'Format jam tidak valid.',
            'jumlah_siswa.required' => 'Jumlah siswa wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $data        = $validator->validated();
        $jumlah      = (int) $data['jumlah_siswa'];
        $namaAnggota = $data['nama_anggota'] ?? [];
        $hariBimbel  = $data['hari_bimbel'];
        $jamMulai    = $data['jam_mulai'];

        // VALIDASI NAMA ANGGOTA (jika jumlah_siswa > 1)
        if ($jumlah > 1) {
            $namaAnggota = is_array($namaAnggota) ? $namaAnggota : [];

            // buang yang kosong
            $filtered = array_filter($namaAnggota, fn ($v) => !is_null($v) && $v !== '');

            if (count($filtered) !== $jumlah - 1) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'nama_anggota.*' => 'Nama siswa ke-2 sampai ke-' . $jumlah . ' wajib diisi semua.',
                    ]);
            }

            $namaAnggota = array_values($filtered);
        } else {
            $namaAnggota = [];
        }

        // VALIDASI RANGE JAM (sesuai brosur)
        if (in_array($hariBimbel, ['senin','selasa','rabu','kamis','jumat'])) {
            if ($jamMulai < '10:00' || $jamMulai > '17:00') {
                return back()->withInput()->withErrors([
                    'jam_mulai' => 'Jam untuk Senin–Jumat harus antara 10.00–17.00.',
                ]);
            }
        } else { // sabtu
            if ($jamMulai < '10:00' || $jamMulai > '16:00') {
                return back()->withInput()->withErrors([
                    'jam_mulai' => 'Jam untuk Sabtu harus antara 10.00–16.00.',
                ]);
            }
        }

        // SIMPAN KE DATABASE
        Pendaftaran::create([
            'user_id'          => Auth::id(),
            'nama_lengkap'     => $data['nama_lengkap'],
            'ttl'              => $data['ttl'],
            'alamat'           => $data['alamat'],
            'kelas'            => $data['kelas'],
            'asal_sekolah'     => $data['asal_sekolah'],
            'no_hp'            => $data['no_hp'],
            'kategori_id'      => $data['kategori_id'],
            'mata_pelajaran' => $data['mata_pelajaran'],

            'nama_ayah'        => $data['nama_ayah'] ?? null,
            'nama_ibu'         => $data['nama_ibu'] ?? null,
            'nama_wali'        => $data['nama_wali'] ?? null,
            'pekerjaan_ayah'   => $data['pekerjaan_ayah'] ?? null,
            'pekerjaan_ibu'    => $data['pekerjaan_ibu'] ?? null,
            'pekerjaan_wali'   => $data['pekerjaan_wali'] ?? null,

            'hari_bimbel'      => $hariBimbel,
            'jam_mulai'        => $jamMulai,
            'jumlah_pertemuan' => 10,           // fix 10 per bulan

            'jumlah_siswa'     => $jumlah,
            'nama_anggota'     => $namaAnggota, // disimpan sebagai JSON
        ]);

        return redirect()
            ->route('siswa.pembayaran.create')
            ->with('success', 'Pendaftaran berhasil dikirim. Silakan lanjut ke form pembayaran.');
    }
}
