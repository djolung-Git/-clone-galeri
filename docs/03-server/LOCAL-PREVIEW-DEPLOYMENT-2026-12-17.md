# Catatan Deployment Local Preview Galeri Sekolah

Tanggal pemeriksaan: 17 Desember 2026  
Repository: `djolung-Git/-clone-galeri`  
Branch aplikasi: `feature/phase-2-identity-catalog`  
Branch workflow runner: `ops/gh-runner-validation`

## Ringkasan status

**Build dan HTTP smoke test lokal berhasil. Layanan persisten dan akses dari perangkat LAN lain belum terverifikasi.**

GitHub Actions run #12 (`49864224114`) selesai dengan kesimpulan `success`. Job berhasil menyiapkan dependensi, membangun aset frontend, menyiapkan PostgreSQL privat, menjalankan pemeriksaan migrasi dan route Laravel, lalu menerima HTTP 200 dari `http://127.0.0.1:8080`.

Namun log run #12 secara eksplisit menyatakan `No systemd user bus`. Workflow memakai server sementara untuk smoke test dan menghentikannya saat job selesai. Karena itu, keberhasilan run #12 **tidak boleh dianggap sebagai bukti bahwa situs sudah terus hidup atau sudah dapat diakses dari laptop lain**.

## Lingkungan yang disiapkan

| Komponen | Detail |
|---|---|
| Runner | GitHub Actions self-hosted, Linux x64, user `ghrunner` |
| Service runner | `actions.runner.djolung-Git--clone-galeri.clone-galeri-sekolah.service` |
| Direktori aplikasi | `/home/ghrunner/apps/galeri-sekolah` |
| Runtime PHP | FrankenPHP v1.14.1, PHP CLI 8.6.0 pada run #12 |
| Dependency manager PHP | Composer 2.11.4 |
| Frontend | Node.js 22.24.0 dan npm 10.9.9 |
| Database lokal | PostgreSQL 15, diekstrak di home user runner |
| Database preview | `galeri_sekolah_local` |
| Role runtime aplikasi | `galeri_app` |
| Role migrasi | `galeri_local_admin` |
| Port web preview | TCP 8080 |
| URL yang direncanakan untuk LAN | `http://10.22.22.17:8080` |

Runtime dan data PostgreSQL preview disimpan di area privat milik user runner, bukan dipasang sebagai PostgreSQL sistem. PostgreSQL preview dikonfigurasi hanya mendengarkan `127.0.0.1`; database tidak diekspos langsung ke LAN. Aplikasi mengakses database lewat loopback.

Database preview `galeri_sekolah_local` menggunakan cluster tersendiri di `/home/ghrunner/.local/var/galeri-pgdata`. Database aplikasi lama/produksi tidak digunakan oleh workflow preview ini dan tidak diubah.

File konfigurasi `.env`, kata sandi database, serta Application Key dibuat pada server. File rahasia disimpan dengan permission terbatas dan tidak ditulis ke repository.

## Pekerjaan yang telah dilakukan

1. Repository aplikasi dicheckout dari branch `feature/phase-2-identity-catalog` ke `/home/ghrunner/apps/galeri-sekolah`.
2. Runtime FrankenPHP, PHP CLI, Composer, Node.js, dan npm disiapkan untuk user runner. Pemeriksaan modul PHP memastikan `pdo_pgsql` tersedia.
3. Direktori writable Laravel dibuat sebelum proses Composer dan Artisan, termasuk `storage/framework/views`, `storage/framework/cache/data`, `storage/framework/sessions`, `storage/logs`, dan `bootstrap/cache`.
4. Dependensi Composer dan npm dipasang. Perintah `npm run build` menghasilkan `public/build/manifest.json`.
5. PostgreSQL 15 disiapkan sebagai cluster lokal terisolasi. Database preview dan role runtime dibuat terpisah dari database aplikasi yang sudah ada.
6. Migrasi dijalankan menggunakan role pemilik/migrator `galeri_local_admin`; aplikasi menggunakan role runtime `galeri_app`. Pemisahan ini menyelesaikan kegagalan permission saat pembuatan foreign key.
7. Laravel Application Key dibuat untuk environment lokal, lalu `php artisan route:list --except-vendor` berhasil dijalankan.
8. Caddyfile/FrankenPHP disiapkan untuk menyajikan direktori `public` pada port 8080.
9. Unit user systemd untuk PostgreSQL dan web dibuat di `~/.config/systemd/user/` agar dapat dijalankan sebagai user `ghrunner`.
10. Workflow menggunakan checksum untuk memverifikasi binary FrankenPHP dan menggunakan ulang runtime/cache yang sudah tersedia agar tidak mengunduh ulang file besar pada setiap percobaan.

## Masalah yang ditemukan dan perbaikannya

| Masalah | Perbaikan |
|---|---|
| Direktori cache/view Laravel tidak ada setelah clone | Workflow membuat direktori writable sebelum Composer/Artisan |
| Migrasi gagal dengan permission denied pada tabel `media` | Migrasi menggunakan role pemilik database; runtime tetap memakai `galeri_app` |
| Download runtime PHP terlalu lama dan checksum sebelumnya keliru | Workflow memverifikasi checksum yang benar dan memakai ulang binary terverifikasi |
| PostgreSQL sementara berpotensi bentrok dengan service persisten | Workflow menyiapkan handoff dari proses `pg_ctl` ke unit systemd user |
| Tidak ada systemd user bus pada run #12 | Perlu mengaktifkan linger untuk user `ghrunner`, lalu menjalankan ulang workflow |

## Bukti verifikasi dari run #12

- Semua step job berstatus `completed` dengan kesimpulan `success`.
- Composer install dan `npm ci` selesai.
- `npm run build` selesai dan manifest Vite ditemukan.
- PostgreSQL lokal dapat digunakan; pemeriksaan query untuk tabel `events`, `albums`, dan `media` dijalankan sebagai role runtime.
- `php artisan route:list --except-vendor` berhasil.
- HTTP smoke test ke `127.0.0.1:8080` menghasilkan status **200**.
- Sistem user manager tidak tersedia pada job tersebut; output menyatakan bahwa smoke test memakai proses sementara. Jadi unit systemd belum terbukti aktif setelah job selesai.

Riwayat run:
- [Run #12 — handoff PostgreSQL ke systemd user service](https://github.com/djolung-Git/-clone-galeri/actions/runs/49864224114)
- [Workflow runner](https://github.com/djolung-Git/-clone-galeri/blob/ops/gh-runner-validation/.github/workflows/runner-validation.yml)

## Langkah lanjutan agar preview persisten

Workflow berikutnya akan mencoba mengaktifkan linger menggunakan `sudo -n` (tanpa prompt password), bila runner memang diberi izin sudo yang sesuai. Bila hak tersebut tidak tersedia, administrator root perlu menjalankan satu kali:

```bash
loginctl enable-linger ghrunner
loginctl show-user ghrunner -p Linger
```

Hasil yang diharapkan:

```text
Linger=yes
```

Setelah itu jalankan ulang workflow **Prepare Galeri Sekolah local preview** pada branch `ops/gh-runner-validation`. Verifikasi status unit:

```bash
sudo -u ghrunner systemctl --user status galeri-local-postgresql.service
sudo -u ghrunner systemctl --user status galeri-local-web.service
```

Perintah pemeriksaan unit user systemd perlu dijalankan dalam konteks user session `ghrunner` yang memiliki `XDG_RUNTIME_DIR` dan bus yang benar. Jika dijalankan dari shell root biasa dan gagal menemukan bus, masuk ke sesi user `ghrunner` atau set environment runtime user yang sesuai.

Setelah workflow melaporkan layanan persisten aktif dan HTTP 200, uji dari browser laptop yang berada di LAN yang sama:

```text
http://10.22.22.17:8080
```

Jika tidak dapat dibuka dari laptop, periksa binding port 8080, firewall host, VLAN/subnet, dan kebijakan jaringan. Tes dari runner ke `127.0.0.1` saja tidak membuktikan jalur dari perangkat lain.

## Batasan dan hal yang belum dikerjakan

- Ini adalah **local preview**, bukan deployment produksi.
- Domain, HTTPS, Cloudflare Tunnel, Nginx produksi, object storage R2, backup, dan hardening produksi belum dikonfigurasi oleh pekerjaan ini.
- `APP_DEBUG=true` hanya untuk preview lokal; jangan gunakan konfigurasi ini untuk layanan publik.
- Akses browser dari laptop lain dan aturan firewall TCP 8080 masih perlu diverifikasi.
- Kebijakan role aplikasi perlu diaudit sebelum dipublikasikan. Ketentuan fungsional yang sudah diputuskan: hanya Admin dan Guru yang dapat login; Admin dan Guru dapat membuat album; siswa/pengunjung melihat album publik tanpa login. Beberapa dokumentasi/konsep lama repository masih menyebut kontribusi siswa, sehingga jangan menganggap otorisasi aplikasi sudah sesuai sebelum diuji dan diselaraskan.
- PHP 8.6.0 pada preview adalah runtime yang tercatat di run #12, bukan keputusan versi runtime produksi. Versi PHP produksi harus mengikuti ADR dan matriks kompatibilitas Laravel/dependensi sebelum deployment.

