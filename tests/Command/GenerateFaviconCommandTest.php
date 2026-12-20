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

namespace Alto\Favicon\Tests\Command;

use Alto\Favicon\Command\GenerateFaviconCommand;
use Alto\Favicon\Tests\FaviconTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

#[CoversClass(GenerateFaviconCommand::class)]
class GenerateFaviconCommandTest extends FaviconTestCase
{
    public function testExecute(): void
    {
        $this->requireSvgRasterizer();

        $application = new Application();
        $application->addCommand(new GenerateFaviconCommand());

        $command = $application->find(GenerateFaviconCommand::NAME);
        $commandTester = new CommandTester($command);

        $inputFile = $this->getFixturesDir().'/logo.svg';
        $outputDir = $this->getOutputDir().'/command_test';

        $commandTester->execute([
            'input' => $inputFile,
            '--output' => $outputDir,
            '--no-interaction' => true,
        ]);

        $commandTester->assertCommandIsSuccessful();

        $output = $commandTester->getDisplay();
        $this->assertStringContainsString('Output: '.$outputDir, $output);
        $this->assertStringContainsString('HTML snippet', $output);

        $this->assertFileExists($outputDir.'/favicon.ico');
    }

    public function testSecondRunMarksKeptFilesAsSkipped(): void
    {
        $this->requireSvgRasterizer();

        $outputDir = $this->getOutputDir().'/command_rerun_test';
        $this->cleanupDir($outputDir);

        $application = new Application();
        $application->addCommand(new GenerateFaviconCommand());
        $commandTester = new CommandTester($application->find(GenerateFaviconCommand::NAME));
        $arguments = [
            'input' => $this->getFixturesDir().'/logo.svg',
            '--output' => $outputDir,
        ];

        $commandTester->execute($arguments, ['decorated' => false]);
        $commandTester->assertCommandIsSuccessful();
        $firstRun = $commandTester->getDisplay();
        $this->assertStringContainsString(' ✔ favicon.ico', $firstRun);
        $this->assertStringNotContainsString('(skipped', $firstRun);

        $commandTester->execute($arguments, ['decorated' => false]);
        $commandTester->assertCommandIsSuccessful();
        $secondRun = $commandTester->getDisplay();
        $this->assertStringNotContainsString('✔', $secondRun);
        $this->assertStringContainsString(' - favicon.ico (skipped, use --force to overwrite)', $secondRun);
        $this->assertStringContainsString(' - icon.svg (skipped, use --force to overwrite)', $secondRun);
    }

    public function testMaskableOption(): void
    {
        $outputDir = $this->getOutputDir().'/command_maskable_test';
        $this->cleanupDir($outputDir);
        mkdir($outputDir, 0777, true);

        $inputFile = $outputDir.'/logo.png';
        $maskableFile = $outputDir.'/maskable.png';
        imagepng(imagecreatetruecolor(512, 512), $inputFile);
        $maskable = imagecreatetruecolor(512, 512);
        imagefilledrectangle($maskable, 0, 0, 511, 511, (int) imagecolorallocate($maskable, 0, 0, 255));
        imagepng($maskable, $maskableFile);

        $application = new Application();
        $application->addCommand(new GenerateFaviconCommand());
        $commandTester = new CommandTester($application->find(GenerateFaviconCommand::NAME));

        $commandTester->execute([
            'input' => $inputFile,
            '--output' => $outputDir.'/out',
            '--manifest' => true,
            '--maskable' => $maskableFile,
        ]);

        $commandTester->assertCommandIsSuccessful();
        $icon = imagecreatefrompng($outputDir.'/out/icon-maskable.png');
        $this->assertNotFalse($icon);
        $this->assertSame(512, imagesx($icon));
        $color = imagecolorsforindex($icon, (int) imagecolorat($icon, 0, 0));
        $this->assertSame([0, 0, 255], [$color['red'], $color['green'], $color['blue']]);
    }
}
