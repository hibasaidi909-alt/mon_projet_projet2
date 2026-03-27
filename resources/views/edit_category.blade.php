<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Category</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-6 rounded-lg shadow-md w-96">
    <h2 class="text-xl font-bold mb-4">Modifier Catégorie</h2>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium">Nom</label>
            <input type="text" name="name" value="{{ $category->name }}"
                   class="w-full border px-3 py-2 rounded mt-1">
        </div>

        <div class="flex justify-between">
            <a href="{{ route('categories.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded">
                Cancel
            </a>

            <button type="submit"
                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                Update
            </button>
        </div>
    </form>
</div>

</body>
</html>