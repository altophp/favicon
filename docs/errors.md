# Errors

Generation stops at the first problem, with an exception that names it:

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

| Exception | Thrown when |
| --- | --- |
| `MissingInputFileException` | The logo or maskable icon path does not point to a file |
| `RasterizerUnavailableException` | No rasterizer reads the logo, or the maskable icon has neither GD nor Imagick |
| `InvalidArgumentException` | A color is not six hexadecimal digits, or a maskable file comes without the manifest |

The first two extend `FaviconException`, in `Alto\Favicon\Exception`.
`InvalidArgumentException` comes from the builder, before generation.

The generator reports existing files as `skipped`. See
[Existing files](configuration.md#existing-files) for overwrite options.
