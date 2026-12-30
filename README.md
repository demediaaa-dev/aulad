# Dar Auladuna — E-Commerce & Pre-Order Buku

Website e-commerce buku anak dan orang tua **Dar Auladuna** dengan UI minimalis ala aplikasi perbankan digital (latar `#F6EEE7`, Deep Navy `#0A2E5C`, Warm Amber `#F5A623`), katalog terpisah, checkout tanpa wajib login + login PIN opsional, ongkir Biteship, notifikasi Fonnte, dan panel admin berbasis Google Sheets + Google Apps Script.

## Struktur File
- `index.html` — Landing page, koleksi pilihan, lacak pesanan, dan login opsional
- `catalog.html` — Halaman katalog marketplace terpisah dengan filter & pencarian
- `checkout.html` — Checkout, cek ongkir Biteship, promo kota lokal, dan konfirmasi transfer ke WA Admin
- `admin.html` — Dashboard admin (pesanan, pesanan manual, katalog buku CRUD, keuangan, pengaturan web)
- `styles.css` — Design system CSS native
- `app.js` — Konfigurasi Web App URL, keranjang belanja, dan helper API
- `gas/Code.gs` — Backend Google Apps Script + `setupDatabase()` + `checkScriptProperties()`

## Setup Singkat
1. Buka Google Apps Script, tempel isi `gas/Code.gs`.
2. Isi **Script Properties**: `SPREADSHEET_ID`, `BITESHIP_API_KEY`, `FONNTE_TOKEN`, `ADMIN_WHATSAPP`, `ADMIN_PIN` (opsional).
3. Jalankan `checkScriptProperties`, lalu jalankan `setupDatabase` sekali.
4. **Deploy > New deployment > Web app** (*Execute as: Me*, *Who has access: Anyone*).
5. Masukkan URL Web App ke `GAS_WEB_APP_URL` di `app.js`, letakkan `logo.png` di root, lalu push ke GitHub.
