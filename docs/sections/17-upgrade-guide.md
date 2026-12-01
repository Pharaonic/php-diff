## Upgrade Guide

Diff has one release line per PHP version, and every line has the same classes, methods and output. This page covers the `8.5.x` line, for PHP 8.5.

### Patch Releases

Patch releases such as `8.5.0` to `8.5.1` never break your code. Update with:

```bash no-line-numbers
composer update pharaonic/php-diff
```

Output changes only to fix a bug, and every such change is listed in the changelog. Classes marked `@internal` (the engines, renderers and text helpers) are not part of the public API and may move or change in any release; don't use them directly.

### Moving To Another PHP Version

No code changes are needed. Composer picks the line that matches your PHP version, so after upgrading PHP run `composer update pharaonic/php-diff`.

The constraint that `composer require` writes (for example `^8.5`) already allows the newer lines. If you pinned a line with a tilde constraint such as `~8.5.0`, widen it first, or Composer stays on `8.5.x` and cannot install on the new PHP version.

### Changelog

Every release is listed in the [changelog](https://github.com/Pharaonic/php-diff/blob/8.5.x/CHANGELOG.md) and on the [GitHub releases](https://github.com/Pharaonic/php-diff/releases) page.
