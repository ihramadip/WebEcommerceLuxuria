<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Gambar Produk -->
                        <div>
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                @if($product->images->count() > 0)
                                    @foreach($product->images as $index => $image)
                                        <div class="{{ $index === 0 ? 'col-span-2' : '' }}">
                                            <img src="{{ $image->image_url }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="w-full h-auto rounded-lg object-cover {{ $index !== 0 ? 'h-32' : 'h-80' }}">
                                        </div>
                                    @endforeach
                                @else
                                    <div class="col-span-2 flex items-center justify-center h-80 bg-gray-200 rounded-lg">
                                        <span class="text-gray-500">No image available</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Detail Produk -->
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $product->name }}</h1>
                            
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 dark:text-gray-300">
                                    Category: <span class="font-medium">{{ $product->category->name }}</span>
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-300">
                                    Brand: <span class="font-medium">{{ $product->brand->name }}</span>
                                </p>
                            </div>

                            <div class="mt-4">
                                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="mt-6">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white">Description</h3>
                                <p class="mt-2 text-gray-600 dark:text-gray-300">
                                    {{ $product->description }}
                                </p>
                            </div>

                            <!-- Pilihan Varian -->
                            @if($product->variants->count() > 0)
                                <div class="mt-6">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Available Variants</h3>
                                    
                                    <form action="{{ route('cart.add') }}" method="POST" class="mt-4">
                                        @csrf
                                        <input type="hidden" name="product_variant_id" id="selected_variant_id" value="{{ $product->variants->first()->id }}">
                                        
                                        <div class="mb-4">
                                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Size</label>
                                            <div class="grid grid-cols-3 gap-2">
                                                @foreach($product->variants->pluck('size')->unique() as $size)
                                                    <button type="button" 
                                                            class="size-option border rounded py-2 px-4 text-center {{ $loop->first ? 'bg-blue-500 text-white border-blue-500' : 'border-gray-300 dark:border-gray-600' }}"
                                                            data-size="{{ $size }}">
                                                        {{ $size }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                        
                                        <div class="mb-4">
                                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Color</label>
                                            <div class="grid grid-cols-4 gap-2">
                                                @foreach($product->variants->pluck('color')->unique() as $color)
                                                    <button type="button" 
                                                            class="color-option border rounded py-2 px-4 text-center {{ $loop->first ? 'bg-blue-500 text-white border-blue-500' : 'border-gray-300 dark:border-gray-600' }}"
                                                            data-color="{{ $color }}">
                                                        {{ $color }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                        
                                        <div class="mb-4">
                                            <label for="quantity" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Quantity</label>
                                            <input type="number" 
                                                   name="quantity" 
                                                   id="quantity" 
                                                   value="1" 
                                                   min="1" 
                                                   max="10" 
                                                   class="w-full py-2 px-3 border rounded-md dark:bg-gray-600 dark:text-white">
                                        </div>
                                        
                                        <button type="submit" 
                                                class="w-full bg-blue-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            Add to Cart
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="mt-6 p-4 bg-yellow-100 rounded-lg">
                                    <p class="text-yellow-700">No variants available for this product.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Produk Terkait -->
                    @if($relatedProducts->count() > 0)
                        <div class="mt-12">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Related Products</h2>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                                @foreach($relatedProducts as $relatedProduct)
                                    <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                                        @if($relatedProduct->images->first())
                                            <img src="{{ $relatedProduct->images->first()->image_url }}" 
                                                 alt="{{ $relatedProduct->name }}" 
                                                 class="w-full h-48 object-cover">
                                        @endif
                                        
                                        <div class="p-4">
                                            <h3 class="font-semibold text-gray-900 dark:text-white truncate">
                                                <a href="{{ route('products.show', $relatedProduct) }}">{{ $relatedProduct->name }}</a>
                                            </h3>
                                            <p class="text-gray-700 dark:text-gray-300 mt-1">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</p>
                                            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">{{ $relatedProduct->category->name }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Dapatkan semua varian produk
            const variants = @json($product->variants->map(function($v) {
                return [
                    'id' => $v->id,
                    'size' => $v->size,
                    'color' => $v->color,
                    'stock' => $v->stock
                ];
            }));
            
            // Handler untuk pilihan ukuran
            const sizeOptions = document.querySelectorAll('.size-option');
            const colorOptions = document.querySelectorAll('.color-option');
            
            sizeOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Hapus kelas aktif dari semua tombol
                    sizeOptions.forEach(opt => {
                        opt.classList.remove('bg-blue-500', 'text-white', 'border-blue-500');
                        opt.classList.add('border-gray-300', 'dark:border-gray-600');
                    });
                    
                    // Tambahkan kelas aktif ke tombol yang diklik
                    this.classList.remove('border-gray-300', 'dark:border-gray-600');
                    this.classList.add('bg-blue-500', 'text-white', 'border-blue-500');
                    
                    updateSelectedVariant();
                });
            });
            
            colorOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Hapus kelas aktif dari semua tombol
                    colorOptions.forEach(opt => {
                        opt.classList.remove('bg-blue-500', 'text-white', 'border-blue-500');
                        opt.classList.add('border-gray-300', 'dark:border-gray-600');
                    });
                    
                    // Tambahkan kelas aktif ke tombol yang diklik
                    this.classList.remove('border-gray-300', 'dark:border-gray-600');
                    this.classList.add('bg-blue-500', 'text-white', 'border-blue-500');
                    
                    updateSelectedVariant();
                });
            });
            
            function updateSelectedVariant() {
                const selectedSize = document.querySelector('.size-option.bg-blue-500')?.dataset.size;
                const selectedColor = document.querySelector('.color-option.bg-blue-500')?.dataset.color;
                
                if (selectedSize && selectedColor) {
                    const matchingVariant = variants.find(v => 
                        v.size === selectedSize && v.color === selectedColor
                    );
                    
                    if (matchingVariant) {
                        document.getElementById('selected_variant_id').value = matchingVariant.id;
                    }
                }
            }
        });
    </script>
</x-app-layout>