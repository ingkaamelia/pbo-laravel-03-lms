# Panduan Mengambil Screenshot untuk README

Screenshot harus kamu ambil sendiri dari aplikasi yang berjalan di laptopmu. Simpan semuanya di folder
`docs/screenshots/` dengan nama **persis** seperti di tabel, supaya gambarnya otomatis tampil di `README.md` (dan di GitHub).

## Persiapan
1. Jalankan data bersih: `php artisan migrate:fresh --seed`
2. Jalankan server: `php artisan serve`, lalu buka http://127.0.0.1:8000
3. Zoom browser ke **80%** (`Ctrl` + `-`) supaya satu halaman muat dalam satu gambar.

## Cara mengambil
Tekan **Windows + Shift + S**, seret area yang mau diambil, lalu gambar tersalin ke clipboard.
Buka **Paint**, tekan `Ctrl + V`, lalu **File → Save as → PNG** ke folder `docs\screenshots\` dengan nama di bawah.
(Atau tekan **Windows + PrtScn** untuk menyimpan layar penuh ke `Pictures\Screenshots`, lalu pindahkan dan ganti namanya.)

## Daftar screenshot

| Nama file | Login sebagai | Halaman |
|---|---|---|
| `01-login.png` | (belum login) | `/login` |
| `02-dashboard-dosen.png` | `dosen@lms.test` | `/dashboard` |
| `03-katalog-kelas.png` | `dosen@lms.test` | `/courses`, ketik kata di kolom cari lalu klik Filter |
| `04-detail-kelas.png` | `dosen@lms.test` | Buka kelas PBO101 (tampak materi, tugas, pengumuman) |
| `05-form-materi-kuis.png` | `dosen@lms.test` | Edit materi bertipe Kuis (tampak daftar soal) |
| `06-dashboard-mahasiswa.png` | `ingka@lms.test` | `/dashboard` |
| `07-kerjakan-kuis.png` | `ingka@lms.test` | Buka kelas WEB201 → Kuis Dasar Laravel |
| `08-pengumpulan-tugas.png` | `ingka@lms.test` | `/assignments` → Tugas 1: Membuat Class Domain |
| `09-penilaian-tugas.png` | `dosen@lms.test` | Tugas 0: Perkenalan (tampak catatan terlambat dan nilai akhir) |
| `10-laporan-nilai.png` | `dosen@lms.test` | Laporan → Lihat (PBO101) |
| `11-sertifikat.png` | `ingka@lms.test` | Kelas PBO101 → Lihat sertifikat |
| `12-hasil-test.png` | (terminal) | Hasil `php artisan test` ("28+ passed") |

## Setelah semua file ada
```
git add docs/screenshots README.md
git commit -m "docs: tambah screenshot aplikasi"
git push
```
