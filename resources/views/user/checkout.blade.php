<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Checkout - Archiora Pets</title>
  <link href="https://fonts.bunny.net/css?family=poppins:400,500,600&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-[Poppins] text-gray-800">
  <div class="max-w-6xl mx-auto p-8">
    <h1 class="text-4xl font-extrabold text-orange-800 mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <!-- Address Selection -->
      <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-xl font-bold text-orange-800 mb-4">Shipping Address</h3>
        <div id="addressesList" class="space-y-4">
          <!-- Addresses will be loaded here -->
        </div>
        <button onclick="showAddAddressForm()" class="mt-4 px-4 py-2 bg-orange-500 text-white rounded hover:bg-orange-600">
          Add New Address
        </button>
        <div id="addAddressForm" class="hidden mt-4 space-y-4">
          <input type="text" placeholder="Full Name" class="w-full border rounded px-4 py-2" id="addrFullName">
          <input type="tel" placeholder="Phone" class="w-full border rounded px-4 py-2" id="addrPhone">
          <input type="text" placeholder="Address Line 1" class="w-full border rounded px-4 py-2" id="addrLine1">
          <input type="text" placeholder="Address Line 2" class="w-full border rounded px-4 py-2" id="addrLine2">
          <div class="grid grid-cols-2 gap-4">
            <input type="text" placeholder="City" class="border rounded px-4 py-2" id="addrCity">
            <input type="text" placeholder="State" class="border rounded px-4 py-2" id="addrState">
          </div>
          <div class="grid grid-cols-2 gap-4">
            <input type="text" placeholder="Postal Code" class="border rounded px-4 py-2" id="addrPostal">
            <input type="text" placeholder="Country" class="border rounded px-4 py-2" id="addrCountry">
          </div>
          <label class="flex items-center">
            <input type="checkbox" id="addrDefault" class="mr-2"> Set as default
          </label>
          <div class="flex gap-2">
            <button onclick="saveAddress()" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Save</button>
            <button onclick="hideAddAddressForm()" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Cancel</button>
          </div>
        </div>
      </div>

      <!-- Order Summary & Payment -->
      <div class="space-y-6">
        <div class="bg-white p-6 rounded-lg shadow">
          <h3 class="text-xl font-bold text-orange-800 mb-4">Order Summary</h3>
          <div id="orderItems" class="space-y-2 mb-4"></div>
          <div class="border-t pt-4">
            <div class="flex justify-between mb-2">
              <span>Subtotal</span>
              <span id="orderSubtotal">₱0.00</span>
            </div>
            <div class="flex justify-between mb-4">
              <span>Shipping</span>
              <span id="orderShipping">₱100.00</span>
            </div>
            <div class="flex justify-between font-bold text-lg">
              <span>Total</span>
              <span id="orderTotal">₱0.00</span>
            </div>
          </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
          <h3 class="text-xl font-bold text-orange-800 mb-4">Payment Method</h3>
          <div class="space-y-3">
            <label class="flex items-center border p-3 rounded cursor-pointer hover:bg-orange-50">
              <input type="radio" name="payment" value="gcash" required class="mr-3"> GCash
            </label>
            <label class="flex items-center border p-3 rounded cursor-pointer hover:bg-orange-50">
              <input type="radio" name="payment" value="card" required class="mr-3"> Credit/Debit Card
            </label>
            <label class="flex items-center border p-3 rounded cursor-pointer hover:bg-orange-50">
              <input type="radio" name="payment" value="cod" required class="mr-3"> Cash on Delivery
            </label>
          </div>

          <button onclick="processPayment()" class="w-full mt-6 bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 rounded-lg">Place Order</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    let selectedAddressId = null;
    let addresses = [];

    function formatPrice(v) { const n = Number(v); return n.toLocaleString('en-PH', { style: 'currency', currency: 'PHP' }); }

    function loadAddresses() {
  fetch('/api/addresses')
      .then(response => response.json())
      .then(data => {
        addresses = data;
        renderAddresses();
        // Auto-select default address
        const defaultAddr = addresses.find(a => a.is_default);
        if (defaultAddr) {
          selectAddress(defaultAddr.id);
        }
      })
      .catch(error => console.error('Error loading addresses:', error));
    }

    function renderAddresses() {
      const container = document.getElementById('addressesList');
      container.innerHTML = '';

      if (addresses.length === 0) {
        container.innerHTML = '<p class="text-gray-500">No addresses saved. Please add one.</p>';
        return;
      }

      addresses.forEach(addr => {
        const div = document.createElement('div');
        div.className = `border rounded p-4 cursor-pointer ${selectedAddressId === addr.id ? 'border-orange-500 bg-orange-50' : 'border-gray-300'}`;
        div.onclick = () => selectAddress(addr.id);
        div.innerHTML = `
          <div class="flex items-start justify-between">
            <div>
              <p class="font-semibold">${addr.full_name}</p>
              <p class="text-sm text-gray-600">${addr.address_line_1}</p>
              ${addr.address_line_2 ? `<p class="text-sm text-gray-600">${addr.address_line_2}</p>` : ''}
              <p class="text-sm text-gray-600">${addr.city}, ${addr.state} ${addr.postal_code}</p>
              <p class="text-sm text-gray-600">${addr.country}</p>
              <p class="text-sm text-gray-600">${addr.phone}</p>
              ${addr.is_default ? '<span class="text-xs bg-orange-200 text-orange-800 px-2 py-1 rounded">Default</span>' : ''}
            </div>
            <input type="radio" name="selectedAddress" value="${addr.id}" ${selectedAddressId === addr.id ? 'checked' : ''}>
          </div>
        `;
        container.appendChild(div);
      });
    }

    function selectAddress(id) {
      selectedAddressId = id;
      renderAddresses();
    }

    function showAddAddressForm() {
      document.getElementById('addAddressForm').classList.remove('hidden');
    }

    function hideAddAddressForm() {
      document.getElementById('addAddressForm').classList.add('hidden');
      // Clear form
      document.getElementById('addrFullName').value = '';
      document.getElementById('addrPhone').value = '';
      document.getElementById('addrLine1').value = '';
      document.getElementById('addrLine2').value = '';
      document.getElementById('addrCity').value = '';
      document.getElementById('addrState').value = '';
      document.getElementById('addrPostal').value = '';
      document.getElementById('addrCountry').value = '';
      document.getElementById('addrDefault').checked = false;
    }

    function saveAddress() {
      const data = {
        type: 'shipping',
        full_name: document.getElementById('addrFullName').value,
        phone: document.getElementById('addrPhone').value,
        address_line_1: document.getElementById('addrLine1').value,
        address_line_2: document.getElementById('addrLine2').value,
        city: document.getElementById('addrCity').value,
        state: document.getElementById('addrState').value,
        postal_code: document.getElementById('addrPostal').value,
        country: document.getElementById('addrCountry').value,
        is_default: document.getElementById('addrDefault').checked
      };

      fetch('/api/addresses', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
      })
      .then(response => response.json())
      .then(addr => {
        addresses.push(addr);
        renderAddresses();
        hideAddAddressForm();
        if (addr.is_default || addresses.length === 1) {
          selectAddress(addr.id);
        }
      })
      .catch(error => console.error('Error saving address:', error));
    }

    function loadCartForCheckout() {
  fetch('/api/cart')
      .then(response => response.json())
      .then(cart => {
        renderOrderSummary(cart);
      })
      .catch(error => {
        console.error('Error loading cart:', error);
        alert('Failed to load cart. Please try again.');
      });
    }

    function renderOrderSummary(cart) {
      const itemsDiv = document.getElementById('orderItems');
      let subtotal = 0;

      itemsDiv.innerHTML = '';
      cart.forEach(item => {
        const qty = Number(item.quantity) || 1;
        const price = Number(item.product.price) || 0;
        const total = price * qty;
        subtotal += total;
        const p = document.createElement('p');
        p.textContent = `${item.product.name} x${qty} = ${formatPrice(total)}`;
        itemsDiv.appendChild(p);
      });

      document.getElementById('orderSubtotal').textContent = formatPrice(subtotal);
      document.getElementById('orderTotal').textContent = formatPrice(subtotal + 100);
    }

    async function processPayment() {
      if (!selectedAddressId) {
        alert('Please select a shipping address');
        return;
      }

      const payment = document.querySelector('input[name="payment"]:checked')?.value;
      if (!payment) {
        alert('Select a payment method');
        return;
      }

      // Get cart from API
      const cartResponse = await fetch('/api/cart');
      const cart = await cartResponse.json();
      if (!cart || cart.length === 0) {
        alert('Cart is empty');
        return;
      }

      const selectedAddress = addresses.find(a => a.id == selectedAddressId);

      const billing = {
        fullName: selectedAddress.full_name,
        email: '{{ auth()->user()->email }}',
        phone: selectedAddress.phone,
        address: selectedAddress.address_line_1 + (selectedAddress.address_line_2 ? ', ' + selectedAddress.address_line_2 : ''),
        city: selectedAddress.city,
        zip: selectedAddress.postal_code,
      };

      const payload = {
        billing,
        payment: { method: payment },
        address_id: selectedAddressId,
        items: cart.map(i => ({ id: i.product.id, quantity: i.quantity || 1 })),
        shipping: 100,
        total: parseFloat(document.getElementById('orderTotal').textContent.replace(/[^\d.-]/g, ''))
      };

      try {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const res = await fetch('{{ route("user.order.store") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
          },
          body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
          window.location.href = '{{ route("user.order.confirmation") }}?order_id=' + data.order_id;
        } else {
          alert('Order failed: ' + (data.message || 'unknown'));
        }
      } catch (err) {
        console.error(err);
        alert('Request failed. Try again.');
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      loadAddresses();
      loadCartForCheckout();
    });
  </script>
</body>
</html>