# Khairo Barbershop - Home Service System & Android App

## 1. Ringkasan Proyek
Proyek ini adalah sistem pemesanan layanan potong rambut dan grooming panggilan ke rumah (**Home Service**) untuk brand **Khairo Barbershop**.

### Fitur Kunci:
1. **Check Availability Barber Secara Real-Time**:
   - Sistem slot waktu otomatis per kapster (09:00, 10:30, 13:00, 14:30, 16:00, 19:00, 20:30).
   - Indikator status:
     - 🟢 **Available (Tersedia)**: Slot kosong dan bebas dipesan.
     - 🟡 **On Trip / Buffer (Perjalanan)**: Buffer 30-45 menit antar rumah pelanggan agar barber tidak telat.
     - 🔴 **Booked / Full**: Slot telah dipesan customer lain.
   - Pilihan kapster spesifik berdasarkan keahlian & rating atau opsi auto-assign.
2. **Pemesanan Home Service (Alamat & Lokasi)**:
   - Penentuan pin-point koordinat peta (Google Maps/Mapbox) dan catatan rumah (patokan pagar, colokan listrik).
   - Kalkulasi ongkir/transport jarak radius km dari barbershop.
3. **Tracking & Aktivitas Pesanan**:
   - Status real-time: Pesanan Diterima -> Barber Menuju Lokasi -> Tiba di Rumah -> Selesai.
   - Kontak langsung WA dan telepon ke barber.
4. **Pembayaran**:
   - Tunai (COD saat tiba di rumah) atau Non-tunai (QRIS / Transfer Bank).

---

## 2. Prototipe Interaktif UI/UX
File prototipe UI/UX interaktif berbasis HTML/Tailwind CSS sudah tersedia di:
- `khairo_prototype.html` (Bisa dibuka langsung dengan browser Chrome/Edge untuk mencoba simulasi alur pemesanan di HP).

---

## 3. Rekomendasi Tech Stack
- **Aplikasi Mobile (Android)**: Flutter (Dart) atau React Native.
- **Backend & REST API**: Laravel (PHP) dengan database MySQL di Laragon.
- **Admin Panel Owner**: Filament PHP (Laravel) untuk mengelola kapster, jadwal, harga paket, dan laporan omset.
- **Notifikasi**: Firebase Cloud Messaging (FCM).

---

## 4. Instruksi untuk AI Agent Baru
Jika membuka folder ini di editor baru, AI agent dapat langsung melanjutkan:
1. Setup arsitektur backend Laravel API (tabel `barbers`, `services`, `slots`, `bookings`, `users`).
2. Setup proyek mobile Flutter / React Native berdasarkan prototipe `khairo_prototype.html`.
