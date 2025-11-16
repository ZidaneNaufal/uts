<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata; 

class CvController extends Controller
{
    public function tampilkanCv()
    {
        // Ambil biodata ID 1 beserta semua relasi (pendidikan, pengalaman, keahlian)
        $biodata = Biodata::with(['pendidikan', 'pengalaman', 'keahlian'])
                           ->find(1); 
        
        if (!$biodata) {
            abort(404, 'Data CV Tidak Ditemukan. Pastikan ID 1 ada di tabel biodata.');
        }

        return view('cv', ['biodata' => $biodata]);
    }
}