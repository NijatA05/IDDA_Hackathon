<?php

namespace App\Http\Controllers;

use App\Services\JsonStorageService;
use Illuminate\Http\Request;

/**
 * JSON Storage istifadə nümunəsi
 * 
 * Bu controller JSON storage-dan istifadəni göstərir.
 * İstəsəniz bu nümunəni silə və ya öz controller-lərinizdə istifadə edə bilərsiniz.
 */
class ExampleJsonController extends Controller
{
    protected $jsonStorage;

    public function __construct(JsonStorageService $jsonStorage)
    {
        $this->jsonStorage = $jsonStorage;
    }

    /**
     * Bütün istifadəçiləri qaytarır
     */
    public function getUsers()
    {
        $users = $this->jsonStorage->all('users');
        return response()->json($users);
    }

    /**
     * Yeni istifadəçi yaradır
     */
    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
        ]);

        $this->jsonStorage->create('users', [
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return response()->json(['success' => true, 'message' => 'İstifadəçi yaradıldı']);
    }

    /**
     * İstifadəçi tapır
     */
    public function getUser($id)
    {
        $user = $this->jsonStorage->find('users', 'id', (int)$id);
        
        if (!$user) {
            return response()->json(['error' => 'İstifadəçi tapılmadı'], 404);
        }
        
        return response()->json($user);
    }

    /**
     * İstifadəçi yeniləyir
     */
    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email',
        ]);

        $success = $this->jsonStorage->update('users', 'id', (int)$id, $request->only(['name', 'email']));
        
        if (!$success) {
            return response()->json(['error' => 'İstifadəçi tapılmadı'], 404);
        }
        
        return response()->json(['success' => true, 'message' => 'İstifadəçi yeniləndi']);
    }

    /**
     * İstifadəçi silir
     */
    public function deleteUser($id)
    {
        $success = $this->jsonStorage->delete('users', 'id', (int)$id);
        
        if (!$success) {
            return response()->json(['error' => 'İstifadəçi tapılmadı'], 404);
        }
        
        return response()->json(['success' => true, 'message' => 'İstifadəçi silindi']);
    }
}

