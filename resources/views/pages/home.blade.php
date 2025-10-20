@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="min-h-screen bg-gradient-to-br from-white to-gray-50 pt-20 lg:pt-0 flex items-center">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center">
                <!-- Hero Text -->
                <div class="lg:w-1/2 mb-12 lg:mb-0">
                    <div class="text-center lg:text-left">
                        <span class="inline-block bg-primary-50 text-primary px-4 py-2 rounded-full text-sm font-medium mb-4">
                            BUTIK SOLO JALA BUANA NEW COLLECTION
                        </span>
                        <h1 class="text-4xl lg:text-6xl font-display font-bold text-gray-900 mb-6">
                            Elevate Your<br>
                            <span class="text-primary">Everyday Style</span>
                        </h1>
                        <p class="text-xl text-gray-600 mb-8 max-w-lg">
                            Temukan koleksi premium terbaru dengan kualitas terbaik dan harga terjangkau
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <a href="{{ route('products') }}" class="bg-primary hover:bg-primary-600 text-white px-8 py-4 rounded-lg font-semibold transition-colors duration-300 shadow-lg hover:shadow-xl text-center">
                                Belanja Sekarang
                            </a>
                            <a href="#categories" class="border border-primary text-primary hover:bg-primary-50 px-8 py-4 rounded-lg font-semibold transition-colors duration-300 text-center">
                                Lihat Koleksi
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Product Marquee -->
                <div class="lg:w-1/2">
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h3 class="text-2xl font-display font-semibold text-center mb-6 text-gray-800">
                             Produk Unggulan
                        </h3>
                        
                        <div class="marquee-container rounded-lg bg-gray-50 p-4">
                            <div class="marquee-content">
                                @foreach(array_merge($featuredProducts, $featuredProducts) as $product)
                                <div class="inline-flex mx-4">
                                    <div class="w-64 bg-white rounded-xl shadow-md overflow-hidden product-card transition-all duration-300">
                                        <div class="h-48 bg-gradient-to-br {{ $product['color'] }} flex items-center justify-center">
                                            <span class="text-4xl"><img src="{{ $product['image'] }}"/></span>
                                        </div>
                                        <div class="p-4">
                                            <h4 class="font-semibold text-gray-800 mb-2">{{ $product['name'] }}</h4>
                                            <div class="flex items-center mb-2">
                                                <span class="text-yellow-400">
                                                    @for($i = 0; $i < 5; $i++)
                                                        {{ $i < $product['rating'] ? '⭐' : '☆' }}
                                                    @endfor
                                                </span>
                                                <span class="text-sm text-gray-600 ml-2">({{ $product['review_count'] }})</span>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-lg font-bold text-primary">Rp {{ number_format($product['price'], 0, ',', '.') }}</span>
                                                <button class="bg-secondary hover:bg-yellow-600 text-white p-2 rounded-full transition-colors">
                                                    🛒
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl lg:text-4xl font-display font-bold text-center text-gray-900 mb-12">
                Kategori Produk
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($categories as $category)
                <div class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500">
                    <div class="h-80 bg-gradient-to-br {{ $category['color'] }} flex items-center justify-center">
                        <span class="text-6xl"><img src="{{ $category['icon'] }}"/></span>
                    </div>
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="text-center text-white">
                            <h3 class="text-2xl font-bold mb-2">{{ $category['name'] }}</h3>
                            <p class="text-lg">{{ $category['description'] }}</p>
                            <a href="{{ route('categories') }}?category={{ urlencode($category['name']) }}" 
                               class="mt-4 bg-white text-primary px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors inline-block">
                                Jelajahi
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section id="featured" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl lg:text-4xl font-display font-bold text-center text-gray-900 mb-4">
                 Produk Unggulan
            </h2>
            <p class="text-xl text-gray-600 text-center mb-12">
                Pilihan terbaik dengan kualitas premium
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($premiumProducts as $product)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden product-card transition-all duration-300">
                    <div class="relative">
                        <div class="h-64 bg-gradient-to-br {{ $product['color'] }} flex items-center justify-center">
                            <span class="text-5xl">{{ $product['image'] }}</span>
                        </div>
                        @if(isset($product['badge']))
                        <div class="absolute top-4 right-4">
                            <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $product['badge'] }}
                            </span>
                        </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h4 class="font-semibold text-gray-800 mb-2 text-lg">{{ $product['name'] }}</h4>
                        <div class="flex items-center mb-3">
                            <span class="text-yellow-400">
                                @for($i = 0; $i < 5; $i++)
                                    {{ $i < $product['rating'] ? '⭐' : '☆' }}
                                @endfor
                            </span>
                            <span class="text-sm text-gray-600 ml-2">({{ $product['review_count'] }})</span>
                        </div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xl font-bold text-primary">Rp {{ number_format($product['price'], 0, ',', '.') }}</span>
                            @if(isset($product['original_price']))
                            <span class="text-sm text-gray-500 line-through">Rp {{ number_format($product['original_price'], 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <a href="{{ route('product.detail', $product['id']) }}" 
                           class="w-full bg-primary hover:bg-primary-600 text-white py-3 rounded-lg font-semibold transition-colors duration-300 flex items-center justify-center">
                            <span class="mr-2">🛒</span>
                            Tambah Keranjang
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection