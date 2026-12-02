<?php

namespace App\Http\Controllers;

use App\Models\DataRuanglingkup;
use Illuminate\Http\Request;
use App\Models\DataIndeks;
use Illuminate\Support\Facades\Storage;

class DataIndeksController extends Controller
{


    public function index()
    
    {
        $data = DataIndeks::latest()->get();
        
        return view('admin.kelitbangan.dataindex', compact('data'));
    }



    public function indexRuang()
    
    {
        $data = DataRuanglingkup::latest()->get();
        return view('admin.kelitbangan.ruanglingkup', compact('data'));
    }


    public function storeRuang(Request $request)
    
    {
        $request->validate([
            'Nama_Ruang' => 'required|string|max:255',
            
        ]);

        $input = $request->all();
        DataRuanglingkup::create($input);

        return redirect()->back()->with('success', 'Data Ruang berhasil ditambahkan!');
    }



    public function updateRuang(Request $request, $No)
   
    {
       
        $data = $request->except(['_token', '_method']);
        DataRuanglingkup::where('No', $No)->update($data);

        return redirect()->back()->with('success', 'Data berhasil diperbarui!');
   
    }



     public function destroyRuang($No)
    {
        DataRuanglingkup::where('No', $No)->delete();
        return redirect()->back()->with('success', 'Data Indeks berhasil dihapus!');

    }



    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status'    => 'required|in:Publish,Draft',
       
        ]);

        $input = $request->all();

        if ($request->hasFile('gambar')) {

            $input['gambar'] = $request->file('gambar')->store('dataindeks', 'public');

        }

        DataIndeks::create($input); 
        return redirect()->back()->with('success', 'Data Indeks berhasil ditambahkan!');

    }

    public function update(Request $request, $id)

    {
        $request->validate([

            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status'    => 'required|in:Publish,Draft',

        ]);

        $item = DataIndeks::findOrFail($id);

        $input = $request->all();

        if ($request->hasFile('gambar')) {

            if ($item->file && Storage::disk('public')->exists($item->file)) {

                Storage::disk('public')->delete($item->file);

            }

            $input['gambar'] = $request->file('gambar')->store('dataindeks', 'public');

        } else {

            unset($input['gambar']);

        }


        $item->update($input);

        return redirect()->back()->with('success', 'Data Indeks berhasil diperbarui!');

    }

    
    public function destroy($id)
    
    {
        $item = DataIndeks::findOrFail($id);

        if ($item->file && Storage::disk('public')->exists($item->file)) {
            Storage::disk('public')->delete($item->file);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Data Indeks berhasil dihapus!');
    
    }

    // --- FRONT END METHOD ---
    public function indexPublic()
    
    {

        $data = DataIndeks::where('status', 'Publish')->latest()->get();
        return view('Kelitbangan.DataIndeks', compact('data'));

    }

}