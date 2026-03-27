<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

   
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    
    <a href="{{ route('products.index') }}"
   class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-xl text-lg shadow-md hover:shadow-lg transition duration-200">
 Product
</a>
        <a href="{{ route('categories.index') }}"
   class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-xl text-lg shadow-md hover:shadow-lg transition duration-200">
    Category
</a>
    </div>

</body>
</html>