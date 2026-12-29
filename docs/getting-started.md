# Getting started

This tour generates the favicons of a site from its logo, links them from the
page, and generates them again after a change.

## Generate the set

From the root of your Composer project, with your logo saved as `logo.svg`:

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

`--output` is the folder the files go to, created if needed. `--public-path`
is the URL your web server serves that folder at; the tags use it.

| Logo | Apple touch icon, 180 x 180 |
| --- | --- |
| ![A white letter A on a dark teal square](assets/example/source.svg) | ![The generated Apple touch icon](assets/example/generated/apple-touch-icon.png) |

## Link the icons

Copy the four tags into the `<head>` of your pages. With `public/` as the web
root, the browser tab shows the icon.

## Generate again

The generator keeps existing files, so a second run changes nothing. After a
new logo, pass `--force` to replace every file:

```bash
vendor/bin/favicon logo.svg --output public/favicons --public-path /favicons --force
```

[Generate from CLI](cli.md) lists the other options: the Web App Manifest, the search
icon, colors.
