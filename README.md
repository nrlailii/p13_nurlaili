# Docker Command List (Laravel)

## 1) Build & start container

```bash
docker compose up -d --build
```

## 2) Stop container

```bash
docker compose stop
```

## 3) Stop & remove container/network

```bash
docker compose down
```

## 4) Stop & remove + hapus volume database

```bash
docker compose down -v
```

## 5) Lihat status service

```bash
docker compose ps
```

## 6) Lihat log semua service

```bash
docker compose logs -f
```

## 7) Lihat log service tertentu

```bash
docker compose logs -f app
docker compose logs -f nginx
docker compose logs -f mysql
```

## 8) Masuk ke container app

```bash
docker compose exec app bash
```

## 9) Jalankan perintah Artisan

```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app php artisan config:clear
docker compose exec app php artisan cache:clear
```

## 10) Jalankan Composer di container app

```bash
docker compose exec app composer install
docker compose exec app composer update
```

## 11) Cek koneksi ke MySQL container

```bash
docker compose exec mysql mysql -u root -p
```

## 12) Restart service tertentu

```bash
docker compose restart app
docker compose restart nginx
docker compose restart mysql
```

## 13) Rebuild image app saja

```bash

docker compose build app --no-cache
docker compose up -d app
```

## 14) Cleanup image/container yang tidak terpakai

```bash
docker system prune -a
```

## 15) Akses aplikasi

- App: http://localhost:8083
- MySQL host dari komputer: `127.0.0.1`
- MySQL port: `3308`
- DB: `db_laravelpertama`
- User: `edwin`

