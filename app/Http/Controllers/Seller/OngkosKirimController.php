<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\OngkosKirim;
use Illuminate\Http\Request;

class OngkosKirimController extends Controller
{
    public function index()
    {

        $ongkir = OngkosKirim::all();

        return view('admin.ongkoskirim', compact('ongkir'));
    }

    public function edit(Request $request, $id)
    {
        $supir = OngkosKirim::findOrFail($id);
        $supir->update([
            'ongkir' => $request->ongkir,
        ]);

        return redirect()->route('admin.ongkir')->with('success', 'Data berhasil diperbarui');
    }
}
