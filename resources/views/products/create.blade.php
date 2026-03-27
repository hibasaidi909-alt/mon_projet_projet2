<form action="{{ route('products.store') }}" method="POST">
@csrf

<input type="text" name="name" placeholder="Nom"><br>
<input type="text" name="description" placeholder="Description"><br>
<input type="number" name="price" placeholder="Prix"><br>
<input type="number" name="stock" placeholder="Stock"><br>

<select name="category_id">
@foreach($categories as $cat)
<option value="{{ $cat->id }}">{{ $cat->name }}</option>
@endforeach
</select>

<button type="submit">Ajouter</button>
</form>