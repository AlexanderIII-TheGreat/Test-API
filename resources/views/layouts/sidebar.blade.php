<nav id="sidebar" class="fixed left-0 top-0 h-screen w-80 bg-white shadow-xl z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
    <div class="p-6 h-full flex flex-col">
        <!-- Logo Section -->
        <div class="mb-8">
            <h1 class="text-2xl font-display font-bold text-primary">Butik Solo Jala Buana</h1>
            <p class="text-sm text-gray-600 mt-1">Fashion Premium Dengan Harga Terjangkau</p>
        </div>
        
        <!-- Search Bar -->
        <div class="mb-6">
            <div class="relative">
                <input type="text" placeholder="Cari produk..." 
                       class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                <div class="absolute left-3 top-3 text-gray-400">
                    🔍
                </div>
            </div>
        </div>
        
        <!-- Navigation Menu -->
        <ul class="space-y-2 flex-1">
            <li>
                <a href="#hero" 
                   class="nav-item active flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-300">
                   <span class="mr-3 text-lg"></span>
                   <span class="font-medium">Dashbor</span>
                </a>
            </li>
            <li>
                <a href="#categories" 
                   class="nav-item flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-300">
                   <span class="mr-3 text-lg"></span>
                   <span class="font-medium">Kategori</span>
                </a>
            </li>
            <li>
                <a href="#featured" 
                   class="nav-item flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-300">
                   <span class="mr-3 text-lg"></span>
                   <span class="font-medium">Produk Unggulan</span>
                </a>
            </li>
            <li>
                <a href="#new-arrivals" 
                   class="nav-item flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-300">
                   <span class="mr-3 text-lg"></span>
                   <span class="font-medium">New Arrivals</span>
                </a>
            </li>
            <li>
                <a href="#best-sellers" 
                   class="nav-item flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-300">
                   <span class="mr-3 text-lg"></span>
                   <span class="font-medium">Best Sellers</span>
                </a>
            </li>
            <li>
                <a href="#about" 
                   class="nav-item flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-300">
                   <span class="mr-3 text-lg"></span>
                   <span class="font-medium">Tentang Kami</span>
                </a>
            </li>
        </ul>
        
        <!-- User Section -->
        <div class="pt-6 border-t border-gray-200">
            <div class="space-y-3">
                <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                    <span class="mr-3"></span>
                    <span>Wishlist</span>
                    <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">3</span>
                </a>
                <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                    <span class="mr-3"></span>
                    <span>Keranjang</span>
                    <span class="ml-auto bg-primary text-white text-xs px-2 py-1 rounded-full">5</span>
                </a>
                <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                    <span class="mr-3"></span>
                    <span>Login / Daftar</span>
                </a>
            </div>
            
            <!-- Social Media -->
            <div class="mt-6 flex space-x-4">
                <a href="#" class="text-gray-600 hover:text-primary transition-colors">📱 WhatsApp</a>
                <a href="#" class="text-gray-600 hover:text-primary transition-colors">📸 Instagram</a>
                <a href="#" class="text-gray-600 hover:text-primary transition-colors">🎵 TikTok</a>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Menu Button -->
<div class="lg:hidden fixed top-4 left-4 z-50">
    <button id="mobileMenuButton" class="p-2 bg-white rounded-lg shadow-lg">
        <span class="text-xl">☰</span>
    </button>
</div>