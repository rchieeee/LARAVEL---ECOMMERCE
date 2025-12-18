<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Shopping Cart - Archiora Pets</title>

  <!-- Fonts -->
  <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-[Poppins] bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 text-gray-800 min-h-screen">

  <div class="max-w-7xl mx-auto px-6 py-12">

    <!-- Header -->
    <div class="flex items-center justify-between mb-10">
      <h1 class="text-4xl font-extrabold text-orange-800 flex items-center gap-2">
        🛒 Shopping Cart
      </h1>
      <a href="/dashboard"
         class="px-5 py-2.5 bg-white text-orange-600 font-semibold rounded-full shadow hover:shadow-lg hover:scale-105 transition">
        ← Back to Shop
      </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

      <!-- Cart Items -->
      <div class="lg:col-span-2 space-y-4">

        <!-- Empty State -->
        <div id="emptyCart"
             class="bg-white/70 backdrop-blur-md p-12 rounded-3xl shadow-xl text-center text-gray-500">
          <p class="text-lg mb-3">Your cart is empty 🐾</p>
          <a href="/dashboard"
             class="inline-block mt-2 px-6 py-3 bg-orange-500 text-white rounded-full font-semibold hover:bg-orange-600 transition">
            Continue Shopping
          </a>
        </div>

        <!-- Items -->
        <div id="cartItems" class="space-y-5 hidden"></div>
      </div>

      <!-- Order Summary -->
      <div class="bg-white/80 backdrop-blur-md p-8 rounded-3xl shadow-xl h-fit">
        <h3 class="text-2xl font-bold text-orange-800 mb-6">Order Summary</h3>

        <div class="space-y-3 text-gray-700 mb-6">
          <div class="flex justify-between">
            <span>Subtotal</span>
            <span id="subtotal">₱0.00</span>
          </div>
          <div class="flex justify-between">
            <span>Shipping</span>
            <span id="shipping">₱0.00</span>
          </div>
          <div class="border-t pt-3 flex justify-between font-bold text-xl text-orange-700">
            <span>Total</span>
            <span id="total">₱0.00</span>
          </div>
        </div>

        <button onclick="proceedToCheckout()"
                class="w-full py-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-xl hover:scale-105 transition">
          Proceed to Checkout
        </button>
      </div>
    </div>
  </div>

<script>
  function formatPrice(v) {
    return Number(v || 0).toLocaleString('en-PH', { style: 'currency', currency: 'PHP' });
  }

  function loadCart() {
    fetch('/api/cart')
    .then(response => response.json())
    .then(cart => {
      renderCart(cart);
    })
    .catch(error => {
      console.error('Error loading cart:', error);
    });
  }

  function renderCart(cart) {
    const empty = document.getElementById('emptyCart');
    const items = document.getElementById('cartItems');

    if (!cart.length) {
      empty.classList.remove('hidden');
      items.classList.add('hidden');
      document.getElementById('subtotal').textContent = formatPrice(0);
      document.getElementById('total').textContent = formatPrice(0);
      return;
    }

    empty.classList.add('hidden');
    items.classList.remove('hidden');
    items.innerHTML = '';

    let subtotal = 0;

    cart.forEach(item => {
      const price = Number(item.product.price) || 0;
      const qty = Number(item.quantity) || 1;
      const total = price * qty;
      subtotal += total;

      const div = document.createElement('div');
      div.className = `
        bg-white p-6 rounded-3xl shadow-lg hover:shadow-xl
        transition-all flex flex-col sm:flex-row gap-6 items-center
      `;

      div.innerHTML = `
        <div class="w-32 h-32 bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl flex items-center justify-center">
          <img src="/uploads/products/${item.product.image}" class="max-h-full object-contain">
        </div>

        <div class="flex-1">
          <h4 class="text-xl font-bold text-gray-900">${item.product.name}</h4>
          <p class="text-sm text-gray-500">${item.product.brand || ''}</p>
          <p class="text-lg font-bold text-orange-600 mt-1">${formatPrice(price)}</p>

          <div class="flex items-center gap-2 mt-3">
            <span class="text-sm">Qty</span>
            <input type="number" min="1" value="${qty}"
              data-id="${item.id}"
              class="qty-input w-16 text-center border-2 border-gray-200 rounded-xl px-2 py-1 focus:border-orange-400">
          </div>
        </div>

        <div class="text-right">
          <p class="text-xl font-bold">${formatPrice(total)}</p>
          <button data-id="${item.id}"
            class="remove-item text-sm text-red-500 hover:text-red-700 mt-2">
            Remove
          </button>
        </div>
      `;

      items.appendChild(div);
    });

    document.getElementById('subtotal').textContent = formatPrice(subtotal);
    const shipping = subtotal > 0 ? 100 : 0;
    document.getElementById('shipping').textContent = formatPrice(shipping);
    document.getElementById('total').textContent = formatPrice(subtotal + shipping);

    document.querySelectorAll('.qty-input').forEach(i =>
      i.addEventListener('change', () => updateQty(i.dataset.id, i.value))
    );
    document.querySelectorAll('.remove-item').forEach(b =>
      b.addEventListener('click', () => removeItem(b.dataset.id))
    );
  }

  function updateQty(id, qty) {
    fetch(`/api/cart/${id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({ quantity: qty })
    })
    .then(response => response.json())
    .then(data => {
      if (data.error) {
        alert(data.error);
        loadCart(); // reload to revert changes
      } else {
        loadCart();
      }
    })
    .catch(error => {
      console.error('Error:', error);
      loadCart();
    });
  }

  function removeItem(id) {
    fetch(`/api/cart/${id}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(() => loadCart())
    .catch(error => {
      console.error('Error:', error);
      loadCart();
    });
  }

  function proceedToCheckout() {
    fetch('/api/cart')
    .then(response => response.json())
    .then(cart => {
      if (!cart.length) {
        alert('Cart is empty');
      } else {
        window.location.href = "{{ route('user.checkout') }}";
      }
    });
  }

  document.addEventListener('DOMContentLoaded', loadCart);
</script>

</body>
</html>
