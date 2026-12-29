# Installation

ALTO Favicon needs PHP 8.3 or later, and one rasterizer to draw bitmaps from
your logo: a command-line tool or a PHP image extension.

## Requirements

- PHP 8.3 or later.
- For an SVG logo, one of: `rsvg-convert` from librsvg, Inkscape, the
  ImageMagick command (`magick` or `convert`), or the Imagick extension.
- For a PNG logo, the Imagick or GD extension.
- For automatic maskable icon generation with `--manifest`, enable GD or
  Imagick. You can also supply your own maskable icon with `--maskable`.

Composer installs the Symfony Console, Filesystem, and Process components,
and PSR Log.

## Install the package

```bash
composer require alto/favicon
```

## Verify

```bash
composer show alto/favicon
vendor/bin/favicon --help
```

The second command prints the usage of the generator. To check the
rasterizer, generate a set from your logo, as in
[Getting started](getting-started.md).

## Troubleshooting

### No rasterizer supports the input file

The machine that runs PHP lacks every tool for that format. Install
`rsvg-convert` (the `librsvg2-bin` package on Debian and Ubuntu, `librsvg`
on Homebrew) for SVG, or enable GD for PNG, then run
`php -m | grep -E 'gd|imagick'` with the same PHP binary. A web server can
use another PHP and another `PATH` than your terminal. See
[Choose a rasterizer](rasterizers.md).

### The maskable icon requires ext-gd or ext-imagick

The default maskable icon needs GD or Imagick to center the logo on a solid
background. Enable one of these extensions or supply a ready-made icon.
For example, with `rsvg-convert` installed, you can use two SVG files.

```bash
vendor/bin/favicon logo.svg --manifest --maskable maskable.svg
```
