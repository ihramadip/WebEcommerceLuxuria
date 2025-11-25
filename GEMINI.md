## Gemini Added Memories
project_name: Fashion E-Commerce
description: |
  Platform e-commerce fashion modern, mobile-first, dengan fitur personalisasi,
  integrasi payment gateway, dan admin panel lengkap.

# -------------------------
# 1. Konsep Utama (Big Idea)
# -------------------------
concept:
  description: |
    Website e-commerce fashion ini akan menjadi platform yang menawarkan:
      - Pengalaman belanja fashion modern, user-friendly, dan visual
      - Fitur personalisasi (rekomendasi, kategori favorit)
      - Kemudahan transaksi dengan berbagai metode pembayaran
      - Dashboard admin untuk mengelola katalog, pesanan, dan promosi
  target_users:
    - wanita & pria usia 18–35
    - pengguna mobile (mobile-first design)
  erd_related: [users, user_addresses, roles, permissions]

# -------------------------
# 2. Brand & UI/UX Concept
# -------------------------
uiux:
  style:
    - Minimalist & clean
    - Warna dominan: putih / krem + aksen hitam / gold
    - Fokus visual pada fashion photography
    - Typography: Montserrat / Poppins
  tone:
    - Elegan
    - Simple
    - Trustworthy
  experience:
    - Homepage penuh dengan banner fashion
    - Transisi halus, interaktif tetapi ringan
    - Navigasi mudah (kategori, promo, best seller)
  erd_related: [categories, brands, products, product_images, product_variants]

# -------------------------
# 3. Struktur Halaman (Front-end)
# -------------------------
frontend_pages:
  landing_page:
    hero_banner: [products, product_images]
    kategori_utama: [categories]
    promo_flash_sale: [vouchers]
    produk_trending: [products, product_variants]
    koleksi_baru: [products]
    testimoni_brand: [brands (opsional)]
  kategori_page:
    filter: [Harga, Ukuran, Warna, Brand, Jenis item]
    filter_erd: [product_variants, brands, categories]
    sorting: [products.price, products.created_at, order_items (penjualan)]
  produk_page:
    preview_gambar: [product_images]
    pilihan_ukuran_warna: [product_variants]
    stok_per_varian: [product_variants.stock]
    deskripsi_detail: [products.description]
    rekomendasi: [categories, brands]
    add_to_cart: [carts, cart_items]
  cart_checkout:
    update_quantity: [cart_items.quantity]
    voucher: [vouchers]
    metode_pembayaran: [payments]
    metode_pengiriman: [shipments]
    ringkasan_order: [orders, order_items, payments, shipments]
  user_area:
    register_login: [users]
    profil: [users]
    alamat_pengiriman: [user_addresses]
    riwayat_pesanan: [orders, order_items]
    tracking: [shipments]
    wishlist: [wishlists]

# -------------------------
# 4. Back-end & Admin Panel
# -------------------------
backend_admin:
  dashboard_admin:
    statistik:
      total_penjualan: [order_items + orders.status]
      produk_terlaris: [order_items.product_id]
      penjualan_harian: [orders.created_at]
      jumlah_order_baru: [orders.status='pending']
  manajemen_produk:
    CRUD: [products]
    upload_foto: [product_images]
    variasi: [product_variants]
    stok_per_varian: [product_variants.stock]
    kategori_brand: [categories, brands]
    tag_produk: [tags (opsional)]
  manajemen_pesanan:
    status: ['Pending','Processing','Shipped','Completed','Cancelled']
    tabel: [orders, shipments]
  manajemen_pengguna:
    data_pelanggan: [users, user_addresses]
    riwayat_transaksi: [orders, order_items]
    role_admin_staff: [roles, permissions, users.role]
  manajemen_promo:
    kode_voucher: [vouchers.code]
    diskon: [vouchers.type, vouchers.value]
    flash_sale: [vouchers.start_date, vouchers.end_date, is_flash_sale (opsional)]

# -------------------------
# 5. Arsitektur Sistem
# -------------------------
architecture:
  MVC_Laravel:
    models: [Product, Category, ProductImage, ProductVariant, Order, OrderItem, Cart, CartItem, Payment, Shipment, User, Voucher, Wishlist]
    controllers: [ProductController, CartController, CheckoutController, Admin\ProductController, Admin\OrderController]
    view: Blade + TailwindCSS
  database:
    tables:
      - users
      - user_addresses
      - roles
      - permissions
      - products
      - categories
      - brands
      - product_images
      - product_variants
      - carts
      - cart_items
      - orders
      - order_items
      - shipments
      - payments
      - wishlists
      - vouchers
      - admin_activity_logs
  workflow_order:
    steps:
      - pilih_produk: [products, product_variants]
      - add_to_cart: [carts, cart_items]
      - checkout: [user_addresses]
      - pilih_pembayaran: [payments]
      - redirect_payment_gateway: [midtrans/xendit]
      - pembayaran_sukses: update [orders.status, payments.status]
      - admin_proses_kirim: update [shipments.status]

# -------------------------
# 6. Integrasi Eksternal
# -------------------------
integration_external:
  payment_gateway: [Midtrans, OVO, GoPay, Virtual Account Bank]
  shipping_api: RajaOngkir
  cloud_storage: [AWS S3, DigitalOcean Spaces]

# -------------------------
# 7. Konsep Mobile Optimized
# -------------------------
mobile_optimized:
  tampilan_mobile: responsive UI
  menu_bottom_bar: [Home, Categories, Cart, Profile]
  compress_gambar: product_images + CDN
  loading_cepat: lazy_loading

# -------------------------
# 8. Konsep Keamanan dan Standar
# -------------------------
security_standards:
  CSRF_protection: true
  hash_password: bcrypt
  role_permission_admin: [roles, permissions, users.role]
  API_token: true
  input_validation: strict
  rate_limiting: auth_endpoints

# -------------------------
# 9. Konsep Monetisasi
# -------------------------
monetization:
  penjualan_produk: [orders, order_items]
  flash_sale_event: [vouchers]
  voucher: [vouchers]
  bundle_promo: [opsional]
  affiliate_system: [affiliates/referrals (opsional)]

# -------------------------
# 10. Roadmap Pengembangan
# -------------------------
roadmap:
  tahap_1_core:
    auth: [users, roles, permissions]
    produk_kategori: [products, categories, brands, product_images, product_variants]
    cart: [carts, cart_items]
    checkout_pembayaran: [orders, order_items, payments, shipments]
  tahap_2_UX_Admin:
    admin_panel: semua tabel manajemen admin
    promo_code: [vouchers]
    wishlist: [wishlists]
  tahap_3_optimization:
    SEO: full
    mobile_PWA: true
    image_CDN: true
    chatbot_livechat: true

# -------------------------
# 11. Diagram ERD (Textual)
# -------------------------
ERD:
  description: |
    Tabel dan relasi utama
  diagram:
    - users ──< user_addresses
    - users ──< carts ──< cart_items >── product_variants >── products >── product_images
    - users ──< orders >── order_items >── product_variants
                        └── payments
                        └── shipments
    - users ──< wishlists >── products
    - roles ──< users.role
    - permissions ──< role_permissions (opsional)
    - products >── categories
    - products >── brands
    - product_variants >── products
    - product_images >── products
    - vouchers >── orders.voucher_id
    - admin_activity_logs >── users.id (admin)
  notation:
    ──< : one-to-many
    >── : many-to-one
