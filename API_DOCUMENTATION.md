# 📡 API Documentation

## Base URL

```
https://berita-ex5b3kcvs-satyawikananda.vercel.app/api
```

**Note**: URL ini adalah deployment versi dari API berita-indo-api yang dapat diakses publik.

## Sumber Berita & Endpoint

### 1. CNN News
**Base:** `/cnn-news`

**Endpoints:**
- `GET /cnn-news` - Semua berita terkini
- `GET /cnn-news/terbaru` - Berita terbaru
- `GET /cnn-news/nasional` - Berita nasional
- `GET /cnn-news/internasional` - Berita internasional
- `GET /cnn-news/ekonomi` - Berita ekonomi
- `GET /cnn-news/olahraga` - Berita olahraga
- `GET /cnn-news/teknologi` - Berita teknologi
- `GET /cnn-news/hiburan` - Berita hiburan
- `GET /cnn-news/gaya-hidup` - Berita gaya hidup

### 2. CNBC News
**Base:** `/cnbc-news`

**Endpoints:**
- `GET /cnbc-news` - Semua berita terkini
- `GET /cnbc-news/market` - Berita pasar
- `GET /cnbc-news/investment` - Berita investasi
- `GET /cnbc-news/news` - Berita umum
- `GET /cnbc-news/entrepreneur` - Berita entrepreneur
- `GET /cnbc-news/syariah` - Berita syariah
- `GET /cnbc-news/tech` - Berita teknologi
- `GET /cnbc-news/lifestyle` - Berita gaya hidup

### 3. Republika News
**Base:** `/republika-news`

**Endpoints:**
- `GET /republika-news` - Semua berita terkini
- `GET /republika-news/news` - Berita umum
- `GET /republika-news/daerah` - Berita daerah
- `GET /republika-news/khazanah` - Berita khazanah
- `GET /republika-news/islam` - Berita islam

### 4. Tempo News
**Base:** `/tempo-news`

**Endpoints:**
- `GET /tempo-news` - Semua berita terkini
- `GET /tempo-news/nasional` - Berita nasional
- `GET /tempo-news/bisnis` - Berita bisnis
- `GET /tempo-news/metro` - Berita metro
- `GET /tempo-news/olahraga` - Berita olahraga
- `GET /tempo-news/cantik` - Berita kecantikan
- `GET /tempo-news/tekno` - Berita teknologi
- `GET /tempo-news/otomotif` - Berita otomotif

### 5. Antara News
**Base:** `/antara-news`

**Endpoints:**
- `GET /antara-news/terbaru` - Berita terbaru
- `GET /antara-news/top-news` - Berita top
- `GET /antara-news/politik` - Berita politik
- `GET /antara-news/hukum` - Berita hukum
- `GET /antara-news/ekonomi` - Berita ekonomi
- `GET /antara-news/metro` - Berita metro
- `GET /antara-news/sepakbola` - Berita sepakbola
- `GET /antara-news/olahraga` - Berita olahraga
- `GET /antara-news/humaniora` - Berita humaniora
- `GET /antara-news/lifestyle` - Berita lifestyle
- `GET /antara-news/hiburan` - Berita hiburan
- `GET /antara-news/dunia` - Berita dunia
- `GET /antara-news/tekno` - Berita teknologi
- `GET /antara-news/otomotif` - Berita otomotif

### 6. Kumparan News
**Base:** `/kumparan-news`

**Endpoints:**
- `GET /kumparan-news` - Semua berita terkini

### 7. Okezone News
**Base:** `/okezone-news`

**Endpoints:**
- `GET /okezone-news` - Semua berita terkini
- `GET /okezone-news/breaking` - Breaking news
- `GET /okezone-news/nasional` - Berita nasional
- `GET /okezone-news/megapolitan` - Berita megapolitan
- `GET /okezone-news/internasional` - Berita internasional
- `GET /okezone-news/ekonomi` - Berita ekonomi
- `GET /okezone-news/techno` - Berita teknologi
- `GET /okezone-news/lifestyle` - Berita lifestyle
- `GET /okezone-news/celebrity` - Berita selebriti

### 8. Liputan6 News
**Base:** `/liputan6-news`

**Endpoints:**
- `GET /liputan6-news` - Semua berita terkini

### 9. BBC News
**Base:** `/bbc-news`

**Endpoints:**
- `GET /bbc-news` - Semua berita terkini
- `GET /bbc-news/dunia` - Berita dunia
- `GET /bbc-news/indonesia` - Berita Indonesia
- `GET /bbc-news/olahraga` - Berita olahraga
- `GET /bbc-news/majalah` - Berita majalah

### 10. Tribun News
**Base:** `/tribun-news`

**Endpoints:**
- `GET /tribun-news` - Semua berita terkini
- `GET /tribun-news/bisnis` - Berita bisnis
- `GET /tribun-news/sport` - Berita olahraga
- `GET /tribun-news/seleb` - Berita selebriti
- `GET /tribun-news/health` - Berita kesehatan
- `GET /tribun-news/travel` - Berita travel
- `GET /tribun-news/lifestyle` - Berita lifestyle

### 11. Jawa Pos
**Base:** `/jawa-pos`

**Endpoints:**
- `GET /jawa-pos/nasional` - Berita nasional
- `GET /jawa-pos/internasional` - Berita internasional
- `GET /jawa-pos/megapolitan` - Berita megapolitan
- `GET /jawa-pos/sepak-bola` - Berita sepak bola
- `GET /jawa-pos/ekonomi` - Berita ekonomi
- `GET /jawa-pos/opini` - Berita opini

### 12. Vice Indonesia
**Base:** `/vice`

**Endpoints:**
- `GET /vice` - Semua berita terkini

### 13. Suara
**Base:** `/suara`

**Endpoints:**
- `GET /suara` - Semua berita terkini
- `GET /suara/bisnis` - Berita bisnis
- `GET /suara/bola` - Berita bola
- `GET /suara/entertainment` - Berita entertainment
- `GET /suara/lifestyle` - Berita lifestyle
- `GET /suara/otomotif` - Berita otomotif
- `GET /suara/tekno` - Berita teknologi

### 14. VOA Indonesia
**Base:** `/voa`

**Endpoints:**
- `GET /voa` - Semua berita terkini

---

## Response Format

### Success Response
```json
{
  "success": true,
  "message": "Success fetched",
  "data": [
    {
      "link": "https://example.com/article",
      "image": "https://example.com/image.jpg",
      "title": "Article Title",
      "description": "Article description",
      "pubDate": "Fri, 07 Oct 2025 10:00:00 GMT",
      "isoDate": "2025-10-07T10:00:00.000Z"
    }
  ]
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error message"
}
```

---

## Kategori Berita yang Tersedia

### Umum
- `terbaru` - Berita terbaru
- `nasional` - Berita nasional
- `internasional` / `dunia` - Berita internasional
- `daerah` / `megapolitan` / `metro` - Berita daerah

### Ekonomi & Bisnis
- `ekonomi` - Berita ekonomi
- `bisnis` - Berita bisnis
- `market` - Berita pasar
- `investment` - Berita investasi
- `entrepreneur` - Berita entrepreneur
- `syariah` - Berita syariah

### Olahraga
- `olahraga` / `sport` - Berita olahraga
- `sepakbola` / `sepak-bola` / `bola` - Berita sepak bola

### Teknologi
- `teknologi` / `tekno` / `tech` / `techno` - Berita teknologi
- `otomotif` - Berita otomotif

### Lifestyle & Hiburan
- `hiburan` / `entertainment` - Berita hiburan
- `gaya-hidup` / `lifestyle` - Berita gaya hidup
- `celebrity` / `seleb` - Berita selebriti
- `cantik` - Berita kecantikan
- `health` - Berita kesehatan
- `travel` - Berita travel

### Lainnya
- `politik` - Berita politik
- `hukum` - Berita hukum
- `humaniora` - Berita humaniora
- `khazanah` / `islam` - Berita islam
- `opini` - Berita opini
- `majalah` - Berita majalah

---

## Usage Examples

### Contoh Request di JavaScript
```javascript
// Get berita terbaru CNN
const response = await fetch('https://berita-ex5b3kcvs-satyawikananda.vercel.app/api/cnn-news/terbaru');
const data = await response.json();

// Get berita ekonomi CNBC
const response = await fetch('https://berita-ex5b3kcvs-satyawikananda.vercel.app/api/cnbc-news/market');
const data = await response.json();

// Get semua berita Tempo
const response = await fetch('https://berita-ex5b3kcvs-satyawikananda.vercel.app/api/tempo-news');
const data = await response.json();
```

### Contoh Request di PHP
```php
// Get berita politik Antara
$response = Http::get('https://berita-ex5b3kcvs-satyawikananda.vercel.app/api/antara-news/politik');
$news = $response->json();

// Get berita teknologi CNN
$response = Http::get('https://berita-ex5b3kcvs-satyawikananda.vercel.app/api/cnn-news/teknologi');
$news = $response->json();
```

### Contoh Request di cURL
```bash
# Get berita olahraga Tempo
curl https://berita-ex5b3kcvs-satyawikananda.vercel.app/api/tempo-news/olahraga

# Get berita breaking Okezone
curl https://berita-ex5b3kcvs-satyawikananda.vercel.app/api/okezone-news/breaking
```

---

## Rate Limiting

- **Recommendation**: Cache responses untuk mengurangi jumlah request
- **Best Practice**: Implement caching minimal 5-10 menit
- **Our Implementation**: Cache 10 menit (600 detik)

---

## Error Handling

### Common Errors

**404 Not Found**
```json
{
  "success": false,
  "message": "Endpoint tidak ditemukan"
}
```

**500 Server Error**
```json
{
  "success": false,
  "message": "Internal server error"
}
```

**Timeout**
```json
{
  "success": false,
  "message": "Request timeout"
}
```

---

## Best Practices

1. ✅ **Cache responses** - Minimal 5-10 menit
2. ✅ **Handle errors gracefully** - Tampilkan pesan error yang user-friendly
3. ✅ **Use timeout** - Set timeout untuk request (30 detik recommended)
4. ✅ **Validate responses** - Check apakah response memiliki data
5. ✅ **Fallback handling** - Siapkan fallback jika API error

---

## Credits

API disediakan oleh: [Satya Wikananda](https://github.com/satyawikananda/berita-indo-api)

Repository: https://github.com/satyawikananda/berita-indo-api

---

**Last Updated**: 2025-10-07
