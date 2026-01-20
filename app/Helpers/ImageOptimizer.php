<?php

namespace App\Helpers;

class ImageOptimizer
{
    /**
     * Génère le HTML pour une image optimisée avec fallback
     * 
     * @param string $imagePath Chemin de l'image
     * @param string $alt Texte alternatif
     * @param array $attributes Attributs supplémentaires
     * @return string HTML optimisé
     */
    public static function picture($imagePath, $alt = '', $attributes = [])
    {
        $webpPath = self::getWebpPath($imagePath);
        $avifPath = self::getAvifPath($imagePath);
        
        $attributesString = self::buildAttributesString($attributes);
        
        $html = '<picture>';
        
        // AVIF (meilleur compression, support moderne)
        if (file_exists(public_path($avifPath))) {
            $html .= '<source srcset="' . asset($avifPath) . '" type="image/avif">';
        }
        
        // WebP (bon support, bonne compression)
        if (file_exists(public_path($webpPath))) {
            $html .= '<source srcset="' . asset($webpPath) . '" type="image/webp">';
        }
        
        // Image originale (fallback)
        $html .= '<img src="' . asset($imagePath) . '" alt="' . htmlspecialchars($alt) . '"' . $attributesString . ' loading="lazy">';
        
        $html .= '</picture>';
        
        return $html;
    }
    
    /**
     * Génère le chemin WebP d'une image
     */
    private static function getWebpPath($imagePath)
    {
        $pathInfo = pathinfo($imagePath);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
    }
    
    /**
     * Génère le chemin AVIF d'une image
     */
    private static function getAvifPath($imagePath)
    {
        $pathInfo = pathinfo($imagePath);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.avif';
    }
    
    /**
     * Construit la chaîne d'attributs HTML
     */
    private static function buildAttributesString($attributes)
    {
        $attributesString = '';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
        }
        return $attributesString;
    }
    
    /**
     * Génère les dimensions responsive pour les images
     */
    public static function responsiveImage($imagePath, $alt = '', $sizes = [])
    {
        $webpPath = self::getWebpPath($imagePath);
        $pathInfo = pathinfo($imagePath);
        
        $html = '<picture>';
        
        // Générer les sources responsive pour WebP
        if (!empty($sizes) && file_exists(public_path($webpPath))) {
            $srcset = [];
            foreach ($sizes as $width) {
                $responsiveWebp = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '-' . $width . 'w.webp';
                if (file_exists(public_path($responsiveWebp))) {
                    $srcset[] = asset($responsiveWebp) . ' ' . $width . 'w';
                }
            }
            if (!empty($srcset)) {
                $html .= '<source srcset="' . implode(', ', $srcset) . '" type="image/webp">';
            }
        }
        
        // Fallback WebP
        if (file_exists(public_path($webpPath))) {
            $html .= '<source srcset="' . asset($webpPath) . '" type="image/webp">';
        }
        
        // Image originale
        $html .= '<img src="' . asset($imagePath) . '" alt="' . htmlspecialchars($alt) . '" loading="lazy">';
        
        $html .= '</picture>';
        
        return $html;
    }
}
