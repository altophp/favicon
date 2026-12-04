<?php

declare(strict_types=1);

/*
 * This file is part of the ALTO library.
 *
 * © 2025–present Simon André
 *
 * For full copyright and license information, please see
 * the LICENSE file distributed with this source code.
 */

namespace Alto\Favicon\Generator;

use Alto\Favicon\Exception\FaviconException;
use Alto\Favicon\Exception\RasterizerUnavailableException;

/**
 * Centers an icon in the safe zone of a maskable icon.
 *
 * Launchers crop a maskable icon to their own shape. Only the centered circle
 * whose diameter is 80% of the icon is always visible, so the artwork is
 * scaled to that size and the background color fills the margin up to every
 * edge.
 *
 * @author Simon André <smn.andre@gmail.com>
 */
final class MaskableIconGenerator
{
    public const float SAFE_ZONE = 0.8;

    /**
     * Size of the artwork inside a maskable icon of the given size.
     */
    public static function artworkSize(int $size): int
    {
        return (int) round($size * self::SAFE_ZONE);
    }

    /**
     * Writes a square PNG of the given size: the artwork PNG, centered on the
     * background color.
     *
     * @param string $backgroundColor Six-digit hex color, such as "#ffffff"
     */
    public function generate(string $artworkPng, int $size, string $backgroundColor, string $targetPng): void
    {
        if (!preg_match('/^#([a-fA-F0-9]{2})([a-fA-F0-9]{2})([a-fA-F0-9]{2})$/', $backgroundColor, $rgb)) {
            throw new FaviconException(sprintf('Color "%s" is invalid. It must be a 6-character hex code.', $backgroundColor));
        }

        if ($size < 1) {
            throw new FaviconException('Target size must be at least 1px.');
        }

        if (extension_loaded('gd')) {
            $this->generateWithGd($artworkPng, $size, [self::channel($rgb[1]), self::channel($rgb[2]), self::channel($rgb[3])], $targetPng);

            return;
        }

        if (extension_loaded('imagick')) {
            $this->generateWithImagick($artworkPng, $size, $backgroundColor, $targetPng);

            return;
        }

        throw new RasterizerUnavailableException('The maskable icon requires ext-gd or ext-imagick.');
    }

    /**
     * @return int<0, 255>
     */
    private static function channel(string $hex): int
    {
        return max(0, min(255, (int) hexdec($hex)));
    }

    /**
     * @param int<1, max>                                  $size
     * @param array{int<0, 255>, int<0, 255>, int<0, 255>} $rgb
     */
    private function generateWithGd(string $artworkPng, int $size, array $rgb, string $targetPng): void
    {
        $artwork = @imagecreatefrompng($artworkPng);
        if (!$artwork) {
            throw new FaviconException(sprintf('Cannot read PNG: %s', $artworkPng));
        }

        $icon = imagecreatetruecolor($size, $size);
        $background = imagecolorallocate($icon, ...$rgb);
        if (false === $background) {
            throw new FaviconException('Could not allocate the background color.');
        }
        imagefilledrectangle($icon, 0, 0, $size - 1, $size - 1, $background);
        imagealphablending($icon, true);

        $width = imagesx($artwork);
        $height = imagesy($artwork);
        imagecopy($icon, $artwork, intdiv($size - $width, 2), intdiv($size - $height, 2), 0, 0, $width, $height);

        if (!@imagepng($icon, $targetPng, 9)) {
            throw new FaviconException(sprintf('Cannot write PNG: %s', $targetPng));
        }
    }

    private function generateWithImagick(string $artworkPng, int $size, string $backgroundColor, string $targetPng): void
    {
        try {
            $artwork = new \Imagick($artworkPng);
            $icon = new \Imagick();
            $icon->newImage($size, $size, new \ImagickPixel($backgroundColor));
            $icon->compositeImage(
                $artwork,
                \Imagick::COMPOSITE_OVER,
                intdiv($size - $artwork->getImageWidth(), 2),
                intdiv($size - $artwork->getImageHeight(), 2),
            );
            $icon->setImageFormat('png');
            $icon->writeImage($targetPng);
        } catch (\ImagickException $e) {
            throw new FaviconException(sprintf('Cannot write PNG: %s', $targetPng), previous: $e);
        }
    }
}
