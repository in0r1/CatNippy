<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Customer accounts created by UserSeeder.
        $customers = [
            'emma' => 'emma.wilson@gmail.com',
            'oliver' => 'oliver.bennett@outlook.com',
            'sophia' => 'sophia.carter@yahoo.com',
            'james' => 'james.mitchell@gmail.com',
            'charlotte' => 'charlotte.davis@outlook.com',
            'henry' => 'henry.thompson@icloud.com',
            'amelia' => 'amelia.robinson@gmail.com',
        ];

        $users = User::whereIn('email', array_values($customers))
            ->get()
            ->keyBy('email');

        // Load actual products from the database.
        $products = Product::all()->keyBy('slug');

        // Sample orders.
        $orders = [
            [
                'number' => 'CN-2026-0001',
                'customer' => 'emma',
                'days_ago' => 72,
                'status' => 'delivered',
                'payment_status' => 'paid',
                'address' => '12 Kwiatowa Street',
                'city' => 'Poznan',
                'postal_code' => '60-101',
                'country' => 'Poland',
                'items' => [
                    ['slug' => 'cat-trip', 'quantity' => 1],
                    ['slug' => 'januszka-the-mouse', 'quantity' => 1],
                    ['slug' => 'mighty-whisker', 'quantity' => 1],
                ],
            ],
            [
                'number' => 'CN-2026-0002',
                'customer' => 'oliver',
                'days_ago' => 55,
                'status' => 'shipped',
                'payment_status' => 'paid',
                'address' => '8 Dluga Street',
                'city' => 'Warsaw',
                'postal_code' => '00-238',
                'country' => 'Poland',
                'items' => [
                    ['slug' => 'premium-package', 'quantity' => 1],
                ],
            ],
            [
                'number' => 'CN-2026-0003',
                'customer' => 'sophia',
                'days_ago' => 31,
                'status' => 'pending',
                'payment_status' => 'pending',
                'address' => '25 Lipowa Street',
                'city' => 'Krakow',
                'postal_code' => '30-702',
                'country' => 'Poland',
                'items' => [
                    ['slug' => 'fish-on-a-high', 'quantity' => 1],
                    ['slug' => 'kitty-cloud', 'quantity' => 1],
                ],
            ],
            [
                'number' => 'CN-2026-0004',
                'customer' => 'james',
                'days_ago' => 20,
                'status' => 'delivered',
                'payment_status' => 'paid',
                'address' => '41 Sloneczna Street',
                'city' => 'Wroclaw',
                'postal_code' => '50-001',
                'country' => 'Poland',
                'items' => [
                    ['slug' => 'purring-gift', 'quantity' => 1],
                    ['slug' => 'cat-magnet', 'quantity' => 1],
                ],
            ],
            [
                'number' => 'CN-2026-0005',
                'customer' => 'charlotte',
                'days_ago' => 12,
                'status' => 'processing',
                'payment_status' => 'paid',
                'address' => '17 Lesna Street',
                'city' => 'Gdansk',
                'postal_code' => '80-001',
                'country' => 'Poland',
                'items' => [
                    ['slug' => 'cat-starter-pack', 'quantity' => 1],
                    ['slug' => 'scratcher-magnet', 'quantity' => 1],
                ],
            ],
            [
                'number' => 'CN-2026-0006',
                'customer' => 'henry',
                'days_ago' => 6,
                'status' => 'pending',
                'payment_status' => 'pending',
                'address' => '6 Ogrodowa Street',
                'city' => 'Lodz',
                'postal_code' => '90-001',
                'country' => 'Poland',
                'items' => [
                    ['slug' => 'meowpower', 'quantity' => 1],
                    ['slug' => 'cat-zen', 'quantity' => 1],
                ],
            ],
            [
                'number' => 'CN-2026-0007',
                'customer' => 'amelia',
                'days_ago' => 2,
                'status' => 'shipped',
                'payment_status' => 'paid',
                'address' => '33 Polna Street',
                'city' => 'Poznan',
                'postal_code' => '60-535',
                'country' => 'Poland',
                'items' => [
                    ['slug' => 'green-tomcat', 'quantity' => 1],
                    ['slug' => 'cat-refill', 'quantity' => 1],
                ],
            ],
            [
                'number' => 'CN-2026-0008',
                'customer' => 'emma',
                'days_ago' => 110,
                'status' => 'delivered',
                'payment_status' => 'paid',
                'address' => '12 Kwiatowa Street',
                'city' => 'Poznan',
                'postal_code' => '60-101',
                'country' => 'Poland',
                'items' => [
                    ['slug' => 'stick-of-happiness', 'quantity' => 2],
                    ['slug' => 'purring-garden', 'quantity' => 1],
                ],
            ],
            [
                'number' => 'CN-2026-0009',
                'customer' => null,
                'guest_name' => 'Daniel Foster',
                'guest_email' => 'daniel.foster@gmail.com',
                'days_ago' => 1,
                'status' => 'pending',
                'payment_status' => 'pending',
                'address' => '19 Parkowa Street',
                'city' => 'Katowice',
                'postal_code' => '40-001',
                'country' => 'Poland',
                'items' => [
                    ['slug' => 'cat-adventure-herbal-trio', 'quantity' => 1],
                ],
            ],
        ];

        // Verify all required products exist.
        foreach ($orders as $orderData) {
            foreach ($orderData['items'] as $itemData) {
                if (!$products->has($itemData['slug'])) {
                    throw new RuntimeException(
                        "Product not found: {$itemData['slug']}. Run ProductSeeder first."
                    );
                }
            }
        }

        foreach ($orders as $data) {

            // Resolve customer details.
            $user = null;

            if ($data['customer'] !== null) {
                $email = $customers[$data['customer']];
                $user = $users->get($email);

                if (!$user) {
                    throw new RuntimeException(
                        "Customer not found: {$email}. Run UserSeeder first."
                    );
                }

                $customerName = $user->name;
                $customerEmail = $user->email;
            } else {
                // Guest checkout.
                $customerName = $data['guest_name'];
                $customerEmail = $data['guest_email'];
            }

            // Calculate order subtotal.
            $subtotalCents = 0;
            $orderItems = [];

            foreach ($data['items'] as $itemData) {
                $product = $products->get($itemData['slug']);
                $quantity = $itemData['quantity'];

                $unitPriceCents = (int) round(
                    (float) $product->price * 100
                );

                $lineTotalCents = $unitPriceCents * $quantity;

                $subtotalCents += $lineTotalCents;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_slug' => $product->slug,
                    'unit_price' => $this->money($unitPriceCents),
                    'quantity' => $quantity,
                    'line_total' => $this->money($lineTotalCents),
                ];
            }

            // Same shipping rules as CheckoutController.
            $shippingCents = $subtotalCents >= 10000
                ? 0
                : 590;

            $totalCents = $subtotalCents + $shippingCents;

            // Create or update order.
            $order = Order::updateOrCreate(
                ['order_number' => $data['number']],
                [
                    'user_id' => $user?->id,
                    'customer_name' => $customerName,
                    'email' => $customerEmail,
                    'phone' => null,
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'postal_code' => $data['postal_code'],
                    'country' => $data['country'],
                    'currency' => 'EUR',
                    'subtotal' => $this->money($subtotalCents),
                    'shipping_cost' => $this->money($shippingCents),
                    'total' => $this->money($totalCents),
                    'status' => $data['status'],
                    'payment_status' => $data['payment_status'],
                ]
            );

            // Set historical order date.
            $placedAt = now()
                ->subDays($data['days_ago'])
                ->setTime(10 + ($data['days_ago'] % 8), 30);

            $order->timestamps = false;
            $order->created_at = $placedAt;
            $order->updated_at = $placedAt;
            $order->save();
            $order->timestamps = true;

            // Remove existing items before recreating them.
            // This prevents duplicate items when rerunning the seeder.
            $order->items()->delete();
            $order->items()->createMany($orderItems);

            // Generate invoice.
            $order->load('items');

            $invoiceLines = [
                'CatNippy - Order Receipt',
                'Order number: ' . $order->order_number, //to make it cleaner
                'Date: ' . $order->created_at->format('Y-m-d H:i:s'),
                'Customer: ' . $order->customer_name,
                'Email: ' . $order->email,
                '',
                'Items:',
            ];

            foreach ($order->items as $item) {
                $invoiceLines[] = sprintf(
                    '%d x %s — EUR %s',
                    $item->quantity,
                    $item->product_name,
                    number_format(
                        (float) $item->line_total,
                        2,
                        '.',
                        ''
                    )
                );
            }

            $invoiceLines[] = '';
            $invoiceLines[] = 'Subtotal: EUR ' . number_format(
                (float) $order->subtotal,
                2,
                '.',
                ''
            );

            $invoiceLines[] = 'Shipping: EUR ' . number_format(
                (float) $order->shipping_cost,
                2,
                '.',
                ''
            );

            $invoiceLines[] = 'Total: EUR ' . number_format(
                (float) $order->total,
                2,
                '.',
                ''
            );

            // Save invoice to storage/app/invoices/.
            Storage::disk('local')->put(
                'invoices/' . $order->order_number . '.txt',
                implode(PHP_EOL, $invoiceLines) . PHP_EOL
            );
        }
    }

    /**
     * Convert cents into a formatted EUR amount.
     */
    private function money(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}