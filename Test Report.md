# Test Report - VanThanhShop E-commerce

**Scope:** Local WordPress + WooCommerce site at `http://localhost/E-commerce/`  
**Environment:** Local browser, PHP 8 / XAMPP, current local WooCommerce data  
**Result:** Core shop, product, cart, checkout, wishlist, and responsive flows passed. Some data and configuration items remain unverified or need owner input.

## Test cases

| ID | Test | Result | Evidence / notes |
|---|---|---|---|
| TC01 | Search for `chair` | PASS | Search returned 6 product cards. |
| TC02 | Filter by category | PASS | Chairs filter returned 5 products; the Chairs category archive also returned 5. |
| TC03 | Filter by price | PASS | Price range 1-25 returned 5 products. |
| TC04 | Filter by color | PASS | Color `trang` returned 2 products. |
| TC05 | Open a product detail page | PASS | Modern Lounge Chair detail page loaded with gallery, price, description, attributes, and related products. |
| TC06 | Select a product variation | PASS | Color and Size options were selectable; selecting Trắng / Dài updated the displayed variation price to 33.00. |
| TC07 | Add product to cart | PASS | Selected Modern Lounge Chair variation was added to the WooCommerce cart with its attributes. |
| TC08 | Update cart quantity | PASS | Increasing quantity to 2 updated the line subtotal to 66.00. |
| TC09 | Remove product from cart | PASS | Removing the item produced an empty-cart view; after refresh the cart count was 0. |
| TC10 | Apply a coupon | NOT RUN | Coupon entry UI is present, but there are no published coupons in the local store to test a valid code. |
| TC11 | Open checkout and inspect payment | PASS | Checkout displayed billing fields, order summary, Bank Transfer, and Cash on Delivery. No order was submitted. |
| TC12 | Open My Account | PARTIAL | Login and registration forms are visible. A real registration/login/order-history flow was not submitted. |
| TC13 | Add/remove a wishlist item | PASS | Wishlist state changed to added, then returned to removed; header count updated. |
| TC14 | Open the blog | PASS | Blog archive displayed a featured post, 5 latest posts, and 3 blog categories (6 posts total). |
| TC15 | Test responsive product grid | PASS | At 1440 / 768 / 390 viewport widths, the grid rendered 4 / 3 / 2 columns respectively; no horizontal overflow was detected. |
| TC16 | Open the homepage | PASS | Homepage returned HTTP 200 and rendered the configured hero. |
| TC17 | Filter by brand and sale status | PASS | Brand `lv-thanh` returned 3 products; on-sale filter returned 9 products. |
| TC18 | Configure footer social links | NOT CONFIGURED | The theme supports a Social menu, but no social profile URLs/menu items are configured. |

## Remaining gaps

- The catalog currently has 21 published products: 10 simple and 11 variable. There are 9 parent products on sale. The brief's suggested composition is 10 simple, 8 variable, and 2 sale products; changing product types or sale prices could alter existing catalog data.
- The catalog has 6 non-empty product categories, including Beds, and all 21 products have SKUs.
- Social links need the store's actual profile URLs before they can be configured.
- Newsletter signup stores subscriber addresses in WordPress for local administration; it is not connected to an email marketing provider and does not send campaigns.
- TC10 needs a valid coupon configured before it can be fully verified. TC12 needs a test account to verify registration, login, and order history end to end.
