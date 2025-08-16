<h1>Edit Item</h1>
<form action="{{ route('items.update', $item->id) }}" method="POST">
    @csrf @method('PUT')
    <input type="text" name="name" value="{{ $item->name }}" required><br>
    <input type="text" name="description" value="{{ $item->description }}"><br>
    <input type="number" name="price" value="{{ $item->price }}" required><br>
    <button type="submit">Update</button>
</form>
