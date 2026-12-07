# Breaking changes: 5 -> main

Compared: `5` (61fa4a8) -> `main` (a349528), generated 2026-12-07.

## Summary

The module now requires Silverstripe framework and CMS 6, and `canArchive()` / `canDelete()` now return `null` instead of `true` when an item may be archived.

## Breaking changes

### PHP

- `Sunnysideup\AvoidChildDeletion\Extensions\AvoidChildDeletion::canArchive()` now returns `false` (has children or is too important) or `null` (previously `true`). Returning `null` lets core permission checks decide instead of being bypassed. Code that strictly compared the result with `true` will break. Check for truthiness or `!== false` instead. Because `canDelete()` delegates to `canArchive()` (as far as the diff context shows), it is affected too (unconfirmed).

### Composer

- `silverstripe/framework` constraint changed from `^4.0 || ^5.0` to `^6.0`. Silverstripe 4 and 5 sites can no longer install this branch. Upgrade to Silverstripe 6 first.
- New requirement: `silverstripe/cms` `^6.0`. Sites without the CMS can no longer install the module.
