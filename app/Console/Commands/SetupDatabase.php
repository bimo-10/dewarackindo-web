<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SetupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:setup {--force : Force setup even if database exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup SQLite database and run migrations';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Setting up database...');

        $databasePath = database_path('database.sqlite');
        $databaseExists = File::exists($databasePath);

        // Create database file if it doesn't exist or force flag is used
        if (!$databaseExists || $this->option('force')) {
            $this->info('📁 Creating database directory...');
            File::ensureDirectoryExists(dirname($databasePath));

            $this->info('🗄️ Creating SQLite database file...');
            File::put($databasePath, '');

            if (PHP_OS_FAMILY !== 'Windows') {
                chmod($databasePath, 0664);
            }

            $this->info("✅ Database file created at: {$databasePath}");
        } else {
            $this->info("✅ Database file already exists at: {$databasePath}");
        }

        // Test database connection
        try {
            $this->info('🔌 Testing database connection...');
            DB::connection()->getPdo();
            $this->info('✅ Database connection successful');
        } catch (\Exception $e) {
            $this->error('❌ Database connection failed: ' . $e->getMessage());
            return 1;
        }

        // Run migrations
        $this->info('🗃️ Running migrations...');
        $this->call('migrate', ['--force' => true]);

        // Check if we need to seed
        try {
            $productCount = DB::table('products')->count();
            $this->info("📊 Found {$productCount} products in database");

            if ($productCount === 0) {
                $this->info('🌱 Database is empty, running seeders...');

                $seeders = [
                    'CategorySeeder',
                    'ProductSeeder',
                    'BlogPostSeeder',
                    'TestimonialSeeder'
                ];

                foreach ($seeders as $seeder) {
                    try {
                        $this->call('db:seed', ['--class' => $seeder, '--force' => true]);
                        $this->info("✅ {$seeder} completed");
                    } catch (\Exception $e) {
                        $this->warn("⚠️ {$seeder} failed or not found: " . $e->getMessage());
                    }
                }
            }
        } catch (\Exception $e) {
            $this->warn('⚠️ Could not check product count, tables might not exist yet: ' . $e->getMessage());
        }

        // Generate sitemap if command exists
        try {
            $this->info('🗺️ Generating sitemap...');
            $this->call('sitemap:generate');
        } catch (\Exception $e) {
            $this->warn('⚠️ Sitemap generation failed or command not found: ' . $e->getMessage());
        }

        // Clear caches
        $this->info('🧹 Clearing caches...');
        $this->call('cache:clear');
        $this->call('config:clear');
        $this->call('view:clear');

        $this->info('✅ Database setup completed successfully!');
        $this->info('📍 Database location: ' . $databasePath);
        $this->info('📏 Database size: ' . $this->formatBytes(File::size($databasePath)));

        return 0;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($size, $precision = 2)
    {
        $base = log($size, 1024);
        $suffixes = ['B', 'KB', 'MB', 'GB', 'TB'];

        return round(pow(1024, $base - floor($base)), $precision) . ' ' . $suffixes[floor($base)];
    }
}
