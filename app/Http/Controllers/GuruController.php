<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    public function index(){
        $gurus = Guru::all();
        return view("guru.index", compact('gurus'));
    }
    public function create(){
        return view("guru.create");
    }
    public function store(Request $request){
        $validated = $request->validate(['nip'=>'required|integer|max:18|min:18','nama_guru'=>'required|string|max:120','password'=>'required|string|max:120|min:8']);
        Guru::create($validated);
        return redirect()->back();
    }
    public function destroy($id){
    $guru = Guru::findOrFail($id);
    $guru->delete();
    return redirect()->back();
}
public function edit($id){
    $guru = Guru::findOrFail($id);
    return view("guru.edit", compact('guru'));
}
public function update(Request $request, $id){
    $validated = $request->validate(['nip'=>'required|integer|max:18|min:18','nama_guru'=>'required|string|max:120','password'=>'required|string|max:120|min:8']);
    $guru = Guru::findOrFail($id);
    $guru->update($validated);
    return redirect()->back();
}

}
