<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize 
                            {--quality=85 : JPEG/WebP quality (0-100)}
                            {--max-width=1920 : Maximum width in pixels}
                            {--dry-run : Preview changes without modifying files}';

    protected $description = 'Optimize images and create WebP versions';

    private $stats = [
        'processed' => 0,
        'skipped' => 0,
        'errors' => 0,
        'original_size' => 0,
        'compressed_size' => 0,
        'webp_created' => 0,
    ];

    public function handle()
    {
        $quality = (int) $this->option('quality');
        $maxWidth = (int) $this->option('max-width');
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->warn('DRY RUN MODE - No files will be modified');
        }

        $this->info('Starting image optimization...');
        $this->newLine();

        // Directories to process
        $directories = [
            public_path('images'),
            storage_path('app/public/news'),
        ];

        foreach ($directories as $directory) {
            if (!File::isDirectory($directory)) {
                $this->warn("Skipping {$directory} (not found)");
                continue;
            }

            $this->info("Processing: {$directory}");
            $this->processDirectory($directory, $quality, $maxWidth, $dryRun);
            $this->newLine();
        }

        $this->displaySummary();

        return Command::SUCCESS;
    }

    private function processDirectory($directory, $quality, $maxWidth, $dryRun)
    {
        $files = File::allFiles($directory);
        $supportedExtensions = ['jpg', 'jpeg', 'png'];

        $progressBar = $this->output->createProgressBar(count($files));
        $progressBar->start();

        foreach ($files as $file) {
            $extension = strtolower($file->getExtension());

            if (!in_array($extension, $supportedExtensions)) {
                $progressBar->advance();
                continue;
            }

            try {
                $this->processImage($file->getPathname(), $quality, $maxWidth, $dryRun);
            } catch (\Exception $e) {
                $this->stats['errors']++;
                $this->newLine();
                $this->error("Error processing {$file->getFilename()}: {$e->getMessage()}");
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine();
    }

    private function processImage($filePath, $quality, $maxWidth, $dryRun)
    {
        $fileSize = filesize($filePath);
        $this->stats['original_size'] += $fileSize;

        // Load image
        $img = Image::make($filePath);
        $width = $img->width();
        $height = $img->height();

        $modified = false;

        // Resize if needed
        if ($width > $maxWidth) {
            $img->resize($maxWidth, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            $modified = true;
        }

        if (!$dryRun) {
            // Create backup
            $backupPath = $filePath . '.backup';
            if (!file_exists($backupPath) && $modified) {
                copy($filePath, $backupPath);
            }

            // Save compressed version
            $extension = pathinfo($filePath, PATHINFO_EXTENSION);
            if (in_array(strtolower($extension), ['jpg', 'jpeg'])) {
                $img->save($filePath, $quality);
            } elseif (strtolower($extension) === 'png') {
                $img->save($filePath, min(9, ceil($quality / 10)));
            }

            $newSize = filesize($filePath);
            $this->stats['compressed_size'] += $newSize;

            // Create WebP version
            $webpPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $filePath);
            
            if (!file_exists($webpPath) || filemtime($filePath) > filemtime($webpPath)) {
                $img->encode('webp', $quality)->save($webpPath);
                $this->stats['webp_created']++;
            }

            $this->stats['processed']++;
        } else {
            $this->stats['compressed_size'] += $fileSize;
            $this->stats['processed']++;
        }
    }

    private function displaySummary()
    {
        $this->newLine();
        $this->info('═══════════════════════════════════════');
        $this->info('Optimization Summary');
        $this->info('═══════════════════════════════════════');
        
        $this->table(
            ['Metric', 'Value'],
            [
                ['Files processed', $this->stats['processed']],
                ['WebP versions created', $this->stats['webp_created']],
                ['Errors', $this->stats['errors']],
                ['Original size', $this->formatBytes($this->stats['original_size'])],
                ['Compressed size', $this->formatBytes($this->stats['compressed_size'])],
                ['Savings', $this->calculateSavings()],
            ]
        );

        if (!$this->option('dry-run')) {
            $this->newLine();
            $this->info('✓ Optimization complete!');
            $this->comment('Backups saved with .backup extension');
            $this->comment('Remove backups when satisfied: find . -name "*.backup" -delete');
        } else {
            $this->newLine();
            $this->warn('This was a dry run. No files were modified.');
            $this->info('Run without --dry-run to apply changes');
        }
    }

    private function calculateSavings()
    {
        if ($this->stats['original_size'] === 0) {
            return 'N/A';
        }

        $savings = $this->stats['original_size'] - $this->stats['compressed_size'];
        $percent = ($savings / $this->stats['original_size']) * 100;

        return $this->formatBytes($savings) . ' (' . number_format($percent, 1) . '%)';
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
