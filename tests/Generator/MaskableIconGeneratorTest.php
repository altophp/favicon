<?php

declare(strict_types=1);

/*
 * This file is part of the ALTO library.
 *
 * © 2025-present Simon André
 *
 * For full copyright and license information, please see
 * the LICENSE file distributed with this source code.
 */

namespace Alto\Favicon\Tests\Generator;

use Alto\Favicon\Exception\FaviconException;
use Alto\Favicon\Exception\MissingInputFileException;
use Alto\Favicon\Generator\FaviconGenerator;
use Alto\Favicon\Generator\MaskableIconGenerator;
use Alto\Favicon\Options\FaviconOptionsBuilder;
use Alto\Favicon\Tests\FaviconTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;

#[CoversClass(MaskableIconGenerator::class)]
#[CoversClass(FaviconGenerator::class)]
#[RequiresPhpExtension('gd')]
final class MaskableIconGeneratorTest extends FaviconTestCase
{
    public function testArtworkSizeIsTheSafeZone(): void
    {
        $this->assertSame(410, MaskableIconGenerator::artworkSize(512));
        $this->assertSame(154, MaskableIconGenerator::artworkSize(192));
    }

    public function testArtworkIsCenteredOnTheBackgroundColor(): void
    {
        $dir = $this->freshDir('maskable_unit');
        $this->createPng($dir.'/artwork.png', 410, [255, 0, 0]);

        (new MaskableIconGenerator())->generate($dir.'/artwork.png', 512, '#0000ff', $dir.'/icon.png');

        $this->assertSame([512, 512], array_slice((array) getimagesize($dir.'/icon.png'), 0, 2));
        $this->assertPixel($dir.'/icon.png', 0, 0, [0, 0, 255]);
        $this->assertPixel($dir.'/icon.png', 50, 256, [0, 0, 255]);
        $this->assertPixel($dir.'/icon.png', 51, 256, [255, 0, 0]);
        $this->assertPixel($dir.'/icon.png', 256, 256, [255, 0, 0]);
        $this->assertPixel($dir.'/icon.png', 460, 256, [255, 0, 0]);
        $this->assertPixel($dir.'/icon.png', 461, 256, [0, 0, 255]);
        $this->assertPixel($dir.'/icon.png', 511, 511, [0, 0, 255]);
    }

    public function testTransparentArtworkShowsTheBackground(): void
    {
        $dir = $this->freshDir('maskable_transparent');
        $artwork = imagecreatetruecolor(410, 410);
        imagealphablending($artwork, false);
        imagesavealpha($artwork, true);
        imagefilledrectangle($artwork, 0, 0, 409, 409, (int) imagecolorallocatealpha($artwork, 0, 0, 0, 127));
        imagepng($artwork, $dir.'/artwork.png');

        (new MaskableIconGenerator())->generate($dir.'/artwork.png', 512, '#08080a', $dir.'/icon.png');

        $this->assertPixel($dir.'/icon.png', 256, 256, [8, 8, 10]);
    }

    public function testInvalidBackgroundColor(): void
    {
        $this->expectException(FaviconException::class);
        $this->expectExceptionMessage('Color "blue" is invalid');

        (new MaskableIconGenerator())->generate('artwork.png', 512, 'blue', 'icon.png');
    }

    public function testUnreadableArtwork(): void
    {
        $dir = $this->freshDir('maskable_unreadable');
        file_put_contents($dir.'/artwork.png', 'not a png');

        $this->expectException(FaviconException::class);
        $this->expectExceptionMessage('Cannot read PNG');

        (new MaskableIconGenerator())->generate($dir.'/artwork.png', 512, '#ffffff', $dir.'/icon.png');
    }

    public function testGeneratorKeepsTheInputInsideTheSafeZone(): void
    {
        $dir = $this->freshDir('maskable_default');
        $this->createPng($dir.'/logo.png', 512, [255, 0, 0]);

        $options = (new FaviconOptionsBuilder($dir.'/logo.png', $dir.'/out'))
            ->generateManifest(true)
            ->backgroundColor('#00ff00')
            ->build();
        $report = (new FaviconGenerator())->generate($options);

        $this->assertSame('created', $report->files['icon-maskable.png']);
        $this->assertFileNotEquals($dir.'/out/icon-512.png', $dir.'/out/icon-maskable.png');
        $this->assertPixel($dir.'/out/icon-maskable.png', 10, 10, [0, 255, 0]);
        $this->assertPixel($dir.'/out/icon-maskable.png', 256, 256, [255, 0, 0]);
        $this->assertPixel($dir.'/out/icon-512.png', 10, 10, [255, 0, 0]);
        $this->assertFileDoesNotExist($dir.'/out/.tmp-maskable.png');
    }

    public function testGeneratorRendersADedicatedMaskableInputAsIs(): void
    {
        $dir = $this->freshDir('maskable_dedicated');
        $this->createPng($dir.'/logo.png', 512, [255, 0, 0]);
        $this->createPng($dir.'/maskable.png', 256, [0, 0, 255]);

        $options = (new FaviconOptionsBuilder($dir.'/logo.png', $dir.'/out'))
            ->generateManifest(true)
            ->maskableInputFile($dir.'/maskable.png')
            ->build();
        (new FaviconGenerator())->generate($options);

        $this->assertSame([512, 512], array_slice((array) getimagesize($dir.'/out/icon-maskable.png'), 0, 2));
        $this->assertPixel($dir.'/out/icon-maskable.png', 0, 0, [0, 0, 255]);
        $this->assertPixel($dir.'/out/icon-maskable.png', 256, 256, [0, 0, 255]);
        $this->assertPixel($dir.'/out/icon-512.png', 0, 0, [255, 0, 0]);
    }

    public function testMissingMaskableInputFailsBeforeWriting(): void
    {
        $dir = $this->freshDir('maskable_missing');
        $this->createPng($dir.'/logo.png', 512, [255, 0, 0]);

        $options = (new FaviconOptionsBuilder($dir.'/logo.png', $dir.'/out'))
            ->generateManifest(true)
            ->maskableInputFile($dir.'/missing.svg')
            ->build();

        try {
            (new FaviconGenerator())->generate($options);
            $this->fail('A missing maskable input must throw.');
        } catch (MissingInputFileException) {
            $this->assertDirectoryDoesNotExist($dir.'/out');
        }
    }

    private function freshDir(string $name): string
    {
        $dir = $this->getOutputDir().'/'.$name;
        $this->cleanupDir($dir);
        mkdir($dir, 0777, true);

        return $dir;
    }

    /**
     * @param array{int, int, int} $rgb
     */
    private function createPng(string $file, int $size, array $rgb): void
    {
        $image = imagecreatetruecolor($size, $size);
        imagefilledrectangle($image, 0, 0, $size - 1, $size - 1, (int) imagecolorallocate($image, ...$rgb));
        imagepng($image, $file);
    }

    /**
     * @param array{int, int, int} $expected
     */
    private function assertPixel(string $file, int $x, int $y, array $expected): void
    {
        $image = imagecreatefrompng($file);
        $this->assertNotFalse($image);
        $color = imagecolorsforindex($image, (int) imagecolorat($image, $x, $y));

        $this->assertSame($expected, [$color['red'], $color['green'], $color['blue']], sprintf('Pixel %d,%d of %s', $x, $y, basename($file)));
    }
}
