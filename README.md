<h1 align="center">
  <a href="https://altophp.com/favicon">
    <img src=".github/alto-favicon.svg" alt="ALTO Favicon">
  </a>
</h1>

Generate a focused, modern favicon set from one SVG or PNG source.

<p align="center">
  <img alt="PHP Version" src="https://img.shields.io/badge/PHP-8.3%2B-00B7FF?logoColor=00B7FF&amp;labelColor=050608">
  <img alt="CI" src="https://img.shields.io/github/actions/workflow/status/altophp/favicon/CI.yml?branch=main&amp;label=Tests&amp;labelColor=050608&amp;color=00B7FF">
  <a href="https://packagist.org/packages/alto/favicon"><img alt="Packagist" src="https://img.shields.io/packagist/v/alto/favicon?label=Packagist&amp;labelColor=050608&amp;color=00B7FF"></a>
  <img alt="License" src="https://img.shields.io/github/license/altophp/favicon?label=License&amp;labelColor=050608&amp;color=00B7FF">
  <a href="https://github.com/sponsors/smnandre"><img alt="GitHub Sponsors" src="https://img.shields.io/github/sponsors/smnandre?logo=githubsponsors&amp;logoColor=00B7FF&amp;label=%20Sponsor&amp;labelColor=050608&amp;color=00B7FF"></a>
</p>

Generate icons for browser tabs, home screens and web app manifests. The CLI
and PHP API produce the same files and HTML tags.

## Installation

```bash
composer require alto/favicon
```

ALTO Favicon requires PHP 8.3 or later. For SVG input, install `rsvg-convert`,
Inkscape, ImageMagick or the Imagick extension. PNG input and automatic
maskable icon generation require GD or Imagick.

## Quick Start

With your logo saved as `logo.svg`, run the following command.

```bash
vendor/bin/favicon logo.svg --output public/favicons --public-path /favicons
```

```text
Output: public/favicons
 ✔ icon.svg
 ✔ favicon.ico
 ✔ apple-touch-icon.png
 ✔ favicon.html

HTML snippet (also written to favicon.html):

    <link rel="icon" href="/favicons/favicon.ico" sizes="32x32">
    <link rel="icon" href="/favicons/icon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/favicons/apple-touch-icon.png">
    <meta name="theme-color" content="#0b0b0b">
```

Copy the tags into the `<head>` of your pages. Options add a Web App
Manifest with Android and maskable icons, and a 48 x 48 icon for search
results.

## Documentation

- [Installation](docs/installation.md)
- [Getting started](docs/getting-started.md)
- [Generate from CLI](docs/cli.md)
- [Generate from PHP](docs/php.md)
- [Set options](docs/configuration.md)
- [Choose a rasterizer](docs/rasterizers.md)
- [Generated files](docs/files.md)
- [Errors](docs/errors.md)

## Contributing

Contributions of all kinds are welcome. Visit the
[project on GitHub](https://github.com/altophp/favicon) to
[report a bug](https://github.com/altophp/favicon/issues/new),
[suggest a feature](https://github.com/altophp/favicon/issues/new), or
[open a pull request](https://github.com/altophp/favicon/pulls).

Before submitting code, run:

```bash
# Runs PHP CS Fixer, PHPStan, and PHPUnit
composer qa
```

Changes to public behavior should include tests and documentation.

## Support

ALTO Favicon is open source and independently maintained by
[Simon André](https://smnandre.dev). If it is useful to your work, you can
support its continued development through
[GitHub Sponsors](https://github.com/sponsors/smnandre).

Sharing the package or
[starring it on GitHub](https://github.com/altophp/favicon) also helps.

## License

ALTO Favicon is released by [ALTO PHP](https://altophp.com) under the
[MIT License](LICENSE).
