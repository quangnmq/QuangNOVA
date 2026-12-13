(() => {
    const storageKey = 'ket-an-yen-cart-v2';
    const freeShippingThreshold = 800000;
    let memoryCart = {};
    const currentPrices = {
        'nhan-doi-vuong-mien': 1250000,
        'nhan-bac-dinh-da': 2200000,
        'cap-nhan-hoa-tiet': 1600000,
        'nhan-bac-cham-khac': 1750000,
        'nhan-moi-01': 2250000,
        'nhan-moi-02': 2350000,
        'nhan-moi-03': 1850000,
        'nhan-moi-04': 2490000,
        'nhan-moi-05': 1650000,
        'nhan-moi-06': 2100000,
        'nhan-moi-07': 1950000,
        'nhan-moi-08': 1850000,
        'nhan-moi-09': 2450000,
        'nhan-moi-10': 1750000,
        'nhan-moi-11': 1790000,
        'nhan-moi-12': 1250000,
        'nhan-moi-13': 1350000,
        'nhan-moi-14': 2200000,
        'nhan-moi-15': 1650000,
        'nhan-moi-16': 1450000,
        'nhan-moi-17': 2490000,
        'nhan-moi-18': 1550000,
        'nhan-moi-19': 1750000,
        'nhan-moi-20': 1890000,
        'bong-tai-hoa-ngoc-trai': 1350000,
        'bong-tai-hoa-bac-dang-tha': 1250000,
        'bong-tai-no-bac': 1100000,
        'bong-tai-hoa-tuyet-dinh-da': 1750000,
        'bong-tai-mau-05': 950000,
        'bong-tai-mau-06': 1050000,
        'bong-tai-mau-07': 1200000,
        'bong-tai-mau-08': 1150000,
        'bong-tai-mau-09': 900000,
        'bong-tai-mau-10': 1500000,
        'bong-tai-mau-11': 1600000,
        'bong-tai-mau-12': 1400000,
        'bong-tai-mau-13': 1550000,
        'bong-tai-mau-14': 1250000,
        'bong-tai-mau-15': 1300000,
        'bong-tai-mau-16': 1650000,
        'bong-tai-mau-17': 1100000,
        'bong-tai-mau-18': 800000,
        'bong-tai-mau-19': 1250000,
        'bong-tai-mau-20': 1350000,
        'bong-tai-mau-21': 1500000,
        'bong-tai-mau-22': 1700000,
        'bong-tai-mau-23': 950000,
        'bong-tai-mau-24': 1450000,
        'vong-co-moi-01': 690000,
        'vong-co-moi-02': 1150000,
        'vong-co-moi-03': 1390000,
        'vong-co-moi-04': 1290000,
        'vong-co-moi-05': 850000,
        'vong-co-moi-06': 620000,
        'vong-co-moi-07': 1450000,
        'vong-co-moi-08': 1200000,
        'vong-co-moi-09': 790000,
        'vong-co-moi-10': 1050000,
        'vong-co-moi-11': 890000,
        'vong-co-moi-12': 1350000,
        'vong-co-moi-13': 750000,
        'vong-co-moi-14': 1600000,
        'vong-co-moi-15': 990000,
        'vong-co-moi-16': 1250000,
        'vong-co-moi-17': 1490000,
        'vong-co-moi-18': 1550000,
        'vong-co-moi-19': 1100000,
        'vong-co-moi-20': 950000,
        'moonlight': 690000,
        'silver-line': 1190000,
        'lucky-clover': 1490000,
        'dragon-scale': 1890000,
        'thach-anh-trang': 1290000,
        'thach-anh-hong': 1490000,
        'thach-anh-tim': 1690000,
        'ngoc-bich': 2490000,
        'ma-nao-do': 1390000,
        'mat-ho': 1590000,
        'silver-bracelet-01': 1290000,
        'silver-bracelet-02': 1590000,
        'silver-bracelet-03': 1790000,
        'silver-bracelet-04': 2190000,
        'silver-bracelet-05': 1890000,
        'silver-bracelet-06': 2290000,
        'silver-bracelet-07': 2450000,
        'silver-bracelet-08': 1690000,
        'silver-bracelet-09': 1850000,
        'silver-bracelet-10': 1250000,
        'silver-bracelet-11': 1490000,
        'silver-bracelet-12': 1390000,
        'silver-bracelet-13': 2090000,
        'silver-bracelet-14': 2300000,
        'silver-bracelet-15': 1750000,
        'silver-bracelet-16': 1550000,
        'silver-bracelet-17': 1650000,
        'silver-bracelet-18': 1450000,
        'silver-bracelet-19': 2250000,
        'silver-bracelet-20': 2490000,
        'phong-thuy-01': 990000,
        'phong-thuy-02': 1250000,
        'phong-thuy-03': 1150000,
        'phong-thuy-04': 1350000,
        'phong-thuy-05': 950000,
        'phong-thuy-06': 1550000,
        'phong-thuy-07': 1450000,
        'phong-thuy-08': 1050000,
        'phong-thuy-09': 1250000,
        'phong-thuy-10': 1350000,
        'phong-thuy-11': 1150000,
        'phong-thuy-12': 1250000,
        'phong-thuy-13': 1250000,
        'phong-thuy-14': 1450000,
        'phong-thuy-15': 1550000,
        'phong-thuy-16': 1450000,
        'phong-thuy-17': 1550000,
        'phong-thuy-18': 750000,
        'phong-thuy-19': 1450000,
        'phong-thuy-20': 1550000
    };

    const applyCurrentPrices = (cart) => {
        Object.entries(currentPrices).forEach(([id, price]) => {
            if (cart[id]) cart[id].price = price;
        });
        return cart;
    };

    const readCart = () => {
        for (const storageName of ['localStorage', 'sessionStorage']) {
            try {
                const storage = window[storageName];
                const saved = storage.getItem(storageKey);
                if (!saved) continue;
                const parsed = JSON.parse(saved);
                if (parsed && typeof parsed === 'object' && !Array.isArray(parsed)) return applyCurrentPrices(parsed);
            } catch {
                // Try the next available storage, then keep the cart in memory.
            }
        }
        return memoryCart;
    };

    const saveCart = (cart) => {
        memoryCart = cart;
        try {
            window.localStorage.setItem(storageKey, JSON.stringify(cart));
        } catch {
            try {
                window.sessionStorage.setItem(storageKey, JSON.stringify(cart));
            } catch {
                // The cart remains available for this page session.
            }
        }
        render();
    };

    const formatPrice = (price) => `${Number(price).toLocaleString('vi-VN')}đ`;

    const readProduct = (button) => {
        const card = button.closest('.product-card');
        if (!card) return null;

        const priceText = card.querySelector('.price')?.textContent || '';
        const digits = priceText.replace(/\D/g, '');
        const price = digits ? Number(digits) : null;
        const image = card.querySelector('.product-image img');
        const name = card.querySelector('.product-info h3')?.textContent.trim();
        if (!name || !image || (!digits && !/liên hệ/i.test(priceText))) return null;
        if (price !== null && (!Number.isFinite(price) || price <= 0)) return null;

        return {
            id: button.dataset.addToCart,
            name,
            detail: card.querySelector('.product-info p')?.textContent.trim() || '',
            price,
            image: image.src,
            alt: image.alt || name
        };
    };

    const render = () => {
        const cart = readCart();
        const entries = Object.values(cart).filter((item) => item && item.quantity > 0);
        const count = entries.reduce((sum, item) => sum + item.quantity, 0);

        document.querySelectorAll('[data-cart-count]').forEach((badge) => {
            badge.textContent = count;
            badge.closest('a')?.setAttribute('aria-label', `Giỏ hàng có ${count} sản phẩm`);
        });

        const list = document.querySelector('[data-cart-items]');
        if (!list) return;

        const empty = document.querySelector('[data-cart-empty]');
        const layout = document.querySelector('[data-cart-layout]');
        const checkoutNote = document.querySelector('[data-cart-checkout-note]');
        const subtotalElement = document.querySelector('[data-cart-subtotal]');
        const totalElement = document.querySelector('[data-cart-total]');
        const checkoutLink = document.querySelector('[data-checkout]');
        let subtotal = 0;
        const hasUnpricedItems = entries.some((item) => item.price === null);
        list.replaceChildren();

        entries.forEach((product) => {
            const lineTotal = product.price === null ? null : product.price * product.quantity;
            if (lineTotal !== null) subtotal += lineTotal;

            const item = document.createElement('article');
            item.className = 'cart-item';

            const image = document.createElement('img');
            image.src = product.image;
            image.alt = product.alt;

            const info = document.createElement('div');
            info.className = 'cart-item-info';
            const name = document.createElement('h2');
            name.textContent = product.name;
            const detail = document.createElement('p');
            detail.textContent = product.detail;
            const price = document.createElement('strong');
            price.textContent = product.price === null ? 'Giá liên hệ' : formatPrice(product.price);
            info.append(name, detail, price);

            const controls = document.createElement('div');
            controls.className = 'cart-item-controls';
            controls.setAttribute('aria-label', `Số lượng ${product.name}`);
            const minus = document.createElement('button');
            minus.type = 'button';
            minus.dataset.quantity = '-1';
            minus.dataset.id = product.id;
            minus.setAttribute('aria-label', `Giảm số lượng ${product.name}`);
            minus.textContent = '−';
            const quantity = document.createElement('span');
            quantity.textContent = product.quantity;
            const plus = document.createElement('button');
            plus.type = 'button';
            plus.dataset.quantity = '1';
            plus.dataset.id = product.id;
            plus.setAttribute('aria-label', `Tăng số lượng ${product.name}`);
            plus.textContent = '+';
            controls.append(minus, quantity, plus);

            const line = document.createElement('strong');
            line.className = 'cart-line-total';
            line.textContent = lineTotal === null ? 'Chờ xác nhận giá' : formatPrice(lineTotal);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'cart-remove';
            remove.dataset.remove = product.id;
            remove.setAttribute('aria-label', `Xóa ${product.name} khỏi giỏ hàng`);
            remove.innerHTML = '<i class="bi bi-trash3" aria-hidden="true"></i>';

            item.append(image, info, controls, line, remove);
            list.append(item);
        });

        if (empty) empty.hidden = entries.length > 0;
        if (layout) layout.hidden = entries.length === 0;
        if (checkoutNote) checkoutNote.hidden = entries.length === 0;
        const subtotalText = hasUnpricedItems
            ? (subtotal ? `${formatPrice(subtotal)}*` : 'Chờ xác nhận giá')
            : formatPrice(subtotal);
        const isShippingFree = !hasUnpricedItems && subtotal >= freeShippingThreshold;
        const shippingText = isShippingFree ? 'Miễn phí' : 'Chờ xác nhận';
        const totalText = isShippingFree ? formatPrice(subtotal) : 'Chờ xác nhận';
        if (subtotalElement) subtotalElement.textContent = subtotalText;
        if (totalElement) totalElement.textContent = totalText;
        const shippingElement = document.querySelector('[data-cart-shipping]');
        if (shippingElement) shippingElement.textContent = shippingText;
        const priceNote = document.querySelector('[data-cart-price-note]');
        if (priceNote) priceNote.hidden = !hasUnpricedItems;

        if (checkoutLink) {
            const orderLines = entries.map((item) => {
                const total = item.price === null ? 'giá chờ xác nhận' : formatPrice(item.price * item.quantity);
                return `${item.name} x ${item.quantity}: ${total}`;
            });
            const subtotalLabel = hasUnpricedItems ? 'Tạm tính các sản phẩm đã có giá' : 'Tạm tính';
            const subtotalValue = hasUnpricedItems && subtotal === 0 ? 'Chờ xác nhận giá' : formatPrice(subtotal);
            const shippingOrderLine = isShippingFree
                ? 'Giao hàng: Miễn phí (đơn từ 800.000đ)'
                : 'Giao hàng: Vui lòng xác nhận';
            const body = `${orderLines.join('\n')}\n\n${subtotalLabel}: ${subtotalValue}\n${shippingOrderLine}\nTổng cộng: ${totalText}\nVui lòng xác nhận cách thanh toán.`;
            checkoutLink.href = `mailto:ketanyen@gmail.com?subject=${encodeURIComponent('Đặt hàng Kết An Yên')}&body=${encodeURIComponent(body)}`;
        }
    };

    document.addEventListener('click', (event) => {
        const addButton = event.target.closest('[data-add-to-cart]');
        const quantityButton = event.target.closest('[data-quantity]');
        const removeButton = event.target.closest('[data-remove]');
        const cart = readCart();

        if (addButton) {
            const product = readProduct(addButton);
            if (!product) return;
            const existing = cart[product.id];
            cart[product.id] = { ...product, quantity: (existing?.quantity || 0) + 1 };
            saveCart(cart);

            const originalContent = addButton.innerHTML;
            addButton.textContent = 'Đã thêm vào giỏ';
            window.setTimeout(() => { addButton.innerHTML = originalContent; }, 1100);
        } else if (quantityButton) {
            const id = quantityButton.dataset.id;
            if (!cart[id]) return;
            cart[id].quantity += Number(quantityButton.dataset.quantity);
            if (cart[id].quantity <= 0) delete cart[id];
            saveCart(cart);
        } else if (removeButton) {
            delete cart[removeButton.dataset.remove];
            saveCart(cart);
        }
    });

    const selectCategoryFromHash = () => {
        const target = document.getElementById(window.location.hash.slice(1));
        if (!target?.matches('input[name="featured-category"]')) return;
        target.checked = true;
        document.getElementById('products')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    document.querySelectorAll('.menu-dropdown a').forEach((link) => {
        link.addEventListener('click', () => {
            const menu = link.closest('.site-menu');
            menu?.querySelectorAll('details[open]').forEach((details) => details.removeAttribute('open'));
            menu?.removeAttribute('open');
        });
    });

    window.addEventListener('hashchange', selectCategoryFromHash);
    selectCategoryFromHash();

    window.addEventListener('storage', render);
    render();
})();
