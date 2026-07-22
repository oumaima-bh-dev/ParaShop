(function () {
  const key = 'parashop_cart';

  function cart() {
    try {
      return JSON.parse(localStorage.getItem(key) || '[]');
    } catch (e) {
      return [];
    }
  }

  function save(items) {
    localStorage.setItem(key, JSON.stringify(items));
    updateCount();
  }

  function updateCount() {
    const count = cart().reduce((sum, item) => sum + Number(item.qty || 0), 0);
    document.querySelectorAll('#cartCount').forEach(el => el.textContent = String(count));
  }

  function addItem(button) {
    const id = Number(button.dataset.id);
    const qtyInput = button.dataset.qtyInput ? document.querySelector(button.dataset.qtyInput) : null;
    const qty = Math.max(1, Number(qtyInput ? qtyInput.value : 1));
    const items = cart();
    const found = items.find(item => Number(item.id) === id);
    if (found) {
      found.qty += qty;
    } else {
      items.push({
        id,
        name: button.dataset.name,
        price: Number(button.dataset.price),
        qty
      });
    }
    save(items);
    button.textContent = 'Ajouté';
    setTimeout(() => { button.textContent = 'Ajouter'; }, 900);
  }

  function money(value) {
    return Number(value || 0).toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' MAD';
  }

  function renderCart(containerId, editable) {
    const el = document.getElementById(containerId);
    if (!el) return;
    const items = cart();
    if (!items.length) {
      el.innerHTML = '<div class="empty-state text-center">Votre panier est vide.</div>';
      return;
    }
    let total = 0;
    let html = '<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Produit</th><th>Prix</th><th>Qté</th><th>Total</th>' + (editable ? '<th></th>' : '') + '</tr></thead><tbody>';
    items.forEach((item, index) => {
      const line = Number(item.price) * Number(item.qty);
      total += line;
      html += '<tr><td>' + escapeHtml(item.name) + '</td><td>' + money(item.price) + '</td><td>';
      if (editable) {
        html += '<input class="form-control form-control-sm cart-qty" style="width:90px" type="number" min="1" data-index="' + index + '" value="' + item.qty + '">';
      } else {
        html += item.qty;
      }
      html += '</td><td><strong>' + money(line) + '</strong></td>' + (editable ? '<td><button class="btn btn-sm btn-outline-danger cart-remove" data-index="' + index + '">Retirer</button></td>' : '') + '</tr>';
    });
    const shipping = total >= 500 ? 0 : 25;
    html += '</tbody><tfoot><tr><th colspan="3">Sous-total</th><th>' + money(total) + '</th>' + (editable ? '<th></th>' : '') + '</tr><tr><th colspan="3">Livraison</th><th>' + money(shipping) + '</th>' + (editable ? '<th></th>' : '') + '</tr><tr><th colspan="3">Total</th><th>' + money(total + shipping) + '</th>' + (editable ? '<th></th>' : '') + '</tr></tfoot></table></div>';
    el.innerHTML = html;
  }

  function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, char => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    }[char]));
  }

  document.addEventListener('click', function (event) {
    const add = event.target.closest('[data-add-cart]');
    if (add) addItem(add);

    const remove = event.target.closest('.cart-remove');
    if (remove) {
      const items = cart();
      items.splice(Number(remove.dataset.index), 1);
      save(items);
      renderCart('cartPage', true);
      renderCart('checkoutCart', false);
    }

    const clear = event.target.closest('[data-clear-cart]');
    if (clear) {
      if (confirm('Vider le panier ?')) {
        save([]);
        renderCart('cartPage', true);
        renderCart('checkoutCart', false);
      }
    }
  });

  document.addEventListener('input', function (event) {
    if (!event.target.matches('.cart-qty')) return;
    const items = cart();
    const index = Number(event.target.dataset.index);
    items[index].qty = Math.max(1, Number(event.target.value || 1));
    save(items);
    renderCart('cartPage', true);
  });

  document.addEventListener('submit', function (event) {
    if (!event.target.matches('#checkoutForm')) return;
    if (!cart().length) {
      event.preventDefault();
      alert('Votre panier est vide.');
      return;
    }
    const field = document.getElementById('cartJson');
    if (field) field.value = JSON.stringify(cart());
  });

  if (new URLSearchParams(window.location.search).get('clear_cart') === '1') {
    save([]);
    window.history.replaceState({}, '', window.location.pathname);
  }

  renderCart('cartPage', true);
  renderCart('checkoutCart', false);
  updateCount();

  window.chartLine = function (id, labels, data, label) {
    const el = document.getElementById(id);
    if (!el || typeof Chart === 'undefined') return;
    new Chart(el, {
      type: 'line',
      data: { labels, datasets: [{ label, data, borderColor: '#7aa447', backgroundColor: 'rgba(122,164,71,.14)', tension: .3, fill: true }] },
      options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });
  };

  window.chartDoughnut = function (id, labels, data) {
    const el = document.getElementById(id);
    if (!el || typeof Chart === 'undefined') return;
    new Chart(el, {
      type: 'doughnut',
      data: { labels, datasets: [{ data, backgroundColor: ['#7aa447', '#edf6d8', '#fff3c9', '#f57f98', '#ffe7ec'] }] },
      options: { responsive: true, maintainAspectRatio: false }
    });
  };
})();
