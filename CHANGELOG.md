# Changelog

All notable changes to this project are documented here.

## 8.6.0 - 2026-12-01

The `8.6.x` line targets PHP 8.6. Output is identical to `8.5.1`.

### Changed

- **Requires PHP `>=8.6 <8.7`.** Use the `8.5.x` line on PHP 8.5.
- Development tooling moves to Pest 5, PHPUnit 13, PHPStan 2.2.15 and Pint 1.30.6, since Pest 4 cannot install on PHP 8.6.

## 8.5.1 - 2026-12-01

### Fixed

- Hunk grouping is written so PHPStan 2.3.7 analyses it without errors; hunks are unchanged.

### Changed

- Internal classes moved out of `Support\` into `Engine\` and `Paths\`, and the unused `Support\Missing` was removed. All of them are `@internal`, so the public API is unchanged.
- The build runs staged checks (validate, style, analysis, tests on lowest and highest dependencies on Ubuntu and Windows, security, archive) behind one Quality gate, and requires PHPUnit 12.5.8 or later for development.

## 8.5.0 - 2026-10-16

The `8.5.x` line targets PHP 8.5. Its public API and its output are identical to `8.4.0`.

### Changed

- **Requires PHP `>=8.5 <8.6`.** Use the `8.4.x` line on PHP 8.4.

## 8.4.0 - 2026-10-16

The `8.4.x` line targets PHP 8.4. Its public API and its output are identical to `8.3.0`.

### Changed

- **Requires PHP `>=8.4 <8.5`.** Use the `8.3.x` line on PHP 8.3.

## 8.3.0 - 2026-10-16

The `8.3.x` line targets PHP 8.3. Its public API and its output are identical to `8.2.0`.

### Changed

- **Requires PHP `>=8.3 <8.4`.** Use the `8.2.x` line on PHP 8.2.

## 8.2.0 - 2026-10-16

The `8.2.x` line targets PHP 8.2. Its public API and its output are identical to `8.1.0`.

### Changed

- **Requires PHP `>=8.2 <8.3`.** Use the `8.1.x` line on PHP 8.1.

## 8.1.0 - 2026-10-16

The `8.1.x` line targets PHP 8.1. Its public API and its output are identical to `8.0.0`.

### Changed

- **Requires PHP `>=8.1 <8.2`.** Use the `8.0.x` line on PHP 8.0.

## 8.0.0 - 2026-10-16

### Added

- `Diff::between()`: structured diffs of `null`, scalars, arrays and objects, reported as `added`, `removed`, `modified` and `moved` changes with their paths and old and new values. Scalars are compared strictly, `NAN` equals `NAN` and `-0.0` equals `0.0`, map key order is ignored, and a missing key is not `null`.
- Containers above a change are reported as aggregate `modified` changes, parents before their descendants; the root is never an aggregate.
- `DiffResult`: `hasChanges()`, `hasChanged()`, `wasAdded()`, `wasRemoved()`, `wasModified()`, `wasMoved()`, `changes()`, `added()`, `removed()`, `modified()`, `moved()`, `at()`, `under()`, `stats()`, `count()`, iteration, `toArray()` and `toJson()`.
- `Path` with dot notation (`\.`, `\*` and `\\` escape a literal character) and RFC 6901 JSON Pointers.
- `DiffOptions`: `ignore()`, `only()` and `redact()` with `*` wildcards, `maxDepth()` (64 by default) and `floatTolerance()`.
- Lists: the `sequence` strategy (the default) aligns items like lines of text and pairs replaced items conservatively; `position` and `unordered` strategies through `listStrategy()`; records identified by one or more keys through `identify()`; and `detectMoves()` for identified records that changed their relative order.
- Objects: dates are compared by instant, `JsonSerializable` objects through `jsonSerialize()` and `stdClass` as a map; `normalize()` and `compare()` register rules for any class or interface. Unsupported values and objects that contain themselves throw an `UnsupportedValueException` that names the path.
- `Diff::text()`: line diffs with the Myers algorithm, `"\n"`, `"\r\n"` and `"\r"` treated alike, final newlines compared, hunks with `context()` lines, and `ignoreWhitespaceChanges()` and `ignoreTrailingWhitespace()`.
- Modified line pairing with `similarityThreshold()`, and inline highlighting by word or grapheme cluster through `inline()`.
- `TextDiffResult::toUnified()`, which `git apply` and `patch` accept, and `toHtml()`, an escaped GitHub-style table styled by the optional `resources/diff.css`.
- Text limits: `maxLines()` (20,000 by default), `maxInputBytes()` (4 MiB by default) and `maxInlineLength()` (1,000 bytes by default).
- Every exception implements `DiffException`: `UnsupportedValueException`, `MaximumDepthExceededException`, `IdentityException` and `InputLimitExceededException`.
