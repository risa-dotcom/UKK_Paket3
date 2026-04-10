# 🚀 Aplikasi Pengaduan Sarana Sekolah

---

## 📖 Deskripsi
Aplikasi Pengaduan Sarana Sekolah adalah sistem berbasis web yang dirancang untuk mempermudah siswa dalam menyampaikan laporan atau aspirasi terkait sarana dan prasarana sekolah secara digital. Melalui aplikasi ini, proses pengaduan menjadi lebih **efektif, terstruktur, dan transparan**, serta memudahkan admin dalam mengelola dan menindaklanjuti setiap laporan yang masuk.

---

## 🎯 Tujuan
* Mempermudah siswa dalam menyampaikan pengaduan sarana sekolah.
* Membantu admin dalam mengelola, memantau, dan memberikan umpan balik laporan.
* Menyediakan sistem monitoring status aspirasi secara real-time.
* Meningkatkan efisiensi penanganan masalah infrastruktur sekolah.

---

🌐 Demo Aplikasi
🔗 **Link Hosting:** (http://[aspirasimurid.free.nf/index.php(http://pengaduan-cla.xo.je/))

---
🔐 Akun Login (Data Uji Coba)

👨‍💼 Admin
| Username | Password |
| :--- | :--- | 
| admin | 1111 |  

🎓 Siswa
| NIS || Password |
| :--- | :--- |
|01|  | 0101|

---

## 🔄 Alur Sistem

🧑‍🎓 Siswa
1. **Login:** Masuk ke sistem menggunakan NIS dan Password.
2. **Input:** Mengisi formulir aspirasi dan mengunggah foto bukti (Format: JPG/PNG, Max 2MB).
3. **Kirim:** Mengirim laporan ke sistem untuk diverifikasi.
4. **RIwayat:** Melihat status laporan (Menunggu/Diproses/Selesai).
5. **Feedback:** Menerima umpan balik langsung dari pihak admin.

### 👨‍💼 Admin
1. **Login:** Masuk ke dashboard admin.
2. **Verifikasi:** Memeriksa laporan aspirasi yang masuk dari siswa.
3. **Proses:** Mengubah status laporan dan melakukan tindak lanjut lapangan.
4. **Feedback:** Memberikan tanggapan tertulis atas laporan yang diterima.
5. **Selesai:** Menutup laporan jika permasalahan sarana telah teratasi.

---

## 🛠️ Teknologi yang Digunakan
* 💻 **Bahasa Pemrograman:** PHP Native
* 🗄️ **Database:** MySQL
* 🎨 **Frontend:** HTML, CSS (Bootstrap 5.3), JavaScript
* ⚙️ **Environment:** Laragon

---

## 📂 Struktur Database
tb_admin: Menyimpan data kredensial admin untuk akses ke dashboard pengelola.
tb_siswa: Menyimpan data identitas siswa (NIS, Nama, Password) untuk keperluan autentikasi.
tb_aspirasi: Menyimpan seluruh data hasil dari Input Aspirasi siswa, termasuk:
Isi laporan/keluhan.
Kategori yang dipilih.
Waktu pengiriman.
Status Laporan (untuk memantau apakah aspirasi sudah ditindaklanjuti).
tb_kategori: Menyimpan daftar kategori sarana & prasarana yang akan muncul sebagai pilihan (dropdown) di halaman Input Aspirasi.

## ✅ Fitur Utama
* 🔐 **Login Multi User:** Akses berbeda untuk Admin dan Siswa.
* 📝 **Manajemen Aspirasi:** Fitur kirim laporan lengkap dengan unggah foto bukti.
* 📊 **Status Tracking:** Pemantauan progres penanganan laporan secara transparan.
* 💬 **Sistem Feedback:** Komunikasi dua arah antara pelapor dan petugas.
* 📚 **Histori Laporan:** Rekapitulasi pengaduan yang pernah dibuat sebelumnya.

---

## 🙌 Author
* 👤 **Nama:** clarisa haura putri riadi
* 🎓 **Projek:** UKK RPL 2026
* 🏫 **Sekolah:** SMKS BHAKTI INSANI
