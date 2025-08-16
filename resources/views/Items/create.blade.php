<h1>Add New Item</h1>
<form action="{{ route('items.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="text" name="description" placeholder="Description"><br>
    <input type="number" name="price" placeholder="Price" required><br>
    <button type="submit">Save</button>
</form>
