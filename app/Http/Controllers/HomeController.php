<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama
     */
    public function index()
    {
        // Data produk untuk hero marquee (produk unggulan)
        $featuredProducts = [
            [
                'id' => 1,
                'name' => 'Dress Elegant Premium',
                'price' => 189000,
                'original_price' => 229000,
                'rating' => 5,
                'review_count' => 128,
                'image' => 'https://i.etsystatic.com/32446848/r/il/93d598/5401350817/il_fullxfull.5401350817_59oq.jpg',
                'badge' => 'HOT',
                'color' => 'from-pink-100 to-purple-100'
            ],
            [
                'id' => 2,
                'name' => 'Blouse Lux Signature',
                'price' => 159000,
                'original_price' => 199000,
                'rating' => 5,
                'review_count' => 95,
                'image' => 'https://i.etsystatic.com/32446848/r/il/3566c1/5384364343/il_1588xN.5384364343_iqpb.jpg',
                'badge' => 'NEW',
                'color' => 'from-blue-100 to-cyan-100'
            ],
            [
                'id' => 3,
                'name' => 'Set Premium Wanita',
                'price' => 229000,
                'original_price' => 299000,
                'rating' => 5,
                'review_count' => 204,
                'image' => '👚',
                'badge' => 'SALE',
                'color' => 'from-purple-100 to-pink-100'
            ],
            [
                'id' => 4,
                'name' => 'Kemeja Pria Premium',
                'price' => 179000,
                'original_price' => 219000,
                'rating' => 4,
                'review_count' => 87,
                'image' => '👔',
                'badge' => 'BEST',
                'color' => 'from-blue-50 to-cyan-100'
            ]
        ];

        // Data kategori
        $categories = [
            [
                'name' => 'Fashion Wanita',
                'description' => 'Koleksi Terbaru',
                'icon' => 'https://i.etsystatic.com/46259606/r/il/30b31e/5888501883/il_794xN.5888501883_ka13.jpg',
                'color' => 'from-pink-50 to-rose-100',
                'count' => 45
            ],
            [
                'name' => 'Fashion Pria',
                'description' => 'Gaya Modern',
                'icon' => 'https://i.etsystatic.com/33022289/r/il/c6f2c1/4640928139/il_fullxfull.4640928139_msbw.jpg',
                'color' => 'from-blue-50 to-cyan-100',
                'count' => 32
            ],
            [
                'name' => 'Koleksi Premium',
                'description' => 'Eksklusif & Limited',
                'icon' => 'https://down-id.img.susercontent.com/file/id-11134207-7rasg-m3un3nuxkul8f7',
                'color' => 'from-amber-50 to-yellow-100',
                'count' => 18
            ]
        ];

        // Data produk unggulan untuk section featured
        $premiumProducts = [
            [
                'id' => 5,
                'name' => 'Blouse Silk Premium',
                'price' => 229000,
                'original_price' => 299000,
                'rating' => 5,
                'review_count' => 204,
                'image' => '👚',
                'badge' => 'HOT',
                'color' => 'from-purple-100 to-pink-100'
            ],
            [
                'id' => 6,
                'name' => 'Dress Malam Elegant',
                'price' => 329000,
                'original_price' => 399000,
                'rating' => 5,
                'review_count' => 156,
                'image' => '👗',
                'badge' => 'PREMIUM',
                'color' => 'from-red-100 to-pink-100'
            ],
            [
                'id' => 7,
                'name' => 'Kemeja Linen Pria',
                'price' => 199000,
                'original_price' => 249000,
                'rating' => 4,
                'review_count' => 92,
                'image' => '👔',
                'badge' => 'NEW',
                'color' => 'from-green-100 to-blue-100'
            ],
            [
                'id' => 8,
                'name' => 'Set Casual Wanita',
                'price' => 179000,
                'original_price' => 219000,
                'rating' => 4,
                'review_count' => 118,
                'image' => '👚',
                'badge' => 'SALE',
                'color' => 'from-yellow-100 to-orange-100'
            ]
        ];

        return view('pages.home', compact('featuredProducts', 'categories', 'premiumProducts'));
    }

    /**
     * Menampilkan halaman kategori
     */
    public function categories()
    {
        $categories = [
            [
                'name' => 'Baju Wanita',
                'slug' => 'baju-wanita',
                'product_count' => 156,
                'image' => 'https://i.etsystatic.com/46259606/r/il/30b31e/5888501883/il_794xN.5888501883_ka13.jpg',
                'subcategories' => ['Dress', 'Blouse', 'Rok', 'Gamis']
            ],
            [
                'name' => 'Baju Pria',
                'slug' => 'baju-pria',
                'product_count' => 89,
                'image' => 'https://down-id.img.susercontent.com/file/sg-11134201-7rbk0-lkswvy4hb23yb7',
                'subcategories' => ['Kemeja', 'Kaos', 'Celana', 'Jaket']
            ],
            [
                'name' => 'Fashion Muslim',
                'slug' => 'fashion-muslim',
                'product_count' => 67,
                'image' => 'https://cdn-1.timesmedia.co.id/images/2022/04/02/Baju-Muslim-Kasual.jpg',
                'subcategories' => ['Mukena', 'Gamis', 'Kerudung', 'Baju Koko']
            ],
            [
                'name' => 'Aksesoris',
                'slug' => 'aksesoris',
                'product_count' => 45,
                'image' => '💍',
                'subcategories' => ['Tas', 'Sepatu', 'Perhiasan', 'Scarf']
            ]
        ];

        return view('pages.categories', compact('categories'));
    }

    /**
     * Menampilkan halaman produk
     */
    public function products(Request $request)
    {
        // Filter logic akan ditambahkan di sini
        $products = [
            // Data produk akan diisi dari database
        ];

        return view('pages.products', compact('products'));
    }

    /**
     * Menampilkan detail produk
     */
    public function productDetail($id)
    {
        // Logic untuk mengambil detail produk dari database
        $product = [
            'id' => $id,
            'name' => 'Dress Elegant Premium',
            'price' => 189000,
            'original_price' => 229000,
            'description' => 'Dress elegant dengan bahan premium cotton yang nyaman dipakai sehari-hari. Desain modern dengan cutting yang tepat untuk penampilan maksimal.',
            'images' => ['👗', '👗', '👗', '👗'],
            'sizes' => ['S', 'M', 'L', 'XL'],
            'colors' => ['Black', 'Navy', 'Red', 'White'],
            'rating' => 4.8,
            'review_count' => 128,
            'in_stock' => true,
            'stock_quantity' => 15
        ];

        return view('pages.product-detail', compact('product'));
    }

    /**
     * Menampilkan halaman tentang kami
     */
    public function about()
    {
        $aboutData = [
            'company_name' => 'Butik Elegance',
            'tagline' => 'Fashion Premium Terjangkau',
            'description' => 'Butik Elegance hadir untuk memberikan pengalaman berbelanja fashion premium dengan harga terjangkau. Kami berkomitmen untuk menyediakan produk berkualitas tinggi dengan desain yang trendy dan modern.',
            'vision' => 'Menjadi butik fashion terdepan yang memberikan nilai tambah bagi customer melalui produk berkualitas dan pelayanan terbaik.',
            'mission' => 'Menyediakan fashion premium dengan harga terjangkau, memberikan pengalaman berbelanja yang menyenangkan, dan membangun hubungan jangka panjang dengan customer.',
            'values' => ['Kualitas', 'Inovasi', 'Customer First', 'Integritas']
        ];

        return view('pages.about', compact('aboutData'));
    }

    /**
     * Menampilkan halaman kontak
     */
    public function contact()
    {
        $contactInfo = [
            'phone' => '+62 812-3456-7890',
            'email' => 'hello@butikelegance.com',
            'address' => 'Jl. Fashion Modern No. 123, Jakarta Selatan',
            'whatsapp' => '+6281234567890',
            'instagram' => '@butikelegance',
            'business_hours' => [
                'Senin - Jumat' => '09:00 - 21:00',
                'Sabtu - Minggu' => '10:00 - 22:00'
            ]
        ];

        return view('pages.contact', compact('contactInfo'));
    }

    /**
     * Handle contact form submission
     */
    public function contactSubmit(Request $request)
    {
        // Validasi form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        // Logic untuk mengirim email/store data
        // ...

        return back()->with('success', 'Pesan Anda telah berhasil dikirim! Kami akan merespons dalam 1x24 jam.');
    }
}