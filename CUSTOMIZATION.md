# 🎨 Customization Guide

## Mengubah Warna Tema

### Primary Color
Edit `resources/views/news/index.blade.php`, cari dan ganti warna blue-600 dengan warna pilihan Anda:

```html
<!-- Contoh: Ganti blue menjadi purple -->
<button class="bg-purple-600 hover:bg-purple-700">...</button>
```

### Gradient Colors
Ubah gradient di category buttons:

```html
<button class="bg-gradient-to-r from-purple-600 to-blue-600">...</button>
<!-- Ganti dengan -->
<button class="bg-gradient-to-r from-pink-600 to-orange-600">...</button>
```

## Menambah Sumber Berita Baru

### Langkah 1: Tambah Button
Edit `resources/views/news/index.blade.php`, tambahkan button baru:

```html
<button class="source-btn ..." data-source="nama-sumber">Nama Media</button>
```

### Langkah 2: Update Function getSourceName()
Tambahkan mapping nama:

```javascript
function getSourceName(source) {
    const sources = {
        'nama-sumber': 'Nama Media Lengkap',
        // ...existing sources
    };
    return sources[source] || source;
}
```

## Menambah Kategori Baru

Tambahkan button kategori baru:

```html
<button class="category-btn ..." data-type="nama-kategori">
    <i class="fas fa-icon mr-2"></i>Nama Kategori
</button>
```

## Mengubah Cache Duration

Edit `app/Http/Controllers/NewsController.php`:

```php
// Default: 600 detik (10 menit)
$news = Cache::remember($cacheKey, 3600, function () {
    // 3600 = 1 jam
});
```

## Mengubah Layout Grid

Edit grid columns di `resources/views/news/index.blade.php`:

```html
<!-- Default: 1 kolom (mobile), 2 kolom (tablet), 3 kolom (desktop) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

<!-- 4 kolom untuk desktop -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

<!-- 2 kolom maksimal -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
```

## Custom Fonts

Tambahkan di `resources/views/news/index.blade.php` dalam tag `<head>`:

```html
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
    }
</style>
```

## Animasi Custom

Tambahkan di `resources/css/app.css`:

```css
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.slide-in {
    animation: slideIn 0.3s ease-out;
}
```

## Logo Custom

Ganti logo di navbar:

```html
<!-- Ganti icon dengan logo image -->
<img src="/images/logo.png" alt="Logo" class="h-8">
```

## Footer

Tambahkan footer di bagian bawah `resources/views/news/index.blade.php`:

```html
<footer class="bg-white dark:bg-gray-800 mt-12 py-8 border-t border-gray-200 dark:border-gray-700">
    <div class="container mx-auto px-4 text-center">
        <p class="text-gray-600 dark:text-gray-400">
            © 2025 Berita Indonesia. All rights reserved.
        </p>
    </div>
</footer>
```

## Meta Tags untuk SEO

Update meta tags di `<head>`:

```html
<meta name="description" content="Portal berita terkini Indonesia dari berbagai sumber terpercaya">
<meta name="keywords" content="berita, indonesia, news, terkini, cnn, kompas">
<meta property="og:title" content="Berita Indonesia - Portal Berita Terkini">
<meta property="og:description" content="Berita terkini dari berbagai sumber">
<meta property="og:image" content="/images/og-image.jpg">
<meta name="twitter:card" content="summary_large_image">
```

## Analytics Integration

Tambahkan Google Analytics di `<head>`:

```html
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA_MEASUREMENT_ID');
</script>
```

## Loading Skeleton

Ganti loading indicator dengan skeleton:

```html
<div id="loading-skeleton" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Repeat 6 times -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden animate-pulse">
        <div class="h-48 bg-gray-300 dark:bg-gray-700"></div>
        <div class="p-6 space-y-3">
            <div class="h-4 bg-gray-300 dark:bg-gray-700 rounded w-3/4"></div>
            <div class="h-4 bg-gray-300 dark:bg-gray-700 rounded"></div>
            <div class="h-4 bg-gray-300 dark:bg-gray-700 rounded w-5/6"></div>
        </div>
    </div>
</div>
```

## Notification Toast

Tambahkan notification system:

```javascript
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-slide-in`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
```

## Infinite Scroll

Tambahkan infinite scroll:

```javascript
let page = 1;
let isLoading = false;

window.addEventListener('scroll', () => {
    if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 500 && !isLoading) {
        loadMoreNews();
    }
});

async function loadMoreNews() {
    isLoading = true;
    // Load more news logic
    isLoading = false;
}
```

---

**Happy Customizing! 🎨**
