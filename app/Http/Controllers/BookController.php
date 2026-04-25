<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Rack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(){
    if(!auth()->check()){
        return redirect()->route('login');
    }

    // anggota tidak boleh akses sama sekali
    if(isRole('anggota')){
        return redirect()->route('dashboard')
                         ->with('error', 'Anda tidak berhak akses halaman ini.');
    }

    $books = Book::with(['category','rack'])->get();
    return view('books.index', compact('books'));
}

    public function create(){
        $categories = Category::all();
        $racks = Rack::all();
        return view('books.create', compact('categories','racks'));
    }

    public function store(Request $request){
    $request->validate([
        'title'       => 'required|string|min:5|max:100',
        'author'      => 'required|string|min:3|max:30',
        'publisher'   => 'required|string|min:3|max:30',
        'year'        => 'required|integer|min:2020|max:' . date('Y'),
        'category_id' => 'required',
        'rack_id'     => 'required',
        'photo'       => 'required|file|mimes:jpg,jpeg|min:50|max:200',
    ]);

    $data = $request->only(['title', 'author', 'publisher', 'year', 'category_id', 'rack_id']);

    if($request->hasFile('photo')){
        $file = $request->file('photo');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(storage_path('app/public/books'), $filename);
        $data['photo'] = $filename;
    }

    Book::create($data);
    return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
}

    public function edit($id){
        $book = Book::findOrFail($id);
        $categories = Category::all();
        $racks = Rack::all();
        return view('books.edit', compact('book','categories','racks'));
    }

    public function update(Request $request, $id){
        $book = Book::findOrFail($id);
        $data = $request->all();

        if($request->hasFile('photo')){
    if($book->photo){
        $oldPath = storage_path('app/public/books/'.$book->photo);
        if(file_exists($oldPath)) unlink($oldPath);
    }
    $file = $request->file('photo');
    $filename = time().'_'.$file->getClientOriginalName();
    $file->move(storage_path('app/public/books'), $filename);  // ← ganti ini
    $data['photo'] = $filename;
}

        $book->update($data);
        return redirect()->route('books.index');
    }

    public function destroy($id){
        $book = Book::findOrFail($id);

        if($book->photo){
            Storage::delete('public/books/'.$book->photo);
        }

        $book->delete();
        return redirect()->route('books.index');
    }

    public function show($id)
{
    $book = Book::with(['category','rack'])->findOrFail($id);
    return view('books.show', compact('book'));
}
}
