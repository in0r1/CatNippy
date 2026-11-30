<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class ProductReviewSeeder extends Seeder
{
    public function run(): void
    {
        // Customers who have purchased and received products.
        $customers = [
            'emma' => 'emma.wilson@gmail.com',
            'oliver' => 'oliver.bennett@outlook.com',
            'james' => 'james.mitchell@gmail.com',
        ];

        $users = User::whereIn('email', array_values($customers))
            ->get()
            ->keyBy('email');

        // Load products using their actual slugs.
        $products = Product::all()->keyBy('slug');

        $reviews = [
            // Emma Wilson - CN-2026-0001
            [
                'customer' => 'emma',
                'product' => 'cat-trip',
                'rating' => 5,
                'title' => 'A little goes a long way!',
                'body' => 'My cat absolutely loves this stuff. I sprinkled a little on her scratching post and she immediately started playing with it. The packaging is convenient too.',
                'days_ago' => 65,
            ],
            [
                'customer' => 'emma',
                'product' => 'januszka-the-mouse',
                'rating' => 5,
                'title' => 'Her new favourite toy',
                'body' => 'This little mouse has quickly become my cat\'s favourite toy. She carries it around the house and plays with it every evening. Definitely worth buying.',
                'days_ago' => 65,
            ],
            [
                'customer' => 'emma',
                'product' => 'mighty-whisker',
                'rating' => 4,
                'title' => 'Really nice quality',
                'body' => 'The aroma is much stronger than the catnip I used to buy from regular pet stores. My cat enjoys it a lot. Slightly expensive, but the quality is good.',
                'days_ago' => 64,
            ],

            // Emma Wilson - CN-2026-0008
            [
                'customer' => 'emma',
                'product' => 'stick-of-happiness',
                'rating' => 5,
                'title' => 'Surprisingly entertaining',
                'body' => 'I was not sure whether my cat would like matatabi, but she absolutely loves these sticks. She spends ages sniffing and chewing them. Great alternative to regular catnip.',
                'days_ago' => 103,
            ],
            [
                'customer' => 'emma',
                'product' => 'purring-garden',
                'rating' => 4,
                'title' => 'Nice addition to the windowsill',
                'body' => 'The plant arrived in good condition and looks lovely. My cat occasionally takes a few bites from the leaves. Easy to maintain so far.',
                'days_ago' => 102,
            ],

            // Oliver Bennett - CN-2026-0002
            [
                'customer' => 'oliver',
                'product' => 'premium-package',
                'rating' => 5,
                'title' => 'A great gift for cat owners',
                'body' => 'Bought this as a treat for my cat and it was definitely worth it. There is a nice variety of products in the package, and everything arrived in good condition. The spray and cushion are particular favourites.',
                'days_ago' => 48,
            ],

            // James Mitchell - CN-2026-0004
            [
                'customer' => 'james',
                'product' => 'purring-gift',
                'rating' => 5,
                'title' => 'Perfect little gift',
                'body' => 'Bought this for my cat and she was interested in the toys straight away. Nice presentation and good value for the price. Would happily order again.',
                'days_ago' => 13,
            ],
            [
                'customer' => 'james',
                'product' => 'cat-magnet',
                'rating' => 4,
                'title' => 'Works really well',
                'body' => 'The spray is easy to use and helped make an old toy interesting again. A little goes a long way, so the bottle should last quite a while.',
                'days_ago' => 13,
            ],
        ];

        foreach ($reviews as $review) {
            $email = $customers[$review['customer']];

            $user = $users->get($email);

            if (!$user) {
                throw new RuntimeException(
                    "Review customer not found: {$email}. Run UserSeeder first."
                );
            }

            $product = $products->get($review['product']);

            if (!$product) {
                throw new RuntimeException(
                    "Review product not found: {$review['product']}. Run ProductSeeder first."
                );
            }

            $createdAt = now()->subDays($review['days_ago']);

            ProductReview::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                ],
                [
                    'rating' => $review['rating'],
                    'title' => $review['title'],
                    'body' => $review['body'],
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]
            );
        }
    }
}