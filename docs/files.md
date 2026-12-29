# Files in a favicon set

This example generates the full set from an SVG logo and lists the dimensions
of each bitmap. The SVG keeps the dimensions of your original logo.

```php
use Alto\Favicon\Generator\FaviconGenerator;
use Alto\Favicon\Options\FaviconOptionsBuilder;

$options = (new FaviconOptionsBuilder('logo.svg', 'favicons'))
    ->generateManifest(true)
    ->generateSearchPng48(true)
    ->build();

(new FaviconGenerator())->generate($options);

foreach (glob('favicons/*') as $file) {
    $extension = pathinfo($file, PATHINFO_EXTENSION);
    $size = in_array($extension, ['png', 'ico'], true) ? getimagesize($file) : false;
    echo basename($file), $size ? " {$size[0]}x{$size[1]}" : '', "\n";
}
```

```text
apple-touch-icon.png 180x180
favicon-48x48.png 48x48
favicon.html
favicon.ico 32x32
icon-192.png 192x192
icon-512.png 512x512
icon-maskable.png 512x512
icon.svg
manifest.webmanifest
```

## Default files

| File | Size | Used by |
| --- | --- | --- |
| `icon.svg` | Vector | Browsers that read SVG icons |
| `favicon.ico` | 32 x 32 | Every browser, and tools that ask for `/favicon.ico` |
| `apple-touch-icon.png` | 180 x 180 | The iOS home screen |
| `favicon.html` | | The tags to copy into your pages |

`icon.svg` is a copy of the logo.

## PNG logos

A PNG logo has no vector icon to publish. The generator writes two small
PNG icons in place of `icon.svg`:

```php
use Alto\Favicon\Generator\FaviconGenerator;
use Alto\Favicon\Options\FaviconOptionsBuilder;

$report = (new FaviconGenerator())->generate((new FaviconOptionsBuilder('logo.png', 'favicons'))->build());

echo implode("\n", array_keys($report->files));
```

```text
favicon.ico
favicon-32x32.png
favicon-16x16.png
apple-touch-icon.png
favicon.html
```

Draw the PNG logo at 180 x 180 or larger: the Apple touch icon is scaled
from it.

## Manifest files

`generateManifest(true)`, or `--manifest`, adds:

| File | Size | Used by |
| --- | --- | --- |
| `manifest.webmanifest` | | Installed web apps |
| `icon-192.png` | 192 x 192 | Android home screen |
| `icon-512.png` | 512 x 512 | Android splash screen |
| `icon-maskable.png` | 512 x 512 | Launchers that crop icons |

Launchers crop icons to different shapes. Keep essential artwork inside
the centered circle whose diameter is 80% of the icon width. By default,
the generator scales the logo to 80% of the width and centers it on the
background color. To provide your own layout, pass a file with
`maskableInputFile()` or `--maskable`. The generator renders that file at
512 × 512 without adding padding.

The manifest names the app, sets both colors, starts at `/`, and lists the
three icons through the public path.

## Search icon

`generateSearchPng48(true)`, or `--search-png`, adds `favicon-48x48.png`,
the size search engines ask for, and its tag.
