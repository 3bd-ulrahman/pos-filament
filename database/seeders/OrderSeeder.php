<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::query()->get('id');
        $clients = Client::query()->get('id');

        Order::factory()
            ->count(50)
            ->state(function (array $attributes) use ($users, $clients) {
                return [
                    'user_id' => $users->random()->id,
                    'client_id' => $clients->random()->id,
                ];
            })
            ->create()
            ->each(function (Order $order) {
                $items = OrderItem::factory()
                    ->count(fake()->numberBetween(1, 5))
                    ->create(['order_id' => $order->id]);

                $order->update([
                    'total_price' => $items->sum('total_price'),
                ]);
            });
    }
}
