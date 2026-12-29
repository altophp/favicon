# CHANGELOG

## [1.1.0] - 2026-12-29

### Added

- Supply a dedicated maskable icon with `--maskable` or
  `FaviconOptionsBuilder::maskableInputFile()` when generating a manifest.

### Fixed

- Center the default maskable icon on the manifest background color and
  scale the artwork to 80% of the icon width.
- Mark existing files as skipped in CLI output and show how to overwrite
  them with `--force`.
- Report the installed package version with `favicon --version`.
- Check that Inkscape is available before using it as a rasterizer.

### Changed

- Require Composer Runtime API 2.0 or later within the 2.x series.

## 1.0.1

- Update organization references.

## 1.0.0

- Initial release.

[1.1.0]: https://github.com/altophp/favicon/compare/v1.0.1...v1.1.0
