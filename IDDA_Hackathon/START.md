# BankApp - İşə Salma Təlimatları

## Addım 1: Dependencies Quraşdırma (Bir dəfə)

```bash
cd "/home/nijat/Desktop/IDDA Hackathon/IDDA_Hackathon"

# PHP dependencies
composer install

# Node.js dependencies
npm install
```

## Addım 2: Environment Konfiqurasiyası

```bash
# .env faylı yoxlayın (artıq mövcuddur)
# Əgər yoxdursa:
cp .env.example .env
php artisan key:generate
```

## Addım 3: Database Migration

```bash
# Sessions cədvəli üçün migration (artıq işlədilib)
php artisan migrate
```

## Addım 4: Assets Build (Production üçün)

```bash
# CSS və JS fayllarını build edin
npm run build
```

## Addım 5: Serverləri İşə Salma

### Variant A: Development (İki terminal)

**Terminal 1 - Laravel Server:**
```bash
cd "/home/nijat/Desktop/IDDA Hackathon/IDDA_Hackathon"
php artisan serve
```
Server `http://localhost:8000` ünvanında işləyəcək

**Terminal 2 - Vite Dev Server:**
```bash
cd "/home/nijat/Desktop/IDDA Hackathon/IDDA_Hackathon"
npm run dev
```
Vite dev server CSS və JS dəyişikliklərini avtomatik yeniləyəcək

### Variant B: Production (Bir terminal)

```bash
cd "/home/nijat/Desktop/IDDA Hackathon/IDDA_Hackathon"
npm run build
php artisan serve
```

## Addım 6: Brauzerdə Açma

Brauzerdə açın: **http://localhost:8000**

## Login

- **Email:** istənilən email (məs: test@example.com)
- **Şifrə:** istənilən şifrə (məs: password)

## Qeydlər

- Development modunda hər iki server (Laravel + Vite) işləməlidir
- Production modunda yalnız `npm run build` və `php artisan serve` kifayətdir
- Cache təmizləmək üçün: `php artisan optimize:clear`

