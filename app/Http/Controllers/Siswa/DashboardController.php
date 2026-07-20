<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // arahkan ke blade dashboard siswa
        // sesuaikan dengan nama file blade kamu
        return view('dashboardsiswa'); 
        // kalau file-nya di resources/views/siswa/dashboard.blade.php,
        // pakainya: return view('siswa.dashboard');
    }
}
