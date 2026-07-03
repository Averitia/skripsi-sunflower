(function () {
    var confirmForms = document.querySelectorAll('form[data-confirm]');
    confirmForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var message = form.getAttribute('data-confirm') || 'Apakah data sudah benar?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (char) {
            return ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'}[char]);
        });
    }

    function updateStockPreview(select) {
        var targetSelector = select.getAttribute('data-stock-preview');
        if (!targetSelector) return;
        var target = document.querySelector(targetSelector);
        if (!target) return;

        var option = select.options[select.selectedIndex];
        if (!option || !select.value) {
            target.textContent = 'Pilih barang untuk melihat stok saat ini.';
            target.classList.remove('active');
            return;
        }

        var stock = option.getAttribute('data-stock') || '0';
        var unit = option.getAttribute('data-unit') || 'pcs';
        var name = option.getAttribute('data-name') || option.textContent || 'Barang';
        var image = option.getAttribute('data-image') || '';
        var imageHtml = image
            ? '<img class="preview-photo" src="' + image.replace(/"/g, '&quot;') + '" alt="Foto barang">'
            : '<div class="preview-photo preview-photo-empty">Tidak ada foto</div>';
        target.innerHTML = '<div class="stock-preview-card">' + imageHtml + '<div><div class="stock-preview-name">' + escapeHtml(name) + '</div><div>Stok saat ini: <strong>' + escapeHtml(stock) + '</strong> ' + escapeHtml(unit) + '</div></div></div>';
        target.classList.add('active');
    }

    var stockSelects = document.querySelectorAll('select[data-stock-preview]');
    stockSelects.forEach(function (select) {
        select.addEventListener('change', function () {
            updateStockPreview(select);
        });

        // Jika hasil pencarian hanya satu barang, pilih otomatis agar pengguna awam tidak bingung.
        if (select.options.length === 2 && !select.value) {
            select.selectedIndex = 1;
        }
        updateStockPreview(select);
    });

    function formatRupiah(value) {
        value = Math.max(0, Math.round(Number(value) || 0));
        return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }


    function setupDynamicProductFilter() {
        var filter = document.querySelector('.js-product-filter');
        var grid = document.querySelector('.js-product-grid');
        if (!filter || !grid) return;

        var searchInput = filter.querySelector('.js-product-search');
        var sortSelect = filter.querySelector('.js-product-sort');
        var resetButton = filter.querySelector('.js-product-reset');
        var emptyMessage = grid.querySelector('.js-product-empty');
        var cards = Array.prototype.slice.call(grid.querySelectorAll('.js-product-card'));

        function normalize(text) {
            return (text || '').toString().toLowerCase().trim();
        }

        function applyFilterAndSort() {
            var keyword = normalize(searchInput ? searchInput.value : '');
            var sortValue = sortSelect ? sortSelect.value : 'default';
            var visibleCards = [];

            cards.forEach(function (card) {
                var name = normalize(card.getAttribute('data-product-name'));
                var match = !keyword || name.indexOf(keyword) !== -1;
                card.style.display = match ? '' : 'none';
                if (match) visibleCards.push(card);
            });

            if (sortValue === 'price_asc' || sortValue === 'price_desc') {
                visibleCards.sort(function (a, b) {
                    var priceA = Number(a.getAttribute('data-product-price')) || 0;
                    var priceB = Number(b.getAttribute('data-product-price')) || 0;
                    if (priceA === priceB) {
                        return normalize(a.getAttribute('data-product-name')).localeCompare(normalize(b.getAttribute('data-product-name')));
                    }
                    return sortValue === 'price_asc' ? priceA - priceB : priceB - priceA;
                });
            } else {
                visibleCards.sort(function (a, b) {
                    return (Number(a.getAttribute('data-default-order')) || 0) - (Number(b.getAttribute('data-default-order')) || 0);
                });
            }

            visibleCards.forEach(function (card) {
                grid.appendChild(card);
            });

            if (emptyMessage) {
                emptyMessage.style.display = visibleCards.length === 0 && cards.length > 0 ? 'block' : 'none';
                if (visibleCards.length === 0 && cards.length > 0) grid.appendChild(emptyMessage);
            }
        }

        if (searchInput) searchInput.addEventListener('input', applyFilterAndSort);
        if (sortSelect) sortSelect.addEventListener('change', applyFilterAndSort);
        if (resetButton) {
            resetButton.addEventListener('click', function () {
                if (searchInput) searchInput.value = '';
                applyFilterAndSort();
                if (searchInput) searchInput.focus();
            });
        }

        applyFilterAndSort();
    }

    function setupDynamicCart() {
        var form = document.querySelector('.js-cart-form');
        if (!form) return;

        var discountInput = form.querySelector('.js-cart-discount');
        var subtotalEl = form.querySelector('.js-cart-subtotal');
        var grandTotalEl = form.querySelector('.js-cart-grand-total');
        var checkoutButton = form.querySelector('.js-checkout-button');
        var emptyMessage = form.querySelector('.js-cart-empty-message');
        var saveStatus = form.querySelector('.js-cart-save-status');
        var saveTimer = null;
        var statusTimer = null;

        function clampQuantity(input) {
            var max = Number(input.getAttribute('data-stock')) || 0;
            var value = Number(input.value);
            if (!Number.isFinite(value)) value = 0;
            value = Math.floor(value);
            if (value < 0) value = 0;
            if (value > max) {
                value = max;
                showStatus('Jumlah tidak boleh melebihi stok tersedia.');
            }
            input.value = value;
            return value;
        }

        function calculateTotals() {
            var subtotal = 0;
            var activeItemCount = 0;
            var qtyInputs = Array.prototype.slice.call(form.querySelectorAll('.js-cart-qty'));

            qtyInputs.forEach(function (input) {
                var row = input.closest('.js-cart-row');
                var qty = clampQuantity(input);
                var price = Number(input.getAttribute('data-price')) || 0;
                var lineSubtotal = qty * price;
                var subtotalEl = row ? row.querySelector('.js-line-subtotal') : null;

                if (subtotalEl) subtotalEl.textContent = formatRupiah(lineSubtotal);
                if (row) row.classList.toggle('is-removed', qty <= 0);

                if (qty > 0) {
                    subtotal += lineSubtotal;
                    activeItemCount += 1;
                }
            });

            var discount = Number(discountInput ? discountInput.value : 0) || 0;
            if (discount < 0) discount = 0;
            if (discount > subtotal) {
                discount = subtotal;
                if (discountInput) discountInput.value = Math.round(discount);
            }

            if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);
            if (grandTotalEl) grandTotalEl.textContent = formatRupiah(subtotal - discount);
            if (checkoutButton) checkoutButton.disabled = activeItemCount === 0;
            if (emptyMessage) emptyMessage.style.display = activeItemCount === 0 ? 'block' : 'none';

            return subtotal;
        }

        function showStatus(message) {
            if (!saveStatus) return;
            saveStatus.textContent = message;
            saveStatus.classList.add('active');
            if (statusTimer) window.clearTimeout(statusTimer);
            statusTimer = window.setTimeout(function () {
                saveStatus.classList.remove('active');
            }, 2400);
        }

        function saveCartQuietly() {
            if (saveTimer) window.clearTimeout(saveTimer);
            saveTimer = window.setTimeout(function () {
                var formData = new FormData(form);
                formData.set('action', 'update_cart_ajax');

                fetch('pos.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                })
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    if (data && data.success) {
                        showStatus('Keranjang tersimpan otomatis.');
                    } else if (data && data.message) {
                        showStatus(data.message);
                    }
                })
                .catch(function () {
                    showStatus('Jumlah akan dicek ulang saat tombol Bayar ditekan.');
                });
            }, 350);
        }

        form.addEventListener('input', function (event) {
            if (!event.target.classList.contains('js-cart-qty')) return;
            calculateTotals();
            saveCartQuietly();
        });

        form.addEventListener('click', function (event) {
            var minusButton = event.target.closest('.js-qty-minus');
            var plusButton = event.target.closest('.js-qty-plus');
            var removeButton = event.target.closest('.js-remove-item');

            if (!minusButton && !plusButton && !removeButton) return;

            var row = event.target.closest('.js-cart-row');
            var input = row ? row.querySelector('.js-cart-qty') : null;
            if (!row || !input) return;

            if (minusButton) {
                input.value = Math.max(0, (Number(input.value) || 0) - 1);
            } else if (plusButton) {
                var max = Number(input.getAttribute('data-stock')) || 0;
                input.value = Math.min(max, (Number(input.value) || 0) + 1);
            } else if (removeButton) {
                row.classList.add('is-removing');
                row.remove();
            }

            calculateTotals();
            saveCartQuietly();
        });

        if (discountInput) {
            discountInput.addEventListener('input', calculateTotals);
        }

        form.addEventListener('submit', function () {
            calculateTotals();
        });

        calculateTotals();
    }

    setupDynamicProductFilter();
    setupDynamicCart();
})();
