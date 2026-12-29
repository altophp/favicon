# Set paths, colors, and optional files

Each option has a command-line flag and a method of `FaviconOptionsBuilder`,
with the same default:

```php
use Alto\Favicon\Generator\FaviconGenerator;
use Alto\Favicon\Options\FaviconOptionsBuilder;

$options = (new FaviconOptionsBuilder('logo.svg', 'public/assets/favicons'))
    ->publicPath('/assets/favicons')
    ->themeColor('#00b7ff')
    ->build();

echo (new FaviconGenerator())->generate($options)->htmlSnippet;
```

```html
<link rel="icon" href="/assets/favicons/favicon.ico" sizes="32x32">
<link rel="icon" href="/assets/favicons/icon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/favicons/apple-touch-icon.png">
<meta name="theme-color" content="#00b7ff">
```

## Options

- `inputFile` (string): the SVG or PNG logo; first argument of the builder,
  and of the command.
- `outputDir` (string): the folder the files go to; second argument of the
  builder, `--output` on the command.
- `publicPath()` (`/`): the URL prefix of the tags and the manifest.
  `--public-path`.
- `themeColor()` (`#0b0b0b`): the color of the browser interface.
  `--theme-color`.
- `generateManifest()` (`false`): adds the Web App Manifest and its icons.
  `--manifest`.
- `appName()` (`App`): the name in the manifest. `--app-name`.
- `backgroundColor()` (`#ffffff`): the background of the manifest and of the
  maskable icon. `--background-color`.
- `maskableInputFile()` (`null`): a file used as is for the maskable icon;
  needs the manifest. `--maskable`.
- `generateSearchPng48()` (`false`): adds the icon for search results.
  `--search-png`.
- `force()` (`false`): replaces existing files. `--force`.

## Folder and URL

The output folder is where the files go on disk; the public path is where
your web server serves them. They are independent: `public/assets/favicons`
on disk can be served at `/assets/favicons`, or at
`https://cdn.example.com/favicons`.

## Colors

Colors take six hexadecimal digits, such as `#00b7ff`. `themeColor()` and
`backgroundColor()` throw `InvalidArgumentException` for any other form:

```php
use Alto\Favicon\Options\FaviconOptionsBuilder;

try {
    (new FaviconOptionsBuilder('logo.svg', 'public'))->themeColor('#fff');
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage(), "\n";
}
```

```text
Color "#fff" is invalid. It must be a valid 6-character hex code (e.g. #0b0b0b).
```

The HTML tags and manifest use the theme color. The manifest also stores
the app name and background color. The generator uses that background
color when it creates the default maskable icon.

## Existing files

The generator keeps existing files and reports them as `skipped`. If a
previous run stopped halfway through, run it again to write the missing
files. Call `force(true)` to overwrite existing files after a logo change.
