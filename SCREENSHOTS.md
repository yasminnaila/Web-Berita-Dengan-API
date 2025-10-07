# 📸 Screenshots & Features Overview

## 🎨 Tampilan Aplikasi

### 1. Homepage - Light Mode
```
┌─────────────────────────────────────────────────────────────┐
│ 📰 Berita Indonesia                           🌙  🔖         │
│                                                               │
│ 🔍 [Cari berita...]                                          │
│                                                               │
│ [CNN] [CNBC] [Republika] [Tempo] [Antara] ...                │
│                                                               │
│ 🔥Terbaru  🏛️Politik  📈Ekonomi  ⚽Olahraga  💻Teknologi     │
│                                                               │
│ ┌─────────┐  ┌─────────┐  ┌─────────┐                       │
│ │ [Image] │  │ [Image] │  │ [Image] │                       │
│ │         │  │         │  │         │                       │
│ │ Title 1 │  │ Title 2 │  │ Title 3 │                       │
│ │ Desc... │  │ Desc... │  │ Desc... │                       │
│ │ 2h ago  │  │ 1h ago  │  │ 3h ago  │                       │
│ │[📖][⭐][🔗]│[📖][⭐][🔗]│[📖][⭐][🔗]│                    │
│ └─────────┘  └─────────┘  └─────────┘                       │
└─────────────────────────────────────────────────────────────┘
```

### 2. Homepage - Dark Mode
```
┌─────────────────────────────────────────────────────────────┐
│ 📰 Berita Indonesia (Dark)                  ☀️  🔖          │
│                                                               │
│ 🔍 [Cari berita...]                                          │
│                                                               │
│ Sama seperti light mode tapi dengan dark theme              │
└─────────────────────────────────────────────────────────────┘
```

### 3. Bookmarks Modal
```
┌─────────────────────────────────────────────────────────────┐
│ 🔖 Berita Favorit                                      ✕    │
│───────────────────────────────────────────────────────────  │
│                                                               │
│ [Img] Title 1                                                │
│       1h ago  [Buka] [Hapus]                                 │
│                                                               │
│ [Img] Title 2                                                │
│       2h ago  [Buka] [Hapus]                                 │
│                                                               │
│ [Img] Title 3                                                │
│       3h ago  [Buka] [Hapus]                                 │
└─────────────────────────────────────────────────────────────┘
```

### 4. News Detail Modal
```
┌─────────────────────────────────────────────────────────────┐
│ Berita Title Here                                      ✕    │
│───────────────────────────────────────────────────────────  │
│                                                               │
│ [Large Image]                                                │
│                                                               │
│ Full description of the news article here...                 │
│                                                               │
│ [📖 Baca Artikel Lengkap]  [🔗 Share]                       │
└─────────────────────────────────────────────────────────────┘
```

### 5. Loading State
```
┌─────────────────────────────────────────────────────────────┐
│                                                               │
│                     🔄 (Spinning)                            │
│                   Memuat berita...                           │
│                                                               │
└─────────────────────────────────────────────────────────────┘
```

### 6. Empty State
```
┌─────────────────────────────────────────────────────────────┐
│                                                               │
│                     📰 (Large icon)                          │
│               Tidak ada berita ditemukan                     │
│                                                               │
└─────────────────────────────────────────────────────────────┘
```

### 7. Error State
```
┌─────────────────────────────────────────────────────────────┐
│ ⚠️ Terjadi Kesalahan                                         │
│ Gagal memuat berita. Silakan coba lagi.                      │
└─────────────────────────────────────────────────────────────┘
```

---

## 🎯 Feature Highlights

### ✨ Navigation Bar
- **Logo**: Newspaper icon + "Berita Indonesia" text
- **Search Bar**: Real-time search dengan icon
- **Theme Toggle**: Moon/Sun icon untuk dark mode
- **Bookmark Button**: Badge counter untuk jumlah bookmark

### 🔘 Filter System
**Source Filter** (Horizontal scroll):
- CNN Indonesia (Blue active state)
- CNBC Indonesia
- Republika
- Tempo
- Antara
- Kompas
- Detik
- JPNN
- Kumparan
- Tribun
- Vice
- Suara

**Category Filter** (dengan icons):
- 🔥 Terbaru (Gradient purple-blue active)
- 🏛️ Politik
- 📈 Ekonomi
- ⚽ Olahraga
- 💻 Teknologi
- 🎬 Hiburan
- ❤️ Gaya Hidup

### 📰 News Card Components
1. **Image Section**
   - Thumbnail 16:9 ratio
   - Fallback untuk gambar error
   - Lazy loading

2. **Content Section**
   - Title (2 lines max, clickable)
   - Description (3 lines max)
   - Timestamp (relative time)
   - Source badge

3. **Action Buttons**
   - 📖 Baca Artikel (Blue, full width)
   - ⭐ Bookmark (Yellow when active)
   - 🔗 Share (Green)

### 🎨 Design Elements

**Colors**:
- Primary: Blue (#2563eb)
- Success: Green (#16a34a)
- Warning: Yellow (#eab308)
- Danger: Red (#dc2626)
- Dark: Gray (#1f2937)
- Light: White (#ffffff)

**Typography**:
- Headlines: Bold, 1.25rem
- Body: Regular, 1rem
- Small: Regular, 0.875rem

**Spacing**:
- Container: Max-width with padding
- Cards: Gap 1.5rem
- Sections: Margin-top 1rem

**Shadows**:
- Card: lg shadow
- Hover: 2xl shadow
- Modal: 2xl shadow

**Animations**:
- Hover: -translate-y-2
- Transitions: 300ms duration
- Loading: Spin animation

---

## 📱 Responsive Breakpoints

### Mobile (< 768px)
- 1 column grid
- Stacked filters
- Full width buttons
- Bottom navigation (optional)

### Tablet (768px - 1024px)
- 2 columns grid
- Horizontal scroll filters
- Larger touch targets

### Desktop (> 1024px)
- 3 columns grid
- All filters visible
- Hover effects active
- Optimal spacing

---

## 🎭 States & Interactions

### Hover States
- Cards: Lift up + stronger shadow
- Buttons: Darker color
- Links: Blue color + underline

### Active States
- Source button: Blue background + white text
- Category button: Gradient background
- Bookmark: Yellow background

### Focus States
- Input: Blue ring
- Buttons: Blue ring

### Disabled States
- Buttons: Gray + cursor not-allowed
- Inputs: Gray background

---

## 🔔 User Feedback

### Success Messages
- Bookmark added: Yellow bookmark icon
- Share successful: "Link disalin!"

### Error Messages
- API error: Red alert box
- Network error: Connection message

### Loading Indicators
- Spinner: Blue rotating circle
- Skeleton: Pulsing gray boxes
- Button: Disabled + loading text

---

## ♿ Accessibility

- ✅ Semantic HTML
- ✅ ARIA labels
- ✅ Keyboard navigation
- ✅ Focus indicators
- ✅ Color contrast (WCAG AA)
- ✅ Alt text for images
- ✅ Screen reader friendly

---

## 🚀 Performance

- ✅ Image lazy loading
- ✅ API caching (10 minutes)
- ✅ LocalStorage for bookmarks
- ✅ Debounced search (500ms)
- ✅ Optimized assets (Vite)
- ✅ Minimal JavaScript

---

## 📊 Browser Support

| Browser | Version | Support |
|---------|---------|---------|
| Chrome  | 90+     | ✅ Full |
| Firefox | 88+     | ✅ Full |
| Safari  | 14+     | ✅ Full |
| Edge    | 90+     | ✅ Full |
| Opera   | 76+     | ✅ Full |

---

## 🎨 Color Palette

### Light Theme
- Background: `#f9fafb` (gray-50)
- Card: `#ffffff` (white)
- Text: `#1f2937` (gray-800)
- Muted: `#6b7280` (gray-500)

### Dark Theme
- Background: `#111827` (gray-900)
- Card: `#1f2937` (gray-800)
- Text: `#ffffff` (white)
- Muted: `#9ca3af` (gray-400)

---

**Design System by TailwindCSS 4.0** 🎨
