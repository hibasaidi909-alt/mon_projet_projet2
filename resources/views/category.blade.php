<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Liste des catégories</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen p-6">

<div class="max-w-5xl mx-auto bg-white shadow-lg rounded-lg p-6">
    
  
    <h1 class="text-2xl font-bold mb-4">Liste des catégories</h1>

   
    <div class="flex justify-end mb-4">
        <a href="{{ route('categories.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            + Ajouter
        </a>
    </div>

   
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg overflow-hidden shadow-sm">
            
           
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">ID</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Nom</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>

            
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($categories as $category)
                    <tr>
                        <td class="px-4 py-2 text-sm">{{ $category->id }}</td>
                        <td class="px-4 py-2 text-sm">{{ $category->name }}</td>

                        <td class="px-4 py-2 text-sm flex gap-2">
                            
                            

                           
                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs">
                                ✏️
                            </a>

                          
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                  onsubmit="return confirm('Supprimer cette catégorie ?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                    🗑
                                </button>
                            </form>

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="3" class="text-center text-gray-500 py-4">
                            Aucune catégorie disponible
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

</body>
</html>