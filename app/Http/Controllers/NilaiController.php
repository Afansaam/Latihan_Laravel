<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Nilai;

class NilaiController extends Controller
{
    public function index()
    {
        $nilai = Nilai::get(); //eloquen

        return response()->json($nilai);
    }
    
}

