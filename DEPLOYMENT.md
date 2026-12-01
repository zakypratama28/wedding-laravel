# Deployment — VPS + Cloudflare Tunnel

Target: `https://weddintation.pertamaport.my.id`

## Arsitektur

- VPS Ubuntu 24.04, Docker + Docker Compose.
- `app`: PHP 8.3 + Apache, listen `127.0.0.1:8080`.
- `db`: MySQL 8.4, tanpa port publik.
- cloudflared systemd di host, route ke `http://127.0.0.1:8080`.
- Upload disimpan di bind mount `storage/app/public`.

## 1. Cloudflare Tunnel

- Public hostname: `weddintation.pertamaport.my.id`
- Service: `http://127.0.0.1:8080`
- CNAME ke `<tunnel-id>.cfargotunnel.com`, proxied.
- Tidak memakai Cloudflare Access.
- Port 80/443 tidak perlu dibuka.

## 2. Environment

Salin `.env.production.example` menjadi `.env`, lalu isi:

```env
APP_KEY=base64:...
DB_PASSWORD=...
DB_ROOT_PASSWORD=...
RESEND_API_KEY=re_...
```

`APP_URL` harus `https://weddintation.pertamaport.my.id`.

Email memakai Resend. Verifikasi domain `weddintation.pertamaport.my.id` di dashboard Resend, lalu tambahkan record DNS (MX/TXT/DKIM) yang diberikan ke Cloudflare. Pengirim default:

```env
MAIL_MAILER=resend
MAIL_FROM_ADDRESS="noreply@weddintation.pertamaport.my.id"
MAIL_FROM_NAME="Weddintation"
```

Selama domain belum verified atau kode hanya masuk log, jangan biarkan pendaftaran publik aktif.

## 3. Database dari lokal

Di laptop:

```powershell
C:\wamp64\bin\mysql\mysql9.1.0\bin\mysqldump.exe `
  -u root --skip-comments --no-tablespaces --single-transaction `
  wedding_laravel > wedding_laravel.sql
```

Copy ke VPS, lalu:

```bash
docker compose up -d db
docker compose exec -T db mysql -uroot -p"$MYSQL_ROOT_PASSWORD" \
  -e "CREATE DATABASE IF NOT EXISTS wedding_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
docker compose exec -T db mysql -uroot -p"$MYSQL_ROOT_PASSWORD" wedding_laravel < wedding_laravel.sql
```

## 4. Build dan jalankan

```bash
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan storage:link
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

Upload lokal:

```bash
mkdir -p storage/app/public
# copy isi storage/app/public dari laptop
chown -R 33:33 storage/app/public
```

## 5. Verifikasi

- `https://weddintation.pertamaport.my.id`
- Login admin.
- Data lama muncul.
- Upload foto dan RSVP.
- `9router.pertamaport.my.id` tetap berjalan.
- `.env` tidak bisa diakses.

## Catatan

- Tanpa backup. Export manual sebelum update besar.
- Ganti password admin `admin123` setelah login.
- Cloudflare Tunnel harus mengarah ke `127.0.0.1:8080`, bukan IP publik.
