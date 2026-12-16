# Catatan Deployment Local Preview Galeri Sekolah

Tanggal pemeriksaan: 17 Desember 2026  
Repository: `djolung-Git/-clone-galeri`  
Branch aplikasi: `feature/phase-2-identity-catalog`  
Branch workflow runner: `ops/gh-runner-validation`

## Ringkasan status

**Status: preview persisten aktif.**

**Build, migrasi, layanan persisten, dan verifikasi lintas-job berhasil.** Run #13 mendeteksi `Linger=yes` serta memulai PostgreSQL dan web sebagai user service systemd. Job kedua pada run #14 membuktikan kedua layanan tetap aktif setelah job setup berakhir, dapat terhubung ke database, dan menerima HTTP 200 melalui loopback serta IP LAN server.

GitHub Actions run #13 (`49867436600`) dan run #14 (`49867836900`) selesai dengan kesimpulan `success`. Kedua unit `galeri-local-postgresql.service` dan `galeri-local-web.service` tercatat `active (running)` dan `enabled`. Run #14 memeriksa layanan pada job kedua setelah job setup pertama selesai; koneksi database menghasilkan `galeri_sekolah_local / galeri_app`, sedangkan permintaan ke `http://127.0.0.1:8080` dan `http://10.22.22.17:8080` masing-masing menghasilkan status **200**.

Tes IP LAN tersebut membuktikan server merespons melalui antarmuka LAN-nya sendiri, dan run #14 membuktikan respons itu tetap tersedia setelah job setup selesai. **Pembukaan URL dari browser laptop/perangkat lain masih perlu dikonfirmasi langsung**, karena jalur jaringan dari perangkat klien belum dites.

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
11. Job verifikasi terpisah mengecek bahwa unit systemd masih aktif setelah job setup selesai, memvalidasi koneksi PostgreSQL dengan role aplikasi, dan menguji HTTP melalui loopback serta alamat LAN server.

## Masalah yang ditemukan dan perbaikannya

| Masalah | Perbaikan |
|---|---|
| Direktori cache/view Laravel tidak ada setelah clone | Workflow membuat direktori writable sebelum Composer/Artisan |
| Migrasi gagal dengan permission denied pada tabel `media` | Migrasi menggunakan role pemilik database; runtime tetap memakai `galeri_app` |
| Download runtime PHP terlalu lama dan checksum sebelumnya keliru | Workflow memverifikasi checksum yang benar dan memakai ulang binary terverifikasi |
| PostgreSQL sementara berpotensi bentrok dengan service persisten | Workflow menyiapkan handoff dari proses `pg_ctl` ke unit systemd user |
| Tidak ada systemd user bus pada run #12 | Run #13 mendeteksi `Linger=yes`; systemd user bus tersedia dan kedua layanan berhasil diaktifkan |

## Bukti verifikasi dari run #12, #13, dan #14

- Semua job run #13 dan #14 berstatus `completed` dengan kesimpulan `success`.
- Composer install, `npm ci`, dan `npm run build` selesai.
- PostgreSQL lokal dapat digunakan; query ke tabel `events`, `albums`, dan `media` dijalankan sebagai role runtime.
- `php artisan route:list --except-vendor` berhasil. Pada pemeriksaan ulang, Laravel melaporkan `Nothing to migrate`, artinya tidak ada migration baru yang tertinggal.
- Run #12: HTTP 200 pada loopback, tetapi systemd user bus belum tersedia.
- Run #13: status linger untuk `ghrunner` adalah `yes`; PostgreSQL dan FrankenPHP tercatat `active (running)` dan `enabled`. HTTP status 200 pada loopback dan IP LAN server.
- Run #14, job kedua yang berjalan setelah job setup: kedua systemd services tetap `active`; query database menghasilkan `galeri_sekolah_local / galeri_app`; HTTP status **200** pada loopback dan **200** pada IP LAN server.
- Run #14 mencetak `Persistent preview survived the setup-job handoff.`

Riwayat run:
- [Run #14 — verify services persist after setup job](https://github.com/djolung-Git/-clone-galeri/actions/runs/49867836900)
- [Run #13 — start persistent services and LAN-interface smoke test](https://github.com/djolung-Git/-clone-galeri/actions/runs/49867436600)
- [Run #12 — initial HTTP smoke test](https://github.com/djolung-Git/-clone-galeri/actions/runs/49864224114)
- [Workflow runner](https://github.com/djolung-Git/-clone-galeri/blob/ops/gh-runner-validation/.github/workflows/runner-validation.yml)

## Akses dari laptop

Preview saat ini berjalan sebagai user service systemd milik `ghrunner`, dan ketahanan layanan setelah job setup selesai telah lulus verifikasi run #14.

Buka dari browser laptop yang berada pada LAN yang sama:

```text
http://10.22.22.17:8080
```

Pemeriksaan dari server sudah menghasilkan HTTP 200 pada alamat tersebut. Langkah yang tersisa adalah memastikan browser laptop dapat menjangkaunya. Jika belum dapat dibuka, periksa firewall host (izin inbound TCP 8080), VLAN/subnet, dan kebijakan jaringan. Jangan mengekspos port preview ini ke internet.

## Batasan dan hal yang belum dikerjakan

- Ini adalah **local preview**, bukan deployment produksi.
- Domain, HTTPS, Cloudflare Tunnel, Nginx produksi, object storage R2, backup, dan hardening produksi belum dikonfigurasi oleh pekerjaan ini.
- `APP_DEBUG=true` hanya untuk preview lokal; jangan gunakan konfigurasi ini untuk layanan publik.
- Akses browser dari laptop lain dan aturan firewall TCP 8080 masih perlu diverifikasi.
- Kebijakan role aplikasi perlu diaudit sebelum dipublikasikan. Ketentuan fungsional yang sudah diputuskan: hanya Admin dan Guru yang dapat login; Admin dan Guru dapat membuat album; siswa/pengunjung melihat album publik tanpa login. Beberapa dokumentasi/konsep lama repository masih menyebut kontribusi siswa, sehingga jangan menganggap otorisasi aplikasi sudah sesuai sebelum diuji dan diselaraskan.
- PHP 8.6.0 pada preview adalah runtime yang tercatat di run #12, bukan keputusan versi runtime produksi. Versi PHP produksi harus mengikuti ADR dan matriks kompatibilitas Laravel/dependensi sebelum deployment.

