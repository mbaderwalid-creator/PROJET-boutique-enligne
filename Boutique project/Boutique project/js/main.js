/**
 * BoutiqueXO — main.js
 * Cart interactions, toast notifications, AJAX updates
 */

// ── Toast Notification ──────────────────────────────────────────────────────
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container') || createToastContainer();
    const id = 'toast-' + Date.now();
    const bg = type === 'success' ? '#1a1a1a' : '#c0392b';

    const html = `
        <div id="${id}" class="toast align-items-center text-white border-0 show" role="alert"
             style="background:${bg}; min-width:260px; border-radius:3px;">
          <div class="d-flex">
            <div class="toast-body" style="font-size:.88rem;">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    onclick="document.getElementById('${id}').remove()"></button>
          </div>
        </div>`;

    container.insertAdjacentHTML('beforeend', html);
    setTimeout(() => { const el = document.getElementById(id); if(el) el.remove(); }, 3500);
}

function createToastContainer() {
    const div = document.createElement('div');
    div.id = 'toast-container';
    div.className = 'toast-container';
    document.body.appendChild(div);
    return div;
}

// ── Add to Cart (AJAX) ───────────────────────────────────────────────────────
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-add-cart');
    if (!btn) return;

    const produitId = btn.dataset.id;
    const qty       = btn.dataset.qty || 1;

    btn.disabled = true;
    btn.textContent = '…';

    fetch('api/cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=add&produit_id=${produitId}&quantite=${qty}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('✓ ' + (data.message || 'Ajouté au panier'));
            updateCartBadge(data.cart_count);
            btn.textContent = '✓ Ajouté';
            setTimeout(() => { btn.disabled = false; btn.textContent = 'Ajouter au panier'; }, 2000);
        } else {
            showToast(data.message || 'Erreur', 'error');
            btn.disabled = false;
            btn.textContent = 'Ajouter au panier';
        }
    })
    .catch(() => {
        showToast('Erreur réseau', 'error');
        btn.disabled = false;
        btn.textContent = 'Ajouter au panier';
    });
});

function updateCartBadge(count) {
    let badge = document.querySelector('.cart-badge');
    const link  = document.querySelector('.cart-icon');
    if (!link) return;

    if (count > 0) {
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'cart-badge';
            link.appendChild(badge);
        }
        badge.textContent = count;
    } else if (badge) {
        badge.remove();
    }
}

// ── Cart Quantity Controls ───────────────────────────────────────────────────
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('btn-qty-minus') || e.target.classList.contains('btn-qty-plus')) {
        const input = e.target.closest('.qty-control').querySelector('input');
        let val = parseInt(input.value) || 1;
        if (e.target.classList.contains('btn-qty-minus')) val = Math.max(0, val - 1);
        else val = val + 1;
        input.value = val;
        updateCartLine(input.dataset.id, val);
    }
});

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('qty-input')) {
        const val = parseInt(e.target.value) || 0;
        updateCartLine(e.target.dataset.id, val);
    }
});

function updateCartLine(produitId, qty) {
    fetch('api/cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=update&produit_id=${produitId}&quantite=${qty}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            if (data.cart_count === 0) location.reload();
            else updateCartTotals(data);
        } else {
            showToast(data.message || 'Erreur', 'error');
        }
    });
}

function updateCartTotals(data) {
    if (data.items) {
        data.items.forEach(item => {
            const el = document.querySelector(`.sous-total[data-id="${item.id}"]`);
            if (el) el.textContent = item.sous_total.toFixed(2) + ' MAD';
        });
    }
    if (data.total !== undefined) {
        const t = document.getElementById('cart-total');
        if (t) t.textContent = parseFloat(data.total).toFixed(2) + ' MAD';
    }
    if (data.total_before !== undefined) {
        const tb = document.getElementById('cart-total-before');
        if (tb) tb.textContent = parseFloat(data.total_before).toFixed(2) + ' MAD';
    }
}

// ── Remove cart item ─────────────────────────────────────────────────────────
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-remove-item');
    if (!btn) return;
    const id = btn.dataset.id;
    fetch('api/cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=remove&produit_id=${id}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const row = document.querySelector(`.cart-row[data-id="${id}"]`);
            if (row) row.remove();
            updateCartBadge(data.cart_count);
            if (data.cart_count === 0) location.reload();
            else updateCartTotals(data);
            showToast('Produit retiré');
        }
    });
});

// ── Promo Code ───────────────────────────────────────────────────────────────
const promoForm = document.getElementById('promo-form');
if (promoForm) {
    promoForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const code = document.getElementById('promo-input').value.trim();
        fetch('api/cart.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=promo&code=${encodeURIComponent(code)}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast('✓ Code appliqué : -' + data.reduction + '%');
                updateCartTotals(data);
                const promoEl = document.getElementById('promo-info');
                if (promoEl) promoEl.textContent = `Code "${data.code}" : -${data.reduction}%`;
            } else {
                showToast(data.message || 'Code invalide', 'error');
            }
        });
    });
}
