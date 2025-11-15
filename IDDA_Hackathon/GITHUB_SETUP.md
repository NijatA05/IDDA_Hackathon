# GitHub Setup - JSON Storage

## ✅ JSON Fayllar GitHub-a əlavə ediləcək

JSON fayllar `storage/app/json/` directory-dədir və GitHub-a commit edilə bilər.

## ⚠️ Mühüm: Database Connection

Hazırda Laravel **session** və **cache** üçün database istifadə edir. JSON storage tam işləməsi üçün bunları **file** driver-ə dəyişdirmək lazımdır.

## Konfiqurasiya Dəyişiklikləri

### 1. Session Driver-ı File-ə dəyişdirin

`.env` faylında:
```env
SESSION_DRIVER=file
```

Və ya `config/session.php`-də:
```php
'driver' => env('SESSION_DRIVER', 'file'),
```

### 2. Cache Store-u File-ə dəyişdirin

`.env` faylında:
```env
CACHE_STORE=file
```

Və ya `config/cache.php`-də:
```php
'default' => env('CACHE_STORE', 'file'),
```

## Database Lazım Olmayacaq

Bu dəyişikliklərdən sonra:
- ✅ Session fayllarda saxlanılacaq (`storage/framework/sessions/`)
- ✅ Cache fayllarda saxlanılacaq (`storage/framework/cache/data/`)
- ✅ JSON məlumatlar `storage/app/json/`-də olacaq
- ❌ Database lazım olmayacaq

## GitHub-a Commit

JSON faylları commit edin:
```bash
git add storage/app/json/
git commit -m "Add JSON storage files"
git push
```

## Qeyd

`.gitignore` faylında `storage/app/json/` yoxdur, ona görə JSON fayllar commit ediləcək.

