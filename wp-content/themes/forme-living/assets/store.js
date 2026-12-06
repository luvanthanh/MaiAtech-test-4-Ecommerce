document.addEventListener('DOMContentLoaded', function () {
	var toggle = document.querySelector('.menu-toggle');
	var navigation = document.getElementById('primary-navigation');
	var quickView = document.querySelector('.quick-view-dialog');
	var quickViewContent = document.querySelector('.quick-view-content');
	var wishlist = document.querySelector('.wishlist-drawer');
	var wishlistItems = document.querySelector('.wishlist-items');
	var wishlistBackdrop = document.querySelector('.wishlist-backdrop');
	var wishlistKey = 'forme-living-wishlist';
	var wishlistConfig = window.formeLivingWishlist || {};
	var wishlistIsAccount = Boolean(Number(wishlistConfig.isLoggedIn));
	var wishlistData = [];
	var wishlistQueue = Promise.resolve();
	var wishlistReady;

	function readLocalWishlist() {
		try {
			var items = JSON.parse(window.localStorage.getItem(wishlistKey) || '[]');
			return Array.isArray(items) ? items : [];
		} catch (error) {
			window.console.warn('Không thể đọc danh sách yêu thích đã lưu.', error);
			return [];
		}
	}

	function readWishlist() {
		return wishlistIsAccount ? wishlistData.slice() : readLocalWishlist();
	}

	function wishlistRequest(action, data) {
		if (!wishlistConfig.ajaxUrl || !wishlistConfig.nonce) {
			return Promise.reject(new Error('Thiếu cấu hình đồng bộ danh sách yêu thích.'));
		}

		var requestData = new URLSearchParams();
		requestData.append('action', action);
		requestData.append('nonce', wishlistConfig.nonce);
		Object.keys(data || {}).forEach(function (key) {
			requestData.append(key, data[key]);
		});

		return window.fetch(wishlistConfig.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
			body: requestData.toString()
		}).then(function (response) {
			return response.json().then(function (result) {
				if (!response.ok || !result.success) {
					var message = result && result.data && result.data.message;
					throw new Error(message || 'Không thể đồng bộ danh sách yêu thích.');
				}
				return result.data;
			});
		});
	}

	function loadWishlist() {
		if (!wishlistIsAccount) return Promise.resolve(readLocalWishlist());
		return wishlistRequest('forme_living_get_wishlist').then(function (result) {
			if (!result || !Array.isArray(result.items)) {
				throw new Error('Dữ liệu danh sách yêu thích không hợp lệ.');
			}
			return result.items;
		});
	}

	function saveWishlist(items) {
		if (wishlistIsAccount) {
			return wishlistRequest('forme_living_save_wishlist', {
				product_ids: JSON.stringify(items.map(function (item) { return item.id; }))
			}).then(function (result) {
				if (!result || !Array.isArray(result.items)) {
					throw new Error('Dữ liệu danh sách yêu thích không hợp lệ.');
				}
				wishlistData = result.items;
				return wishlistData;
			});
		}

		try {
			window.localStorage.setItem(wishlistKey, JSON.stringify(items));
			return Promise.resolve(items);
		} catch (error) {
			return Promise.reject(error);
		}
	}

	function changeWishlist(updateItems) {
		wishlistQueue = wishlistQueue.then(function () {
			return wishlistReady.then(function (loaded) {
				if (!loaded) throw new Error('Danh sách yêu thích của tài khoản chưa tải được.');
				return saveWishlist(updateItems(readWishlist())).then(renderWishlist);
			});
		}).catch(function (error) {
			window.console.error('Không thể cập nhật danh sách yêu thích.', error);
			window.alert('Không thể cập nhật danh sách yêu thích. Vui lòng thử lại.');
		});
		return wishlistQueue;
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
				changeWishlist(function (savedItems) {
					return savedItems.filter(function (saved) { return saved.id !== item.id; });
				});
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

	var productFilterForm = document.querySelector('.shop-filters form');
	if (productFilterForm) {
		productFilterForm.addEventListener('submit', function () {
			productFilterForm.querySelectorAll('input[name="min_price"], input[name="max_price"]').forEach(function (input) {
				if (!input.value.trim()) input.disabled = true;
			});
		});
	}

	function formatPriceAmount(amount, settings) {
		var decimals = Number(settings.priceDecimals);
		var fixedAmount = Number(amount).toFixed(Number.isInteger(decimals) ? decimals : 2);
		var parts = fixedAmount.split('.');
		parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, settings.priceThousandSeparator);
		var formattedAmount = parts[0];
		if (parts.length > 1) formattedAmount += settings.priceDecimalSeparator + parts[1];

		var bdi = document.createElement('bdi');
		var symbol = document.createElement('span');
		symbol.className = 'woocommerce-Price-currencySymbol';
		symbol.textContent = settings.priceSymbol;
		switch (settings.pricePosition) {
			case 'right':
				bdi.append(formattedAmount, symbol);
				break;
			case 'left_space':
				bdi.append(symbol, ' ', formattedAmount);
				break;
			case 'right_space':
				bdi.append(formattedAmount, ' ', symbol);
				break;
			default:
				bdi.append(symbol, formattedAmount);
		}
		return bdi;
	}

	function updatePriceAmount(amountElement, value, settings) {
		var bdi = formatPriceAmount(value, settings);
		amountElement.replaceChildren(bdi);
	}

	function updatePriceElement(priceElement, currentPrice, regularPrice, settings, quantity) {
		if (!priceElement || !Number.isFinite(currentPrice)) return;
		var regularAmount = priceElement.querySelector('del .woocommerce-Price-amount');
		var saleAmount = priceElement.querySelector('ins .woocommerce-Price-amount');
		if (regularAmount && saleAmount && Number.isFinite(regularPrice)) {
			updatePriceAmount(regularAmount, regularPrice * quantity, settings);
			updatePriceAmount(saleAmount, currentPrice * quantity, settings);
			return;
		}
		var amountElement = priceElement.querySelector('.woocommerce-Price-amount');
		if (amountElement) updatePriceAmount(amountElement, currentPrice * quantity, settings);
	}

	document.querySelectorAll('.single-product .summary > form.cart').forEach(function (form) {
		var actions = form.querySelector('.forme-single-actions');
		var quantityInput = form.querySelector('.quantity input.qty');
		if (!actions || !quantityInput) return;

		var settings = {
			productPrice: Number(actions.dataset.productPrice),
			productRegularPrice: Number(actions.dataset.productRegularPrice),
			priceDecimals: actions.dataset.priceDecimals,
			priceDecimalSeparator: actions.dataset.priceDecimalSeparator,
			priceThousandSeparator: actions.dataset.priceThousandSeparator,
			priceSymbol: actions.dataset.priceSymbol,
			pricePosition: actions.dataset.pricePosition
		};
		var isVariable = form.classList.contains('variations_form');
		var currentPrice = settings.productPrice;
		var regularPrice = settings.productRegularPrice;

		function renderPrice() {
			var quantity = Number(quantityInput.value);
			if (!Number.isFinite(quantity) || quantity <= 0) return;
			var priceElement = isVariable
				? form.querySelector('.woocommerce-variation-price')
				: form.closest('.summary').querySelector(':scope > .price');
			updatePriceElement(priceElement, currentPrice, regularPrice, settings, quantity);
		}

		quantityInput.addEventListener('input', renderPrice);
		quantityInput.addEventListener('change', renderPrice);
		if (isVariable && window.jQuery) {
			window.jQuery(form)
				.on('found_variation', function (event, variation) {
					currentPrice = Number(variation.display_price);
					regularPrice = Number(variation.display_regular_price);
					window.requestAnimationFrame(renderPrice);
				})
				.on('reset_data hide_variation', function () {
					currentPrice = NaN;
					regularPrice = NaN;
				});
		} else if (!isVariable) {
			renderPrice();
		}
	});

	document.querySelectorAll('.single-product form.variations_form').forEach(function (form) {
		var selects = Array.prototype.slice.call(form.querySelectorAll('table.variations select'));
		if (!selects.length) return;

		function updateOptions() {
			selects.forEach(function (select) {
				var selectedValue = select.value;
				select.parentElement.querySelectorAll('.forme-variation-option').forEach(function (button) {
					var option = Array.prototype.find.call(select.options, function (item) {
						return item.value === button.dataset.value;
					});
					button.disabled = !option || option.disabled;
					button.classList.toggle('is-selected', button.dataset.value === selectedValue);
					button.setAttribute('aria-pressed', String(button.dataset.value === selectedValue));
				});
			});
		}

		selects.forEach(function (select) {
			var row = select.closest('tr');
			var label = row && row.querySelector('th.label');
			var options = Array.prototype.filter.call(select.options, function (option) {
				return option.value !== '';
			});
			if (!row || !options.length) return;

			var optionGroup = document.createElement('div');
			optionGroup.className = 'forme-variation-options';
			optionGroup.setAttribute('role', 'group');
			optionGroup.setAttribute('aria-label', label ? label.textContent.trim() : select.name);

			options.forEach(function (option) {
				var button = document.createElement('button');
				button.type = 'button';
				button.className = 'forme-variation-option';
				button.dataset.value = option.value;
				button.textContent = option.textContent.trim();
				button.setAttribute('aria-label', optionGroup.getAttribute('aria-label') + ': ' + button.textContent);
				button.setAttribute('aria-pressed', 'false');
				button.disabled = option.disabled;
				button.addEventListener('click', function () {
					select.value = option.value;
					if (window.jQuery) {
						window.jQuery(select).trigger('change');
					} else {
						select.dispatchEvent(new Event('change', { bubbles: true }));
					}
					updateOptions();
				});
				optionGroup.appendChild(button);
			});

			select.classList.add('forme-variation-select');
			select.setAttribute('aria-hidden', 'true');
			select.tabIndex = -1;
			select.parentElement.insertBefore(optionGroup, select);
			select.addEventListener('change', updateOptions);
		});

		updateOptions();
		if (window.jQuery) {
			window.jQuery(form).on('woocommerce_update_variation_values found_variation reset_data hide_variation', updateOptions);
		}
	});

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
			var id = button.dataset.productId;
			changeWishlist(function (items) {
				if (items.some(function (item) { return item.id === id; })) {
					return items.filter(function (item) { return item.id !== id; });
				}
				return items.concat([{
					id: id,
					name: button.dataset.productName,
					url: button.dataset.productUrl,
					image: button.dataset.productImage
				}]);
			});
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

	wishlistReady = loadWishlist().then(function (items) {
		wishlistData = items;
		renderWishlist();
		return true;
	}).catch(function (error) {
		window.console.error('Không thể tải danh sách yêu thích.', error);
		window.alert('Không thể tải danh sách yêu thích. Vui lòng tải lại trang.');
		return false;
	});
});
