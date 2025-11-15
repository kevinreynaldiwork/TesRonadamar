<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Uom;

class UomController extends Controller
{
    //show all data
       public function index()
    {
        $uoms = UOM::all();
        return view('uom.index', compact('uoms'));
    }

    public function create()
    {
        return view('uom.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'uomCode' => 'required',
            'qty' => 'required|numeric',
        ]);

        UOM::create($request->all());

        return redirect()->route('uom.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $uom = UOM::findOrFail($id);
        return view('uom.edit', compact('uom'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'uomCode' => 'required',
            'qty' => 'required|numeric',
        ]);

        $uom = UOM::findOrFail($id);
        $uom->update($request->all());

        return redirect()->route('uom.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $uom = UOM::findOrFail($id);
        $uom->delete();

        return redirect()->route('uom.index')->with('success', 'Data berhasil dihapus');
    }


}
