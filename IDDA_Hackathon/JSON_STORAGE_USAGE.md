# JSON Storage İstifadə Təlimatı

Bu layihədə database əvəzinə JSON fayllardan istifadə edə bilərsiniz.

## Quraşdırma

JSON storage servisi artıq yaradılıb: `app/Services/JsonStorageService.php`

Storage directory avtomatik yaradılacaq: `storage/app/json/`

## İstifadə Nümunələri

### 1. Controller-də istifadə

```php
<?php

namespace App\Http\Controllers;

use App\Services\JsonStorageService;
use Illuminate\Http\Request;

class ExampleController extends Controller
{
    protected $jsonStorage;

    public function __construct(JsonStorageService $jsonStorage)
    {
        $this->jsonStorage = $jsonStorage;
    }

    // Bütün məlumatları oxumaq
    public function index()
    {
        $users = $this->jsonStorage->all('users');
        return response()->json($users);
    }

    // Yeni məlumat əlavə etmək
    public function store(Request $request)
    {
        $data = $request->only(['name', 'email']);
        $this->jsonStorage->create('users', $data);
        
        return response()->json(['success' => true]);
    }

    // Məlumat tapmaq
    public function show($id)
    {
        $user = $this->jsonStorage->find('users', 'id', $id);
        
        if (!$user) {
            return response()->json(['error' => 'Not found'], 404);
        }
        
        return response()->json($user);
    }

    // Məlumat yeniləmək
    public function update(Request $request, $id)
    {
        $updateData = $request->only(['name', 'email']);
        $success = $this->jsonStorage->update('users', 'id', $id, $updateData);
        
        if (!$success) {
            return response()->json(['error' => 'Not found'], 404);
        }
        
        return response()->json(['success' => true]);
    }

    // Məlumat silmək
    public function destroy($id)
    {
        $success = $this->jsonStorage->delete('users', 'id', $id);
        
        if (!$success) {
            return response()->json(['error' => 'Not found'], 404);
        }
        
        return response()->json(['success' => true]);
    }
}
```

### 2. Birbaşa istifadə

```php
use App\Services\JsonStorageService;

$storage = new JsonStorageService();

// Məlumat oxumaq
$users = $storage->read('users', []); // Default: boş array

// Məlumat yazmaq
$storage->write('users', [
    ['id' => 1, 'name' => 'John', 'email' => 'john@example.com'],
    ['id' => 2, 'name' => 'Jane', 'email' => 'jane@example.com'],
]);

// Element tapmaq
$user = $storage->find('users', 'email', 'john@example.com');

// Yeni element əlavə etmək (ID avtomatik yaradılır)
$storage->create('users', [
    'name' => 'Bob',
    'email' => 'bob@example.com'
]);

// Element yeniləmək
$storage->update('users', 'id', 1, ['name' => 'John Updated']);

// Element silmək
$storage->delete('users', 'id', 1);

// Faylın mövcud olub olmadığını yoxlamaq
if ($storage->exists('users')) {
    // Fayl mövcuddur
}

// Faylı silmək
$storage->deleteFile('users');
```

## Fayl Strukturu

JSON fayllar `storage/app/json/` directory-də saxlanılır.

Nümunə `users.json` faylı:
```json
[
    {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "created_at": "2024-01-01 12:00:00",
        "updated_at": "2024-01-01 12:00:00"
    },
    {
        "id": 2,
        "name": "Jane Doe",
        "email": "jane@example.com",
        "created_at": "2024-01-01 12:00:00",
        "updated_at": "2024-01-01 12:00:00"
    }
]
```

## Üstünlüklər

- ✅ Database quraşdırma lazım deyil
- ✅ Asan istifadə və anlaşılma
- ✅ Məlumatları JSON formatda görmək mümkündür
- ✅ Kiçik layihələr üçün ideal
- ✅ Backup və restore asandır (sadəcə JSON faylları kopyalamaq)

## Məhdudiyyətlər

- ⚠️ Çox böyük məlumatlar üçün uyğun deyil
- ⚠️ Eyni vaxtda çoxlu yazma əməliyyatları performans problemləri yarada bilər
- ⚠️ Mürəkkəb sorğular (JOIN, GROUP BY, və s.) dəstəklənmir

## Tövsiyələr

- Kiçik və orta ölçülü layihələr üçün ideal
- Development və testing üçün çox yaxşıdır
- Production üçün kiçik layihələrdə istifadə edilə bilər
- Böyük layihələr üçün database istifadə etmək daha yaxşıdır

