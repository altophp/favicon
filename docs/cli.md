# Generate favicons from the command line

`vendor/bin/favicon` generates a favicon set from one SVG or PNG file. It
prints each file it wrote and the HTML tags to add to your pages.

```bash
vendor/bin/favicon logo.svg --output public/favicons --public-path /favicons --manifest --app-name "My App"
```

```text
Output: public/favicons
 ✔ icon.svg
 ✔ favicon.ico
 ✔ apple-touch-icon.png
 ✔ icon-192.png
 ✔ icon-512.png
 ✔ icon-maskable.png
 ✔ manifest.webmanifest
 ✔ favicon.html

HTML snippet (also written to favicon.html):

    <link rel="manifest" href="/favicons/manifest.webmanifest">
    <link rel="icon" href="/favicons/favicon.ico" sizes="32x32">
    <link rel="icon" href="/favicons/icon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/favicons/apple-touch-icon.png">
    <meta name="theme-color" content="#0b0b0b">
```

## Options

- `--output`, `-o` (`public`): the folder the files go to.
- `--public-path` (`/`): the URL prefix the tags and the manifest use.
- `--app-name` (`App`): the name in the manifest.
- `--theme-color` (`#0b0b0b`): the color of the browser interface, in the
  tags and the manifest.
- `--background-color` (`#ffffff`): the background of the manifest, and of
  the maskable icon.
- `--manifest`: adds the Web App Manifest and its icons.
- `--search-png`: adds the 48 x 48 icon for search results.
- `--maskable`: an SVG or PNG used as is for the maskable icon; needs
  `--manifest`.
- `--force`, `-f`: replaces existing files.
- `--version`, `-V`: prints the installed version of `alto/favicon` from Composer.

Colors take six hexadecimal digits, such as `#00b7ff`. [Set options](configuration.md)
explains each option, and [Generated files](files.md) each file.

## Existing files

The command skips existing files without comparing their contents. For
example, running the same command twice prints this line on the second run.

```text
 - icon.svg (skipped, use --force to overwrite)
```

Pass `--force` when you change the logo or options and want to replace the
existing files.

## Failures

On a problem, the command prints the reason and the usage line, and exits
with status 1:
`--theme-color red` prints `Color "red" is invalid. It must be a valid
6-character hex code (e.g. #0b0b0b).` A missing file, and a format no
rasterizer reads, stop it the same way; see [Errors](errors.md).
