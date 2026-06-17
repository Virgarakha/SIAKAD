# PRD SIAKAD SMA/SMK

Versi: 1.0  
Tanggal: 2026-06-16  
Status: Draft komprehensif  
Pemilik produk: Tim SIAKAD  
Target institusi: SMA, SMK, dan sekolah menengah sederajat  
Basis proyek saat ini: Laravel 12, PHP 8.2+, Vite, Tailwind CSS, SQLite default

## 1. Ringkasan Eksekutif

SIAKAD SMA/SMK adalah sistem informasi akademik terpadu untuk mengelola proses administrasi dan pembelajaran sekolah menengah. Produk ini dirancang untuk membantu sekolah mengelola data pokok, struktur akademik, jadwal, absensi, penilaian, rapor, komunikasi akademik, dan laporan operasional.

Produk harus mendukung dua karakter utama:

1. SMA, dengan kebutuhan manajemen kelas X-XII, mata pelajaran umum, pilihan, fase kurikulum, nilai, absensi, dan rapor.
2. SMK, dengan tambahan kebutuhan program keahlian, konsentrasi keahlian, praktik kejuruan, PKL/prakerin, mitra industri, kompetensi, dan sertifikasi.

Sistem tidak dimaksudkan menggantikan Dapodik, e-Rapor, atau platform nasional lain. Sistem ini menjadi pusat operasional internal sekolah, dengan struktur data yang selaras dengan domain pendidikan seperti sekolah, peserta didik, rombel, guru, pegawai, sarpras, semester, dan jenjang.

## 2. Latar Belakang

Banyak sekolah masih mengelola proses akademik melalui kombinasi spreadsheet, dokumen manual, aplikasi terpisah, grup pesan, dan input berulang ke berbagai sistem. Pola tersebut menyebabkan:

- Data siswa, guru, kelas, dan jadwal tidak konsisten.
- Rekap absensi dan nilai lambat disiapkan.
- Wali kelas sulit memantau kondisi akademik siswa secara menyeluruh.
- Kepala sekolah dan tata usaha tidak punya dashboard operasional real time.
- SMK sulit menghubungkan data akademik dengan PKL, mitra industri, kompetensi, dan sertifikasi.
- Proses cetak rapor dan laporan semester rawan revisi manual.

SIAKAD dibangun untuk menjadi satu sumber kebenaran internal sekolah. Setiap modul harus mengurangi kerja administratif berulang, meningkatkan akurasi data, dan mempercepat pengambilan keputusan.

## 3. Visi Produk

Membuat sistem akademik sekolah yang rapi, aman, mudah digunakan, dan cukup fleksibel untuk kebutuhan SMA maupun SMK, sehingga sekolah dapat menjalankan operasional akademik harian tanpa bergantung pada spreadsheet yang tersebar.

## 4. Tujuan Produk

### 4.1 Tujuan Bisnis

- Menyediakan sistem akademik inti yang dapat digunakan oleh SMA dan SMK.
- Mengurangi waktu administrasi tata usaha, guru, dan wali kelas.
- Meningkatkan akurasi data akademik dan histori siswa.
- Menyediakan laporan cepat untuk kepala sekolah dan manajemen.
- Menjadi fondasi produk yang dapat dikembangkan ke pembayaran, PPDB, perpustakaan, LMS, dan integrasi lain.

### 4.2 Tujuan Pengguna

- Admin sekolah dapat mengelola data master dengan cepat dan aman.
- Guru dapat mengisi absensi dan nilai tanpa proses berulang.
- Wali kelas dapat memantau siswa, validasi rapor, dan melihat rekap lengkap.
- Siswa dapat melihat jadwal, absensi, nilai, rapor, dan informasi akademik.
- Orang tua dapat memantau progres anak secara terbatas.
- Kepala sekolah dapat melihat dashboard ringkas dan laporan strategis.
- Staf SMK dapat mengelola PKL, mitra industri, dan kompetensi keahlian.

### 4.3 Tujuan Teknis

- Membangun arsitektur modular di atas Laravel.
- Menyediakan model data yang mendukung histori tahun ajaran dan semester.
- Menyediakan role based access control sejak awal.
- Memastikan audit trail untuk aktivitas penting.
- Menyediakan API internal untuk pengembangan frontend dan integrasi masa depan.
- Menjaga performa tetap baik untuk sekolah dengan ribuan siswa.

## 5. Non-Tujuan

Rilis awal tidak akan:

- Menggantikan Dapodik secara langsung.
- Mengirim data otomatis ke sistem pemerintah tanpa spesifikasi integrasi resmi.
- Membangun LMS penuh seperti Moodle.
- Membangun sistem keuangan sekolah lengkap di MVP.
- Membangun mobile app native pada fase pertama.
- Membangun fitur AI sebagai fitur inti MVP.

## 6. Persona Pengguna

### 6.1 Super Admin Sistem

Pengelola teknis aplikasi lintas sekolah atau instalasi. Bertanggung jawab atas konfigurasi global, tenant/sekolah, backup, dan pemeliharaan.

Kebutuhan:

- Membuat dan menonaktifkan sekolah.
- Mengelola paket fitur.
- Melihat kesehatan sistem.
- Mengatur konfigurasi global.

### 6.2 Admin Sekolah / Operator

Pengguna utama untuk input dan pemeliharaan data sekolah.

Kebutuhan:

- Mengelola profil sekolah.
- Mengelola tahun ajaran dan semester.
- Mengelola siswa, guru, pegawai, kelas, rombel, mapel.
- Melakukan import/export data.
- Menyiapkan jadwal dan kalender akademik.
- Menghasilkan laporan administratif.

### 6.3 Guru Mata Pelajaran

Guru yang mengajar mapel tertentu di beberapa rombel.

Kebutuhan:

- Melihat jadwal mengajar.
- Mengisi absensi per pertemuan.
- Mengisi nilai tugas, formatif, sumatif, praktik, proyek, dan ujian.
- Melihat rekap performa siswa di kelas yang diajar.
- Mengirim catatan akademik.

### 6.4 Wali Kelas

Guru yang bertanggung jawab atas satu rombel.

Kebutuhan:

- Melihat daftar siswa rombel.
- Memantau absensi, nilai, pelanggaran, prestasi, dan catatan siswa.
- Validasi rapor.
- Mengisi catatan wali kelas.
- Berkomunikasi dengan siswa dan orang tua.

### 6.5 Kepala Sekolah / Wakil Kepala Sekolah

Pengambil keputusan akademik.

Kebutuhan:

- Dashboard ringkas akademik.
- Laporan absensi, nilai, kelulusan, dan keaktifan guru.
- Monitoring pengisian nilai dan rapor.
- Monitoring jadwal, beban mengajar, dan kelas.

### 6.6 Siswa

Peserta didik.

Kebutuhan:

- Melihat jadwal.
- Melihat absensi pribadi.
- Melihat nilai dan rapor setelah dipublikasikan.
- Melihat pengumuman akademik.
- Untuk SMK, melihat status PKL, pembimbing, jurnal, dan penilaian industri.

### 6.7 Orang Tua / Wali

Pemantau perkembangan siswa.

Kebutuhan:

- Melihat ringkasan kehadiran.
- Melihat nilai yang dipublikasikan.
- Melihat rapor.
- Menerima notifikasi penting.
- Melihat tagihan jika modul keuangan dikembangkan.

### 6.8 Guru BK

Pengelola konseling, kedisiplinan, dan perkembangan siswa.

Kebutuhan:

- Melihat profil siswa.
- Mencatat konseling.
- Mencatat pelanggaran dan prestasi.
- Melihat tren absensi dan nilai.
- Membuat laporan kasus.

### 6.9 Koordinator PKL / Hubin SMK

Pengelola hubungan industri dan praktik kerja lapangan.

Kebutuhan:

- Mengelola mitra industri.
- Mengelola penempatan siswa PKL.
- Mengelola pembimbing sekolah dan pembimbing industri.
- Memantau jurnal PKL.
- Mengelola nilai PKL.

## 7. Lingkup Produk

### 7.1 Modul MVP

MVP harus mencakup:

- Autentikasi dan role.
- Profil sekolah.
- Tahun ajaran dan semester.
- Data siswa.
- Data guru dan pegawai dasar.
- Data kelas, tingkat, jurusan/program, dan rombel.
- Data mata pelajaran.
- Pengampu mapel.
- Jadwal pelajaran.
- Absensi siswa.
- Komponen penilaian.
- Input nilai.
- Rekap nilai.
- Rapor semester dasar.
- Dashboard sekolah.
- Import/export dasar.
- Audit log aktivitas penting.

### 7.2 Modul Fase 2

- Kalender akademik lengkap.
- Kenaikan kelas.
- Mutasi siswa.
- Guru BK dan catatan konseling.
- Ekstrakurikuler.
- Prestasi dan pelanggaran.
- Pengumuman dan notifikasi.
- Portal orang tua.
- Template rapor yang dapat dikonfigurasi.
- Arsip dokumen siswa.
- Validasi multi tahap rapor.

### 7.3 Modul Fase 3

- PKL/prakerin SMK.
- Mitra industri.
- Sertifikasi kompetensi.
- Praktik kejuruan.
- Tracer study alumni.
- Integrasi pembayaran.
- PPDB.
- Perpustakaan.
- API publik terbatas.
- Multi sekolah / multi tenant.

## 8. Prinsip Produk

- Satu data, banyak laporan.
- Histori akademik tidak boleh rusak ketika siswa naik kelas atau pindah rombel.
- Input guru harus cepat, terutama absensi dan nilai.
- Rapor harus dapat diregenerasi dari data terstruktur.
- Hak akses harus ketat karena data siswa sensitif.
- Setiap perubahan penting harus dapat diaudit.
- Fitur SMA dan SMK harus berbagi fondasi yang sama, dengan ekstensi khusus SMK.

## 9. Kebutuhan Fungsional

### 9.1 Autentikasi dan Otorisasi

Deskripsi:
Sistem harus menyediakan login aman, manajemen pengguna, role, permission, dan pembatasan akses per sekolah.

Fitur:

- Login dengan email/username dan password.
- Logout.
- Reset password.
- Verifikasi email opsional.
- Role standar: super_admin, admin_sekolah, kepala_sekolah, wakasek, guru, wali_kelas, bk, siswa, orang_tua, koordinator_pkl.
- Permission granular per modul.
- Satu user dapat memiliki lebih dari satu role.
- User guru dapat juga menjadi wali kelas.
- Orang tua dapat terhubung ke satu atau beberapa siswa.
- Siswa hanya dapat melihat data dirinya.

Acceptance criteria:

- User tanpa login tidak dapat mengakses dashboard.
- User hanya melihat menu sesuai permission.
- Guru hanya dapat mengisi nilai untuk rombel dan mapel yang ditugaskan.
- Wali kelas dapat melihat seluruh siswa di rombelnya.
- Semua percobaan akses tidak sah menghasilkan respons 403 atau redirect aman.

### 9.2 Profil Sekolah

Deskripsi:
Menyimpan identitas sekolah.

Data utama:

- Nama sekolah.
- NPSN.
- Jenjang: SMA atau SMK.
- Status: negeri/swasta.
- Alamat.
- Kecamatan, kabupaten/kota, provinsi.
- Kepala sekolah.
- NIP kepala sekolah.
- Logo.
- Kontak.
- Website.
- Akreditasi.

Acceptance criteria:

- Admin dapat memperbarui profil sekolah.
- Profil sekolah digunakan pada kop rapor dan laporan.
- NPSN unik pada mode multi sekolah.

### 9.3 Tahun Ajaran dan Semester

Deskripsi:
Mengatur periode akademik sebagai dasar semua transaksi.

Data utama:

- Tahun ajaran, contoh 2026/2027.
- Semester: ganjil/genap.
- Tanggal mulai dan selesai.
- Status aktif.
- Status terkunci.

Aturan:

- Hanya satu semester aktif per sekolah.
- Semester terkunci tidak bisa diedit kecuali oleh role khusus.
- Nilai, absensi, jadwal, dan rombel harus terkait semester.

Acceptance criteria:

- Admin dapat membuat tahun ajaran.
- Admin dapat mengaktifkan semester.
- Sistem mencegah dua semester aktif bersamaan.
- Data semester lama tetap dapat dibaca sebagai arsip.

### 9.4 Data Siswa

Deskripsi:
Mengelola data peserta didik.

Data utama:

- NIS.
- NISN.
- Nama lengkap.
- Jenis kelamin.
- Tempat lahir.
- Tanggal lahir.
- Agama.
- Alamat.
- Nomor telepon.
- Email.
- Status siswa: aktif, lulus, mutasi, keluar, nonaktif.
- Tanggal masuk.
- Asal sekolah.
- Nama ayah.
- Nama ibu.
- Nama wali.
- Kontak orang tua/wali.
- Dokumen opsional.

Fitur:

- Tambah, edit, arsip siswa.
- Import siswa dari spreadsheet.
- Export siswa.
- Pencarian dan filter.
- Riwayat rombel.
- Riwayat status.
- Hubungkan siswa dengan akun login.
- Hubungkan siswa dengan orang tua/wali.

Acceptance criteria:

- NIS unik dalam satu sekolah.
- NISN unik jika diisi.
- Siswa tidak dihapus permanen jika sudah punya histori akademik.
- Riwayat rombel tetap tampil setelah siswa naik kelas.

### 9.5 Data Guru dan Pegawai

Deskripsi:
Mengelola pendidik dan tenaga kependidikan.

Data guru:

- NIP/NUPTK opsional.
- Nama.
- Jenis kelamin.
- Status kepegawaian.
- Email.
- Telepon.
- Alamat.
- Bidang keahlian.
- Status aktif.
- Akun user.

Data pegawai:

- Nama.
- Jabatan.
- Unit kerja.
- Kontak.
- Status aktif.

Acceptance criteria:

- Guru dapat diberi akun login.
- Guru dapat diberi penugasan mengajar.
- Guru nonaktif tidak muncul sebagai opsi jadwal baru.

### 9.6 Struktur Akademik

Deskripsi:
Mengelola struktur kelas dan program akademik.

Entitas:

- Tingkat: X, XI, XII.
- Jenjang: SMA/SMK.
- Program SMA: umum, pilihan, peminatan jika sekolah memakai.
- Program SMK: bidang keahlian, program keahlian, konsentrasi keahlian.
- Kelas fisik.
- Rombel per semester.

Rombel:

- Nama rombel, contoh X IPA 1, XI RPL 2.
- Tingkat.
- Program/konsentrasi.
- Tahun ajaran.
- Semester.
- Wali kelas.
- Kapasitas.
- Status aktif.

Acceptance criteria:

- Rombel terkait semester.
- Siswa dapat dipindahkan rombel tanpa menghapus histori lama.
- Wali kelas hanya satu per rombel aktif.

### 9.7 Mata Pelajaran

Deskripsi:
Mengelola mata pelajaran untuk SMA dan SMK.

Data:

- Kode mapel.
- Nama mapel.
- Kelompok mapel.
- Jenjang.
- Tingkat.
- Program/konsentrasi opsional.
- Kategori: umum, pilihan, kejuruan, muatan lokal, ekstrakurikuler.
- KKM/KKTP default opsional.
- Jam per minggu.
- Status aktif.

Acceptance criteria:

- Mapel dapat digunakan di jadwal dan penilaian.
- Mapel kejuruan dapat dibatasi pada konsentrasi SMK tertentu.
- Mapel nonaktif tidak dapat ditambahkan ke jadwal baru.

### 9.8 Pengampu Mata Pelajaran

Deskripsi:
Menentukan guru pengajar untuk mapel dan rombel pada semester tertentu.

Data:

- Guru.
- Mapel.
- Rombel.
- Semester.
- Jam per minggu.
- Status.

Acceptance criteria:

- Guru hanya dapat input absensi/nilai untuk pengampu aktif.
- Satu rombel-mapel dapat memiliki lebih dari satu guru jika diperlukan.
- Sistem dapat menampilkan beban mengajar guru.

### 9.9 Jadwal Pelajaran

Deskripsi:
Mengatur jadwal pelajaran mingguan.

Data:

- Semester.
- Rombel.
- Guru.
- Mapel.
- Hari.
- Jam mulai.
- Jam selesai.
- Slot jam.
- Ruang.

Fitur:

- Tambah jadwal manual.
- Deteksi bentrok guru.
- Deteksi bentrok ruang.
- Deteksi bentrok rombel.
- Tampilan jadwal per guru, rombel, dan siswa.
- Export jadwal.

Acceptance criteria:

- Sistem menolak jadwal guru yang bentrok.
- Sistem menolak jadwal rombel yang bentrok.
- Jadwal dapat dilihat berdasarkan role.
- Jadwal semester lama tetap dapat diarsip.

### 9.10 Absensi Siswa

Deskripsi:
Mencatat kehadiran siswa.

Mode:

- Absensi harian.
- Absensi per pertemuan/mapel.

Status:

- Hadir.
- Izin.
- Sakit.
- Alpa.
- Terlambat.
- Dispensasi.

Fitur:

- Input cepat per rombel.
- Input dari jadwal guru.
- Catatan absensi.
- Rekap per siswa, rombel, mapel, bulan, semester.
- Export rekap.

Acceptance criteria:

- Guru hanya dapat mengisi absensi kelas yang diajar.
- Wali kelas dapat melihat rekap semua absensi siswa rombelnya.
- Admin dapat koreksi absensi dengan catatan audit.
- Rekap semester masuk ke rapor.

### 9.11 Penilaian

Deskripsi:
Mengelola komponen nilai dan input nilai siswa.

Komponen nilai:

- Formatif.
- Sumatif.
- Tugas.
- Proyek.
- Praktik.
- UTS/STS.
- UAS/SAS.
- Portofolio.
- Sikap atau catatan deskriptif jika digunakan.

Fitur:

- Guru membuat komponen nilai per pengampu.
- Bobot nilai opsional.
- Input nilai per siswa.
- Import nilai dari spreadsheet.
- Validasi rentang nilai.
- Catatan nilai.
- Rekap nilai akhir.
- Status nilai: draft, submitted, approved, locked.

Aturan:

- Nilai default 0-100.
- Sekolah dapat mengatur skala nilai.
- Nilai terkunci tidak dapat diubah kecuali role berwenang.
- Perubahan nilai setelah terkunci harus diaudit.

Acceptance criteria:

- Guru dapat mengisi nilai hanya pada pengampu aktif.
- Nilai akhir terhitung otomatis berdasarkan konfigurasi.
- Guru dapat submit nilai.
- Wali kelas/admin dapat memantau status pengisian nilai.
- Kepala sekolah dapat melihat progres pengisian nilai per rombel.

### 9.12 Rapor

Deskripsi:
Menghasilkan rapor semester berdasarkan data akademik.

Isi rapor:

- Identitas sekolah.
- Identitas siswa.
- Tahun ajaran dan semester.
- Rombel.
- Wali kelas.
- Daftar mapel.
- Nilai akhir.
- Deskripsi capaian.
- Rekap kehadiran.
- Ekstrakurikuler jika tersedia.
- Catatan wali kelas.
- Keputusan kenaikan kelas atau kelulusan jika fase akhir.
- Tanda tangan kepala sekolah dan wali kelas.

Workflow:

1. Guru mengisi dan submit nilai.
2. Wali kelas memeriksa kelengkapan.
3. Admin/kepala sekolah melakukan validasi.
4. Rapor dikunci.
5. Rapor dipublikasikan ke siswa/orang tua.
6. Rapor dapat dicetak atau diunduh.

Acceptance criteria:

- Rapor tidak dapat dipublikasikan jika nilai wajib belum lengkap.
- Rapor yang sudah dikunci tidak berubah walau data nilai draft berubah.
- Admin dapat generate PDF rapor.
- Siswa hanya melihat rapor yang sudah dipublikasikan.

### 9.13 Kenaikan Kelas dan Kelulusan

Deskripsi:
Mengelola proses perpindahan siswa antar tingkat atau status lulus.

Fitur:

- Promosi siswa massal.
- Tinggal kelas.
- Mutasi keluar.
- Lulus.
- Arsip alumni.
- Penempatan rombel tahun ajaran baru.

Acceptance criteria:

- Kenaikan kelas membuat enrollment baru, bukan mengubah histori lama.
- Siswa lulus tidak muncul pada rombel aktif.
- Alumni tetap dapat dicari.

### 9.14 Mutasi Siswa

Deskripsi:
Mengelola siswa pindah masuk dan pindah keluar.

Fitur:

- Mutasi masuk.
- Mutasi keluar.
- Alasan mutasi.
- Tanggal mutasi.
- Sekolah asal/tujuan.
- Dokumen pendukung.

Acceptance criteria:

- Siswa mutasi keluar tidak muncul di absensi aktif setelah tanggal mutasi.
- Histori akademik sebelum mutasi tetap tersimpan.

### 9.15 Ekstrakurikuler

Deskripsi:
Mengelola kegiatan ekstrakurikuler dan nilai/catatan siswa.

Fitur:

- Master ekstrakurikuler.
- Pembina.
- Peserta.
- Nilai atau predikat.
- Catatan.
- Masuk rapor.

Acceptance criteria:

- Siswa dapat mengikuti beberapa ekstrakurikuler.
- Wali kelas dapat melihat rekap ekstrakurikuler siswanya.

### 9.16 BK, Prestasi, dan Kedisiplinan

Deskripsi:
Mencatat data non-akademik siswa.

Fitur:

- Catatan konseling.
- Catatan pelanggaran.
- Catatan prestasi.
- Kategori kasus.
- Tingkat kerahasiaan.
- Tindak lanjut.
- Lampiran dokumen.

Acceptance criteria:

- Catatan BK hanya dapat diakses role berwenang.
- Wali kelas dapat melihat ringkasan sesuai hak akses.
- Data sensitif tidak tampil ke siswa/orang tua tanpa izin.

### 9.17 Modul SMK: PKL / Prakerin

Deskripsi:
Mengelola praktik kerja lapangan siswa SMK.

Entitas:

- Mitra industri.
- Lokasi PKL.
- Pembimbing sekolah.
- Pembimbing industri.
- Periode PKL.
- Penempatan siswa.
- Jurnal harian/mingguan.
- Nilai industri.
- Nilai pembimbing sekolah.
- Dokumen PKL.

Fitur:

- Master mitra industri.
- Penempatan siswa massal.
- Monitoring jurnal.
- Validasi jurnal.
- Rekap kehadiran PKL.
- Penilaian PKL.
- Sertifikat atau dokumen selesai PKL.

Acceptance criteria:

- Siswa SMK dapat melihat lokasi dan pembimbing PKL.
- Siswa dapat mengisi jurnal PKL.
- Pembimbing sekolah dapat memvalidasi jurnal.
- Koordinator PKL dapat melihat status seluruh penempatan.

### 9.18 Modul SMK: Kompetensi dan Sertifikasi

Deskripsi:
Mengelola pencapaian kompetensi keahlian.

Fitur:

- Master kompetensi.
- Elemen kompetensi.
- Capaian per siswa.
- Uji kompetensi.
- Sertifikasi.
- Lembaga sertifikasi.
- Nomor sertifikat.
- Tanggal berlaku.

Acceptance criteria:

- Kompetensi dapat dikaitkan dengan konsentrasi keahlian.
- Sertifikat siswa dapat diarsip.
- Kepala program dapat melihat rekap kompetensi.

### 9.19 Pengumuman dan Notifikasi

Deskripsi:
Mengirim informasi akademik ke pengguna.

Fitur:

- Pengumuman umum.
- Pengumuman per role.
- Pengumuman per rombel.
- Notifikasi nilai dipublikasikan.
- Notifikasi absensi bermasalah.
- Notifikasi jadwal berubah.

Acceptance criteria:

- Pengguna hanya menerima pengumuman yang relevan.
- Pengumuman dapat dijadwalkan.
- Pengumuman dapat diarsip.

### 9.20 Import dan Export

Deskripsi:
Mempercepat migrasi data dan laporan.

Fitur import:

- Siswa.
- Guru.
- Rombel.
- Mapel.
- Pengampu.
- Nilai.

Fitur export:

- Data siswa.
- Data guru.
- Rombel.
- Jadwal.
- Absensi.
- Nilai.
- Rapor.

Format:

- XLSX.
- CSV.
- PDF untuk laporan final.

Acceptance criteria:

- Import memiliki validasi dan preview error.
- Baris gagal tidak membatalkan seluruh import jika mode partial dipilih.
- Export mengikuti filter aktif.

### 9.21 Dashboard dan Laporan

Dashboard admin:

- Jumlah siswa aktif.
- Jumlah guru aktif.
- Jumlah rombel.
- Jumlah mapel.
- Status pengisian nilai.
- Rekap absensi hari ini.

Dashboard guru:

- Jadwal hari ini.
- Kelas yang diajar.
- Tugas pengisian nilai.
- Absensi belum diisi.

Dashboard wali kelas:

- Siswa rombel.
- Siswa dengan absensi bermasalah.
- Status nilai per mapel.
- Catatan siswa.

Dashboard kepala sekolah:

- Ringkasan sekolah.
- Tren absensi.
- Progres rapor.
- Beban mengajar guru.
- Distribusi nilai.

Laporan:

- Daftar siswa.
- Daftar guru.
- Absensi semester.
- Nilai per mapel.
- Nilai per siswa.
- Rapor.
- Status pengisian nilai.
- Jadwal.
- PKL SMK.

Acceptance criteria:

- Dashboard menampilkan data sesuai semester aktif.
- Laporan dapat difilter dan diekspor.
- Data kepala sekolah bersifat agregat dan dapat ditelusuri.

## 10. User Story Utama

### 10.1 Admin Sekolah

- Sebagai admin, saya ingin membuat tahun ajaran dan semester aktif agar semua modul memakai periode yang benar.
- Sebagai admin, saya ingin mengimpor data siswa dari spreadsheet agar setup awal lebih cepat.
- Sebagai admin, saya ingin membuat rombel dan memasukkan siswa agar jadwal dan absensi dapat berjalan.
- Sebagai admin, saya ingin menugaskan guru ke mapel dan rombel agar guru dapat mengisi nilai.
- Sebagai admin, saya ingin melihat progres pengisian rapor agar dapat mengingatkan guru yang belum selesai.

### 10.2 Guru

- Sebagai guru, saya ingin melihat jadwal hari ini agar tahu kelas yang harus diajar.
- Sebagai guru, saya ingin mengisi absensi dengan cepat agar tidak mengganggu waktu mengajar.
- Sebagai guru, saya ingin membuat komponen nilai agar penilaian sesuai metode saya.
- Sebagai guru, saya ingin mengimpor nilai agar input massal lebih efisien.
- Sebagai guru, saya ingin submit nilai agar wali kelas tahu nilai sudah final.

### 10.3 Wali Kelas

- Sebagai wali kelas, saya ingin melihat rekap nilai semua mapel agar dapat memvalidasi rapor.
- Sebagai wali kelas, saya ingin melihat siswa dengan absensi bermasalah agar dapat melakukan tindak lanjut.
- Sebagai wali kelas, saya ingin mengisi catatan rapor agar rapor memiliki konteks personal.
- Sebagai wali kelas, saya ingin mencetak rapor agar dapat dibagikan ke siswa/orang tua.

### 10.4 Siswa

- Sebagai siswa, saya ingin melihat jadwal saya agar dapat mempersiapkan pelajaran.
- Sebagai siswa, saya ingin melihat absensi saya agar tahu status kehadiran.
- Sebagai siswa, saya ingin melihat nilai yang sudah dipublikasikan agar tahu perkembangan belajar.
- Sebagai siswa SMK, saya ingin mengisi jurnal PKL agar pembimbing dapat memantau kegiatan saya.

### 10.5 Orang Tua

- Sebagai orang tua, saya ingin melihat absensi anak agar dapat memantau kedisiplinan.
- Sebagai orang tua, saya ingin melihat rapor anak agar mengetahui perkembangan akademik.
- Sebagai orang tua, saya ingin menerima pengumuman penting agar tidak tertinggal informasi sekolah.

### 10.6 Kepala Sekolah

- Sebagai kepala sekolah, saya ingin melihat ringkasan absensi agar dapat memantau kedisiplinan sekolah.
- Sebagai kepala sekolah, saya ingin melihat progres pengisian nilai agar rapor selesai tepat waktu.
- Sebagai kepala sekolah, saya ingin melihat distribusi nilai agar dapat memantau mutu pembelajaran.

## 11. Model Data Konseptual

### 11.1 Entitas Inti

- schools
- users
- roles
- permissions
- academic_years
- semesters
- students
- guardians
- teachers
- staff
- grades
- departments
- expertise_programs
- concentrations
- classrooms
- study_groups
- study_group_students
- subjects
- teaching_assignments
- schedule_slots
- schedules
- attendance_sessions
- attendance_records
- assessment_components
- assessment_scores
- final_scores
- report_cards
- report_card_items
- extracurriculars
- extracurricular_members
- counseling_records
- achievements
- violations
- announcements
- audit_logs

### 11.2 Entitas Khusus SMK

- industry_partners
- internship_periods
- internship_placements
- internship_journals
- internship_assessments
- competencies
- competency_elements
- student_competencies
- certifications

### 11.3 Relasi Penting

- school memiliki banyak users, students, teachers, academic_years.
- academic_year memiliki banyak semesters.
- semester memiliki banyak study_groups, schedules, attendance_sessions, assessment_components.
- student masuk ke study_group melalui study_group_students.
- teacher mengajar subject di study_group melalui teaching_assignments.
- schedule terkait teaching_assignment.
- attendance_session terkait schedule atau study_group.
- attendance_record terkait attendance_session dan student.
- assessment_component terkait teaching_assignment.
- assessment_score terkait assessment_component dan student.
- report_card terkait student, study_group, semester.
- report_card_item terkait report_card dan subject.
- internship_placement terkait student, industry_partner, teacher pembimbing, dan periode.

## 12. Rancangan Status Data

### 12.1 Status Siswa

- active
- graduated
- transferred_in
- transferred_out
- dropped_out
- inactive

### 12.2 Status Semester

- draft
- active
- locked
- archived

### 12.3 Status Nilai

- draft
- submitted
- approved
- locked
- returned

### 12.4 Status Rapor

- draft
- generated
- validated_by_homeroom
- approved
- locked
- published

### 12.5 Status PKL

- planned
- active
- completed
- cancelled

## 13. Workflow Utama

### 13.1 Setup Awal Sekolah

1. Super admin membuat sekolah.
2. Admin sekolah melengkapi profil sekolah.
3. Admin membuat tahun ajaran dan semester.
4. Admin mengimpor siswa dan guru.
5. Admin membuat struktur tingkat, program, konsentrasi, dan rombel.
6. Admin memasukkan siswa ke rombel.
7. Admin membuat mapel.
8. Admin menugaskan guru pengampu.
9. Admin membuat jadwal.
10. Sistem siap untuk absensi dan nilai.

### 13.2 Pengisian Absensi Harian

1. Guru login.
2. Guru melihat jadwal hari ini.
3. Guru membuka kelas.
4. Sistem menampilkan daftar siswa.
5. Guru mengisi status kehadiran.
6. Guru menyimpan.
7. Wali kelas dapat melihat rekap.

### 13.3 Pengisian Nilai

1. Guru membuka kelas dan mapel.
2. Guru membuat komponen penilaian.
3. Guru mengisi nilai.
4. Sistem menghitung nilai akhir.
5. Guru submit.
6. Wali kelas/admin memantau kelengkapan.
7. Nilai dikunci saat rapor final.

### 13.4 Penerbitan Rapor

1. Semua guru submit nilai.
2. Wali kelas memeriksa nilai dan absensi.
3. Wali kelas mengisi catatan.
4. Admin generate rapor.
5. Kepala sekolah/admin validasi.
6. Rapor dikunci.
7. Rapor dipublikasikan.
8. Siswa/orang tua dapat melihat atau mengunduh.

### 13.5 Kenaikan Kelas

1. Admin memilih tahun ajaran baru.
2. Admin memilih rombel sumber.
3. Sistem menampilkan siswa aktif.
4. Admin menentukan hasil: naik, tinggal, mutasi, lulus.
5. Admin memilih rombel tujuan.
6. Sistem membuat enrollment baru.
7. Histori lama tetap tersimpan.

### 13.6 PKL SMK

1. Koordinator PKL membuat periode PKL.
2. Koordinator menambahkan mitra industri.
3. Koordinator menempatkan siswa.
4. Sistem menetapkan pembimbing sekolah.
5. Siswa mengisi jurnal.
6. Pembimbing memvalidasi jurnal.
7. Industri/sekolah memberikan penilaian.
8. Nilai PKL masuk rekap siswa.

## 14. Kebutuhan Non-Fungsional

### 14.1 Keamanan

- Password harus di-hash.
- Role dan permission wajib diterapkan di backend.
- CSRF protection aktif.
- Rate limiting untuk login.
- Audit log untuk perubahan nilai, rapor, user, role, dan data siswa.
- Data sensitif tidak boleh muncul di log aplikasi.
- File upload harus divalidasi tipe dan ukuran.
- Session timeout dapat dikonfigurasi.

### 14.2 Privasi Data

- Data siswa hanya dapat diakses pengguna berwenang.
- Orang tua hanya dapat melihat anak yang terhubung.
- Catatan BK bersifat terbatas.
- Export data harus mengikuti permission.
- Aktivitas export data sensitif masuk audit log.

### 14.3 Performa

Target awal:

- Dashboard utama dimuat kurang dari 3 detik untuk 2.000 siswa.
- Pencarian siswa kurang dari 2 detik.
- Export data besar diproses dengan queue.
- Generate rapor massal menggunakan background job.

### 14.4 Ketersediaan

- Sistem harus memiliki halaman health check.
- Backup database terjadwal direkomendasikan.
- Error aplikasi harus tercatat dengan konteks cukup.

### 14.5 Skalabilitas

- Desain database harus siap untuk multi sekolah.
- Query harus selalu memfilter school_id pada mode multi tenant.
- Modul besar seperti rapor dan export harus memakai queue.

### 14.6 Aksesibilitas

- UI dapat digunakan dengan keyboard.
- Kontras teks memadai.
- Form memiliki label jelas.
- Error validation tampil dekat field terkait.

### 14.7 Kompatibilitas

- Browser modern: Chrome, Edge, Firefox.
- Tampilan responsif untuk desktop, tablet, dan mobile.
- Mobile digunakan terutama untuk siswa, orang tua, dan input cepat guru.

## 15. Role dan Permission Matrix

| Modul | Super Admin | Admin Sekolah | Kepala Sekolah | Guru | Wali Kelas | BK | Siswa | Orang Tua | Koordinator PKL |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| Profil sekolah | CRUD | CRUD | Read | Read | Read | Read | Read terbatas | Read terbatas | Read |
| Tahun ajaran | CRUD | CRUD | Read | Read | Read | Read | Read | Read | Read |
| Siswa | CRUD | CRUD | Read | Read terbatas | Read rombel | Read khusus | Read diri | Read anak | Read |
| Guru | CRUD | CRUD | Read | Read diri | Read | Read | - | - | Read |
| Rombel | CRUD | CRUD | Read | Read terkait | Read rombel | Read | Read terkait | Read anak | Read |
| Jadwal | CRUD | CRUD | Read | Read terkait | Read rombel | Read | Read diri | Read anak | Read |
| Absensi | CRUD | CRUD | Read | Create terkait | Read/update rombel | Read | Read diri | Read anak | Read |
| Nilai | CRUD | CRUD | Read | CRUD terkait | Read rombel | Read terbatas | Read published | Read published | Read |
| Rapor | CRUD | CRUD | Approve | Read terkait | Validate | Read terbatas | Read published | Read published | Read |
| BK | CRUD | Read terbatas | Read terbatas | - | Read terbatas | CRUD | - | - | - |
| PKL | CRUD | CRUD | Read | Read pembimbing | Read | - | Read/update jurnal | Read anak | CRUD |
| Audit log | CRUD | Read | Read | - | - | - | - | - | - |

## 16. Kebutuhan UI/UX

### 16.1 Prinsip Tampilan

- Antarmuka harus padat, jelas, dan operasional.
- Dashboard menampilkan tindakan yang perlu dilakukan, bukan hanya angka.
- Tabel harus mendukung pencarian, filter, sort, pagination, dan aksi massal.
- Form panjang harus dibagi menjadi beberapa section.
- Input nilai dan absensi harus minim klik.
- Status harus jelas dengan badge atau indikator.

### 16.2 Navigasi Utama

Menu admin:

- Dashboard.
- Master Data.
- Akademik.
- Jadwal.
- Absensi.
- Penilaian.
- Rapor.
- BK.
- PKL.
- Laporan.
- Pengaturan.

Menu guru:

- Dashboard.
- Jadwal Saya.
- Kelas Saya.
- Absensi.
- Nilai.
- Pengumuman.

Menu siswa:

- Dashboard.
- Jadwal.
- Absensi.
- Nilai.
- Rapor.
- PKL, jika SMK.
- Pengumuman.

### 16.3 Halaman Prioritas MVP

- Login.
- Dashboard admin.
- Daftar siswa.
- Detail siswa.
- Daftar guru.
- Daftar rombel.
- Detail rombel.
- Daftar mapel.
- Pengampu mapel.
- Jadwal rombel.
- Input absensi.
- Input nilai.
- Progres rapor.
- Preview rapor.

## 17. API Internal

API internal direkomendasikan untuk memisahkan logika data dari UI.

Endpoint awal:

- POST /login
- POST /logout
- GET /me
- GET /academic-years
- GET /semesters
- GET /students
- POST /students
- GET /students/{id}
- PUT /students/{id}
- GET /teachers
- GET /study-groups
- GET /study-groups/{id}/students
- GET /subjects
- GET /teaching-assignments
- GET /schedules
- GET /attendance-sessions
- POST /attendance-sessions
- PUT /attendance-records/{id}
- GET /assessment-components
- POST /assessment-components
- PUT /assessment-scores/{id}
- GET /report-cards
- POST /report-cards/generate

Catatan:
Jika frontend tetap server-rendered Blade, API dapat dimulai sebagai route web/controller biasa. Namun service layer sebaiknya tetap dipisah agar migrasi ke API lebih mudah.

## 18. Arsitektur Teknis yang Direkomendasikan

### 18.1 Backend

- Laravel 12.
- Eloquent ORM.
- Form Request untuk validasi.
- Policy/Gate untuk otorisasi.
- Queue untuk export, import, dan generate PDF massal.
- Event untuk audit log dan notifikasi.
- Service class untuk domain kompleks seperti rapor, kenaikan kelas, dan PKL.

### 18.2 Frontend

Pilihan 1, cepat dan stabil:

- Blade.
- Tailwind CSS.
- Alpine.js opsional.
- Komponen Blade untuk form, table, badge, modal.

Pilihan 2, lebih modern:

- Inertia.js.
- Vue atau React.
- Laravel tetap sebagai backend utama.

Rekomendasi awal:
Gunakan Blade atau Filament untuk mempercepat panel admin. Jika produk akan memiliki portal siswa/orang tua yang kaya interaksi, pertimbangkan Inertia pada fase berikutnya.

### 18.3 Database

Development:

- SQLite cukup untuk awal.

Production:

- MySQL/MariaDB atau PostgreSQL.

Catatan desain:

- Gunakan foreign key.
- Gunakan soft delete pada data master penting.
- Gunakan unique index berbasis school_id.
- Gunakan indexed columns untuk pencarian NIS, NISN, nama, semester, rombel, guru.

### 18.4 Paket yang Direkomendasikan

- spatie/laravel-permission untuk role dan permission.
- maatwebsite/excel untuk import/export XLSX.
- barryvdh/laravel-dompdf atau spatie/browsershot untuk PDF rapor.
- laravel/sanctum jika API token dibutuhkan.
- Laravel Pint untuk formatting.

## 19. Data Migration dan Import Awal

Template import:

### 19.1 Siswa

Kolom:

- nis
- nisn
- name
- gender
- birth_place
- birth_date
- religion
- address
- phone
- email
- father_name
- mother_name
- guardian_name
- guardian_phone
- entry_year

### 19.2 Guru

Kolom:

- employee_number
- nuptk
- name
- gender
- email
- phone
- employment_status
- expertise

### 19.3 Rombel

Kolom:

- academic_year
- semester
- grade_level
- program
- concentration
- name
- homeroom_teacher_email
- capacity

### 19.4 Pengampu

Kolom:

- academic_year
- semester
- study_group
- subject_code
- teacher_email
- weekly_hours

### 19.5 Nilai

Kolom:

- academic_year
- semester
- study_group
- subject_code
- component_code
- nis
- score
- note

## 20. Validasi Bisnis Penting

- Satu sekolah tidak boleh memiliki dua semester aktif.
- Siswa aktif harus punya enrollment rombel untuk mengikuti absensi/nilai.
- Guru tidak bisa input nilai tanpa teaching assignment aktif.
- Jadwal tidak boleh bentrok untuk guru, rombel, dan ruang.
- Rapor tidak bisa dipublikasikan jika nilai wajib belum lengkap.
- Data semester locked tidak bisa diedit tanpa permission khusus.
- Kenaikan kelas harus membuat enrollment baru.
- Soft delete tidak boleh menghapus histori akademik.
- Perubahan nilai locked wajib punya alasan.

## 21. Audit Log

Aktivitas yang wajib masuk audit:

- Login gagal berulang.
- Perubahan role/permission.
- Pembuatan dan perubahan user.
- Import data.
- Export data sensitif.
- Perubahan data siswa.
- Perubahan enrollment rombel.
- Perubahan jadwal.
- Perubahan absensi setelah tanggal input.
- Perubahan nilai.
- Submit, approve, lock, publish rapor.
- Kenaikan kelas.
- Mutasi siswa.
- Perubahan catatan BK.

Data audit:

- user_id.
- school_id.
- action.
- entity_type.
- entity_id.
- old_values.
- new_values.
- ip_address.
- user_agent.
- created_at.

## 22. Reporting Detail

### 22.1 Laporan Akademik

- Rekap nilai per rombel.
- Rekap nilai per mapel.
- Rekap nilai per siswa.
- Distribusi nilai.
- Siswa di bawah KKTP.
- Progres pengisian nilai.
- Rapor semester.

### 22.2 Laporan Kehadiran

- Absensi harian.
- Absensi per mapel.
- Rekap siswa sering alpa.
- Rekap keterlambatan.
- Kehadiran per rombel.
- Kehadiran per bulan.

### 22.3 Laporan Operasional

- Jumlah siswa aktif.
- Jumlah guru aktif.
- Beban mengajar guru.
- Jadwal ruang.
- Daftar rombel.
- Data mutasi.

### 22.4 Laporan SMK

- Daftar mitra industri.
- Penempatan PKL.
- Status jurnal PKL.
- Nilai PKL.
- Sertifikasi siswa.
- Pencapaian kompetensi.

## 23. Metrik Keberhasilan

### 23.1 Metrik Produk

- 90 persen guru aktif mengisi absensi melalui sistem dalam 1 bulan.
- 90 persen nilai semester masuk sebelum batas waktu.
- Rapor dapat digenerate tanpa rekap manual spreadsheet.
- Admin dapat menyelesaikan setup awal master data dalam kurang dari 3 hari kerja.
- Wali kelas dapat melihat rekap lengkap siswa dari satu halaman.

### 23.2 Metrik Operasional

- Waktu pembuatan rekap absensi turun minimal 70 persen.
- Waktu penyusunan rapor turun minimal 50 persen.
- Jumlah koreksi nilai setelah publikasi turun dari semester ke semester.
- Jumlah data duplikat siswa/guru mendekati nol.

### 23.3 Metrik Teknis

- Error rate halaman utama kurang dari 1 persen.
- P95 response time halaman dashboard kurang dari 3 detik.
- Backup database sukses harian.
- Tidak ada akses data lintas role yang tidak sah dalam audit keamanan.

## 24. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
| --- | --- | --- |
| Data awal sekolah berantakan | Setup lambat | Template import, validasi, preview error |
| Guru enggan input sistem | Adopsi rendah | UI input cepat, pelatihan, dashboard tugas |
| Format rapor berbeda antar sekolah | Rework tinggi | Template rapor configurable |
| Hak akses bocor | Risiko privasi | RBAC, policy, audit log, test otorisasi |
| Data histori rusak saat naik kelas | Laporan salah | Enrollment per semester, bukan update kelas langsung |
| Generate rapor massal lambat | Operasional terganggu | Queue dan cache hasil PDF |
| Kebutuhan SMK melebar | Scope creep | Pisahkan modul SMK fase 3 |
| Git/repo lokal tidak valid | Kolaborasi terganggu | Perbaiki repository Git sebelum kerja tim intensif |

## 25. Roadmap

### 25.1 Sprint 0: Fondasi Proyek

Durasi: 1-2 minggu

Deliverable:

- Setup repository Git valid.
- Update README proyek.
- Konfigurasi environment.
- Auth scaffolding.
- Role dan permission.
- Layout dashboard dasar.
- Coding standard dan test baseline.

### 25.2 Sprint 1: Master Akademik

Durasi: 2 minggu

Deliverable:

- Profil sekolah.
- Tahun ajaran.
- Semester.
- Siswa.
- Guru.
- Tingkat.
- Rombel.
- Mapel.

### 25.3 Sprint 2: Enrollment dan Jadwal

Durasi: 2 minggu

Deliverable:

- Siswa masuk rombel.
- Pengampu mapel.
- Jadwal pelajaran.
- Deteksi bentrok.
- Tampilan jadwal guru/siswa.

### 25.4 Sprint 3: Absensi

Durasi: 2 minggu

Deliverable:

- Absensi per jadwal.
- Absensi harian.
- Rekap absensi.
- Koreksi absensi dengan audit.

### 25.5 Sprint 4: Penilaian

Durasi: 2-3 minggu

Deliverable:

- Komponen nilai.
- Input nilai.
- Import nilai.
- Nilai akhir.
- Status submit/approve.

### 25.6 Sprint 5: Rapor

Durasi: 2-3 minggu

Deliverable:

- Generate rapor.
- Preview rapor.
- PDF rapor.
- Validasi dan publish.
- Portal siswa untuk rapor.

### 25.7 Sprint 6: Laporan dan Hardening

Durasi: 2 minggu

Deliverable:

- Dashboard kepala sekolah.
- Laporan operasional.
- Audit log lengkap.
- Optimasi query.
- UAT.

### 25.8 Fase 2

Deliverable:

- Kenaikan kelas.
- Mutasi.
- BK.
- Ekstrakurikuler.
- Portal orang tua.
- Notifikasi.

### 25.9 Fase 3

Deliverable:

- PKL SMK.
- Mitra industri.
- Kompetensi.
- Sertifikasi.
- Multi sekolah.
- Integrasi tambahan.

## 26. MVP Definition of Done

MVP dianggap selesai jika:

- Admin dapat setup sekolah dari tahun ajaran sampai jadwal.
- Guru dapat mengisi absensi dan nilai.
- Wali kelas dapat memantau kelengkapan nilai.
- Admin dapat generate rapor PDF.
- Siswa dapat melihat jadwal, nilai published, dan rapor.
- Role dan permission berjalan.
- Data semester lama tetap dapat dibaca.
- Perubahan nilai dan rapor masuk audit log.
- Test utama untuk otorisasi dan workflow akademik tersedia.

## 27. Acceptance Test Tingkat Sistem

### 27.1 Skenario Setup

Given admin sekolah login  
When admin membuat tahun ajaran, semester, siswa, guru, rombel, mapel, pengampu, dan jadwal  
Then guru dapat melihat jadwal dan siswa dapat melihat jadwalnya

### 27.2 Skenario Absensi

Given guru memiliki jadwal mengajar hari ini  
When guru mengisi absensi siswa  
Then wali kelas melihat rekap kehadiran siswa pada rombel terkait

### 27.3 Skenario Nilai

Given guru memiliki pengampu aktif  
When guru membuat komponen nilai dan mengisi nilai siswa  
Then sistem menghitung nilai akhir dan menampilkan status pengisian

### 27.4 Skenario Rapor

Given seluruh nilai wajib sudah submitted  
When wali kelas melakukan validasi dan admin generate rapor  
Then siswa dapat melihat rapor setelah dipublikasikan

### 27.5 Skenario Otorisasi

Given siswa A login  
When siswa A mencoba membuka rapor siswa B  
Then sistem menolak akses

### 27.6 Skenario Histori

Given siswa berada di rombel X pada semester ganjil  
When siswa naik ke rombel XI pada tahun ajaran berikutnya  
Then histori rapor dan absensi rombel X tetap tersedia

## 28. Backlog Epik

### Epic 1: Authentication and Access Control

- Install auth scaffolding.
- Tambah role dan permission.
- Buat seed role default.
- Buat policy utama.
- Buat middleware school context.

### Epic 2: Academic Master Data

- CRUD tahun ajaran.
- CRUD semester.
- CRUD siswa.
- CRUD guru.
- CRUD rombel.
- CRUD mapel.
- Import/export master data.

### Epic 3: Teaching Operations

- CRUD pengampu.
- CRUD jadwal.
- Deteksi bentrok.
- Jadwal per guru.
- Jadwal per siswa.

### Epic 4: Attendance

- Buat sesi absensi.
- Input absensi.
- Koreksi absensi.
- Rekap absensi.
- Export absensi.

### Epic 5: Assessment

- CRUD komponen nilai.
- Input nilai.
- Import nilai.
- Hitung nilai akhir.
- Submit dan approve nilai.

### Epic 6: Report Card

- Generate rapor.
- Preview rapor.
- PDF rapor.
- Workflow validasi.
- Publish rapor.

### Epic 7: SMK Extension

- Master mitra industri.
- Periode PKL.
- Penempatan PKL.
- Jurnal PKL.
- Penilaian PKL.
- Kompetensi dan sertifikasi.

### Epic 8: Reporting and Analytics

- Dashboard admin.
- Dashboard guru.
- Dashboard wali kelas.
- Dashboard kepala sekolah.
- Laporan absensi.
- Laporan nilai.

## 29. Rekomendasi Implementasi Awal di Repo Ini

Kondisi repo saat PRD ini dibuat:

- Laravel 12 sudah tersedia.
- Route aplikasi masih route bawaan.
- Model domain SIAKAD belum ada.
- Migrasi domain SIAKAD belum ada.
- README masih bawaan Laravel.
- `.git` ada tetapi Git CLI tidak mengenali repo sebagai repository valid.

Urutan implementasi yang disarankan:

1. Perbaiki atau inisialisasi ulang Git repository.
2. Update README menjadi README proyek SIAKAD.
3. Install auth scaffolding.
4. Install role/permission.
5. Buat migrasi domain akademik inti.
6. Buat seed data demo SMA dan SMK.
7. Buat dashboard admin sederhana.
8. Buat CRUD master data.
9. Lanjut ke jadwal, absensi, nilai, dan rapor.

## 30. Referensi Domain

Referensi domain pendidikan yang digunakan untuk menyusun PRD:

- Dapodik menampilkan domain data pokok seperti data sekolah, peserta didik, rombel, guru, pegawai, sarpras, progres data, dan semester.
- Struktur sistem harus menjaga kompatibilitas konseptual dengan domain tersebut, meskipun produk ini fokus pada operasional internal sekolah.
- Kebutuhan SMA dan SMK dipisahkan melalui konfigurasi jenjang, program, konsentrasi, mapel, dan modul SMK tambahan.

## 31. Pertanyaan Terbuka

- Apakah target awal hanya satu sekolah atau multi sekolah?
- Apakah sekolah memakai format rapor Kurikulum Merdeka penuh, format internal, atau harus configurable?
- Apakah nilai memakai bobot per komponen atau rata-rata sederhana?
- Apakah absensi utama per hari, per mapel, atau keduanya?
- Apakah portal orang tua masuk MVP atau fase 2?
- Apakah SMK dan SMA akan dipakai dalam satu instalasi yang sama?
- Apakah sistem perlu integrasi dengan pembayaran sekolah?
- Apakah data awal sudah tersedia dalam spreadsheet?
- Apakah deployment target shared hosting, VPS, atau cloud managed?

## 32. Lampiran: Contoh Struktur Menu

Admin sekolah:

- Dashboard
- Sekolah
  - Profil
  - Tahun Ajaran
  - Semester
- Master Data
  - Siswa
  - Guru
  - Pegawai
  - Program/Konsentrasi
  - Rombel
  - Mata Pelajaran
  - Ruang
- Akademik
  - Pengampu
  - Jadwal
  - Absensi
  - Penilaian
  - Rapor
  - Kenaikan Kelas
- SMK
  - Mitra Industri
  - PKL
  - Kompetensi
  - Sertifikasi
- Kesiswaan
  - BK
  - Prestasi
  - Pelanggaran
  - Ekstrakurikuler
- Laporan
- Pengumuman
- Pengaturan

Guru:

- Dashboard
- Jadwal Saya
- Kelas Saya
- Absensi
- Nilai
- Pengumuman

Siswa:

- Dashboard
- Jadwal
- Absensi
- Nilai
- Rapor
- PKL
- Pengumuman

Orang tua:

- Dashboard
- Kehadiran Anak
- Nilai Anak
- Rapor Anak
- Pengumuman

## 33. Lampiran: Prioritas Modul

Prioritas P0:

- Auth dan role.
- Tahun ajaran dan semester.
- Siswa.
- Guru.
- Rombel.
- Mapel.
- Pengampu.
- Jadwal.
- Absensi.
- Nilai.
- Rapor.

Prioritas P1:

- Import/export.
- Dashboard kepala sekolah.
- Kenaikan kelas.
- Mutasi.
- Portal siswa.
- Audit log lengkap.

Prioritas P2:

- Portal orang tua.
- BK.
- Ekstrakurikuler.
- PKL SMK.
- Kompetensi.
- Notifikasi.

Prioritas P3:

- Pembayaran.
- PPDB.
- Perpustakaan.
- LMS ringan.
- Multi tenant penuh.

## 34. Lampiran: Contoh Definition of Ready untuk Story

Sebuah user story siap dikerjakan jika:

- Role pengguna jelas.
- Data input dan output jelas.
- Acceptance criteria sudah ditulis.
- Permission sudah ditentukan.
- Dampak ke audit log sudah diketahui.
- Relasi dengan semester/tahun ajaran sudah jelas.
- Desain UI dasar sudah tersedia jika story menyentuh frontend.

## 35. Lampiran: Contoh Definition of Done untuk Story

Sebuah user story selesai jika:

- Fitur berjalan sesuai acceptance criteria.
- Validasi backend tersedia.
- Permission diuji.
- UI menampilkan state loading, empty, error, dan success jika relevan.
- Test penting tersedia.
- Tidak ada query lintas sekolah tanpa filter school_id pada mode multi sekolah.
- Dokumentasi singkat diperbarui jika ada perubahan perilaku.

