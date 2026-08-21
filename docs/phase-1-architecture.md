# RSG Shopify-to-Laravel architecture

## Evidence baseline

- Live storefront audited at `https://www.rsgie.com` in 1280×720 desktop and 390×844 mobile viewports.
- Shopify export audited: 171 records representing 46 active products; 43 handles have continuation rows, principally gallery images.
- CSV has no Shopify Product ID or Variant ID columns. Identity therefore uses `Handle` for products and normalized option combinations/SKU for variants.
- Only 14 variant records expose a real option name (`SIZE`/`Size`); `Title / Default Title` is treated as an optionless product.
- 171 image URLs exist, no variant-image values exist, only four SKUs are populated, and SEO title/description are empty for every product.

## Visual system captured from the live store

- Warm ivory canvas (`#fffdf7`), charcoal text (`#2c2c2c`), muted gold accent (approximately `#8b6914`).
- Inter for interface/body copy and Cormorant Garamond for merchandising section headings; product titles use a heavy sans-serif hierarchy.
- Desktop: dark announcement/social strip, centered logo/navigation header, icon actions, edge-to-edge hero carousel, black trust ticker, image-led category tiles, five-column merchandising grids, and multi-column footer.
- Product desktop: breadcrumb, two-column gallery/details, offer tiles, price/compare-price/sale marker, custom upload/options, quantity/cart action, bulk-pricing panel, delivery timeline, accordions, trust/payment strip, description and footer.
- Mobile: announcement strip, menu/search left, centered logo, cart right; content becomes single column, gallery precedes purchase data, horizontal thumbnail row, touch-sized controls and stacked information panels.

## Relational model

`Category (self-parent)` → `Product` ← `Brand`; `Product` ↔ `Collection`; `Product` ↔ `Tag`.

`Product` ↔ `AttributeValue` → `ProductAttribute`; `Product` → `ProductVariant` ↔ `AttributeValue`; `Product`/`ProductVariant` → `ProductImage`.

Later commerce phases add: `User` → `Address`; `Cart` → `CartItem`; `Wishlist` → `WishlistItem`; `Order` → immutable `OrderAddress` and `OrderItem` snapshots; `Coupon` restrictions; `InventoryMovement`; roles/permissions; content/settings.

## Application boundaries

- Storefront: Blade + Tailwind + Alpine, Vite JavaScript modules for gallery, variants, AJAX cart, wishlist, filters, address selection and checkout.
- Domain services: cart, variant resolution, checkout, order, inventory, coupon, wishlist and Shopify import.
- HTTP: thin controllers, Form Requests, policies/middleware and a consistent JSON envelope.
- Background work: queued image ingestion/optimization, large import batches, transactional mail and sitemap generation.
- Admin: dedicated `/admin` route group protected by authentication, verified email, role middleware and model policies.

## Shopify mapping

- `Handle` → stable `products.slug`, `shopify_handle`, canonical `/products/{handle}` and redirect source identity.
- `Title`, HTML body, vendor, type, tags and Google taxonomy → product, brand, category, tag and migration metadata.
- Option 1–3 → reusable attributes/values; non-default option combinations → variants.
- Variant price, compare price, cost, barcode, grams and inventory → product/variant commerce fields; browser prices are never trusted.
- `Image Src`, position and alt text → ordered product images; repeated URLs are de-duplicated.
- SEO columns map directly when populated. Missing SEO falls back later to explicit templates, not invented migration data.
- Each handle imports in its own transaction. A failed product is logged and subsequent handles continue. Re-import updates the same handle.

## Delivery order

1. Foundation/schema/models/import baseline (current phase).
2. Native authentication, customer dashboard and saved addresses.
3. Catalog CRUD, attributes, variant generator, media and inventory ledger.
4. Pixel-matched responsive storefront, collections, search/filter and product page.
5. Session/database cart and local/database wishlist with login merges.
6. Transactional checkout, gateway interface, orders, coupons, stock reservation and notifications.
7. Role-secured admin, reporting, content and settings.
8. Queued production importer plus admin progress UI and image mirroring.
9. Redirect manager, metadata/schema, sitemap, robots and Shopify URL verification.
10. Full automated/browser QA, accessibility, performance and purchase-flow validation.
