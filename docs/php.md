# Generate favicons from PHP

Generate favicons from your own code, in a build step or a deployment
script: build the options with `FaviconOptionsBuilder`, then pass them to
`FaviconGenerator`.

```php
use Alto\Favicon\Generator\FaviconGenerator;
use Alto\Favicon\Options\FaviconOptionsBuilder;

$options = (new FaviconOptionsBuilder(inputFile: 'logo.svg', outputDir: 'public/favicons'))
    ->publicPath('/favicons')
    ->generateSearchPng48(true)
    ->build();

$report = (new FaviconGenerator())->generate($options);

foreach ($report->files as $file => $status) {
    echo "$file: $status\n";
}
```

```text
icon.svg: created
favicon.ico: created
favicon-48x48.png: created
apple-touch-icon.png: created
favicon.html: created
```

The builder takes the logo and the output folder, and one method per option;
[Set options](configuration.md) lists them. `build()` returns the options,
and throws `InvalidArgumentException` when they conflict.

## The report

`generate()` writes the files and returns a `GenerationReport`:

- `files` (array): each file name with its status, `created` or `skipped`.
- `htmlSnippet` (string): the tags for the `<head>` of your pages.
- `manifestFile` (string or `null`): `manifest.webmanifest`, or `null`
  without the manifest.
- `outputDir`, `publicPath` (string): the folder and the URL prefix used.

```php
// Continued from the previous snippet.

echo $report->htmlSnippet;
```

```html
<link rel="icon" href="/favicons/favicon.ico" sizes="32x32">
<link rel="icon" href="/favicons/icon.svg" type="image/svg+xml">
<link rel="icon" href="/favicons/favicon-48x48.png" type="image/png" sizes="48x48">
<link rel="apple-touch-icon" href="/favicons/apple-touch-icon.png">
<meta name="theme-color" content="#0b0b0b">
```

The snippet comes back even when `favicon.html` already existed: print it in
a template, or read the file.

## Generator setup

The constructor of `FaviconGenerator` takes optional collaborators:

- `rasterizers` (list of `RasterizerInterface`, `[]`): the rasterizers to try;
  empty uses the [default ones](rasterizers.md).
- `logger` (`LoggerInterface`, `NullLogger`): receives each rasterizer
  failure before the next one is tried.
- `filesystem` (`Filesystem`): the Symfony Filesystem that writes the files.

## Check input files

Catch `FaviconException` around generation. With no file at `brand/logo.svg`,
the generator reports the path to check.

```php
use Alto\Favicon\Exception\FaviconException;
use Alto\Favicon\Generator\FaviconGenerator;
use Alto\Favicon\Options\FaviconOptionsBuilder;

$options = (new FaviconOptionsBuilder('brand/logo.svg', 'public'))->build();

try {
    (new FaviconGenerator())->generate($options);
} catch (FaviconException $exception) {
    echo $exception::class, ': ', $exception->getMessage(), "\n";
}
```

```text
Alto\Favicon\Exception\MissingInputFileException: Input file not found: brand/logo.svg
```

`MissingInputFileException` also covers the maskable icon. For
`RasterizerUnavailableException`, [check the installed rasterizers](rasterizers.md).
The builder checks options before generation and throws `InvalidArgumentException`
for an invalid color or a maskable icon without a manifest. See
[Existing files](configuration.md#existing-files) to replace a previous run.
