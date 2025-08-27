<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;


class SiswaController extends Controller
{
    public function index() {
        $siswas = Siswa::all();
        return view("siswa.index", compact("siswas"));
    }

    public function create() {
        return view('siswa.create');
    }

    public function store(Request $request) {
        $validated = $request->validate(['nis'=>'required|integer|max:12|min:12',"nama_siswa" => "required|string|max:120",'password'=>'required|string|max:120|min:8']);
        Siswa::create($validated);
        return redirect()->back();
    }

    public function destroy($id) {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->back();
    }

    public function edit($id) {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, $id) {
        $validated = $request->validate(['nis'=>'required|integer|max:12|min:12',"nama_siswa" => "required|string|max:120",'password'=>'required|string|max:120|min:8']);
        $siswa = Siswa::findOrFail($id);
        $siswa->update($validated);
        return redirect()->back();
    }
}
