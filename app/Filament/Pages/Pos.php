<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;

class Pos extends Page
{
        protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


    protected static ?string $navigationLabel = 'Point of Sale';

    protected static ?string $title = 'Point of Sale';

    protected static ?string $slug = 'pos';

    protected string $view = 'filament.pages.pos';

    public string $search = '';

    public ?int $categoryId = null;

    public ?int $clientId = null;

    /**
     * Cart shape (keyed by product_id):
     * [
     *   product_id => ['product_id' => int, 'name' => string, 'price' => float, 'quantity' => int, 'stock' => int],
     * ]
     */
    public array $cart = [];

    #[Computed]
    public function products()
    {
        $locale = app()->getLocale();

        return Product::query()
            ->when($this->search !== '', function ($query) use ($locale) {
                // `name` is a Spatie translatable JSON column, so search the
                // current locale's key via a JSON path rather than a plain LIKE.
                $query->where("name->{$locale}", 'like', "%{$this->search}%");
            })
            ->when($this->categoryId, fn ($query) => $query->where('category_id', $this->categoryId))
            ->where('stock', '>', 0)
            ->orderBy("name->{$locale}")
            ->limit(24)
            ->get();
    }

    #[Computed]
    public function categories()
    {
        return Category::query()->orderBy('name')->get();
    }

    #[Computed]
    public function clients()
    {
        return Client::query()->orderBy('name')->get();
    }

    #[Computed]
    public function subtotal(): float
    {
        return collect($this->cart)->sum(fn (array $item) => $item['price'] * $item['quantity']);
    }

    public function addToCart(int $productId): void
    {
        $product = Product::find($productId);

        if (! $product) {
            return;
        }

        $existingQty = $this->cart[$productId]['quantity'] ?? 0;

        if ($existingQty + 1 > $product->stock) {
            Notification::make()
                ->title("Only {$product->stock} in stock for {$product->name}")
                ->warning()
                ->send();

            return;
        }

        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']++;
        } else {
            $this->cart[$productId] = [
                'product_id' => $product->id,
                'name' => $product->name, // resolves to the current locale via HasTranslations
                'price' => (float) $product->sale_price,
                'quantity' => 1,
                'stock' => $product->stock,
            ];
        }
    }

    public function incrementQuantity(int $productId): void
    {
        $this->addToCart($productId);
    }

    public function decrementQuantity(int $productId): void
    {
        if (! isset($this->cart[$productId])) {
            return;
        }

        $this->cart[$productId]['quantity']--;

        if ($this->cart[$productId]['quantity'] <= 0) {
            unset($this->cart[$productId]);
        }
    }

    public function removeFromCart(int $productId): void
    {
        unset($this->cart[$productId]);
    }

    public function clearCart(): void
    {
        $this->cart = [];
        $this->clientId = null;
    }

    public function checkout(): void
    {
        if (empty($this->cart)) {
            Notification::make()
                ->title('Cart is empty')
                ->warning()
                ->send();

            return;
        }

        try {
            $order = DB::transaction(function () {
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'client_id' => $this->clientId,
                    'total_price' => $this->subtotal,
                ]);

                foreach ($this->cart as $item) {
                    // Lock the row so concurrent checkouts can't oversell stock.
                    $product = Product::whereKey($item['product_id'])->lockForUpdate()->first();

                    if (! $product || $product->stock < $item['quantity']) {
                        throw new \RuntimeException("Insufficient stock for {$item['name']}");
                    }

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['price'],
                        'total_price' => $item['price'] * $item['quantity'],
                    ]);

                    $product->decrement('stock', $item['quantity']);
                }

                return $order;
            });

            Notification::make()
                ->title("Order #{$order->id} created")
                ->success()
                ->send();

            $this->clearCart();
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Checkout failed')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
}
