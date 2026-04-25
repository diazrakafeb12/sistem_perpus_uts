<form action="{{ route('racks.update',$rack->id) }}" method="POST">
@csrf @method('PUT')

<input type="text" name="name" value="{{ $rack->name }}">
<button type="submit">Update</button>

</form>