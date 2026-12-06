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

namespace Alto\Favicon\Rasterizer;

use Alto\Favicon\Exception\RasterizerUnavailableException;
use Alto\Favicon\Rasterizer\Adapter\AdapterInterface;
use Alto\Favicon\Rasterizer\Adapter\GdAdapter;
use Alto\Favicon\Rasterizer\Adapter\ImagickExtensionAdapter;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

/**
 * Rasterizer for PNG input files (resizing).
 *
 * @author Simon André <smn.andre@gmail.com>
 */
final class PngRasterizer implements RasterizerInterface
{
    private LoggerInterface $logger;

    /** @var list<AdapterInterface> */
    private array $adapters;

    /**
     * @param list<AdapterInterface>|null $adapters
     */
    public function __construct(?array $adapters = null, ?LoggerInterface $logger = null)
    {
        $this->logger = $logger ?? new NullLogger();
        $this->adapters = $adapters ?? [
            new ImagickExtensionAdapter(),
            new GdAdapter(),
        ];
    }

    public function supports(string $inputFile): bool
    {
        return 'png' === strtolower(pathinfo($inputFile, PATHINFO_EXTENSION));
    }

    public function rasterizeToPng(string $inputFile, int $size, string $targetPngFile): void
    {
        foreach ($this->adapters as $adapter) {
            if ($adapter->isAvailable()) {
                try {
                    $this->logger->debug(sprintf('Resizing PNG with %s', $adapter::class));
                    $adapter->run($inputFile, $size, $targetPngFile);

                    return;
                } catch (\Throwable $e) {
                    $this->logger->warning(sprintf('Rasterizer %s failed: %s', $adapter::class, $e->getMessage()));
                    // Try next adapter
                    continue;
                }
            }
        }

        throw new RasterizerUnavailableException('No suitable PNG rasterizer found (checked: ext-imagick, ext-gd).');
    }
}
