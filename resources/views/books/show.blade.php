<h2>Detail Buku</h2>

<p><strong>Judul:</strong> {{ $book->title }}</p>
<p><strong>Penulis:</strong> {{ $book->author }}</p>
<p><strong>Penerbit:</strong> {{ $book->publisher }}</p>
<p><strong>Tahun:</strong> {{ $book->year }}</p>

<p><strong>Kategori:</strong> {{ $book->category->name }}</p>
<p><strong>Rak:</strong> {{ $book->rack->name }}</p>

@if($book->photo)
    <img src="{{ asset('storage/'.$book->photo) }}" width="200">
@endif

<br><br>
<a href="{{ route('books.index') }}">Kembali</a>