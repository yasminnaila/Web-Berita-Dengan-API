# 📰 Aplikasi Berita Indonesia

Portal berita Indonesia modern yang menampilkan berita terkini dari berbagai sumber media terpercaya menggunakan API [berita-indo-api](https://github.com/satyawikananda/berita-indo-api).

![Laravel](https://img.shields.io/badge/Laravel-11.x-red?style=flat-square&logo=laravel)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-4.x-blue?style=flat-square&logo=tailwindcss)
![PHP](https://img.shields.io/badge/PHP-8.2+-purple?style=flat-square&logo=php)

## ✨ Fitur Utama

### 🎯 Fitur Inti
- ✅ **Tampilan Berita Terkini** - Menampilkan berita terbaru dari berbagai sumber
- ✅ **Filter Sumber Media** - CNN, CNBC, Republika, Tempo, Antara, Kompas, Detik, JPNN, Kumparan, Tribun, Vice, Suara
- ✅ **Buka Artikel Lengkap** - Klik untuk membaca artikel di situs asli
- ✅ **Thumbnail Berita** - Gambar preview untuk setiap berita
- ✅ **Tanggal Publikasi** - Menampilkan waktu publikasi yang user-friendly
- ✅ **Loading Indicator** - Animasi loading saat mengambil data
- ✅ **Error Handling** - Penanganan error yang informatif

### 🚀 Fitur Tambahan
- ✅ **Pencarian Berita** - Cari berita berdasarkan kata kunci
- ✅ **Kategori Berita** - Filter berdasarkan Politik, Ekonomi, Olahraga, Teknologi, Hiburan, Gaya Hidup
- ✅ **Dark Mode** - Tema gelap/terang dengan toggle
- ✅ **Bookmark Favorit** - Simpan berita favorit di localStorage
- ✅ **Share ke Media Sosial** - Bagikan berita via Web Share API atau copy link
- ✅ **Responsive Design** - Tampilan optimal di semua perangkat
- ✅ **Caching** - Cache berita selama 10 menit untuk performa optimal

## 🎨 Tampilan Modern

- **Design System**: TailwindCSS 4.0
- **Icons**: Font Awesome 6.5
- **Animations**: Smooth transitions & hover effects
- **Cards**: Elegant card design dengan shadow & hover states
- **Modal**: Beautiful modal untuk detail berita dan bookmarks
- **Color Scheme**: Modern gradient & professional color palette

## 🛠️ Teknologi

- **Backend**: Laravel 11.x
- **Frontend**: TailwindCSS 4.0, Vanilla JavaScript
- **HTTP Client**: Axios
- **API**: [berita-indo-api](https://berita-indo-api-next.vercel.app/)
- **Icons**: Font Awesome 6.5

## 📋 Instalasi

### Prasyarat
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & NPM

### Langkah Instalasi

1. **Clone Repository**
```bash
git clone <repository-url>
cd berita-api
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Setup Database** (Optional, jika diperlukan)
```bash
php artisan migrate
```

5. **Build Assets**
```bash
npm run build
```

6. **Run Development Server**
```bash
# Terminal 1 - Laravel Server
php artisan serve

# Terminal 2 - Vite Dev Server (untuk development)
npm run dev
```

7. **Akses Aplikasi**
Buka browser dan akses: `http://localhost:8000`

## 🎯 Cara Penggunaan

### Filter Berita
1. **Pilih Sumber Media** - Klik tombol sumber media (CNN, Kompas, dll)
2. **Pilih Kategori** - Pilih kategori berita yang diinginkan
3. **Cari Berita** - Ketik kata kunci di search bar

### Bookmark
1. Klik icon bookmark (⭐) pada card berita
2. Lihat semua bookmark dengan klik tombol bookmark di header
3. Hapus bookmark dengan klik tombol hapus di modal bookmark

### Share Berita
1. Klik tombol share (🔗) pada card berita
2. Pilih platform untuk share (jika browser support Web Share API)
3. Atau link akan otomatis dicopy ke clipboard

### Dark Mode
- Klik icon moon/sun di header untuk toggle dark/light mode
- Preferensi disimpan di localStorage

## 📁 Struktur Project

```
berita-api/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── NewsController.php      # Controller untuk API berita
├── resources/
│   ├── views/
│   │   └── news/
│   │       └── index.blade.php         # Main view
│   ├── css/
│   │   └── app.css                     # Custom styles
│   └── js/
│       └── app.js                      # JavaScript logic
├── routes/
│   └── web.php                         # Route definitions
└── README.md
```

## 🔌 API Endpoints

### Frontend Routes
- `GET /` - Homepage berita

### Backend API Routes
- `GET /api/news?source={source}&type={type}` - Get news dari sumber tertentu
- `GET /api/news/search?q={query}&source={source}&type={type}` - Search berita

### Sumber Berita yang Tersedia
- `cnn-news` - CNN Indonesia
- `cnbc-news` - CNBC Indonesia
- `republika-news` - Republika
- `tempo-news` - Tempo
- `antara-news` - Antara News
- `kompas-news` - Kompas
- `detik-news` - Detik
- `jpnn-news` - JPNN
- `kumparan-news` - Kumparan
- `tribun-news` - Tribun
- `vice-news` - Vice Indonesia
- `suara-news` - Suara

### Kategori yang Tersedia
- `terbaru` - Berita Terbaru
- `politik` - Politik
- `ekonomi` - Ekonomi
- `olahraga` - Olahraga
- `teknologi` - Teknologi
- `hiburan` - Hiburan
- `gaya-hidup` - Gaya Hidup

## 🎨 Customization

### Mengubah Warna Tema
Edit file `resources/css/app.css` untuk mengubah color scheme.

### Menambah Sumber Berita
1. Edit `resources/views/news/index.blade.php`
2. Tambahkan button baru di section "Source Filter"
3. Tambahkan mapping nama di fungsi `getSourceName()`

### Mengubah Cache Duration
Edit `app/Http/Controllers/NewsController.php`:
```php
// Ubah angka 600 (10 menit) sesuai kebutuhan
$news = Cache::remember($cacheKey, 600, function () use ($source, $type) {
    // ...
});
```

## 🐛 Troubleshooting

### Berita Tidak Muncul
- Cek koneksi internet
- Pastikan API berita-indo-api aktif
- Clear cache: `php artisan cache:clear`

### Error 500 Internal Server Error
- Cek log di `storage/logs/laravel.log`
- Pastikan semua dependencies terinstall
- Jalankan `composer install` dan `npm install`

### Dark Mode Tidak Berfungsi
- Clear browser cache dan localStorage
- Pastikan JavaScript enabled di browser

## 📝 License

MIT License - Bebas digunakan untuk keperluan pribadi dan komersial.

## 🤝 Kontribusi

Kontribusi selalu diterima! Silakan buat pull request atau issue.

## 🙏 Credits

- API oleh [Satya Wikananda](https://github.com/satyawikananda/berita-indo-api)
- Built with ❤️ using Laravel & TailwindCSS

## 📧 Kontak

Jika ada pertanyaan, silakan buat issue di repository ini.

---

**Happy Reading! 📰✨**

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
