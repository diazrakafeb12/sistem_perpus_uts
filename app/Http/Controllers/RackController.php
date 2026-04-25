<?php

namespace App\Http\Controllers;

use App\Models\Rack;
use Illuminate\Http\Request;

class RackController extends Controller
{
    public function index(){
        $racks = Rack::all();
        return view('racks.index', compact('racks'));
    }

    public function create(){
        return view('racks.create');
    }

    public function store(Request $request){
        Rack::create($request->all());
        return redirect()->route('racks.index');
    }

    public function edit($id){
        $rack = Rack::findOrFail($id);
        return view('racks.edit', compact('rack'));
    }

    public function update(Request $request, $id){
        $rack = Rack::findOrFail($id);
        $rack->update($request->all());
        return redirect()->route('racks.index');
    }

    public function destroy($id){
        Rack::destroy($id);
        return redirect()->route('racks.index');
    }
}
