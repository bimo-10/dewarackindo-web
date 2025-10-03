# Google Maps API Setup Guide

## Langkah-langkah Setup Google Maps API

### 1. Mendapatkan API Key

1. Buka [Google Cloud Console](https://console.cloud.google.com/)
2. Buat project baru atau pilih project yang sudah ada
3. Aktifkan **Maps JavaScript API** di Library
4. Buat credentials API Key di bagian "Credentials"
5. (Opsional) Batasi API Key untuk keamanan:
    - HTTP referrers untuk website
    - API restrictions untuk Maps JavaScript API

### 2. Konfigurasi di Laravel

1. Copy file `.env.example` ke `.env` jika belum ada
2. Tambahkan API Key di file `.env`:
    ```bash
    GOOGLE_MAPS_API_KEY=YOUR_ACTUAL_API_KEY_HERE
    ```

### 3. Update Koordinat Lokasi

Edit file `resources/views/layouts/app.blade.php` pada bagian JavaScript `initMap()`:

```javascript
// Ganti koordinat ini dengan lokasi sebenarnya
const location = { lat: -7.1234567, lng: 112.6123456 };
```

#### Cara mendapatkan koordinat:

1. Buka Google Maps
2. Cari alamat lokasi Anda
3. Klik kanan pada lokasi > "What's here?"
4. Copy koordinat yang muncul

### 4. Fitur Google Maps yang Tersedia

-   **Interactive Map**: Peta interaktif dengan zoom, drag, dll
-   **Custom Marker**: Marker khusus dengan icon perusahaan
-   **Info Window**: Pop-up informasi saat marker diklik
-   **Custom Styling**: Styling peta yang disesuaikan dengan tema website
-   **Fallback**: Handling error jika API gagal dimuat

### 5. Keamanan API Key

**Penting**: Jangan commit API Key ke repository!

-   Pastikan `.env` ada di `.gitignore`
-   Gunakan API Key restrictions di Google Cloud Console
-   Monitor usage di Google Cloud Console

### 6. Troubleshooting

#### Map tidak muncul:

1. Cek API Key sudah benar di `.env`
2. Pastikan Maps JavaScript API sudah diaktifkan
3. Cek console browser untuk error messages
4. Verifikasi koordinat lokasi sudah benar

#### Error "This page can't load Google Maps correctly":

1. API Key mungkin tidak valid
2. API restrictions terlalu ketat
3. Billing belum di-setup di Google Cloud (untuk usage tinggi)

### 7. Biaya

-   Google Maps API gratis untuk 28,000 map loads per bulan
-   Setelah itu dikenakan biaya sesuai usage
-   Setup billing account untuk production

### 8. Alternative Fallback

Jika Google Maps API bermasalah, system akan otomatis menampilkan link ke Google Maps external.

## Customization

### Mengubah Style Peta

Edit array `styles` dalam function `initMap()` untuk mengustomisasi tampilan peta.

### Mengubah Info Marker

Edit bagian `content` dalam `infoWindow` untuk mengubah informasi yang ditampilkan.

### Menambah Multiple Locations

Duplicate bagian marker dan sesuaikan koordinat untuk multiple lokasi.
