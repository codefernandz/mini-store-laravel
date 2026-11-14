<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Seeder de productos de demo.
 *
 * Puebla la tabla 'products' con 10 registros realistas para que el catálogo
 * tenga contenido desde el primer `php artisan migrate --seed`.
 * Usamos datos hardcodeados (no Faker).
 */
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Auriculares Bluetooth',
                'description' => 'Auriculares inalámbricos con cancelación de ruido activa y 30h de batería.',
                'price' => 89.99,
                'stock' => 15,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=400&auto=format&fit=crop',
            ],
            [
                'name' => 'Teclado Mecánico RGB',
                'description' => 'Teclado mecánico RGB con switches táctiles y reposamuñecas magnético.',
                'price' => 129.50,
                'stock' => 8,
                'image' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?q=80&w=400&auto=format&fit=crop',
            ],
            [
                'name' => 'Monitor 27" 4K',
                'description' => 'Monitor IPS 4K UHD con HDR10, 60Hz y cobertura sRGB del 99%.',
                'price' => 349.00,
                'stock' => 5,
                'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?q=80&w=400&auto=format&fit=crop',
            ],
            [
                'name' => 'Ratón Ergonómico',
                'description' => 'Ratón vertical inalámbrico con sensor de 4000 DPI y diseño ergonómico.',
                'price' => 45.75,
                'stock' => 22,
                'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?q=80&w=400&auto=format&fit=crop',
            ],
            [
                'name' => 'Webcam Full HD',
                'description' => 'Webcam 1080p 60fps con micrófono dual y obturador de privacidad.',
                'price' => 79.99,
                'stock' => 12,
                'image' => 'https://images.unsplash.com/photo-1587826080692-f439cd0b70da?q=80&w=400&auto=format&fit=crop',
            ],
            [
                'name' => 'Altavoz Portátil',
                'description' => 'Altavoz Bluetooth resistente al agua IPX7 con 20h de reproducción.',
                'price' => 59.90,
                'stock' => 30,
                'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?q=80&w=400&auto=format&fit=crop',
            ],
            [
                'name' => 'Disco SSD 1TB NVMe',
                'description' => 'Unidad SSD NVMe PCIe 4.0 con 7000 MB/s de lectura secuencial.',
                'price' => 119.99,
                'stock' => 18,
                'image' => 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?q=80&w=400&auto=format&fit=crop',
            ],
            [
                'name' => 'Hub USB-C 7 en 1',
                'description' => 'Hub con HDMI 4K, 3 puertos USB 3.0, lector SD y carga PD 100W.',
                'price' => 39.95,
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1625842268584-8f3296236761?q=80&w=400&auto=format&fit=crop',
            ],
            [
                'name' => 'Silla Ergonómica',
                'description' => 'Silla de oficina con soporte lumbar ajustable, reposabrazos 4D y malla transpirable.',
                'price' => 249.00,
                'stock' => 3,
                'image' => 'https://images.unsplash.com/photo-1505797149-43b0069ec26b?q=80&w=400&auto=format&fit=crop',
            ],
            [
                'name' => 'Cable HDMI 2.1',
                'description' => 'Cable HDMI 2.1 de 2m con soporte 8K@60Hz y 4K@120Hz, certificado.',
                'price' => 19.99,
                'stock' => 45,
                'image' => 'https://images.unsplash.com/photo-1533282960533-51328aa49826?q=80&w=400&auto=format&fit=crop',
            ],
        ];

        // Product::create() respeta el $fillable y rellena timestamps automáticamente.
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
