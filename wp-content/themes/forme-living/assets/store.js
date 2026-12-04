document.addEventListener('DOMContentLoaded', function () {
	var toggle = document.querySelector('.menu-toggle');
	var navigation = document.getElementById('primary-navigation');
	var quickView = document.querySelector('.quick-view-dialog');
	var quickViewContent = document.querySelector('.quick-view-content');
	var wishlist = document.querySelector('.wishlist-drawer');
	var wishlistItems = document.querySelector('.wishlist-items');
	var wishlistBackdrop = document.querySelector('.wishlist-backdrop');
	var wishlistKey = 'forme-living-wishlist';

	function readWishlist() {
		try {
			var items = JSON.parse(window.localStorage.getItem(wishlistKey) || '[]');
			return Array.isArray(items) ? items : [];
		} catch (error) {
			window.console.warn('Không thể đọc danh sách yêu thích đã lưu.', error);
			return [];
		}
	}

	function saveWishlist(items) {
		try {
			window.localStorage.setItem(wishlistKey, JSON.stringify(items));
		} catch (error) {
			window.alert('Trình duyệt hiện không hỗ trợ lưu danh sách yêu thích.');
		}
	}

	function renderWishlist() {
		if (!wishlistItems) return;
		var items = readWishlist();
		var count = document.querySelector('.wishlist-count');
		if (count) count.textContent = String(items.length);
		wishlistItems.innerHTML = '';
		items.forEach(function (item) {
			var row = document.createElement('div');
			row.className = 'wishlist-item';
			row.innerHTML = '<img alt=""><a></a><button type="button" aria-label="Xóa khỏi danh sách yêu thích">×</button>';
			row.querySelector('img').src = item.image;
			row.querySelector('a').href = item.url;
			row.querySelector('a').textContent = item.name;
			row.querySelector('button').addEventListener('click', function () {
				saveWishlist(readWishlist().filter(function (saved) { return saved.id !== item.id; }));
				renderWishlist();
			});
			wishlistItems.appendChild(row);
		});
		if (wishlist) wishlist.classList.toggle('has-items', items.length > 0);
		document.querySelectorAll('.forme-wishlist-toggle').forEach(function (button) {
			var saved = items.some(function (item) { return item.id === button.dataset.productId; });
			button.setAttribute('aria-pressed', String(saved));
			button.querySelector('span').textContent = saved ? 'Đã lưu' : 'Yêu thích';
			button.firstChild.textContent = saved ? '♥ ' : '♡ ';
		});
	}

	function setWishlistOpen(open) {
		if (!wishlist) return;
		wishlist.classList.toggle('is-open', open);
		wishlist.setAttribute('aria-hidden', String(!open));
		if (wishlistBackdrop) wishlistBackdrop.classList.toggle('is-visible', open);
		document.body.classList.toggle('wishlist-open', open);
	}

	if (toggle && navigation) {
		toggle.addEventListener('click', function () {
			var isOpen = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', String(!isOpen));
			navigation.classList.toggle('is-open', !isOpen);
		});
	}

	document.querySelectorAll('.single-product form.cart .quantity').forEach(function (quantity) {
		var input = quantity.querySelector('input.qty[type="number"]');
		if (!input || quantity.classList.contains('forme-quantity-control')) return;

		quantity.classList.add('forme-quantity-control');
		var decrease = document.createElement('button');
		decrease.type = 'button';
		decrease.className = 'forme-quantity-button forme-quantity-minus';
		decrease.setAttribute('aria-label', 'Giảm số lượng');
		decrease.textContent = '−';

		var increase = document.createElement('button');
		increase.type = 'button';
		increase.className = 'forme-quantity-button forme-quantity-plus';
		increase.setAttribute('aria-label', 'Tăng số lượng');
		increase.textContent = '+';

		quantity.insertBefore(decrease, input);
		quantity.insertBefore(increase, input.nextSibling);

		function getMinimum() {
			var value = input.getAttribute('min');
			return value === null || value === '' ? 0 : Number(value);
		}

		function getMaximum() {
			var value = input.getAttribute('max');
			return value === null || value === '' ? Infinity : Number(value);
		}

		function getStep() {
			var value = input.getAttribute('step');
			var step = value === 'any' ? 1 : Number(value || 1);
			return Number.isFinite(step) && step > 0 ? step : 1;
		}

		function updateButtonState() {
			var current = Number(input.value);
			var minimum = getMinimum();
			var maximum = getMaximum();
			decrease.disabled = input.disabled || input.readOnly || (Number.isFinite(current) && current <= minimum);
			increase.disabled = input.disabled || input.readOnly || (Number.isFinite(current) && current >= maximum);
		}

		function changeQuantity(direction) {
			var minimum = getMinimum();
			var maximum = getMaximum();
			var step = getStep();
			var current = Number(input.value);
			if (!Number.isFinite(current)) current = Number.isFinite(minimum) ? minimum : 1;
			var next = current + direction * step;
			if (Number.isFinite(minimum)) next = Math.max(minimum, next);
			if (Number.isFinite(maximum)) next = Math.min(maximum, next);
			input.value = String(Number(next.toFixed(8)));
			input.dispatchEvent(new Event('input', { bubbles: true }));
			input.dispatchEvent(new Event('change', { bubbles: true }));
			updateButtonState();
		}

		decrease.addEventListener('click', function () { changeQuantity(-1); });
		increase.addEventListener('click', function () { changeQuantity(1); });
		input.addEventListener('input', updateButtonState);
		input.addEventListener('change', updateButtonState);
		updateButtonState();
	});

	document.addEventListener('click', function (event) {
		var button = event.target.closest('.forme-wishlist-toggle');
		if (button) {
			var items = readWishlist();
			var id = button.dataset.productId;
			if (items.some(function (item) { return item.id === id; })) {
				items = items.filter(function (item) { return item.id !== id; });
			} else {
				items.push({
					id: id,
					name: button.dataset.productName,
					url: button.dataset.productUrl,
					image: button.dataset.productImage
				});
			}
			saveWishlist(items);
			renderWishlist();
			return;
		}

		var quickButton = event.target.closest('.forme-quick-view');
		if (quickButton && quickView && quickViewContent) {
			quickViewContent.textContent = 'Đang tải sản phẩm…';
			quickView.showModal();
			window.fetch(quickButton.dataset.productUrl, { credentials: 'same-origin' })
				.then(function (response) {
					if (!response.ok) throw new Error('Không thể tải sản phẩm này.');
					return response.text();
				})
				.then(function (html) {
					var page = new DOMParser().parseFromString(html, 'text/html');
					var product = page.querySelector('.product');
					if (!product) throw new Error('Không tìm thấy thông tin sản phẩm.');
					var preview = product.cloneNode(true);
					preview.querySelectorAll('script, form.cart').forEach(function (element) {
						element.remove();
					});
					var optionsLink = document.createElement('a');
					optionsLink.className = 'button';
					optionsLink.href = quickButton.dataset.productUrl;
					optionsLink.textContent = 'Xem tùy chọn sản phẩm';
					preview.querySelector('.summary').appendChild(optionsLink);
					quickViewContent.replaceChildren(preview);
				})
				.catch(function (error) {
					quickViewContent.textContent = error.message;
				});
			return;
		}

		if (event.target.closest('.wishlist-open')) setWishlistOpen(true);
		if (event.target.closest('.wishlist-close') || event.target === wishlistBackdrop) setWishlistOpen(false);
		if (event.target.closest('.dialog-close') && quickView) quickView.close();
	});

	renderWishlist();
});
