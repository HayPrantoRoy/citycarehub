# CityCareHub

A **multi-tenant** smart-city platform (rebuilt from BCC). Each registered city gets its own database, admin, staff, orders, rides, and community posts.

## Architecture

- `citycare_master` — cities registry, global users, roles, permissions, login audit.
- `citycare_city{id}` — per-city DB created automatically on registration (categories, shops, products, orders, posts, rides, staff, ads, etc.).
- Dynamic connection: `includes/connection.php` detects the active city from session / URL `?city=slug` / cookie and opens the correct DB into `$conn`. Master is always available as `$master`.

## First-time setup

1. Place the project at `e:\xampp\htdocs\citycarehub\` (already done).
2. Start Apache + MySQL in XAMPP.
3. Run the installer in the browser:
   ```
   http://localhost/citycarehub/install.php
   ```
4. Register your first city:
   ```
   http://localhost/citycarehub/register.php
   ```
5. Log into the admin panel with the owner phone/password you chose:
   ```
   http://localhost/citycarehub/Admin/index.php
   ```

## Public URLs

| Page | Purpose |
|------|---------|
| `index.php` | City selector (geolocation) |
| `city.php?city=<slug>` | City home (services, shops, news, slider) |
| `info.php?category=<id>&city=<slug>` | Business listings |
| `order.php?city=<slug>` | Products / manual order / my orders |
| `cart.php`, `checkout.php`, `confirm.php` | Cart + checkout flow |
| `post.php?city=<slug>` | Community posts |
| `ride_share.php?city=<slug>` | Book a ride |
| `RideRequestList.php`, `available_rides.php` | Ride lists |
| `about.php?city=<slug>` | Team / city info |
| `login.php`, `register_user.php`, `profile.php`, `logout.php` | User auth |

Each page honours the `?city=<slug>#<slug>` convention for stable fragments.

## Admin Panel (`/Admin`)

- `Admin/index.php` — login (accepts city-admin **or** staff credentials).
- `Admin/register.php` — self-registration for riders / delivery staff.
- Menus (auto-filtered by role via `role_permissions`):
  - `dashboard`, `basic_info`
  - `categories`, `shops`
  - `product_categories`, `products`, `news`, `ad_slides`
  - `orders`, `manual_orders`, `posts`
  - `staff`, `users`
  - `rides`, `available_rides`, `distance_pricing`
  - `reports`

### Roles
| role_id | name | menus |
|---------|------|-------|
| 1 | `city_admin` | All menus |
| 2 | `staff_delivery` | dashboard, orders, manual_orders |
| 3 | `staff_rider` | dashboard, rides, available_rides |

## Tech

- **Backend:** PHP 8 + MySQLi
- **Frontend:** Bootstrap 5 + Font Awesome 6 + Poppins (no emojis, icons only)
- **Cart:** LocalStorage (key prefixed with city slug)
- **SMS:** `API/SmsHelper.php` (24bulksmsbd + bulksmsbd) — unchanged from BCC

## Folder map

```
citycarehub/
├── install.php                ← master DB bootstrap
├── index.php                  ← city selector
├── register.php               ← city registration (creates DB)
├── city.php                   ← dynamic city homepage
├── info.php, post.php, order.php, cart.php, checkout.php,
│   confirm.php, ride_share.php, RideRequestList.php,
│   available_rides.php, about.php,
│   login.php, register_user.php, logout.php, profile.php
├── includes/
│   ├── config.php             ← constants + helpers
│   ├── connection.php         ← $master + $conn (dynamic city DB)
│   ├── city_bootstrap.php     ← creates a brand-new city DB
│   ├── auth.php               ← public user auth helpers
│   └── layout_header.php / layout_footer.php
├── API/
│   ├── SmsHelper.php
│   ├── AddShopOrder.php, AddManualOrder.php, save_ride_request.php
│   ├── update_reactions.php, submit_comment.php, fetch_comments.php,
│   │   upload_post.php, update_like_count.php
├── assets/css/app.css         ← modern mobile-first styles
├── img/, css/, js/            ← copied from BCC for reuse
├── uploads/                   ← writable (users, shops, products, posts, cities)
└── Admin/
    ├── index.php (login), dashboard.php, logout.php, register.php
    ├── basic_info.php, categories.php, shops.php,
    │   product_categories.php, products.php, news.php, ad_slides.php,
    │   orders.php, manual_orders.php, posts.php,
    │   staff.php, users.php,
    │   rides.php, available_rides.php, distance_pricing.php, reports.php
    ├── assets/admin.css
    └── includes/
        ├── admin_auth.php  (session + permissions + menu registry)
        ├── helpers.php     (uploads, misc)
        ├── layout_header.php / layout_footer.php
```

## Notes / follow-ups

- All `Staff-Login/*` behaviour of the original BCC project now lives under `Admin/` with a single login that routes to the correct role. Riders/delivery staff see **only** their allowed menus.
- Products in `order.php` are paginated in admin (`products.php`) and searchable; the public shop uses category chips + search.
- `city.php` stays visually close to the original `index.php` of BCC (grid of service icons + news ticker + shop row + slider), but all data is loaded from the active city DB.
- `post.php` has been restructured — clean card-based layout, AJAX reactions, modal composer, lazy comment loading.
- To add more roles or tweak permissions, edit rows in `citycare_master.role_permissions`.

## Credits

Original BCC project © Techshilpo / Birganj City Care.
Rebuilt as a generic multi-tenant platform for CityCareHub.
