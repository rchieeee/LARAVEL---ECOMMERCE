<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Wishlist - Archiora Pets</title>
  <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 font-[Poppins] text-gray-800 min-h-screen">

<div class="max-w-7xl mx-auto px-6 py-12">

  <!-- Header -->
  <div class="flex items-center justify-between mb-10">
    <h1 class="text-4xl font-extrabold text-pink-600 flex items-center gap-2">💖 My Wishlist</h1>
    <a href="/dashboard"
       class="px-5 py-2.5 bg-white text-orange-600 font-semibold rounded-full shadow hover:shadow-lg hover:scale-105 transition">
      ← Back to Shop
    </a>
  </div>

  <!-- Empty State -->
  <div id="emptyWishlist"
       class="bg-white/70 backdrop-blur-md p-12 rounded-3xl shadow-xl text-center text-gray-500">
    <p class="text-lg mb-3">Your wishlist is empty 💔</p>
    <a href="/dashboard"
       class="inline-block mt-2 px-6 py-3 bg-orange-500 text-white rounded-full font-semibold hover:bg-orange-600 transition">
      Start adding items
    </a>
  </div>

  <!-- Wishlist Items -->
  <div id="wishlistItems" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 hidden mt-4"></div>

</div>

<script>
function formatPrice(v) {
  if (!v) return '₱0.00';
  return Number(v).toLocaleString('en-PH', { style: 'currency', currency: 'PHP' });
}

function loadWishlist() {
  fetch('/api/wishlist')
  .then(response => response.json())
  .then(list => {
    renderWishlist(list);
  })
  .catch(error => {
    console.error('Error loading wishlist:', error);
  });
}

function renderWishlist(list) {
  const empty = document.getElementById('emptyWishlist');
  const items = document.getElementById('wishlistItems');

  if (!list.length) {
    empty.classList.remove('hidden');
    items.classList.add('hidden');
    return;
  }

  empty.classList.add('hidden');
  items.classList.remove('hidden');
  items.innerHTML = '';

  list.forEach(item => {
    const div = document.createElement('div');
    div.className = `
      bg-white p-6 rounded-3xl shadow-lg hover:shadow-2xl
      transition-all flex flex-col items-center gap-4
    `;
    div.innerHTML = `
      <div class="w-full h-48 bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl flex items-center justify-center overflow-hidden">
        <img src="/uploads/products/${escapeHtml(item.product.image)}" alt="${escapeHtml(item.product.name)}" class="max-h-full object-contain transition-transform duration-500 hover:scale-110">
      </div>
      <h4 class="text-lg font-bold text-orange-600 text-center">${escapeHtml(item.product.name)}</h4>
      <p class="text-sm text-gray-500">${escapeHtml(item.product.brand || '')}</p>
      <p class="text-orange-600 font-bold">${formatPrice(item.product.price)}</p>
      <div class="flex gap-2 w-full">
        <button data-id="${escapeAttr(item.id)}"
          class="flex-1 bg-gradient-to-r from-orange-500 to-orange-600 text-white py-2 rounded-2xl font-semibold hover:from-orange-600 hover:to-orange-700 shadow-lg hover:shadow-xl transition transform hover:scale-105">
          Add to Cart
        </button>
        <button data-id="${escapeAttr(item.id)}"
          class="bg-red-500 hover:bg-red-600 text-white px-4 rounded-2xl shadow hover:shadow-md transition">
          ✕
        </button>
      </div>
    `;
    items.appendChild(div);
  });

  // Button actions
  items.querySelectorAll('button').forEach(btn => {
    if (btn.textContent.includes('Cart')) {
      btn.addEventListener('click', () => moveToCart(btn.dataset.id));
    } else {
      btn.addEventListener('click', () => removeWishlistItem(btn.dataset.id));
    }
  });
}

function moveToCart(wishlistId) {
  // Get the product_id from the wishlist item
  fetch(`/wishlist`)
  .then(response => response.json())
  .then(wishlist => {
    const item = wishlist.find(w => w.id == wishlistId);
    if (!item) return;

    // Add to cart
    fetch('/api/cart/add', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({
        product_id: item.product_id
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.error) {
        alert(data.error);
      } else {
        // Then remove from wishlist
        removeWishlistItem(wishlistId);
        alert('Moved to cart!');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred. Please try again.');
    });
  });
}

function removeWishlistItem(id) {
  fetch(`/api/wishlist/${id}`, {
    method: 'DELETE',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
  })
  .then(() => loadWishlist())
  .catch(error => {
    console.error('Error:', error);
    loadWishlist();
  });
}

function escapeHtml(s) { return String(s || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
function escapeAttr(s) { return String(s || '').replace(/"/g, '&quot;'); }

document.addEventListener('DOMContentLoaded', loadWishlist);
</script>

</body>
</html>
