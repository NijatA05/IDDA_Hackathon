<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\JsonStorageService;
use Exception;

class ExportDatabaseToJson extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:export-to-json 
                            {--tables= : Specific tables to export (comma-separated)}
                            {--skip-system : Skip system tables (cache, sessions, jobs, etc.)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export database tables to JSON files';

    protected $jsonStorage;

    /**
     * System tables to skip by default
     */
    protected $systemTables = [
        'migrations',
        'cache',
        'cache_locks',
        'sessions',
        'jobs',
        'job_batches',
        'failed_jobs',
        'password_reset_tokens',
    ];

    public function __construct(JsonStorageService $jsonStorage)
    {
        parent::__construct();
        $this->jsonStorage = $jsonStorage;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info('🔄 Database məlumatlarını JSON formatına çevirirəm...');

            // Database connection yoxla
            DB::connection()->getPdo();
            $this->info('✅ Database connection uğurlu');

            // Cədvəlləri al
            $tables = $this->getTables();

            if (empty($tables)) {
                $this->warn('⚠️  Database-də cədvəl tapılmadı');
                return Command::FAILURE;
            }

            $this->info("📊 " . count($tables) . " cədvəl tapıldı");

            $exportedCount = 0;
            $skippedCount = 0;

            foreach ($tables as $table) {
                // System tables skip et
                if ($this->option('skip-system') && in_array($table, $this->systemTables)) {
                    $this->line("⏭️  Skip edildi: {$table} (system table)");
                    $skippedCount++;
                    continue;
                }

                try {
                    $this->line("📥 Export edirəm: {$table}...");
                    
                    // Cədvəldən məlumatları al
                    $data = DB::table($table)->get()->toArray();
                    
                    // Array formatına çevir
                    $arrayData = array_map(function ($item) {
                        return (array) $item;
                    }, $data);

                    // JSON fayla yaz
                    $filename = $table . '.json';
                    $this->jsonStorage->write($filename, $arrayData);

                    $count = count($arrayData);
                    $this->info("✅ {$table}: {$count} sətir export edildi");
                    $exportedCount++;

                } catch (Exception $e) {
                    $this->error("❌ Xəta ({$table}): " . $e->getMessage());
                }
            }

            $this->newLine();
            $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
            $this->info("✅ Export tamamlandı!");
            $this->info("📁 Fayllar: storage/app/json/");
            $this->info("📊 Export edildi: {$exportedCount} cədvəl");
            if ($skippedCount > 0) {
                $this->info("⏭️  Skip edildi: {$skippedCount} cədvəl");
            }
            $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");

            return Command::SUCCESS;

        } catch (Exception $e) {
            $this->error("❌ Xəta: " . $e->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Database-dəki cədvəlləri al
     */
    protected function getTables(): array
    {
        $connection = DB::connection();
        $database = $connection->getDatabaseName();

        // Specific tables seçilmişdirsə
        if ($this->option('tables')) {
            $tables = explode(',', $this->option('tables'));
            return array_map('trim', $tables);
        }

        // Bütün cədvəlləri al
        $tables = [];
        
        if ($connection->getDriverName() === 'mysql') {
            $results = DB::select("SHOW TABLES");
            $key = "Tables_in_{$database}";
            foreach ($results as $result) {
                $tables[] = $result->$key;
            }
        } elseif ($connection->getDriverName() === 'sqlite') {
            $results = DB::select("SELECT name FROM sqlite_master WHERE type='table'");
            foreach ($results as $result) {
                $tables[] = $result->name;
            }
        } else {
            // PostgreSQL və digərləri üçün
            try {
                $tables = Schema::getConnection()->getDoctrineSchemaManager()->listTableNames();
            } catch (Exception $e) {
                // Fallback: Schema facade istifadə et
                $tables = [];
                $allTables = DB::select("SELECT table_name FROM information_schema.tables WHERE table_schema = ?", [$database]);
                foreach ($allTables as $table) {
                    $tables[] = $table->table_name;
                }
            }
        }

        return $tables;
    }
}

