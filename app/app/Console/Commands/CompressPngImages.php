<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CompressPngImages extends Command
{
    protected $signature = 'images:compress-png {--quality=60 : Qualité de compression (1-100)}';
    protected $description = 'Compresse les images PNG lourdes pour réduire leur taille';

    public function handle()
    {
        $this->info('🗜️  Début de la compression des images PNG...');
        
        $quality = $this->option('quality');
        $imageDir = public_path('images');
        
        // Images lourdes à compresser
        $heavyImages = [
            'carousel_1.png',
            'carousel_2.png', 
            'carousel_3.png',
            'carousel_4.png',
            'carousel_5.png',
            'miniature_video.png',
            'conseil_icon.png',
            'formation_icon.png'
        ];
        
        $totalSaved = 0;
        
        foreach ($heavyImages as $image) {
            $imagePath = $imageDir . '/' . $image;
            
            if (file_exists($imagePath)) {
                $originalSize = filesize($imagePath);
                $this->compressPng($imagePath, $quality);
                $newSize = filesize($imagePath);
                $saved = $originalSize - $newSize;
                $totalSaved += $saved;
                
                $this->line("✅ {$image}: " . $this->formatBytes($originalSize) . " → " . $this->formatBytes($newSize) . " (économie: " . $this->formatBytes($saved) . ")");
            } else {
                $this->warn("⚠️  {$image} introuvable");
            }
        }
        
        $this->info("🎉 Compression terminée ! Économie totale: " . $this->formatBytes($totalSaved));
    }
    
    private function compressPng($imagePath, $quality)
    {
        try {
            $image = imagecreatefrompng($imagePath);
            
            if (!$image) {
                $this->error("Impossible de lire l'image: {$imagePath}");
                return false;
            }
            
            // Préserver la transparence
            imagealphablending($image, false);
            imagesavealpha($image, true);
            
            // Créer une image temporaire pour la compression
            $tempPath = $imagePath . '.tmp';
            
            // Utiliser une qualité PNG (0-9, où 9 = compression max)
            $pngQuality = 9 - (int)($quality / 11); // Convertir 0-100 en 0-9
            $pngQuality = max(0, min(9, $pngQuality));
            
            if (imagepng($image, $tempPath, $pngQuality)) {
                imagedestroy($image);
                
                // Remplacer l'image originale
                rename($tempPath, $imagePath);
                return true;
            } else {
                imagedestroy($image);
                if (file_exists($tempPath)) {
                    unlink($tempPath);
                }
                return false;
            }
            
        } catch (\Exception $e) {
            $this->error("Erreur lors de la compression de {$imagePath}: " . $e->getMessage());
            return false;
        }
    }
    
    private function formatBytes($size, $precision = 1)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        
        return round($size, $precision) . ' ' . $units[$i];
    }
}

