# 🌍 EduLens - WebGIS Pendidikan Kabupaten Kendal

EduLens adalah platform Sistem Informasi Geografis (WebGIS) interaktif yang dirancang untuk memetakan distribusi spasial sekolah, menganalisis kesenjangan infrastruktur sarana prasarana (sarpras), serta memantau kualitas akses internet di seluruh wilayah Kabupaten Kendal, Jawa Tengah.

Sistem ini membagi karakteristik wilayah ke dalam 3 zona topografi utama (**Kota, Pesisir, dan Pegunungan**) guna membantu para pemangku kebijakan dan dinas terkait dalam mendeteksi ketimpangan fasilitas secara akurat dan tepat sasaran.

---

## ⚡ Fitur Utama

### 1. 🗺️ Halaman Publik (Akses Masyarakat)
*   **Peta Distribusi Spasial Interaktif:** Menggunakan framework Leaflet.js dengan dukungan ganti *basemap* secara dinamis (Dark, Satellite, Light Edition).
*   **Layer Batas Administrasi:** Integrasi layer poligon spasial batas wilayah Kabupaten Kendal menggunakan format GeoJSON.
*   **Filter Tematik Cerdas:** Pemfilteran instan data sekolah berdasarkan karakteristik topografi wilayah (*Zone*) dan kondisi fisik bangunan (*Baik, Rusak Ringan, Rusak Berat*).
*   **Analisis Kepadatan & Klaster:** Menyediakan opsi visualisasi *Marker Clustering* untuk mereduksi tumpukan titik koordinat dan *Heatmap* untuk mendeteksi konsentrasi wilayah yang memiliki indeks kesenjangan tinggi.
*   **Pencarian & Geonames:** Fitur pencarian cepat nama sekolah atau kecamatan, serta tombol fitur *Locate Me* (pelacak lokasi pengguna secara *real-time*).
*   **Analisis Grafik Komparatif:** Visualisasi analisis ketahanan sarpras menggunakan *Radar Chart* (grafik jaring laba-laba) serta grafik batang komparatif indikator kerusakan tiap zona topografi.
*   **Formulir Pengaduan Warga:** Sistem partisipasi publik (*Crowdsourcing*) bagi masyarakat untuk melaporkan kerusakan fasilitas sekolah secara langsung lengkap dengan unggahan foto bukti fisik dan plot titik koordinat lokasi.

### 2. 🔐 Panel Backoffice (Dashboard Admin Dinas)
*   **Autentikasi Aman:** Sistem gerbang masuk *Login* dan *Logout* berlapis menggunakan pengamanan **Laravel Breeze**.
*   **Operational Monitoring Dashboard:** Panel pemantauan statistik jumlah data sekolah total, antrean aduan masyarakat berstatus *Pending*, serta laporan yang sedang diproses.
*   **Pangkalan Data Spasial (CRUD):** Manajemen pengelolaan data spasial sekolah (Tambah, Baca, Ubah, Hapus) yang tersinkronisasi langsung ke peta utama.
*   **Antrean Validasi Laporan:** Sistem verifikasi laporan kerusakan dari warga, peninjauan lokasi koordinat objek yang dilaporkan, serta pembaruan status penanganan laporan secara langsung.

---

## 🛠️ Spesifikasi Teknologi & Arsitektur

Platform ini dibangun menggunakan arsitektur modern berbasis open-source:
*   **Backend Framework:** PHP 8.2 & Laravel 12
*   **Database Engine:** PostgreSQL dengan ekstensi spasial terintegrasi (Dikelola via DBeaver)
*   **Frontend UI:** Bootstrap 5 (Dark Mode Theme) & Vanilla JavaScript (Fetch API)
*   **Mapping Library:** Leaflet.js (Plugins: Leaflet.markercluster, Leaflet.heat)
*   **Charting Library:** Chart.js (untuk komponen *Radar* & *Bar Chart*)

---

<img width="1858" height="983" alt="Cuplikan layar 2026-06-24 185621" src="https://github.com/user-attachments/assets/5cad5256-de68-4227-b146-d80834c26eed" />
<img width="1830" height="927" alt="Cuplikan layar 2026-06-24 203507" src="https://github.com/user-attachments/assets/d3a0206c-61f9-4cba-ba9b-891b982fa52d" />
<img width="1815" height="1007" alt="Cuplikan layar 2026-06-24 203341" src="https://github.com/user-attachments/assets/9f740fd0-441d-42f3-80f5-a667771fa68e" />
<img width="1842" height="1003" alt="Cuplikan layar 2026-06-24 203354" src="https://github.com/user-attachments/assets/4529fa6e-a86c-4f3d-a6aa-48d00d123a6a" />
<img width="1830" height="985" alt="Cuplikan layar 2026-06-24 203408" src="https://github.com/user-attachments/assets/b260637f-8c0d-4aad-8061-7dbe64ae386d" />
<img width="1822" height="982" alt="Cuplikan layar 2026-06-24 203421" src="https://github.com/user-attachments/assets/30d62c2c-17d1-4306-95a3-cfa53be04fd8" />
<img width="1842" height="963" alt="Cuplikan layar 2026-06-24 203434" src="https://github.com/user-attachments/assets/22f27ddc-e1b0-4f68-9d2a-e5c3c3997215" />
<img width="1825" height="1008" alt="Cuplikan layar 2026-06-24 203444" src="https://github.com/user-attachments/assets/e273b622-2893-4b13-8260-65d4bc775f2e" />
<img width="1877" height="913" alt="Cuplikan layar 2026-06-24 203454" src="https://github.com/user-attachments/assets/2d15e40e-f930-4dc3-a49a-58ff26e0b614" />
<img width="1887" height="1022" alt="Cuplikan layar 2026-06-24 185852" src="https://github.com/user-attachments/assets/8b446ef0-1988-417a-9154-c5230324ce1c" />
<img width="1867" height="770" alt="Cuplikan layar 2026-06-24 185815" src="https://github.com/user-attachments/assets/eb73ad48-9be9-4c74-8968-ffda784f9cde" />
<img width="1837" height="971" alt="Cuplikan layar 2026-06-24 185828" src="https://github.com/user-attachments/assets/545ab070-358d-46fb-9ddb-08405d9b6e03" />


