# Choose the tool that draws the bitmaps

A rasterizer converts the logo into bitmaps at the sizes the generator
needs. For each file, the generator tries the available tools in order
until one succeeds.

| Logo | Rasterizers, in order |
| --- | --- |
| SVG | `rsvg-convert`, Inkscape, ImageMagick command, Imagick extension |
| PNG | Imagick extension, GD extension |

The ImageMagick command is `magick`, or `convert` on older versions.

## Rasterizer fallback

If a tool fails, the generator logs the error and tries the next tool.
If all attempts fail, `generate()` throws `RasterizerUnavailableException`.

An ImageMagick policy can block SVG input even when ImageMagick is
installed. [Pass a logger to the generator](php.md#generator-setup) to
see which tool failed and why.

## Check the machine

Check the environment that runs the generator. A web server may use a
different PHP binary, set of extensions or `PATH` from your terminal.

```bash
command -v rsvg-convert inkscape magick convert
php -m | grep -E '^(gd|imagick)$'
```

## Your own rasterizer

A rasterizer implements `RasterizerInterface`: `supports()` tells whether it
reads a file, and `rasterizeToPng()` writes a square PNG of the given size. Pass
yours to the generator, in place of the default ones. This one scales PNG
logos with GD:

```php
use Alto\Favicon\Generator\FaviconGenerator;
use Alto\Favicon\Options\FaviconOptionsBuilder;
use Alto\Favicon\Rasterizer\RasterizerInterface;

$gdScaler = new class implements RasterizerInterface {
    public function supports(string $inputFile): bool
    {
        return str_ends_with($inputFile, '.png');
    }

    public function rasterizeToPng(string $inputFile, int $size, string $targetPngFile): void
    {
        $scaled = imagescale(imagecreatefrompng($inputFile), $size, $size);
        imagesavealpha($scaled, true);
        imagepng($scaled, $targetPngFile);
    }
};

$options = (new FaviconOptionsBuilder('logo.png', 'public'))->build();
$report = (new FaviconGenerator(rasterizers: [$gdScaler]))->generate($options);

echo implode(', ', array_keys($report->files)), "\n";
```

```text
favicon.ico, favicon-32x32.png, favicon-16x16.png, apple-touch-icon.png, favicon.html
```

The generator calls `rasterizeToPng()` once per size, and builds the ICO file
from the 32 x 32 bitmap itself.
