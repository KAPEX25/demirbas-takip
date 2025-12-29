# Ofis Demirbaş Takip Sistemi

Laravel + Vue + Inertia + Tailwind kullanılarak geliştirilmiş,
ofis içi demirbaşların (bilgisayar, sandalye vb.) takibini ve
kullanıcılara zimmetlenmesini sağlayan bir uygulama.

---

## 🚀 Kullanılan Teknolojiler

- Laravel 12
- Vue 3
- Inertia.js
- Tailwind CSS
- Laravel Fortify (Auth)
- Docker & Laravel Sail
- MySQL
- Redis

---

## ⚙️ Kurulum (Docker / Sail ile)

### 1) Projeyi klonla
```bash
git clone <repo-url>
cd demirbas-takip
```

### 2) PHP bağımlılıklarını kur
```bash
composer install
```

### 3) Ortam dosyasını oluştur
```bash
cp .env.example .env
```

### 4) Application key oluştur
```bash
php artisan key:generate
```

### 5) Sail (Docker) servislerini kur
```bash
php artisan sail:install --with=mysql,redis
```

### 6) Docker container’ları ayağa kaldır
```bash
docker compose up -d
```

> Laravel: http://localhost

### 7) Frontend bağımlılıklarını kur
```bash
npm install
npm run dev
```

### 8) Veritabanını oluştur
```bash
php artisan migrate
```

---

## 🧩 Özellikler

### Kimlik Doğrulama
- Login / Register
- Auth middleware

### Kategoriler
- Kategori ekleme / silme
- Bağlı eşya varsa kategori silinemez

### Eşyalar (Items)
- Kategoriye bağlı eşya ekleme
- Durumlar: available, assigned, broken

### Zimmetleme
- Kullanıcıya zimmetleme
- Teslim alma
- Arızalı eşya zimmetlenemez

---

## 🗃️ Veritabanı Notu

items tablosunda kategori silme kısıtı:

```php
$table->foreignId('category_id')
    ->constrained()
    ->restrictOnDelete();
```

---

## 🛠️ Geliştirme

Yeni route eklendiğinde:
```bash
php artisan wayfinder:generate
```

Laravel komutları (Docker içinden):
```bash
docker compose exec laravel.test php artisan migrate
```

---

## 📄 Lisans
MIT
