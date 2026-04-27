<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Rack;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // ── Tampil semua buku ─────────────────────────────────
    public function index()
    {
        // Anggota tidak boleh akses
        if (isRole('anggota')) {
            return redirect()->route('dashboard')
                             ->with('error', 'Anda tidak berhak akses halaman ini.');
        }

        $books = Book::with(['category', 'rack'])->get();
        return view('books.index', compact('books'));
    }

    // ── Form tambah ───────────────────────────────────────
    public function create()
    {
        if (!isRole('admin')) {
            return redirect()->route('books.index')
                             ->with('error', 'Hanya Admin yang berhak tambah/edit/hapus buku.');
        }

        $categories = Category::all();
        $racks      = Rack::all();
        return view('books.create', compact('categories', 'racks'));
    }

    // ── Simpan buku baru ──────────────────────────────────
    public function store(Request $request)
    {
        if (!isRole('admin')) {
            return redirect()->route('books.index')
                             ->with('error', 'Hanya Admin yang berhak tambah/edit/hapus buku.');
        }

        $request->validate([
            'title'       => 'required|string|min:5|max:100',
            'author'      => 'required|string|min:3|max:30',
            'publisher'   => 'required|string|min:3|max:30',
            'year'        => 'required|integer|min:2020|max:' . date('Y'),
            'category_id' => 'required|exists:categories,id',
            'rack_id'     => 'required|exists:racks,id',
            'photo'       => 'required|image|mimes:jpg,jpeg|min:50|max:200',
        ]);

        $filename = null;
        if ($request->hasFile('photo')) {
            $filename = $request->file('photo')->store('books', 'public');
            $filename = basename($filename);
        }

        Book::create([
            'title'       => $request->title,
            'author'      => $request->author,
            'publisher'   => $request->publisher,
            'year'        => $request->year,
            'category_id' => $request->category_id,
            'rack_id'     => $request->rack_id,
            'photo'       => $filename,
        ]);

        return redirect()->route('books.index')
                         ->with('success', 'Buku berhasil ditambahkan!');
    }

    // ── Form edit ─────────────────────────────────────────
    public function edit($id)
    {
        if (!isRole('admin')) {
            return redirect()->route('books.index')
                             ->with('error', 'Hanya Admin yang berhak tambah/edit/hapus buku.');
        }

        $book       = Book::findOrFail($id);
        $categories = Category::all();
        $racks      = Rack::all();
        return view('books.edit', compact('book', 'categories', 'racks'));
    }

    // ── Update buku ───────────────────────────────────────
    public function update(Request $request, $id)
    {
        if (!isRole('admin')) {
            return redirect()->route('books.index')
                             ->with('error', 'Hanya Admin yang berhak tambah/edit/hapus buku.');
        }

        $book = Book::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|min:5|max:100',
            'author'      => 'required|string|min:3|max:30',
            'publisher'   => 'required|string|min:3|max:30',
            'year'        => 'required|integer|min:2020|max:' . date('Y'),
            'category_id' => 'required|exists:categories,id',
            'rack_id'     => 'required|exists:racks,id',
            'photo'       => 'nullable|image|mimes:jpg,jpeg|min:50|max:200',
        ]);

        $data = $request->only(['title','author','publisher','year','category_id','rack_id']);

        if ($request->hasFile('photo')) {
            $filename   = $request->file('photo')->store('books', 'public');
            $data['photo'] = basename($filename);
        }

        $book->update($data);

        return redirect()->route('books.index')
                         ->with('success', 'Buku berhasil diupdate!');
    }

    // ── Hapus buku ────────────────────────────────────────
    public function destroy($id)
    {
        if (!isRole('admin')) {
            return redirect()->route('books.index')
                             ->with('error', 'Hanya Admin yang berhak tambah/edit/hapus buku.');
        }

        Book::destroy($id);
        return redirect()->route('books.index')
                         ->with('success', 'Buku berhasil dihapus!');
    }
}