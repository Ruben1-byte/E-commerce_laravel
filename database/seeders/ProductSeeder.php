<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        /** @var \Illuminate\Support\Collection<string, Brand> $brands */
        $brands = Brand::all()->keyBy('slug');
        /** @var \Illuminate\Support\Collection<string, Category> $categories */
        $categories = Category::all()->keyBy('slug');

        foreach ($this->products() as $data) {
            $brand = $brands->get($data['brand']);
            $category = $categories->get($data['category']);

            // Lewati bila brand/kategori acuan tidak ditemukan (menjaga integritas FK).
            if ($brand === null || $category === null) {
                continue;
            }

            Product::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'brand_id' => $brand->id,
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'price' => $data['price'],
                    'stock' => $data['stock'],
                    'description' => $data['description'],
                    'specifications' => $data['specifications'],
                    'image' => null,
                    'warranty_months' => $data['warranty_months'],
                ]
            );
        }
    }

    /**
     * Definisi produk dummy. Kolom 'specifications' sengaja berbeda struktur
     * per kategori untuk memperlihatkan fleksibilitas tipe data JSON.
     *
     * @return array<int, array{
     *     brand: string,
     *     category: string,
     *     name: string,
     *     price: int,
     *     stock: int,
     *     warranty_months: int,
     *     description: string,
     *     specifications: array<string, string>
     * }>
     */
    private function products(): array
    {
        return [
            [
                'brand' => 'keychron',
                'category' => 'keyboard',
                'name' => 'Keychron K8 Pro',
                'price' => 1499000,
                'stock' => 25,
                'warranty_months' => 12,
                'description' => 'Keyboard mekanikal nirkabel TKL dengan dukungan hot-swappable dan QMK/VIA.',
                'specifications' => [
                    'Tipe Switch' => 'Gateron G Pro Brown',
                    'Layout' => 'TKL (87 keys)',
                    'Konektivitas' => 'Bluetooth 5.1 / USB-C',
                    'Hot-swappable' => 'Ya',
                    'Backlight' => 'RGB',
                ],
            ],
            [
                'brand' => 'logitech',
                'category' => 'keyboard',
                'name' => 'Logitech MX Keys S',
                'price' => 1799000,
                'stock' => 18,
                'warranty_months' => 12,
                'description' => 'Keyboard produktivitas full-size dengan smart backlight dan koneksi multi-device.',
                'specifications' => [
                    'Layout' => 'Full-size',
                    'Konektivitas' => 'Bluetooth / Logi Bolt USB',
                    'Backlight' => 'Smart adaptive',
                    'Daya Tahan Baterai' => 'Hingga 10 hari (backlight aktif)',
                ],
            ],
            [
                'brand' => 'logitech',
                'category' => 'mouse',
                'name' => 'Logitech MX Master 3S',
                'price' => 1399000,
                'stock' => 30,
                'warranty_months' => 12,
                'description' => 'Mouse produktivitas dengan sensor 8000 DPI dan scroll MagSpeed senyap.',
                'specifications' => [
                    'DPI' => '8000',
                    'Jumlah Tombol' => '7',
                    'Konektivitas' => 'Bluetooth / Logi Bolt',
                    'Daya Tahan Baterai' => 'Hingga 70 hari',
                ],
            ],
            [
                'brand' => 'razer',
                'category' => 'mouse',
                'name' => 'Razer DeathAdder V3 Pro',
                'price' => 2299000,
                'stock' => 15,
                'warranty_months' => 24,
                'description' => 'Mouse gaming nirkabel ultra-ringan dengan sensor Focus Pro 30K.',
                'specifications' => [
                    'DPI' => '30000',
                    'Sensor' => 'Focus Pro 30K Optical',
                    'Bobot' => '63 gram',
                    'Polling Rate' => '1000 Hz',
                    'Konektivitas' => 'HyperSpeed Wireless',
                ],
            ],
            [
                'brand' => 'razer',
                'category' => 'headset',
                'name' => 'Razer BlackShark V2',
                'price' => 1399000,
                'stock' => 22,
                'warranty_months' => 24,
                'description' => 'Headset esports dengan driver TriForce Titanium 50mm dan mikrofon HyperClear.',
                'specifications' => [
                    'Ukuran Driver' => '50mm TriForce Titanium',
                    'Konektivitas' => '3.5mm / USB (DAC)',
                    'Mikrofon' => 'HyperClear Cardioid',
                    'Surround' => 'THX Spatial Audio',
                ],
            ],
            [
                'brand' => 'corsair',
                'category' => 'headset',
                'name' => 'Corsair HS55 Stereo',
                'price' => 799000,
                'stock' => 28,
                'warranty_months' => 24,
                'description' => 'Headset gaming ringan dengan bantalan memory foam dan mikrofon fleksibel.',
                'specifications' => [
                    'Ukuran Driver' => '50mm neodymium',
                    'Konektivitas' => '3.5mm',
                    'Bobot' => '262 gram',
                    'Mikrofon' => 'Omnidirectional lepas-pasang',
                ],
            ],
            [
                'brand' => 'asus',
                'category' => 'monitor',
                'name' => 'ASUS TUF Gaming VG27AQ',
                'price' => 4299000,
                'stock' => 12,
                'warranty_months' => 36,
                'description' => 'Monitor gaming 27 inci QHD 165Hz dengan teknologi ELMB Sync.',
                'specifications' => [
                    'Ukuran' => '27 inci',
                    'Panel' => 'IPS',
                    'Resolusi' => '2560 x 1440 (QHD)',
                    'Refresh Rate' => '165 Hz',
                    'Response Time' => '1ms MPRT',
                ],
            ],
            [
                'brand' => 'samsung',
                'category' => 'monitor',
                'name' => 'Samsung Odyssey G5',
                'price' => 3999000,
                'stock' => 10,
                'warranty_months' => 36,
                'description' => 'Monitor gaming melengkung 27 inci QHD 144Hz dengan HDR10.',
                'specifications' => [
                    'Ukuran' => '27 inci',
                    'Panel' => 'VA',
                    'Resolusi' => '2560 x 1440 (QHD)',
                    'Refresh Rate' => '144 Hz',
                    'Kelengkungan' => '1000R',
                ],
            ],
            [
                'brand' => 'corsair',
                'category' => 'ram',
                'name' => 'Corsair Vengeance 16GB DDR4',
                'price' => 749000,
                'stock' => 40,
                'warranty_months' => 60,
                'description' => 'Memori desktop DDR4 dengan profil rendah dan performa stabil.',
                'specifications' => [
                    'Kapasitas' => '16GB (2 x 8GB)',
                    'Tipe' => 'DDR4',
                    'Kecepatan' => '3200 MHz',
                    'Latency' => 'CL16',
                ],
            ],
            [
                'brand' => 'kingston',
                'category' => 'ram',
                'name' => 'Kingston Fury Beast 32GB DDR5',
                'price' => 1649000,
                'stock' => 20,
                'warranty_months' => 60,
                'description' => 'Memori DDR5 berkecepatan tinggi untuk sistem generasi terbaru.',
                'specifications' => [
                    'Kapasitas' => '32GB (2 x 16GB)',
                    'Tipe' => 'DDR5',
                    'Kecepatan' => '5600 MHz',
                    'Latency' => 'CL40',
                ],
            ],
            [
                'brand' => 'samsung',
                'category' => 'ssd',
                'name' => 'Samsung 980 Pro 1TB',
                'price' => 1899000,
                'stock' => 24,
                'warranty_months' => 60,
                'description' => 'SSD NVMe PCIe 4.0 dengan kecepatan baca hingga 7000 MB/s.',
                'specifications' => [
                    'Kapasitas' => '1TB',
                    'Interface' => 'PCIe 4.0 NVMe',
                    'Form Factor' => 'M.2 2280',
                    'Kecepatan Baca' => '7000 MB/s',
                    'Kecepatan Tulis' => '5000 MB/s',
                ],
            ],
            [
                'brand' => 'kingston',
                'category' => 'ssd',
                'name' => 'Kingston NV2 500GB',
                'price' => 599000,
                'stock' => 35,
                'warranty_months' => 36,
                'description' => 'SSD NVMe PCIe 4.0 hemat biaya untuk upgrade penyimpanan.',
                'specifications' => [
                    'Kapasitas' => '500GB',
                    'Interface' => 'PCIe 4.0 NVMe',
                    'Form Factor' => 'M.2 2280',
                    'Kecepatan Baca' => '3500 MB/s',
                ],
            ],
            [
                'brand' => 'logitech',
                'category' => 'webcam',
                'name' => 'Logitech Brio 4K',
                'price' => 2499000,
                'stock' => 14,
                'warranty_months' => 24,
                'description' => 'Webcam 4K Ultra HD dengan HDR dan autofokus untuk konferensi profesional.',
                'specifications' => [
                    'Resolusi' => '4K Ultra HD (3840 x 2160)',
                    'Field of View' => '90 derajat',
                    'Autofokus' => 'Ya',
                    'Konektivitas' => 'USB-C',
                ],
            ],
            [
                'brand' => 'anker',
                'category' => 'power-bank',
                'name' => 'Anker PowerCore 20000 PD',
                'price' => 649000,
                'stock' => 50,
                'warranty_months' => 18,
                'description' => 'Power bank kapasitas besar dengan Power Delivery 20W.',
                'specifications' => [
                    'Kapasitas' => '20000 mAh',
                    'Output' => '20W USB-C PD',
                    'Jumlah Port' => '2 (USB-C + USB-A)',
                    'Fast Charging' => 'Ya',
                ],
            ],
            [
                'brand' => 'anker',
                'category' => 'power-bank',
                'name' => 'Anker 737 Power Bank',
                'price' => 1799000,
                'stock' => 16,
                'warranty_months' => 18,
                'description' => 'Power bank 24000 mAh dengan output 140W dan layar digital.',
                'specifications' => [
                    'Kapasitas' => '24000 mAh',
                    'Output' => '140W',
                    'Layar' => 'Digital LED',
                    'Jumlah Port' => '3 (2 USB-C + 1 USB-A)',
                ],
            ],
        ];
    }
}