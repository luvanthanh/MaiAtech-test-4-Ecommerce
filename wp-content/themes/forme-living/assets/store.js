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
			window.console.warn('Could not read the saved wishlist.', error);
			return [];
		}
	}

	function saveWishlist(items) {
		try {
			window.localStorage.setItem(wishlistKey, JSON.stringify(items));
		} catch (error) {
			window.alert('Wishlist storage is unavailable in this browser.');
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
			row.innerHTML = '<img alt=""><a></a><button type="button" aria-label="Remove from wishlist">×</button>';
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
			button.querySelector('span').textContent = saved ? 'Saved' : 'Wishlist';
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
			quickViewContent.textContent = 'Loading product…';
			quickView.showModal();
			window.fetch(quickButton.dataset.productUrl, { credentials: 'same-origin' })
				.then(function (response) {
					if (!response.ok) throw new Error('Unable to load this product.');
					return response.text();
				})
				.then(function (html) {
					var page = new DOMParser().parseFromString(html, 'text/html');
					var product = page.querySelector('.product');
					if (!product) throw new Error('Product details were not found.');
					var preview = product.cloneNode(true);
					preview.querySelectorAll('script, form.cart').forEach(function (element) {
						element.remove();
					});
					var optionsLink = document.createElement('a');
					optionsLink.className = 'button';
					optionsLink.href = quickButton.dataset.productUrl;
					optionsLink.textContent = 'View product options';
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
