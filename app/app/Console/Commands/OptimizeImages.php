<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize {--force : Force la reconversion des images existantes}';
    protected $description = 'Optimise toutes les images en les convertissant en WebP et AVIF';

    public function handle()
    {
        $this->info('🚀 Début de l\'optimisation des images...');
        
        $imageDir = public_path('images');
        $force = $this->option('force');
        
        $this->optimizeDirectory($imageDir, $force);
        
        $this->info('✅ Optimisation terminée !');
    }
    
    private function optimizeDirectory($directory, $force = false)
    {
        if (!is_dir($directory)) {
            $this->error("Le répertoire {$directory} n'existe pas.");
            return;
        }
        
        $files = File::allFiles($directory);
        $supportedExtensions = ['jpg', 'jpeg', 'png'];
        
        $progressBar = $this->output->createProgressBar(count($files));
        $progressBar->start();
        
        foreach ($files as $file) {
            $extension = strtolower($file->getExtension());
            
            if (in_array($extension, $supportedExtensions)) {
                $this->processImage($file->getPathname(), $force);
            }
            
            $progressBar->advance();
        }
        
        $progressBar->finish();
        $this->newLine();
    }
    
    private function processImage($imagePath, $force = false)
    {
        $pathInfo = pathinfo($imagePath);
        $webpPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
        $avifPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.avif';
        
        // Conversion WebP
        if ($force || !file_exists($webpPath)) {
            $this->convertToWebp($imagePath, $webpPath);
        }
        
        // Conversion AVIF (si GD supporte AVIF)
        if ($force || !file_exists($avifPath)) {
            $this->convertToAvif($imagePath, $avifPath);
        }
    }
    
    private function convertToWebp($sourcePath, $destinationPath)
    {
        try {
            $imageInfo = getimagesize($sourcePath);
            if (!$imageInfo) return false;
            
            $image = null;
            
            switch ($imageInfo['mime']) {
                case 'image/jpeg':
                    $image = imagecreatefromjpeg($sourcePath);
                    break;
                case 'image/png':
                    $image = imagecreatefrompng($sourcePath);
                    // Préserver la transparence
                    imagealphablending($image, false);
                    imagesavealpha($image, true);
                    
                    // Convertir les images palette en true color
                    if (imagecolorsforindex($image, 0) !== false) {
                        $trueColorImage = imagecreatetruecolor(imagesx($image), imagesy($image));
                        imagealphablending($trueColorImage, false);
                        imagesavealpha($trueColorImage, true);
                        $transparent = imagecolorallocatealpha($trueColorImage, 0, 0, 0, 127);
                        imagefill($trueColorImage, 0, 0, $transparent);
                        imagecopy($trueColorImage, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                        imagedestroy($image);
                        $image = $trueColorImage;
                    }
                    break;
                default:
                    return false;
            }
            
            if ($image && function_exists('imagewebp')) {
                $result = imagewebp($image, $destinationPath, 85); // Qualité 85%
                imagedestroy($image);
                return $result;
            }
        } catch (\Exception $e) {
            $this->error("Erreur lors de la conversion WebP de {$sourcePath}: " . $e->getMessage());
        }
        
        return false;
    }
    
    private function convertToAvif($sourcePath, $destinationPath)
    {
        try {
            $imageInfo = getimagesize($sourcePath);
            if (!$imageInfo) return false;
            
            $image = null;
            
            switch ($imageInfo['mime']) {
                case 'image/jpeg':
                    $image = imagecreatefromjpeg($sourcePath);
                    break;
                case 'image/png':
                    $image = imagecreatefrompng($sourcePath);
                    imagealphablending($image, false);
                    imagesavealpha($image, true);
                    
                    // Convertir les images palette en true color pour AVIF
                    if (imagecolorsforindex($image, 0) !== false) {
                        $trueColorImage = imagecreatetruecolor(imagesx($image), imagesy($image));
                        imagealphablending($trueColorImage, false);
                        imagesavealpha($trueColorImage, true);
                        $transparent = imagecolorallocatealpha($trueColorImage, 0, 0, 0, 127);
                        imagefill($trueColorImage, 0, 0, $transparent);
                        imagecopy($trueColorImage, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                        imagedestroy($image);
                        $image = $trueColorImage;
                    }
                    break;
                default:
                    return false;
            }
            
            if ($image && function_exists('imageavif')) {
                $result = imageavif($image, $destinationPath, 80); // Qualité 80%
                imagedestroy($image);
                return $result;
            }
        } catch (\Exception $e) {
            $this->error("Erreur lors de la conversion AVIF de {$sourcePath}: " . $e->getMessage());
        }
        
        return false;
    }
}
