# ⚡ Quick Start Guide

## 🚀 Instalasi Cepat (5 Menit)

### 1️⃣ Install Dependencies
```bash
composer install && npm install
```

### 2️⃣ Setup Environment
```bash
cp .env.example .env && php artisan key:generate
```

### 3️⃣ Build & Run
```bash
# Build assets
npm run build

# Run server
php artisan serve
```

### 4️⃣ Buka Browser
```
http://localhost:8000
```

---

## 📋 Checklist Setup

- [ ] PHP 8.2+ terinstall
- [ ] Composer terinstall
- [ ] Node.js & NPM terinstall
- [ ] Git terinstall (optional)
- [ ] Dependencies terinstall (`composer install`)
- [ ] Node modules terinstall (`npm install`)
- [ ] .env file ter-copy
- [ ] Application key ter-generate
- [ ] Assets ter-build (`npm run build`)
- [ ] Server berjalan (`php artisan serve`)

---

## 🎯 Development Mode

Untuk development dengan hot reload:

```bash
# Terminal 1
php artisan serve

# Terminal 2  
npm run dev
```

---

## 🐛 Troubleshooting Cepat

### Error: "composer: command not found"
```bash
# Install composer dari https://getcomposer.org
```

### Error: "npm: command not found"
```bash
# Install Node.js dari https://nodejs.org
```

### Error: "Please provide a valid API key"
```bash
php artisan key:generate
```

### Error: Vite manifest not found
```bash
npm run build
```

### Port 8000 sudah digunakan
```bash
php artisan serve --port=8080
```

---

## 📱 Akses dari Device Lain

```bash
# Jalankan dengan host 0.0.0.0
php artisan serve --host=0.0.0.0

# Akses dari:
http://[IP-KOMPUTER]:8000
```

Contoh: `http://192.168.1.10:8000`

---

## 🔧 Commands Berguna

```bash
# Clear cache
php artisan cache:clear

# Clear config cache
php artisan config:clear

# Clear route cache
php artisan route:clear

# Clear view cache
php artisan view:clear

# Clear semua cache
php artisan optimize:clear

# Watch for file changes (development)
npm run dev

# Build for production
npm run build
```

---

## 📊 Testing

```bash
# Run tests
php artisan test

# Run specific test
php artisan test --filter=NewsControllerTest
```

---

## 🎨 Fitur Utama

### ✅ Sudah Tersedia
- [x] Multiple news sources (12 sources)
- [x] Category filtering (7 categories)
- [x] Real-time search
- [x] Dark mode
- [x] Bookmarks (localStorage)
- [x] Share functionality
- [x] Responsive design
- [x] Loading states
- [x] Error handling
- [x] Caching (10 minutes)

### 🚧 Coming Soon
- [ ] PWA support
- [ ] Offline mode
- [ ] Push notifications
- [ ] Reading history
- [ ] User preferences
- [ ] Multi-language

---

## 💡 Tips

1. **Development**: Gunakan `npm run dev` untuk hot reload
2. **Production**: Gunakan `npm run build` untuk optimized assets
3. **Cache**: Clear cache jika ada perubahan config
4. **Debug**: Check `storage/logs/laravel.log` untuk errors

---

## 📚 Next Steps

1. ✅ Aplikasi sudah running
2. 📖 Baca [USAGE.md](USAGE.md) untuk cara penggunaan
3. 🎨 Baca [CUSTOMIZATION.md](CUSTOMIZATION.md) untuk customization
4. 📝 Baca [README.md](README.md) untuk dokumentasi lengkap

---

## 🆘 Need Help?

- 📧 Buat issue di GitHub
- 💬 Join Discord (jika ada)
- 📖 Baca dokumentasi lengkap

---

**Selamat Coding! 💻✨**
