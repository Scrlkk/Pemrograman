<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Elektronik
            [
                'nama' => 'Laptop Dell XPS 13',
                'deskripsi' => 'Laptop ultra-slim dengan prosesor Intel i7, RAM 16GB, SSD 512GB',
                'category' => 'Elektronik',
                'harga' => 12000000,
                'stok' => 15,
            ],
            [
                'nama' => 'iPhone 15 Pro',
                'deskripsi' => 'Smartphone flagship dengan layar OLED 6.1 inci',
                'category' => 'Elektronik',
                'harga' => 18999000,
                'stok' => 20,
            ],
            [
                'nama' => 'Samsung 65" QLED TV',
                'deskripsi' => 'TV 4K dengan teknologi QLED dan AI upscaling',
                'category' => 'Elektronik',
                'harga' => 15000000,
                'stok' => 8,
            ],
            [
                'nama' => 'AirPods Pro Max',
                'deskripsi' => 'Headphone premium dengan noise cancellation aktif',
                'category' => 'Elektronik',
                'harga' => 7999000,
                'stok' => 25,
            ],
            [
                'nama' => 'Sony WH-1000XM5',
                'deskripsi' => 'Headphone nirkabel dengan baterai tahan lama 30 jam',
                'category' => 'Elektronik',
                'harga' => 4999000,
                'stok' => 18,
            ],
            [
                'nama' => 'iPad Air 11 inch',
                'deskripsi' => 'Tablet dengan layar Liquid Retina dan prosesor M1',
                'category' => 'Elektronik',
                'harga' => 8999000,
                'stok' => 12,
            ],
            [
                'nama' => 'Google Pixel 8 Pro',
                'deskripsi' => 'Smartphone dengan AI camera features terbaik',
                'category' => 'Elektronik',
                'harga' => 13999000,
                'stok' => 16,
            ],
            [
                'nama' => 'Canon EOS R8',
                'deskripsi' => 'Kamera mirrorless full-frame 24.2MP',
                'category' => 'Elektronik',
                'harga' => 22000000,
                'stok' => 5,
            ],
            [
                'nama' => 'Nintendo Switch OLED',
                'deskripsi' => 'Konsol gaming portable dengan layar OLED',
                'category' => 'Elektronik',
                'harga' => 5499000,
                'stok' => 30,
            ],
            [
                'nama' => 'DJI Air 3S Drone',
                'deskripsi' => 'Drone dengan kamera 48MP dan durasi terbang 46 menit',
                'category' => 'Elektronik',
                'harga' => 12999000,
                'stok' => 7,
            ],
            [
                'nama' => 'Smart Watch Apple Watch Ultra',
                'deskripsi' => 'Smartwatch tahan lama dengan layar Retina Xtra-Bright',
                'category' => 'Elektronik',
                'harga' => 10999000,
                'stok' => 22,
            ],
            [
                'nama' => 'External SSD Samsung T7',
                'deskripsi' => 'SSD eksternal 1TB dengan kecepatan hingga 1050MB/s',
                'category' => 'Elektronik',
                'harga' => 1299000,
                'stok' => 50,
            ],

            // Furniture
            [
                'nama' => 'Sofa L-Shape Premium',
                'deskripsi' => 'Sofa berbentuk L dengan bahan kain berkualitas tinggi',
                'category' => 'Furniture',
                'harga' => 8500000,
                'stok' => 6,
            ],
            [
                'nama' => 'Meja Makan Kayu Jati',
                'deskripsi' => 'Meja makan 6 kursi dari kayu jati solid',
                'category' => 'Furniture',
                'harga' => 6000000,
                'stok' => 4,
            ],
            [
                'nama' => 'Lemari Pakaian Minimalis',
                'deskripsi' => 'Lemari berlapis dengan desain minimalis modern',
                'category' => 'Furniture',
                'harga' => 3500000,
                'stok' => 8,
            ],
            [
                'nama' => 'Tempat Tidur Queen Size',
                'deskripsi' => 'Bed frame dengan spring mattress 160x200cm',
                'category' => 'Furniture',
                'harga' => 5000000,
                'stok' => 5,
            ],
            [
                'nama' => 'Rak Buku Modular',
                'deskripsi' => 'Rak buku dapat disusun sesuai kebutuhan',
                'category' => 'Furniture',
                'harga' => 1500000,
                'stok' => 15,
            ],
            [
                'nama' => 'Kursi Gaming Ergonomis',
                'deskripsi' => 'Kursi dengan bantalan ergonomis dan penyangga lumbar',
                'category' => 'Furniture',
                'harga' => 2500000,
                'stok' => 10,
            ],
            [
                'nama' => 'Meja Kerja Standing',
                'deskripsi' => 'Meja kerja dapat disesuaikan tingginya',
                'category' => 'Furniture',
                'harga' => 3000000,
                'stok' => 9,
            ],
            [
                'nama' => 'Lampu Standing Modern',
                'deskripsi' => 'Lampu berdiri dengan desain minimalis',
                'category' => 'Furniture',
                'harga' => 800000,
                'stok' => 20,
            ],
            [
                'nama' => 'Coffee Table Marmer',
                'deskripsi' => 'Meja kopi dengan permukaan marmer asli',
                'category' => 'Furniture',
                'harga' => 2000000,
                'stok' => 7,
            ],
            [
                'nama' => 'Kursi Santai Minimalis',
                'deskripsi' => 'Kursi untuk bersantai dengan desain sederhana',
                'category' => 'Furniture',
                'harga' => 1200000,
                'stok' => 12,
            ],

            // Aksesoris
            [
                'nama' => 'Jam Tangan Rolex Submariner',
                'deskripsi' => 'Jam tangan mewah dengan mekanisme otomatis',
                'category' => 'Aksesoris',
                'harga' => 25000000,
                'stok' => 3,
            ],
            [
                'nama' => 'Dompet Kulit Premium',
                'deskripsi' => 'Dompet dari kulit asli dengan banyak kompartemen',
                'category' => 'Aksesoris',
                'harga' => 500000,
                'stok' => 30,
            ],
            [
                'nama' => 'Tas Backpack Travel',
                'deskripsi' => 'Backpack dengan kapasitas 40L untuk travelling',
                'category' => 'Aksesoris',
                'harga' => 1500000,
                'stok' => 18,
            ],
            [
                'nama' => 'Gelang Perhiasan Emas',
                'deskripsi' => 'Gelang emas 18K dengan desain elegan',
                'category' => 'Aksesoris',
                'harga' => 3000000,
                'stok' => 5,
            ],
            [
                'nama' => 'Topi Baseball Branded',
                'deskripsi' => 'Topi baseball dari brand ternama',
                'category' => 'Aksesoris',
                'harga' => 300000,
                'stok' => 50,
            ],
            [
                'nama' => 'Kacamata Hitam Polarized',
                'deskripsi' => 'Kacamata hitam dengan lensa polarized UV protection',
                'category' => 'Aksesoris',
                'harga' => 800000,
                'stok' => 25,
            ],
            [
                'nama' => 'Scarf Silk Original',
                'deskripsi' => 'Syal sutra asli dengan motif eksklusif',
                'category' => 'Aksesoris',
                'harga' => 1200000,
                'stok' => 12,
            ],
            [
                'nama' => 'Cincin Berlian Sertifikat',
                'deskripsi' => 'Cincin dengan berlian asli bersertifikat internasional',
                'category' => 'Aksesoris',
                'harga' => 10000000,
                'stok' => 2,
            ],
            [
                'nama' => 'Kalung Emas Panjang',
                'deskripsi' => 'Kalung emas dengan desain trendy',
                'category' => 'Aksesoris',
                'harga' => 2500000,
                'stok' => 8,
            ],
            [
                'nama' => 'Belt Kulit Asli',
                'deskripsi' => 'Sabuk kulit asli dengan buckle premium',
                'category' => 'Aksesoris',
                'harga' => 600000,
                'stok' => 35,
            ],

            // Fashion
            [
                'nama' => 'Kemeja Formal Pria',
                'deskripsi' => 'Kemeja formal dari bahan katun premium',
                'category' => 'Fashion',
                'harga' => 400000,
                'stok' => 40,
            ],
            [
                'nama' => 'Celana Jeans Branded',
                'deskripsi' => 'Celana jeans dari brand ternama dengan fit perfect',
                'category' => 'Fashion',
                'harga' => 600000,
                'stok' => 45,
            ],
            [
                'nama' => 'Jaket Kulit Pria',
                'deskripsi' => 'Jaket kulit asli dengan jahitan berkualitas',
                'category' => 'Fashion',
                'harga' => 2000000,
                'stok' => 10,
            ],
            [
                'nama' => 'Dress Wanita Casual',
                'deskripsi' => 'Gaun kasual yang nyaman dan stylish',
                'category' => 'Fashion',
                'harga' => 500000,
                'stok' => 35,
            ],
            [
                'nama' => 'Blazer Formal Wanita',
                'deskripsi' => 'Blazer formal dengan potongan modern',
                'category' => 'Fashion',
                'harga' => 1200000,
                'stok' => 12,
            ],
            [
                'nama' => 'Kaos Graphic Tshirt',
                'deskripsi' => 'Kaos dengan desain grafis eksklusif',
                'category' => 'Fashion',
                'harga' => 250000,
                'stok' => 80,
            ],
            [
                'nama' => 'Legging Olahraga Premium',
                'deskripsi' => 'Legging dari bahan premium yang breathable',
                'category' => 'Fashion',
                'harga' => 400000,
                'stok' => 50,
            ],
            [
                'nama' => 'Hoodie Sweater Tebal',
                'deskripsi' => 'Hoodie tebal untuk cuaca dingin',
                'category' => 'Fashion',
                'harga' => 600000,
                'stok' => 28,
            ],
            [
                'nama' => 'Rok Mini Pleat',
                'deskripsi' => 'Rok mini dengan lipatan pleat',
                'category' => 'Fashion',
                'harga' => 450000,
                'stok' => 22,
            ],
            [
                'nama' => 'Cardigan Wanita Musim Dingin',
                'deskripsi' => 'Cardigan nyaman untuk musim dingin',
                'category' => 'Fashion',
                'harga' => 700000,
                'stok' => 18,
            ],

            // Makanan
            [
                'nama' => 'Kopi Premium Arabika',
                'deskripsi' => 'Kopi arabika pilihan dari daerah pegunungan',
                'category' => 'Makanan',
                'harga' => 150000,
                'stok' => 100,
            ],
            [
                'nama' => 'Coklat Belgia Import',
                'deskripsi' => 'Coklat premium dari Belgia dengan rasa authentic',
                'category' => 'Makanan',
                'harga' => 350000,
                'stok' => 25,
            ],
            [
                'nama' => 'Teh Putih Organik',
                'deskripsi' => 'Teh putih organik dari perkebunan terpercaya',
                'category' => 'Makanan',
                'harga' => 120000,
                'stok' => 50,
            ],
            [
                'nama' => 'Madu Asli Alami',
                'deskripsi' => 'Madu murni tanpa campuran dari lebah ternak',
                'category' => 'Makanan',
                'harga' => 200000,
                'stok' => 40,
            ],
            [
                'nama' => 'Kacang Mete Panggang',
                'deskripsi' => 'Kacang mete panggang dengan garam premium',
                'category' => 'Makanan',
                'harga' => 180000,
                'stok' => 60,
            ],
            [
                'nama' => 'Roti Artisan Sourdough',
                'deskripsi' => 'Roti artisan dengan fermentasi alami',
                'category' => 'Makanan',
                'harga' => 80000,
                'stok' => 35,
            ],
            [
                'nama' => 'Keju Cheddar Import',
                'deskripsi' => 'Keju Cheddar premium dari Amerika',
                'category' => 'Makanan',
                'harga' => 250000,
                'stok' => 20,
            ],
            [
                'nama' => 'Minyak Zaitun Extra Virgin',
                'deskripsi' => 'Minyak zaitun extra virgin dari Italia',
                'category' => 'Makanan',
                'harga' => 300000,
                'stok' => 15,
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::query()->where('name', $productData['category'])->first();

            if ($category) {
                Product::query()->create([
                    'nama' => $productData['nama'],
                    'deskripsi' => $productData['deskripsi'],
                    'category_id' => $category->id,
                    'harga' => $productData['harga'],
                    'stok' => $productData['stok'],
                ]);
            }
        }
    }
}
