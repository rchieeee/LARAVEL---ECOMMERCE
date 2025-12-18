<x-app-layout>
   

    {{-- Custom Page Content --}}
    @push('styles')
        <!-- Tailwind & Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />
    @endpush

    <div class="bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 text-gray-800 font-poppins min-h-screen">

        <!-- Navbar -->
        
            <div class="flex items-center justify-between">
                
        
                
            </div>
       

        <!-- Hero Section -->
        <section class="relative py-20 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-orange-400 via-amber-300 to-yellow-400 opacity-90"></div>
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIj48cGF0aCBkPSJNMzYgMzRjMC0yLjIxLTEuNzktNC00LTRzLTQgMS43OS00IDQgMS43OSA0IDQgNCA0LTEuNzkgNC00em0wLTEwYzAtMi4yMS0xLjc5LTQtNC00cy00IDEuNzktNCA0IDEuNzkgNCA0IDQgNC0xLjc5IDQtNHptMC0xMGMwLTIuMjEtMS43OS00LTQtNHMtNCAxLjc5LTQgNCAxLjc5IDQgNCA0IDQtMS43OSA0LTR6Ii8+PC9nPjwvZz48L3N2Zz4=')] opacity-30"></div>
            
            <div class="relative max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-12 px-6">
                <div class="text-center md:text-left flex-1 space-y-6 animate-fade-in">
                    <div class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-medium mb-4">
                        🎉 New Arrivals Every Week
                    </div>
                    <h1 class="text-5xl md:text-6xl font-bold text-white leading-tight drop-shadow-lg">
                        Discover Paw-some<br/>
                        <span class="text-orange-900">Deals!</span>
                    </h1>
                    <p class="text-xl text-white/90 max-w-lg">Find everything your furry friend will love — from toys to treats, grooming essentials and more!</p>
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 px-8 py-4 bg-white text-orange-600 font-semibold rounded-full shadow-2xl hover:shadow-orange-400/50 hover:scale-105 transition-all duration-300">
                        Start Shopping
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
                <div class="flex-1 relative">
                    <div class="relative w-72 h-72 md:w-96 md:h-96 mx-auto">
                        <div class="absolute inset-0 bg-white/30 backdrop-blur-xl rounded-full animate-pulse"></div>
                        <img src="https://cdn-icons-png.flaticon.com/512/616/616408.png"
                             alt="Pet Illustration"
                             class="relative z-10 w-full h-full object-contain drop-shadow-2xl transform hover:scale-110 transition-transform duration-500">
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories -->
        <section id="categories" class="max-w-7xl mx-auto px-6 py-16">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h3 class="text-3xl md:text-4xl font-bold text-gray-900">Shop by Category</h3>
                    <p class="text-gray-600 mt-2">Find exactly what your pet needs</p>
                </div>
                <a href="/user/products" class="hidden md:flex items-center gap-2 text-orange-600 hover:text-orange-700 font-medium group">
                    View all
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 md:gap-6">
                <div onclick="filterProductsByCategory(0)" class="group bg-white p-6 md:p-8 rounded-3xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-center cursor-pointer border-2 border-transparent hover:border-orange-400">
                    <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">🐾</div>
                    <p class="font-semibold text-gray-800 group-hover:text-orange-600">All Categories</p>
                </div>
                @forelse ($categories as $category)
                    <div onclick="filterProductsByCategory({{ $category->id }})" class="group bg-white p-6 md:p-8 rounded-3xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-center cursor-pointer border-2 border-transparent hover:border-orange-400">
                        <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">🐾</div>
                        <p class="font-semibold text-gray-800 group-hover:text-orange-600">{{ $category->name }}</p>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500">No categories available.</p>
                @endforelse
            </div>
        </section>

        <!-- Featured Products -->
        <section id="products" class="max-w-7xl mx-auto px-6 py-16 bg-white/40 backdrop-blur-sm rounded-3xl mx-6 shadow-xl">
          <div class="flex items-center justify-between mb-10">
            <div>
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900">Featured Products</h3>
                <p class="text-gray-600 mt-2">Top picks for your beloved pets</p>
            </div>
            <a href="/user/products" class="hidden md:flex items-center gap-2 text-orange-600 hover:text-orange-700 font-medium group">
                View all
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @forelse ($products as $product)
              <div class="group bg-white p-6 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 product-card border-2 border-transparent hover:border-orange-300"
                   data-id="{{ $product->id }}"
                   data-name="{{ $product->name }}"
                   data-price="{{ $product->price }}"
                   data-image="{{ $product->image ? asset('uploads/products/' . $product->image) : '' }}"
                   data-brand="{{ $product->brand ?? '' }}"
                   data-category="{{ $product->category->name ?? '' }}"
                   data-category-id="{{ $product->category_id }}"
                   data-stock="{{ $product->stock }}">
                
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-orange-50 to-amber-50 p-6 mb-4">
                  @if ($product->image)
                    <img src="{{ asset('uploads/products/' . $product->image) }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-48 object-contain mx-auto group-hover:scale-110 transition-transform duration-500">
                  @else
                    <div class="w-full h-48 bg-gray-200 rounded-xl flex items-center justify-center text-gray-400">
                      <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                      </svg>
                    </div>
                  @endif
                  
                  @if($product->stock < 10)
                    <div class="absolute top-3 right-3 px-3 py-1 bg-red-500 text-white text-xs font-semibold rounded-full">
                      Low Stock
                    </div>
                  @endif
                </div>

                <div class="space-y-3">
                  <div>
                    <p class="text-xs text-orange-600 font-medium uppercase tracking-wide">{{ $product->category->name ?? 'Uncategorized' }}</p>
                    <h4 class="mt-1 text-lg font-bold text-gray-900 group-hover:text-orange-600 transition-colors">{{ $product->name }}</h4>
                  </div>
                  
                  <div class="flex items-baseline gap-2">
                    <p class="text-2xl font-bold text-orange-600">₱{{ number_format($product->price, 2) }}</p>
                    <p class="text-sm text-gray-500">{{ $product->stock }} in stock</p>
                  </div>

                  <div class="flex items-center gap-2 pt-2">
                    <input type="number" min="1" value="1" max="{{ $product->stock }}" 
                           class="qty-input w-16 border-2 border-gray-200 rounded-xl px-3 py-2 text-center font-semibold focus:border-orange-400 focus:outline-none transition-colors" 
                           aria-label="Quantity">
                    <button onclick="addToCartUserFromCard(this)"
                      class="flex-1 bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-2.5 rounded-xl hover:from-orange-600 hover:to-orange-700 font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                      Add to Cart
                    </button>
                    <button onclick="addToWishlistFromCard(this)"
                      class="bg-gradient-to-r from-pink-500 to-pink-600 text-white p-2.5 rounded-xl hover:from-pink-600 hover:to-pink-700 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            @empty
              <p class="col-span-full text-center text-gray-500 py-12">No products available.</p>
            @endforelse
          </div>
        </section>

        <!-- Footer -->
        <footer id="contact" class="bg-gradient-to-br from-orange-100 via-amber-50 to-yellow-100 text-gray-700 py-16 mt-20">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                    <div>
                        <h4 class="font-bold text-2xl text-orange-800 mb-4 flex items-center gap-2">
                            <span class="text-3xl">🐾</span> Archiora Pets
                        </h4>
                        <p class="text-gray-600 leading-relaxed">Bringing love, care, and joy to every pet household. Quality products for your furry family members.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg text-orange-800 mb-4">Quick Links</h4>
                        <ul class="space-y-3">
                            <li><a href="#" class="text-gray-600 hover:text-orange-600 transition-colors flex items-center gap-2">
                                <span class="text-orange-400">→</span> Home
                            </a></li>
                            <li><a href="#products" class="text-gray-600 hover:text-orange-600 transition-colors flex items-center gap-2">
                                <span class="text-orange-400">→</span> Shop
                            </a></li>
                            <li><a href="#categories" class="text-gray-600 hover:text-orange-600 transition-colors flex items-center gap-2">
                                <span class="text-orange-400">→</span> Categories
                            </a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg text-orange-800 mb-4">Customer Care</h4>
                        <ul class="space-y-3">
                            <li><a href="#" class="text-gray-600 hover:text-orange-600 transition-colors flex items-center gap-2">
                                <span class="text-orange-400">→</span> Help Center
                            </a></li>
                            <li><a href="#" class="text-gray-600 hover:text-orange-600 transition-colors flex items-center gap-2">
                                <span class="text-orange-400">→</span> Returns
                            </a></li>
                            <li><a href="#" class="text-gray-600 hover:text-orange-600 transition-colors flex items-center gap-2">
                                <span class="text-orange-400">→</span> Shipping Info
                            </a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg text-orange-800 mb-4">Newsletter</h4>
                        <p class="text-sm text-gray-600 mb-4">Subscribe for exclusive deals!</p>
                        <form action="#" class="flex flex-col sm:flex-row gap-2">
                            <input type="email" placeholder="Enter your email"
                                class="flex-1 px-4 py-3 rounded-xl text-gray-800 focus:outline-none border-2 border-orange-200 focus:border-orange-400 transition-colors">
                            <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl hover:from-orange-600 hover:to-orange-700 font-semibold shadow-lg transition-all duration-300 transform hover:scale-105">
                                Subscribe
                            </button>
                        </form>
                        <div class="mt-6 flex items-center gap-3">
                            <p class="text-sm text-gray-600">We accept:</p>
                            <div class="flex gap-2">
                                <img src="https://cdn-icons-png.flaticon.com/512/196/196578.png" class="h-6 opacity-70 hover:opacity-100 transition-opacity" alt="Visa">
                                <img src="https://cdn-icons-png.flaticon.com/512/349/349221.png" class="h-6 opacity-70 hover:opacity-100 transition-opacity" alt="Mastercard">
                                <img src="https://cdn-icons-png.flaticon.com/512/196/196565.png" class="h-6 opacity-70 hover:opacity-100 transition-opacity" alt="PayPal">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="pt-8 border-t-2 border-orange-200">
                    <div class="text-center text-sm text-gray-600">
                        <p>&copy; 2025 Archiora Pets. All rights reserved. Made with 💖 for pets and their humans.</p>
                    </div>
                </div>
            </div>
        </footer>

    </div>
</x-app-layout>
<script>
  function getCart() { try { return JSON.parse(localStorage.getItem('cart') || '[]'); } catch (e) { return []; } }
  function saveCart(list) { localStorage.setItem('cart', JSON.stringify(list)); }
  function getWishlist() { try { return JSON.parse(localStorage.getItem('wishlist') || '[]'); } catch (e) { return []; } }
  function saveWishlist(list) { localStorage.setItem('wishlist', JSON.stringify(list)); }

  function addToCartUser(product, qty = 1) {
    if (!product || !product.id) return false;
    qty = Number(qty) || 1;
    if (qty < 1) qty = 1;

    fetch('/api/cart/add', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({
        product_id: product.id,
        quantity: qty
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.error) {
        alert(data.error);
      } else {
        alert('✓ Added to cart!');
        // notify badge listeners
        window.dispatchEvent(new Event('storage'));
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred. Please try again.');
    });
  }

  function addToCartUserFromCard(btn) {
    const card = btn.closest('.product-card');
    if (!card) return;
    const qtyInput = card.querySelector('.qty-input');
    const qty = Math.max(1, Number(qtyInput?.value) || 1);
    const product = {
      id: card.dataset.id,
      name: card.dataset.name,
      price: Number(card.dataset.price) || 0,
      image: card.dataset.image || '',
      brand: card.dataset.brand || '',
      category: card.dataset.category || '',
      stock: Number(card.dataset.stock) || 0
    };
    addToCartUser(product, qty);
  }

  function addToWishlistFromCard(btn) {
    const card = btn.closest('.product-card');
    if (!card) return;
    const productId = card.dataset.id;

    fetch('/api/wishlist/add', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({
        product_id: productId
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.error) {
        alert(data.error);
      } else {
        alert('✓ Added to wishlist!');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred. Please try again.');
    });
  }

  function filterProductsByCategory(categoryId) {
    const cards = document.querySelectorAll('.product-card');
    cards.forEach(card => {
      if (categoryId === 0 || card.dataset.categoryId == categoryId) {
        card.style.display = 'block';
      } else {
        card.style.display = 'none';
      }
    });
  }
</script>