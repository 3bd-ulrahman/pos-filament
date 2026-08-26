<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Products --}}
        <div class="space-y-4 lg:col-span-2">
            <div class="flex gap-2">
                <x-filament::input.wrapper class="flex-1">
                    <x-filament::input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search products by name..."
                    />
                </x-filament::input.wrapper>

                <x-filament::input.wrapper class="w-48">
                    <x-filament::input.select wire:model.live="categoryId">
                        <option value="">All categories</option>
                        @foreach ($this->categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
                @forelse ($this->products as $product)
                    <button
                        type="button"
                        wire:click="addToCart({{ $product->id }})"
                        class="flex flex-col items-start rounded-xl border border-gray-200 p-3 text-left transition hover:border-primary-500 hover:shadow-sm dark:border-gray-700"
                    >
                        <span class="font-medium text-gray-950 dark:text-white">{{ $product->name }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ number_format($product->sale_price, 2) }}</span>
                        <span class="mt-1 text-xs text-gray-400">Stock: {{ $product->stock }}</span>
                    </button>
                @empty
                    <p class="col-span-full text-sm text-gray-500">No products found.</p>
                @endforelse
            </div>
        </div>

        {{-- Cart --}}
        <div class="space-y-4 rounded-xl border border-gray-200 p-4 dark:border-gray-700">
            <x-filament::input.wrapper>
                <x-filament::input.select wire:model.live="clientId">
                    <option value="">choose customer</option>
                    @foreach ($this->clients as $client)
                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>

            <div class="max-h-96 space-y-2 overflow-y-auto">
                @forelse ($cart as $productId => $item)
                    <div class="flex items-center justify-between gap-2 border-b border-gray-100 pb-2 dark:border-gray-800">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-gray-950 dark:text-white">{{ $item['name'] }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($item['price'], 2) }} x {{ $item['quantity'] }}</p>
                        </div>

                        <div class="flex items-center gap-1">
                            <x-filament::icon-button
                                icon="heroicon-o-minus"
                                wire:click="decrementQuantity({{ $productId }})"
                                size="sm"
                                label="Decrease quantity"
                            />
                            <span class="w-6 text-center text-sm">{{ $item['quantity'] }}</span>
                            <x-filament::icon-button
                                icon="heroicon-o-plus"
                                wire:click="incrementQuantity({{ $productId }})"
                                size="sm"
                                label="Increase quantity"
                            />
                            <x-filament::icon-button
                                icon="heroicon-o-trash"
                                color="danger"
                                wire:click="removeFromCart({{ $productId }})"
                                size="sm"
                                label="Remove item"
                            />
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Cart is empty. Tap a product to add it.</p>
                @endforelse
            </div>

            <div class="flex items-center justify-between border-t border-gray-200 pt-3 dark:border-gray-700">
                <span class="font-medium text-gray-950 dark:text-white">Total</span>
                <span class="text-lg font-semibold text-gray-950 dark:text-white">{{ number_format($this->subtotal, 2) }}</span>
            </div>

            <div class="flex gap-2">
                <x-filament::button color="gray" wire:click="clearCart" class="flex-1">
                    Clear
                </x-filament::button>
                <x-filament::button wire:click="checkout" class="flex-1">
                    Checkout
                </x-filament::button>
            </div>
        </div>
    </div>
</x-filament-panels::page>
