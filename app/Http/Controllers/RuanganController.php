<?php


namespace App\Http\Controllers;


use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index()
    {
        $data = Ruangan::all();
        return view('admin.ruangan.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kapasitas' => 'required|numeric',
        ]);

        Ruangan::create($request->all());

        return redirect()->back()->with('success', 'Data ruangan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'kapasitas' => 'required|numeric',
        ]);

        $data = Ruangan::findOrFail($id);
        $data->update($request->all());

        return redirect()->back()->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Ruangan::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data ruangan berhasil dihapus.');
    }
}
