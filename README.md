# 🚀 Landing Page Builder

Aplikasi web untuk membuat dan mengelola **landing page** berbasis drag-and-drop visual editor, lengkap dengan sistem order, tracking **Meta Pixel**, dan fitur **export ke HTML**.

Dibangun dengan **Laravel 12**, **Alpine.js**, dan **Tailwind CSS**.

---

## ✨ Fitur Utama

### 📝 Visual Block Editor
Editor drag-and-drop untuk menyusun landing page tanpa coding. Tersedia **10 tipe blok**:

| Blok | Deskripsi |
|------|-----------|
| 🎯 **Hero** | Header dengan headline, sub-headline, gambar, CTA, dan warna background |
| 🔤 **Teks** | Blok teks dengan kontrol ukuran, weight, alignment, warna teks & background |
| 🖼️ **Gambar** | Upload gambar dengan pengaturan ukuran, alignment, rounded corner, alt & caption |
| 📝 **Teks+Gambar** | Layout dua kolom teks dan gambar dengan posisi kiri/kanan |
| ✅ **Keunggulan** | Daftar keunggulan produk/jasa |
| 💬 **Testimonial** | Kumpulan testimoni pelanggan |
| 💰 **Harga** | Tampilan harga dengan harga coret |
| 📋 **Form Order** | Form pemesanan dengan integrasi WhatsApp |
| 🔘 **Button** | Tombol custom dengan warna, link, rounded, dan tracking Meta Pixel per klik |
| 🔧 **Custom HTML** | Blok HTML bebas untuk konten kustom |

**Fitur editor lainnya:**
- 🎨 **Warna Background** universal untuk setiap blok
- 🔀 **Drag & drop** untuk mengatur urutan blok
- 👁️ **Live preview** di panel kanan editor
- ⚙️ **Pengaturan halaman** — nama, slug, harga, CTA, WhatsApp, footer, Meta Pixel ID

### 📊 Meta Pixel Integration
- Tracking **PageView** otomatis di setiap landing page
- Tracking **Lead** saat form order di-submit
- Tracking **custom event** per tombol (Lead, AddToCart, Purchase, dll)

### 📦 Order Management
- Form order langsung di landing page
- Dashboard admin untuk melihat & mengelola pesanan
- Update status order (pending → proses → selesai)
- Notifikasi ke WhatsApp

### 📤 Export ke HTML
- Export landing page sebagai file **HTML standalone**
- Gambar otomatis di-embed sebagai **base64** (portable, tanpa file terpisah)
- CSS menggunakan **Tailwind CDN** (bisa dibuka tanpa server)
- Meta Pixel tracking tetap aktif di file export

---

## 🛠️ Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 12, PHP 8.2+ |
| Frontend | Alpine.js, Tailwind CSS, Vite |
| Database | MySQL / SQLite |
| Auth | Laravel Breeze |
| Permissions | Spatie Laravel Permission |
| Drag & Drop | Sortable.js |

---

## 📦 Instalasi

### Prasyarat
- PHP 8.2+
- Composer
- Node.js 18+ & npm
- MySQL / SQLite

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/your-username/Multi-Purpose-Company-Profile.git
cd Multi-Purpose-Company-Profile

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env
# DB_CONNECTION=mysql
# DB_DATABASE=landing_page_builder
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Jalankan migrasi & seeder
php artisan migrate --seed

# 6. Buat symbolic link storage
php artisan storage:link

# 7. Jalankan aplikasi
php artisan serve
npm run dev
```

Buka `http://localhost:8000` di browser.

### Login Default
| Email | Password |
|-------|----------|
| `admin@admin.com` | `password` |

---

## 📁 Struktur Penting

```
app/
├── Http/Controllers/
│   ├── Admin/
│   │   ├── LandingPageController.php   # CRUD + Editor + Export
│   │   ├── OrderController.php         # Manajemen order
│   │   └── DashboardController.php     # Dashboard admin
│   └── PublicController.php            # Public landing page & order
├── Models/
│   ├── LandingPage.php                 # Model landing page (sections JSON)
│   ├── Order.php                       # Model order
│   └── User.php
resources/views/
├── admin/landing-pages/
│   ├── editor.blade.php                # Visual block editor
│   ├── index.blade.php                 # Daftar landing page
│   └── create.blade.php               # Form buat landing page
├── landing/
│   └── show.blade.php                  # Render public landing page
public/js/
└── page-editor.js                      # Logic editor (Alpine.js component)
```

---

## 🔗 Routes

### Public
| Method | URL | Fungsi |
|--------|-----|--------|
| GET | `/p/{slug}` | Tampilkan landing page |
| POST | `/p/{slug}/order` | Submit order |
| GET | `/p/{slug}/thank-you` | Halaman terima kasih |

### Admin (auth required)
| Method | URL | Fungsi |
|--------|-----|--------|
| GET | `/admin/landing-pages` | Daftar landing page |
| GET | `/admin/landing-pages/create` | Buat landing page baru |
| GET | `/admin/landing-pages/{id}/editor` | Visual editor |
| POST | `/admin/landing-pages/{id}/sections` | Simpan blok (AJAX) |
| POST | `/admin/landing-pages/{id}/settings` | Simpan pengaturan (AJAX) |
| GET | `/admin/landing-pages/{id}/export-html` | Export ke HTML |
| GET | `/admin/orders` | Daftar order |

---

## 📝 Cara Menggunakan

### Membuat Landing Page
1. Login ke dashboard admin
2. Klik **Landing Pages** → **Buat Baru**
3. Isi nama, slug, harga, dan klik **Simpan**
4. Anda akan diarahkan ke **Visual Editor**

### Menggunakan Editor
1. Klik blok tipe di bagian **TAMBAH BLOK** untuk menambahkan blok
2. Klik blok di sidebar kiri untuk mengedit kontennya
3. **Drag & drop** blok untuk mengubah urutan
4. Klik **Simpan** untuk menyimpan perubahan
5. Klik **Preview** untuk melihat hasil di tab baru
6. Klik **Export** untuk download sebagai file HTML

### Pengaturan Meta Pixel
1. Buka tab **Pengaturan** di editor
2. Masukkan **Meta Pixel ID** Anda
3. PageView akan otomatis di-track saat halaman dibuka
4. Lead di-track saat form order di-submit
5. Untuk tracking per tombol, gunakan blok **Button** dan pilih event Pixel

---

## 📄 Lisensi

[MIT License](https://opensource.org/licenses/MIT)
