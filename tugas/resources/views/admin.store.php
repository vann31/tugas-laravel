<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">My Store</h1>
        <ul class="flex space-x-6">
            <li><a href="#" class="text-gray-600 hover:text-gray-800">Home</a></li>
            <li><a href="#" class="text-gray-600 hover:text-gray-800">Shop</a></li>
            <li><a href="#" class="text-gray-600 hover:text-gray-800">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <header class="bg-blue-500 text-white text-center py-16">
        <h2 class="text-4xl font-bold">Selamat Datang di My Store</h2>
        <p class="mt-2">Temukan produk terbaik dengan harga terbaik!</p>
    </header>

    <!-- Product Section -->
    <section class="container mx-auto py-12">
        <h3 class="text-3xl font-bold text-center mb-8">Produk Kami</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-4 shadow-md rounded-lg">
                <img src="https://via.placeholder.com/300" alt="Produk" class="w-full h-48 object-cover">
                <h4 class="text-lg font-bold mt-4">Produk 1</h4>
                <p class="text-gray-600">Rp100.000</p>
                <button class="mt-2 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Beli Sekarang</button>
            </div>
            <div class="bg-white p-4 shadow-md rounded-lg">
                <img src="https://via.placeholder.com/300" alt="Produk" class="w-full h-48 object-cover">
                <h4 class="text-lg font-bold mt-4">Produk 2</h4>
                <p class="text-gray-600">Rp150.000</p>
                <button class="mt-2 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Beli Sekarang</button>
            </div>
            <div class="bg-white p-4 shadow-md rounded-lg">
                <img src="https://via.placeholder.com/300" alt="Produk" class="w-full h-48 object-cover">
                <h4 class="text-lg font-bold mt-4">Produk 3</h4>
                <p class="text-gray-600">Rp200.000</p>
                <button class="mt-2 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Beli Sekarang</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-4">
        <p>&copy; 2025 My Store. All rights reserved.</p>
    </footer>
</body>
</html>
