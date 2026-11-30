<?php

namespace Database\Seeders;

use App\Models\LowStockAlert;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * 14 menu asli. Setiap menu memakai satu foto dari public/images/menu.
     * Tag/tone sengaja disimpan sebagai kolom asli agar filter admin konsisten.
     */
    private const MENU = [
        ['Original Usucha', 10000, 'original-usucha.jpg', 'Original', 'latte', 'Americano-nya matcha. Pahit alami karena hanya pure matcha dan air. Tanpa gula dan susu.'],
        ['Signature Authentic Matcha Latte', 15000, 'authentic-matcha-latte.jpg', 'Signature', 'latte', 'Pure matcha di-cold whisk pakai susu dan gula (optional). Creamy, manis, umami dengan hint pahit.'],
        ['Signature Cheezy Matcha Latte', 18000, 'cheezy-matcha-latte.jpg', 'Signature', 'milk', 'Matcha latte dengan signature cheezy cream.'],
        ['Coffe Dirty Matcha', 17000, 'coffe-dirty-matcha.jpg', 'Coffee & Matcha', 'choco', 'Matcha latte ditabrak dengan coffee-shot blend Arabica dan Robusta khas Mandailing.'],
        ['Creamy Pink Matcha', 18000, 'creamy-pink-matcha.jpg', 'Creamy', 'berry', 'Matcha latte dengan pink cream bunga Sakura yang floral aromatic.'],
        ['Creamy Ubee Matcha', 18000, 'creamy-ubee-matcha.jpg', 'Creamy', 'latte', 'Matcha latte dengan manis dan creamy-nya ubee.'],
        ['Creamy Choco Matcha', 18000, 'creamy-choco-matcha.jpg', 'Creamy', 'choco', 'Matcha latte dengan rich chocolate.'],
        ['Refreshing Ichigo Matcha', 18000, 'refreshing-ichigo-matcha.jpg', 'Refreshing', 'berry', 'Matcha latte dengan selai buah strawberry asli yang asem, manis dan segar.'],
        ['Refreshing Pistacio Matcha', 18000, 'refreshing-pistacio-matcha.jpg', 'Refreshing', 'milk', 'Perpaduan creamy pistachio dan matcha autentik, menghadirkan rasa yang lembut, nutty, dan berkelas.'],
        ['Non Matcha Strawberry Milk', 15000, 'strawberry-milk.jpg', 'Non Matcha', 'berry', 'Strawberry Milk dibuat dari selai stroberi pilihan yang menghasilkan rasa creamy dan menyegarkan.'],
        ['Non Matcha Ubee Milk', 13000, 'ubee-milk.jpg', 'Non Matcha', 'berry', 'Ube Milk dengan cita rasa ubi ungu yang khas, creamy, manis, dan lembut di setiap tegukan.'],
        ['Non Matcha Coklat Milk', 13000, 'coklat-milk.jpg', 'Non Matcha', 'choco', 'Perpaduan cokelat dan susu yang creamy, dengan sensasi cokelat yang hangat dan akrab.'],
        ['Non Matcha Kopi Gula Aren', 10000, 'kopi-gula-aren.jpg', 'Non Matcha', 'choco', 'Coffee dengan sentuhan gula aren. Manisnya lembut, pahitnya seimbang, dengan aroma caramel yang bikin nagih.'],
        ['Special Series Brown Sugar Matcha', 17000, 'brown-sugar-matcha.jpg', 'Special Series', 'choco', 'Perpaduan gula aren dan matcha autentik, menghadirkan rasa yang lembut dan berkelas.'],
    ];

    /** Stok S/M/L: sengaja ada yang menipis dan habis agar halaman stok hidup. */
    private const STOCKS = [
        [50, 40, 30], [48, 35, 22], [8, 20, 15], [60, 45, 30], [42, 30, 18],
        [55, 40, 25], [0, 12, 9], [38, 25, 14], [52, 36, 20], [44, 28, 16],
        [46, 32, 18], [50, 38, 24], [6, 15, 10], [40, 26, 12],
    ];

    private const SIZES = [
        ['variant_name' => 'Size S', 'additional_price' => 0],
        ['variant_name' => 'Size M', 'additional_price' => 3000],
        ['variant_name' => 'Size L', 'additional_price' => 6000],
    ];

    public function run(): void
    {
        foreach (self::MENU as $index => [$name, $price, $photo, $tag, $tone, $description]) {
            $cost = (int) (round(($price * 0.6) / 500) * 500);
            $threshold = 10;
            $stocks = self::STOCKS[$index];

            $product = Product::create([
                'name' => $name,
                'description' => $description,
                'base_price' => $price,
                'cost_price' => $cost,
                'weight_grams' => 500,
                'image_url' => 'images/menu/'.$photo,
                'is_active' => true,
            ]);

            // tag/tone tidak masuk $fillable, jadi ditulis lewat forceFill.
            $product->forceFill(['tag' => $tag, 'tone' => $tone])->save();

            foreach (self::SIZES as $sizeIndex => $size) {
                $product->variants()->create([
                    'variant_name' => $size['variant_name'],
                    'additional_price' => $size['additional_price'],
                    'stock' => $stocks[$sizeIndex],
                ]);
            }

            LowStockAlert::create([
                'product_id' => $product->id,
                'min_threshold' => $threshold,
                'is_notified' => collect($stocks)->contains(fn (int $stock) => $stock < $threshold),
            ]);
        }
    }
}
