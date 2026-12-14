# Panduan GitHub dari Nol (Windows + terminal VS Code)

## A. Buat akun dan repository
1. Daftar di **github.com** (kalau belum punya) dan verifikasi emailnya.
2. Klik **+ → New repository**.
3. **Repository name:** `pbo-laravel-03-lms` (harus persis sesuai format tugas).
4. Pilih **Public**. **Jangan** centang "Add a README", `.gitignore`, atau license (repo harus kosong).
5. Klik **Create repository**. Simpan alamat HTTPS-nya: `https://github.com/<username>/pbo-laravel-03-lms.git`

## B. Perkenalkan dirimu ke Git (sekali saja)
Di terminal VS Code (folder proyek):
```
git config --global user.name "Ingka Amelia"
git config --global user.email "email-github-kamu@contoh.com"
```
Pakai email yang sama dengan akun GitHub-mu.

## C. Hubungkan folder proyek dengan repository
```
git init
git branch -M main
git remote add origin https://github.com/<username>/pbo-laravel-03-lms.git
git status
```
`git status` akan menampilkan file merah (belum di-commit). File `.env` dan folder `vendor` **tidak** muncul karena sudah diabaikan oleh `.gitignore`. Itu memang benar: `.env` berisi pengaturan rahasia.

## D. Commit pertama (Materi 1) dan login GitHub
```
git add composer.json artisan bootstrap config public storage database/seeders .env.example .gitignore .gitattributes .editorconfig phpunit.xml package.json vite.config.ts resources/css resources/js tests/TestCase.php routes/console.php app/Providers
git commit -m "feat(materi-1): inisialisasi project Laravel dan konfigurasi database"
git push -u origin main
```
Saat `git push` pertama, akan terbuka jendela/browser **GitHub login**. Masuk dan klik **Authorize**. Setelah itu push berikutnya tidak meminta login lagi.

## E. Commit tiap materi
Ikuti tabel di `docs/PANDUAN_COMMIT.md`. Polanya selalu sama:
```
git add <file-atau-folder-materi-itu>
git commit -m "feat(materi-N): penjelasan singkat"
git push
```
Aturan jujur: **commit saat kamu benar-benar sudah membaca dan menjalankan bagian itu**, dan sebarkan di beberapa hari (mis. Materi 1-5 hari ini, 6-10 besok, 11-13 lusa, 14 sesudahnya).
Jangan mengubah tanggal commit. Dosen melihat riwayat commit, dan Live Challenge akan membuktikan apakah kamu paham.

## F. Cek hasilnya
- `git log --oneline` menampilkan daftar commit.
- Buka halaman repository di GitHub dan segarkan: file dan riwayat commit harus tampil.

## G. Masalah umum
| Pesan | Solusi |
|---|---|
| `dubious ownership in repository` | `git config --global --add safe.directory C:/laragon/www/pbo-laravel-03-lms` |
| `failed to push some refs` | Repo di GitHub tidak kosong. `git pull origin main --allow-unrelated-histories`, selesaikan, lalu `git push` |
| `Authentication failed` | Ulangi `git push` dan selesaikan login lewat browser |
| `nothing to commit` | File sudah ter-commit, atau path di `git add` salah. Cek `git status` |
| Salah tambah file rahasia | Jangan di-push. Tanya aku dulu sebelum `git push` kalau `.env` sempat masuk `git add` |
