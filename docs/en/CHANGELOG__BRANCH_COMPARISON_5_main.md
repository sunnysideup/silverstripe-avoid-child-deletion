# Breaking changes: 5 -> main

Compared: `5` (61fa4a8) -> `main` (3b511c3), generated 2026-12-07.

## Summary

The module now requires Silverstripe framework and CMS 6, and `AvoidChildDeletion::canArchive()` now returns `false` or `null` instead of `true`/`false`.

## Breaking changes

### PHP

- `Sunnysideup\AvoidChildDeletion\Extensions\AvoidChildDeletion::canArchive()` changed its return value. It used to return `true` when the record had no children and was not too important. It now returns `false` in the blocking case and `null` otherwise.
  - What breaks: code that relied on a strict `true` result from this method (for example `=== true`) will now get `null`.
  - How to fix: treat `null` as "no opinion", so core permission checks decide. Use a loose check, or call `$record->canArchive()` through the normal permission flow.
  - Related: the method that calls `canArchive()` (just above it in the same class) inherits the new return value. This is (unconfirmed), because the diff does not show that method's body.

### Composer

- `silverstripe/framework` constraint changed from `^4.0 || ^5.0` to `^6.0`. Silverstripe 4 and 5 sites can no longer install this version.
- `silverstripe/cms` `^6.0` is now a required package. Projects using only the framework will now pull in the CMS.
- The `suggested` key changed from `{}` to `[]`. This is cosmetic and has no effect on installs.
- Fix: upgrade the project to Silverstripe 6 before switching to `main`. Otherwise stay on branch `5`.
