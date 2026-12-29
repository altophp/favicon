# ALTO Favicon

ALTO Favicon turns one SVG or PNG logo into the favicon files a site needs
today, and the HTML tags that link them. It keeps an SVG source as the
browser icon, and draws the bitmap sizes with whichever rasterizer your
machine has.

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

![Generated Apple touch icon from the example source](assets/example/generated/apple-touch-icon.png)

The default set covers browser tabs and the iOS home screen. A Web App
Manifest with Android icons, and a 48 x 48 icon for search results, are
options.

## Documentation

- [Installation](installation.md): requirements, rasterizers, install,
  verify.
- [Getting started](getting-started.md): generate a set, link it, and
  generate it again.
- [Generate from CLI](cli.md): the `favicon` command and its options.
- [Generate from PHP](php.md): generate from code and read the report.
- [Set options](configuration.md): paths, colors, optional files, and
  existing files.
- [Choose a rasterizer](rasterizers.md): which tool draws the bitmaps, and in what
  order.
- [Generated files](files.md): every file the generator can write.
- [Errors](errors.md): the exceptions and what raises them.
