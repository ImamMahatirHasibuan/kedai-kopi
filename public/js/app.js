/* Kedai Kopi — Main JS */

// Toast notification
function showToast(msg, type = 'success') {
    let t = document.getElementById('kk-toast');
    if (!t) {
        t = document.createElement('div');
        t.id = 'kk-toast';
        t.className = 'toast';
        document.body.appendChild(t);
    }
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => t.classList.remove('show'), 3000);
}

// Cart badge update
function updateCartBadge(count) {
    document.querySelectorAll('.cart-badge').forEach(el => {
        el.textContent = count;
        el.style.display = count > 0 ? 'flex' : 'none';
    });
}

// Add to cart via AJAX
function addToCart(menuItemId, name, price) {
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ menu_item_id: menuItemId, quantity: 1 }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('✅ ' + name + ' ditambahkan ke keranjang!');
            updateCartBadge(data.cart_count);
        } else {
            showToast('❌ Gagal menambahkan item.');
        }
    })
    .catch(() => showToast('❌ Terjadi kesalahan.'));
}

// Menu filter
function filterMenu(btn, cat) {
    document.querySelectorAll('.ftab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('#menuGrid .mcard').forEach(c => {
        c.style.display = (cat === 'all' || c.dataset.cat === cat) ? 'flex' : 'none';
    });
    const url = new URL(window.location);
    url.searchParams.set('category', cat);
    window.history.pushState({}, '', url);
}

// Table selection (Order page)
function selectTable(btn) {
    document.querySelectorAll('.tbl-btn:not(:disabled)').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    const tableNum = btn.dataset.table;
    const input = document.getElementById('selectedTable');
    if (input) input.value = tableNum;
    const proceed = document.getElementById('proceedBtn');
    if (proceed) proceed.disabled = false;
}

// Payment method selection
function selectPayMethod(el) {
    document.querySelectorAll('.pay-opt').forEach(o => o.classList.remove('sel'));
    el.closest('.pay-opt').classList.add('sel');
}

// Password toggle
function togglePwd(inputId) {
    const i = document.getElementById(inputId || 'pwdIn');
    if (i) i.type = i.type === 'password' ? 'text' : 'password';
}

// Cart qty update via AJAX
function updateQty(cartItemId, delta) {
    fetch('/cart/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ cart_item_id: cartItemId, delta: delta }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.removed) {
            document.getElementById('row-' + cartItemId)?.remove();
        } else {
            const qEl = document.getElementById('qty-' + cartItemId);
            if (qEl) qEl.textContent = data.quantity;
        }
        if (data.subtotal !== undefined) {
            const fmt = n => 'Rp ' + parseInt(n).toLocaleString('id-ID');
            document.getElementById('sum-subtotal') && (document.getElementById('sum-subtotal').textContent = fmt(data.subtotal));
            document.getElementById('sum-tax') && (document.getElementById('sum-tax').textContent = fmt(data.tax));
            document.getElementById('sum-total') && (document.getElementById('sum-total').textContent = fmt(data.total));
            updateCartBadge(data.cart_count);
        }
    });
}

// Remove cart item
function removeCartItem(cartItemId) {
    fetch('/cart/remove', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ cart_item_id: cartItemId }),
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('row-' + cartItemId)?.remove();
        const fmt = n => 'Rp ' + parseInt(n).toLocaleString('id-ID');
        document.getElementById('sum-subtotal') && (document.getElementById('sum-subtotal').textContent = fmt(data.subtotal));
        document.getElementById('sum-tax') && (document.getElementById('sum-tax').textContent = fmt(data.tax));
        document.getElementById('sum-total') && (document.getElementById('sum-total').textContent = fmt(data.total));
        updateCartBadge(data.cart_count);
        if (data.cart_count === 0) location.reload();
    });
}

// Auto-dismiss alerts
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.alert-success, .alert-error').forEach(el => {
        setTimeout(() => el.style.display = 'none', 4000);
    });
});
