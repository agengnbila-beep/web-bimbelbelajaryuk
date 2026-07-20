<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Kategori;
use App\Models\Siswa;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('siswas')
        ->paginate(5);
        
        return view('kelas_index', compact('kelas'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        $siswas   = Siswa::orderBy('nama_lengkap')->get();
        $kelas    = new Kelas();

        return view('kelas_create', compact('kategori', 'siswas', 'kelas'));
    }

    public function store(Request $request)
    {
        $allowedMapel = ['Math', 'English', 'Science', 'Calistung'];

        $validated = $request->validate([
            'kode_kelas'        => 'required|string|max:20|unique:kelas,kode_kelas',
            'kategori_id'       => 'required|exists:kategoris,id',

            // kalau biaya_pendaftaran dipakai, pastikan memang ada kolomnya
            'biaya_pendaftaran' => 'required|integer',

            // checkbox multi
            'mapel'             => 'nullable|array',
            'mapel.*'           => ['required', Rule::in($allowedMapel)],

            'jumlah_pertemuan'  => 'required|integer',
            'durasi'            => 'required|string|max:20',
            'hari_bimbel'       => 'nullable|string|max:20',
            'jam_mulai'         => 'nullable',

            'siswa_ids'         => ['nullable', 'array'],
            'siswa_ids.*'       => ['exists:siswas,id'],
        ], [
            'kode_kelas.required'         => 'Kode kelas wajib diisi.',
            'kategori_id.required'        => 'Kategori kelas wajib dipilih.',
            'biaya_pendaftaran.required'  => 'Biaya pendaftaran wajib diisi.',
        ]);

        $kategori = Kategori::findOrFail($validated['kategori_id']);

        // program & biaya ikut kategori
        $validated['program'] = $kategori->nama_kategori;
        $validated['biaya']   = $kategori->harga ?? 0;

        // kalau Model sudah cast mapel => array, ini aman langsung array
        // kalau tidak pakai cast, baru encode. (REKOMENDASI: pakai cast!)
        $validated['mapel'] = $request->input('mapel', []);

        $kelas = Kelas::create($validated);

        // assign siswa ke kelas (kalau dipilih)
        if (!empty($validated['siswa_ids'] ?? [])) {
            Siswa::whereIn('id', $validated['siswa_ids'])
                ->update(['kelas_id' => $kelas->idkelas]);
        }

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = Kategori::all();
        $siswas   = Siswa::orderBy('nama_lengkap')->get();

        $kelas = Kelas::with('siswas')->findOrFail($id);

        // kalau Model cast mapel => array, ini sudah array.
        // fallback kalau ternyata string:
        $selectedMapel = $kelas->mapel;
        if (is_string($selectedMapel)) {
            $selectedMapel = json_decode($selectedMapel, true) ?: [];
        }
        if (!is_array($selectedMapel)) $selectedMapel = [];

        return view('kelas_edit', compact('kelas', 'kategori', 'siswas', 'selectedMapel'));
    }

        public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        // Karena kategori & kode readonly di form, tidak perlu divalidasi dari request
        // Fokus validasi hanya field yang memang boleh diubah
        $validated = $request->validate([
            'jumlah_pertemuan'  => 'required|integer|min:1',
            'durasi'            => 'required|string|max:20',
            'hari_bimbel'       => 'nullable|string|max:20',
            'jam_mulai'         => 'nullable', // jika mau lebih ketat: 'nullable|date_format:H:i'
            'siswa_ids'         => ['nullable', 'array'],
            'siswa_ids.*'       => ['exists:siswas,id'],
            // mapel sengaja tidak diupdate di sini karena sumbernya dari pendaftaran
        ]);

        // Kunci program & biaya selalu ikut kategori kelas yang sudah ada (bukan dari request)
        $kategori = Kategori::findOrFail($kelas->kategori_id);
        $validated['program'] = $kategori->nama_kategori;
        $validated['biaya']   = $kategori->harga ?? 0;

        // Update hanya field yang boleh berubah
        $kelas->update($validated);

        /**
         * Sync siswa (opsional):
         * lakukan hanya jika form memang mengirim siswa_ids.
         * Jika form edit kamu cuma menampilkan daftar siswa (readonly),
         * maka sebaiknya siswa_ids tidak dikirim sama sekali.
         */
        if ($request->has('siswa_ids')) {
            // kosongkan relasi lama
            Siswa::where('kelas_id', $kelas->idkelas)->update(['kelas_id' => null]);

            // assign relasi baru
            $ids = $request->input('siswa_ids', []);
            if (!empty($ids)) {
                Siswa::whereIn('id', $ids)->update(['kelas_id' => $kelas->idkelas]);
            }
        }

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil diupdate.');
    }


    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);

        $adaPembayaran = Pembayaran::whereHas('pendaftaran', function ($q) use ($kelas) {
            $q->where('kelas_id', $kelas->idkelas);
        })->exists();

        if ($adaPembayaran) {
            return redirect()->route('admin.kelas.index')
                ->with('error', 'Kelas tidak dapat dihapus karena sudah digunakan dalam data pembayaran.');
        }

        $kelas->delete();

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }

        public function generateKode(Request $request)
{
    $prefix = 'KLS';

    $existingNumbers = Kelas::where('kode_kelas', 'like', $prefix.'-%')
        ->pluck('kode_kelas')
        ->map(function ($kode) use ($prefix) {
            $numPart = substr($kode, strlen($prefix) + 1); // setelah "KLS-"
            return (int) ltrim($numPart, '0'); // "0026" -> 26
        })
        ->filter(fn($n) => $n > 0)
        ->unique()
        ->sort()
        ->values();

    $next = 1;
    foreach ($existingNumbers as $n) {
        if ($n !== $next) break;
        $next++;
    }

    $kodeBaru = $prefix . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);

    return response()->json(['kode_kelas' => $kodeBaru]);
}



    public function show($id)
    {
        $kelas = Kelas::with(['kategori', 'siswas'])
            ->where('idkelas', $id)
            ->firstOrFail();

        $siswas = $kelas->siswas->sortBy('nama_lengkap')->values();

        return view('kelas_show', [
            'kelas'  => $kelas,
            'siswas' => $siswas,
        ]);
    }
}
