<form action="{{ route('racks.store') }}" method="POST">
@csrf

<input type="text" name="name" placeholder="Nama Rak">
<button type="submit">Simpan</button>

</form>