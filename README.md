# Villa Agency - Drupal Mini Staj Projesi

Bu proje, basit bir mini staj projesi olarak geliştirilmiş bir Drupal 11 web sitesidir.

## 🏠 Proje Hakkında

Villa Agency temasını kullanan bu proje, emlak/villa tanıtım sitesi olarak tasarlanmıştır.

## 🛠️ Gereksinimler

- [DDEV](https://ddev.readthedocs.io/en/stable/) (Docker tabanlı geliştirme ortamı)
- [Docker](https://www.docker.com/)
- [Composer](https://getcomposer.org/) (DDEV içinde otomatik olarak gelir)

## 🚀 Kurulum

Projeyi bilgisayarınıza klonlayıp çalıştırmak için aşağıdaki adımları takip edin:

### 1. Projeyi Klonlayın

```bash
git clone https://github.com/Abd2023/mini_project_drupal.git
cd mini_project_drupal
```

### 2. DDEV'i Başlatın

```bash
ddev start
```

### 3. Composer Bağımlılıklarını Yükleyin

```bash
ddev composer install
```

### 4. Veritabanını İçe Aktarın (Eğer snapshot varsa)

```bash
ddev import-db --file=veritabani.sql.gz
```

### 5. Siteyi Açın

```bash
ddev launch
```

Veya tarayıcınızda şu adresi açın: **https://second-project.ddev.site**

## 📁 Proje Yapısı

```
├── .ddev/              # DDEV yapılandırma dosyaları
├── composer.json       # PHP bağımlılıkları
├── design/             # Tasarım dosyaları
├── scripts/            # Özel PHP scriptleri
├── web/                # Drupal ana dizini (docroot)
│   ├── core/           # Drupal çekirdek dosyaları
│   ├── modules/        # Modüller
│   ├── themes/         # Temalar
│   └── sites/          # Site yapılandırmaları
└── vendor/             # Composer bağımlılıkları
```

## 🔧 Teknik Bilgiler

| Özellik | Değer |
|---------|-------|
| Drupal Sürümü | 11.3 |
| PHP Sürümü | 8.3 |
| Veritabanı | MariaDB 10.11 |
| Web Sunucusu | nginx-fpm |

## 📝 Notlar

- Bu basit bir staj projesidir
- Geliştirme ortamı olarak DDEV kullanılmaktadır
- Proje "Villa Agency" teması üzerine inşa edilmiştir

## 👤 Geliştirici

Mini staj projesi kapsamında geliştirilmiştir.

## 📄 Lisans

GPL-2.0-or-later
