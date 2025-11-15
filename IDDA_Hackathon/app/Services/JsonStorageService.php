<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Exception;

/**
 * JSON Storage Service
 * 
 * Bu servis verilənləri JSON fayllarda saxlayır və oxuyur.
 * Database əvəzinə istifadə edilə bilər.
 */
class JsonStorageService
{
    /**
     * Storage directory path
     */
    protected string $storagePath;

    public function __construct()
    {
        // storage/json directory yaradırıq
        $this->storagePath = storage_path('app/json');
        
        // Directory yoxdursa yaradırıq
        if (!File::exists($this->storagePath)) {
            File::makeDirectory($this->storagePath, 0755, true);
        }
    }

    /**
     * JSON fayldan məlumat oxuyur
     * 
     * @param string $filename Fayl adı (məs: 'users.json', 'products.json')
     * @param array $default Əgər fayl yoxdursa qaytarılacaq default məlumat
     * @return array
     */
    public function read(string $filename, array $default = []): array
    {
        $filePath = $this->getFilePath($filename);

        if (!File::exists($filePath)) {
            // Fayl yoxdursa default məlumatı yazırıq
            $this->write($filename, $default);
            return $default;
        }

        try {
            $content = File::get($filePath);
            $data = json_decode($content, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('JSON decode error: ' . json_last_error_msg());
            }

            return $data ?? $default;
        } catch (Exception $e) {
            // Xəta halında default məlumat qaytarırıq
            return $default;
        }
    }

    /**
     * Məlumatı JSON fayla yazır
     * 
     * @param string $filename Fayl adı
     * @param array $data Yazılacaq məlumat
     * @return bool
     */
    public function write(string $filename, array $data): bool
    {
        $filePath = $this->getFilePath($filename);

        try {
            $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('JSON encode error: ' . json_last_error_msg());
            }

            File::put($filePath, $json);
            return true;
        } catch (Exception $e) {
            throw new Exception('File write error: ' . $e->getMessage());
        }
    }

    /**
     * Array-də element tapır və qaytarır
     * 
     * @param string $filename Fayl adı
     * @param string $key Axtarılacaq key (məs: 'id', 'email')
     * @param mixed $value Axtarılacaq value
     * @return array|null
     */
    public function find(string $filename, string $key, $value): ?array
    {
        $data = $this->read($filename, []);

        foreach ($data as $item) {
            if (isset($item[$key]) && $item[$key] === $value) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Array-ə yeni element əlavə edir
     * 
     * @param string $filename Fayl adı
     * @param array $item Əlavə ediləcək element
     * @return bool
     */
    public function create(string $filename, array $item): bool
    {
        $data = $this->read($filename, []);
        
        // ID yoxdursa avtomatik əlavə edirik
        if (!isset($item['id'])) {
            // Check if existing items have string IDs (like #ANN-2024-001)
            $hasStringIds = false;
            foreach ($data as $existingItem) {
                if (isset($existingItem['id']) && is_string($existingItem['id']) && strpos($existingItem['id'], '#') === 0) {
                    $hasStringIds = true;
                    break;
                }
            }
            
            if ($hasStringIds) {
                // Generate string ID based on filename pattern
                $prefix = $this->getPrefixForFilename($filename);
                $year = date('Y');
                $num = $this->getNextStringId($filename, $prefix, $year);
                $item['id'] = "#{$prefix}-{$year}-{$num}";
            } else {
                // Use numeric ID
                $item['id'] = $this->getNextId($filename);
            }
        }
        
        // Timestamp əlavə edirik
        $item['created_at'] = now()->toDateTimeString();
        $item['updated_at'] = now()->toDateTimeString();
        
        $data[] = $item;
        
        return $this->write($filename, $data);
    }
    
    /**
     * Get prefix for filename to generate string IDs
     */
    protected function getPrefixForFilename(string $filename): string
    {
        $prefixes = [
            'product_announcements' => 'ANN',
            'feedbacks' => 'FB',
            'orders' => 'ORD',
            'requests' => 'REQ',
        ];
        
        $baseName = str_replace('.json', '', $filename);
        return $prefixes[$baseName] ?? 'ID';
    }
    
    /**
     * Get next string ID for a given prefix and year
     */
    protected function getNextStringId(string $filename, string $prefix, string $year): string
    {
        $data = $this->read($filename, []);
        $maxNum = 0;
        
        foreach ($data as $item) {
            if (isset($item['id']) && is_string($item['id'])) {
                // Extract number from pattern like #ANN-2024-001
                if (preg_match("/#{$prefix}-{$year}-(\d+)/", $item['id'], $matches)) {
                    $num = intval($matches[1]);
                    if ($num > $maxNum) {
                        $maxNum = $num;
                    }
                }
            }
        }
        
        return str_pad($maxNum + 1, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Array-də elementi yeniləyir
     * 
     * @param string $filename Fayl adı
     * @param string $key Axtarılacaq key
     * @param mixed $value Axtarılacaq value
     * @param array $updateData Yenilənəcək məlumat
     * @return bool
     */
    public function update(string $filename, string $key, $value, array $updateData): bool
    {
        $data = $this->read($filename, []);
        $found = false;

        foreach ($data as $index => $item) {
            if (isset($item[$key]) && $item[$key] === $value) {
                $data[$index] = array_merge($item, $updateData);
                $data[$index]['updated_at'] = now()->toDateTimeString();
                $found = true;
                break;
            }
        }

        if (!$found) {
            return false;
        }

        return $this->write($filename, $data);
    }

    /**
     * Array-dən elementi silir
     * 
     * @param string $filename Fayl adı
     * @param string $key Axtarılacaq key
     * @param mixed $value Axtarılacaq value
     * @return bool
     */
    public function delete(string $filename, string $key, $value): bool
    {
        $data = $this->read($filename, []);
        $found = false;

        foreach ($data as $index => $item) {
            if (isset($item[$key]) && $item[$key] === $value) {
                unset($data[$index]);
                $data = array_values($data); // Re-index array
                $found = true;
                break;
            }
        }

        if (!$found) {
            return false;
        }

        return $this->write($filename, $data);
    }

    /**
     * Bütün məlumatları qaytarır
     * 
     * @param string $filename Fayl adı
     * @return array
     */
    public function all(string $filename): array
    {
        return $this->read($filename, []);
    }

    /**
     * Fayl yolunu qaytarır
     * 
     * @param string $filename Fayl adı
     * @return string
     */
    protected function getFilePath(string $filename): string
    {
        // .json extension yoxdursa əlavə edirik
        if (!str_ends_with($filename, '.json')) {
            $filename .= '.json';
        }

        return $this->storagePath . '/' . $filename;
    }

    /**
     * Növbəti ID-ni tapır
     * 
     * @param string $filename Fayl adı
     * @return int
     */
    protected function getNextId(string $filename): int
    {
        $data = $this->read($filename, []);
        
        if (empty($data)) {
            return 1;
        }

        $maxId = 0;
        foreach ($data as $item) {
            if (isset($item['id']) && $item['id'] > $maxId) {
                $maxId = $item['id'];
            }
        }

        return $maxId + 1;
    }

    /**
     * Faylı silir
     * 
     * @param string $filename Fayl adı
     * @return bool
     */
    public function deleteFile(string $filename): bool
    {
        $filePath = $this->getFilePath($filename);
        
        if (File::exists($filePath)) {
            return File::delete($filePath);
        }

        return false;
    }

    /**
     * Faylın mövcud olub olmadığını yoxlayır
     * 
     * @param string $filename Fayl adı
     * @return bool
     */
    public function exists(string $filename): bool
    {
        return File::exists($this->getFilePath($filename));
    }
}

