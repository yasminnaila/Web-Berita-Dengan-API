# 🚀 Panduan Lengkap Aplikasi Berita Indonesia

## 📖 Daftar Isi
1. [Pengenalan](#pengenalan)
2. [Instalasi](#instalasi)
3. [Cara Penggunaan](#cara-penggunaan)
4. [Fitur-Fitur](#fitur-fitur)
5. [FAQ](#faq)

## 🎯 Pengenalan

Aplikasi Berita Indonesia adalah portal berita modern yang menampilkan berita terkini dari berbagai sumber media terpercaya di Indonesia. Aplikasi ini dibangun dengan Laravel dan TailwindCSS dengan design yang modern dan responsif.

### Sumber Berita
- CNN Indonesia
- CNBC Indonesia
- Republika
- Tempo
- Antara News
- Kompas
- Detik
- JPNN
- Kumparan
- Tribun News
- Vice Indonesia
- Suara

## 💻 Instalasi

### Langkah 1: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### Langkah 2: Setup Environment

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Langkah 3: Build Assets

Untuk Production:
```bash
npm run build
```

Untuk Development (dengan hot reload):
```bash
npm run dev
```

### Langkah 4: Jalankan Server

```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

## 🎮 Cara Penggunaan

### 1. Melihat Berita Terbaru

Saat pertama kali membuka aplikasi, Anda akan melihat berita terbaru dari CNN Indonesia. Berita ditampilkan dalam bentuk card yang menarik dengan:
- Gambar thumbnail
- Judul berita
- Deskripsi singkat
- Waktu publikasi
- Tombol aksi (Baca, Bookmark, Share)

### 2. Filter Berdasarkan Sumber Media

Klik salah satu tombol sumber media di bagian atas untuk melihat berita dari sumber tersebut:

```
CNN Indonesia | CNBC | Republika | Tempo | Antara | dll
```

### 3. Filter Berdasarkan Kategori

Pilih kategori berita yang Anda inginkan:

- 🔥 **Terbaru** - Berita terkini
- 🏛️ **Politik** - Berita politik
- 📈 **Ekonomi** - Berita ekonomi & bisnis
- ⚽ **Olahraga** - Berita olahraga
- 💻 **Teknologi** - Berita teknologi
- 🎬 **Hiburan** - Berita entertainment
- ❤️ **Gaya Hidup** - Berita lifestyle

### 4. Mencari Berita

Gunakan search bar di bagian atas untuk mencari berita berdasarkan kata kunci:

1. Ketik kata kunci di search bar
2. Hasil akan otomatis difilter setelah 500ms
3. Pencarian mencari di judul dan deskripsi berita

### 5. Bookmark Berita Favorit

Untuk menyimpan berita favorit:

1. Klik tombol **bookmark** (⭐) pada card berita
2. Berita akan tersimpan di localStorage browser
3. Klik tombol bookmark di header untuk melihat semua berita favorit
4. Hapus bookmark dengan klik tombol hapus di modal bookmark

### 6. Share Berita

Bagikan berita ke teman:

1. Klik tombol **share** (🔗) pada card berita
2. Pilih platform untuk share (WhatsApp, Twitter, dll)
3. Atau link otomatis dicopy ke clipboard

### 7. Dark Mode

Toggle antara tema terang dan gelap:

1. Klik icon **moon/sun** di pojok kanan atas
2. Tema akan langsung berubah
3. Preferensi tersimpan otomatis

## ✨ Fitur-Fitur

### 🎨 Design Modern
- **Responsive Design** - Optimal di semua perangkat
- **Modern UI/UX** - Interface yang intuitif dan mudah digunakan
- **Smooth Animations** - Animasi yang halus dan menarik
- **Dark Mode** - Tema gelap untuk kenyamanan mata

### ⚡ Performance
- **Caching** - Berita di-cache selama 10 menit
- **Lazy Loading** - Gambar dimuat saat diperlukan
- **Optimized Assets** - Asset yang ter-optimize

### 📱 Fitur Mobile
- **Touch Friendly** - Tombol dan link yang mudah di-tap
- **Swipe Gestures** - (Coming soon)
- **PWA Support** - (Coming soon)

### 🔍 Search & Filter
- **Real-time Search** - Pencarian instant
- **Multiple Filters** - Filter berdasarkan sumber dan kategori
- **Smart Search** - Pencarian di judul dan deskripsi

### 💾 Local Storage
- **Bookmarks** - Simpan berita favorit
- **Theme Preference** - Simpan preferensi tema
- **Search History** - (Coming soon)

## ❓ FAQ

### Q: Berita tidak muncul, apa yang harus dilakukan?

**A:** Coba langkah-langkah berikut:
1. Refresh browser (F5)
2. Check koneksi internet
3. Clear cache browser
4. Coba sumber berita lain
5. Lihat console browser untuk error

### Q: Gambar berita tidak muncul?

**A:** Beberapa sumber berita mungkin tidak menyediakan gambar. Ini normal dan akan ditampilkan placeholder.

### Q: Bookmark hilang setelah clear browser data?

**A:** Ya, bookmark disimpan di localStorage browser. Jika clear browser data, bookmark akan hilang.

### Q: Apakah bisa offline?

**A:** Saat ini belum support offline. Fitur PWA dengan offline support akan datang di update berikutnya.

### Q: Bagaimana cara update berita?

**A:** Berita otomatis ter-cache selama 10 menit. Setelah itu, refresh otomatis dari API.

### Q: Apakah ada limit API?

**A:** API berita-indo-api adalah public API. Gunakan dengan bijak dan tidak berlebihan.

### Q: Bisa tambah sumber berita lain?

**A:** Ya! Lihat dokumentasi teknis di README.md untuk cara menambah sumber berita.

## 🛠️ Troubleshooting

### Error: "Failed to fetch news"

**Solusi:**
```bash
# Clear cache Laravel
php artisan cache:clear

# Check koneksi ke API
curl https://berita-indo-api-next.vercel.app/api/cnn-news/terbaru
```

### Error 500 Internal Server Error

**Solusi:**
```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Reinstall dependencies
composer install
npm install
```

### Dark Mode tidak work

**Solusi:**
1. Clear localStorage browser
2. Hard refresh browser (Ctrl + F5)
3. Check console untuk error JavaScript

## 📊 Statistik Penggunaan

### Browser Support
- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+

### Device Support
- ✅ Desktop (1920x1080 dan lebih besar)
- ✅ Laptop (1366x768)
- ✅ Tablet (768x1024)
- ✅ Mobile (375x667 dan lebih kecil)

## 🎓 Tips & Tricks

### Keyboard Shortcuts (Coming Soon)
- `Ctrl + K` - Focus search
- `Ctrl + D` - Toggle dark mode
- `Ctrl + B` - Open bookmarks

### Power User Tips
1. Gunakan kombinasi filter untuk hasil spesifik
2. Bookmark berita untuk dibaca nanti
3. Share berita langsung dari aplikasi
4. Gunakan dark mode untuk baca di malam hari

## 🔄 Update Log

### Version 1.0.0 (Current)
- ✅ Initial release
- ✅ Multiple news sources
- ✅ Category filtering
- ✅ Search functionality
- ✅ Dark mode
- ✅ Bookmarks
- ✅ Share feature

### Coming Soon
- 📱 PWA Support
- 🔔 Push Notifications
- 📊 Reading Statistics
- 🗂️ Bookmark Collections
- ⌨️ Keyboard Shortcuts
- 🌐 Multi-language Support

## 📞 Support

Jika mengalami masalah atau punya saran:
1. Buat issue di GitHub repository
2. Email ke support (jika ada)
3. Join Discord community (jika ada)

---

**Selamat Membaca! 📰✨**

Dibuat dengan ❤️ menggunakan Laravel & TailwindCSS
