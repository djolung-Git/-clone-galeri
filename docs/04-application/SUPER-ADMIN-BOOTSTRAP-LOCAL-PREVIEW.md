# Super Admin Bootstrap for Local Preview

Tanggal: 17 Desember 2026  
Environment: local preview pada server Debian, user runner `ghrunner`

## Tujuan

Membuat akun pertama dengan role `super_admin` untuk mencoba Galeri Sekolah pada preview LAN. Prosedur ini hanya menulis ke database preview:

- Database: `galeri_sekolah_local`
- Database migration/owner login: `galeri_local_admin`
- Runtime application login: `galeri_app`
- Application environment: `local`

Prosedur ini **tidak** membuat akun pada database produksi `galeri_sekolah`.

## Persiapan otomatis

Workflow `Prepare Galeri Sekolah local preview` menjalankan `RolePermissionSeeder` dengan migrator preview setelah migrasi, kemudian memeriksa apakah role dan permission dapat dibaca oleh role aplikasi `galeri_app`.

Seeder membuat katalog role dan permission, bukan akun pengguna. Seeder bersifat idempotent; ia tidak membuat user sintetis.

## Pemeriksaan target dan batas keamanan

Perintah `php artisan account:bootstrap-super-admin --local-preview`:

- Tetap mensyaratkan proses dijalankan oleh root.
- Mensyaratkan Laravel `APP_ENV=local`.
- Mensyaratkan default DB connection `pgsql_migrator`.
- Mensyaratkan PostgreSQL `session_user` dan `current_user` sama-sama `galeri_local_admin`.
- Mensyaratkan nama database persis `galeri_sekolah_local`.
- Memastikan tabel akun, role, permission, dan riwayat audit tersedia.
- Menolak bootstrap bila tabel `users` sudah berisi akun. Gunakan proses administrasi akun yang diaudit untuk akun tambahan; jangan mengulang bootstrap awal.
- Meminta nama dan username, lalu meminta password melalui prompt rahasia. Password tidak menjadi argument command atau ditulis ke shell history.
- Menyimpan password sebagai hash melalui cast model Laravel.
- Membuat status `active`, memberi role `super_admin`, memverifikasi permission `users.create`, serta mencatat initial status dan role-assignment events dalam satu transaksi.

Tanpa flag `--local-preview`, pemeriksaan target produksi yang sudah ada tetap mensyaratkan role `galeri_migrator`, effective role `galeri_owner`, dan database `galeri_sekolah`. Jangan menambahkan flag preview saat bekerja pada produksi.

## Perintah bootstrap preview

Jalankan dari shell root pada server setelah workflow seeding RBAC sukses:

```bash
cd /home/ghrunner/apps/galeri-sekolah

export PATH="/home/ghrunner/.local/bin:$PATH"
export DB_CONNECTION=pgsql_migrator
export DB_MIGRATOR_USERNAME=galeri_local_admin
export DB_MIGRATOR_PASSWORD="$(cat /home/ghrunner/.local/var/galeri-pg-admin-password)"

php artisan account:bootstrap-super-admin --local-preview

unset DB_MIGRATOR_PASSWORD DB_MIGRATOR_USERNAME DB_CONNECTION
```

CLI akan meminta:
1. Nama administrator.
2. Username login.
3. Password dan konfirmasi password secara tersembunyi.
4. Konfirmasi pembuatan akun.

Username 4–32 karakter, lowercase, hanya huruf/angka/titik/underscore/hyphen, harus diawali dan diakhiri huruf atau angka, dan tidak boleh menggunakan nama yang dicadangkan seperti `admin`, `root`, atau `superadmin`. Email bersifat opsional. Login aplikasi menggunakan username dan password, bukan email.

## Status persiapan RBAC

GitHub Actions run #15 sukses menjalankan `RolePermissionSeeder` pada database preview. Hasil query menggunakan koneksi runtime `galeri_app` membuktikan:
- Empat role tersedia: `documentation_editor`, `student`, `super_admin`, dan `teacher`.
- Role `super_admin` memiliki 17 permission.
- Role dan permission dapat dibaca oleh koneksi aplikasi.

Run #15 hanya menyiapkan katalog role/permission. **Akun superadmin belum dibuat oleh workflow tersebut.** Akun dibuat terpisah melalui prompt CLI di bawah, setelah operator mengisi data akun dan password.

[Lihat GitHub Actions run #15](https://github.com/djolung-Git/-clone-galeri/actions/runs/49869243011).

## Verifikasi setelah bootstrap

Output command harus menunjukkan:
- `Super administrator berhasil dibuat.`
- ID user.
- Username.
- Status `active`.
- Role `super_admin`.

Jangan menyalin password ke log, tiket, atau chat. Masuk melalui aplikasi pada:

```text
http://10.22.22.17:8080
```

Pastikan login berhasil dan menu administrasi akun tersedia. Jangan mengubah role dengan SQL langsung.

## Batasan

Prosedur ini hanya untuk local preview. Bootstrap produksi harus dilakukan melalui prosedur produksi terpisah dengan target database dan migrator yang telah diverifikasi. Jangan mengubah database produksi hanya untuk menguji akun preview.
