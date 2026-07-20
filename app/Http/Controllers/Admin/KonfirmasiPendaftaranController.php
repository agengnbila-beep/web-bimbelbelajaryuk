<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class KonfirmasiPendaftaranController extends Controller
{
    /**
     * Tampilkan daftar pendaftar untuk dikonfirmasi admin.
     */
    public function index()
    {
        $pendaftarans = Pendaftaran::with('kategori')
            ->latest()
            ->paginate(10);

        return view('pendaftaran_index', [
            'pendaftarans' => $pendaftarans,
        ]);
    }

    /**
     * Detail satu pendaftaran.
     */
    public function show(Pendaftaran $pendaftaran)
    {
        $pendaftaran->load('kategori');

        return view('pendaftaran_show', compact('pendaftaran'));
    }

    /**
     * Setujui pendaftaran:
     * - update status pendaftaran
     * - buat / update kelas
     * - buat / update semua siswa yang terdaftar di pendaftaran ini
     */
    public function approve(Pendaftaran $pendaftaran)
    {
        // Pastikan relasi kategori sudah di-load
        $pendaftaran->load('kategori');

        // 2. Ambil nama kategori (fallback kalau nama tidak ada)
        $kategoriNama = optional($pendaftaran->kategori)->nama
            ?? optional($pendaftaran->kategori)->nama_kategori
            ?? null;

        // 4. Pastikan mata pelajaran berupa array
        $mapel = $pendaftaran->mata_pelajaran ?? [];
        if (!is_array($mapel)) {
            $mapel = [$mapel];
        }

        // 5. Tentukan nama program
        $program = optional($pendaftaran->kategori)->program
            ?? optional($pendaftaran->kategori)->tipe_program
            ?? $kategoriNama;

        /**
         * ✅ Perbaikan inti:
         * Jika pendaftaran sudah punya kelas_id dan kelas masih ada,
         * gunakan kelas tersebut (jangan bikin kode baru terus).
         * Kalau belum punya kelas, baru generate kode baru.
         */
        $kelas = null;

        if (!empty($pendaftaran->kelas_id)) {
            $kelas = Kelas::find($pendaftaran->kelas_id);
        }

        if (!$kelas) {
            $kodeKelas = $this->nextKodeKelas();

            $kelas = Kelas::updateOrCreate(
                ['kode_kelas' => $kodeKelas],
                [
                    'kategori_id'      => $pendaftaran->kategori_id,
                    'program'          => $program,
                    'nama_kelas'       => $pendaftaran->nama_lengkap,
                    'mapel'            => $mapel,
                    'jumlah_pertemuan' => $pendaftaran->jumlah_pertemuan ?? 10,
                    'durasi'           => 60,
                    'hari_bimbel'      => $pendaftaran->hari_bimbel,
                    'jam_mulai'        => $pendaftaran->jam_mulai,
                ]
            );
        } else {
            // Kalau kelas sudah ada, update data yang relevan tanpa mengubah kode_kelas
            $kelas->update([
                'kategori_id'      => $pendaftaran->kategori_id,
                'program'          => $program,
                'nama_kelas'       => $pendaftaran->nama_lengkap,
                'mapel'            => $mapel,
                'jumlah_pertemuan' => $pendaftaran->jumlah_pertemuan ?? 10,
                'durasi'           => 60,
                'hari_bimbel'      => $pendaftaran->hari_bimbel,
                'jam_mulai'        => $pendaftaran->jam_mulai,
            ]);
        }

        // 🔴 Update status + simpan kelas_id
        $pendaftaran->update([
            'status'   => 'diterima',
            'kelas_id' => $kelas->idkelas,
        ]);

        // 7. KUMPULKAN SEMUA NAMA SISWA (ketua + anggota)
        $namaSiswa = [$pendaftaran->nama_lengkap];

        if (is_array($pendaftaran->nama_anggota)) {
            foreach ($pendaftaran->nama_anggota as $anggota) {
                if ($anggota) {
                    $namaSiswa[] = $anggota;
                }
            }
        }

        // Bersihkan: hilangkan kosong / duplikat
        $namaSiswa = collect($namaSiswa)
            ->filter(fn ($v) => $v && trim($v) !== '')
            ->unique()
            ->values()
            ->all();

        // 8. SIMPAN / UPDATE DATA SISWA
        foreach ($namaSiswa as $nama) {
            Siswa::updateOrCreate(
                [
                    'pendaftaran_id' => $pendaftaran->id,
                    'nama_lengkap'   => $nama,
                ],
                [
                    'user_id'          => $pendaftaran->user_id,
                    'kelas_id'         => $kelas->idkelas,
                    'jenjang'          => $pendaftaran->jenjang,
                    'kelas'            => $pendaftaran->kelas,
                    'kategori_program' => $kategoriNama,
                    'mata_pelajaran'   => $mapel,
                    'hari_bimbel'      => $pendaftaran->hari_bimbel,
                    'jam_mulai'        => $pendaftaran->jam_mulai,
                    'status_siswa'     => 'aktif',
                ]
            );
        }

        return redirect()
            ->route('admin.konfirmasi-pendaftaran.show', $pendaftaran)
            ->with('success', 'Pendaftaran diterima dan semua siswa sudah masuk Data Siswa.');
    }

    /**
     * ✅ Generator kode kelas: ambil nomor terkecil yang belum dipakai
     * Hasil: KLS-0001, KLS-0002, dst
     */
    private function nextKodeKelas(): string
    {
        $prefix = 'KLS';

        $existingNumbers = Kelas::where('kode_kelas', 'like', $prefix.'-%')
            ->pluck('kode_kelas')
            ->map(function ($kode) use ($prefix) {
                $numPart = substr($kode, strlen($prefix) + 1); // setelah "KLS-"
                return (int) ltrim($numPart, '0'); // "0007" -> 7
            })
            ->filter(fn ($n) => $n > 0)
            ->unique()
            ->sort()
            ->values();

        $next = 1;
        foreach ($existingNumbers as $n) {
            if ($n !== $next) break;
            $next++;
        }

        return $prefix . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Tolak pendaftaran.
     */
    public function reject(Pendaftaran $pendaftaran)
    {
        $pendaftaran->update([
            'status' => 'ditolak',
        ]);

        if ($pendaftaran->siswas()->exists()) {
            $pendaftaran->siswas()->update([
                'status_siswa' => 'nonaktif',
            ]);
        }

        return redirect()
            ->route('admin.konfirmasi-pendaftaran.index')
            ->with('success', 'Pendaftaran ditolak dan status siswa diperbarui.');
    }

    /**
     * Update jadwal bimbel dari halaman admin (detail pendaftaran).
     */
    public function updateJadwal(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate(
            [
                'hari_bimbel' => [
                    'required',
                    Rule::in(['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu']),
                ],
                'jam_mulai' => [
                    'required',
                    'string',
                ],
            ],
            [
                'hari_bimbel.required' => 'Hari bimbel wajib dipilih.',
                'hari_bimbel.in'       => 'Hari bimbel tidak valid.',
                'jam_mulai.required'   => 'Jam mulai wajib diisi.',
            ]
        );

        $hari     = strtolower($request->hari_bimbel);
        $jamInput = trim($request->jam_mulai);

        try {
            $jam24 = Carbon::parse($jamInput)->format('H:i');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'jam_mulai' => 'Format jam tidak valid. Gunakan contoh 01:00 PM.',
                ]);
        }

        if (in_array($hari, ['senin', 'selasa', 'rabu', 'kamis', 'jumat'])) {
            if ($jam24 < '10:00' || $jam24 > '17:00') {
                return back()->withInput()->withErrors([
                    'jam_mulai' => 'Jam untuk Senin–Jumat harus antara 10.00–17.00.',
                ]);
            }
        } else {
            if ($jam24 < '10:00' || $jam24 > '16:00') {
                return back()->withInput()->withErrors([
                    'jam_mulai' => 'Jam untuk Sabtu harus antara 10.00–16.00.',
                ]);
            }
        }

        // Update jadwal di tabel pendaftarans
        $pendaftaran->update([
            'hari_bimbel' => $hari,
            'jam_mulai'   => $jam24,
        ]);

        // Sinkronkan ke semua siswa terkait
        if ($pendaftaran->siswas()->exists()) {
            $pendaftaran->siswas()->update([
                'hari_bimbel' => $hari,
                'jam_mulai'   => $jam24,
            ]);
        }

        /**
         * ✅ Perbaikan inti:
         * Jangan cari kelas pakai KLS dari id pendaftaran.
         * Sekarang kelas disambungkan via pendaftarans.kelas_id
         */
        if (!empty($pendaftaran->kelas_id)) {
            Kelas::where('idkelas', $pendaftaran->kelas_id)->update([
                'hari_bimbel' => $hari,
                'jam_mulai'   => $jam24,
            ]);
        }

        return back()->with('success', 'Jadwal bimbel berhasil diperbarui.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diterima,ditolak',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);

        $pendaftaran->status = $request->status;
        $pendaftaran->save();

        return back()->with('success', 'Status berhasil diperbarui');
    }
}
