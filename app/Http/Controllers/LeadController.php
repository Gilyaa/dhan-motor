<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LeadController extends Controller
{
    public function store(Request $request, Mobil $mobil)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator, 'minat')
                ->withInput();
        }

        Lead::create([
            'mobil_id' => $mobil->id,
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'catatan' => $request->catatan,
            'status' => 'baru',
        ]);

        return redirect()
            ->back()
            ->with('success_minat', 'Minat mobil berhasil dikirim. Admin akan segera menghubungi Anda.');
    }
}