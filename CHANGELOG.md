# Changelog

All notable changes to `masilia/ibexa-ai-craft` are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/) (before 1.0, a minor version may contain breaking changes).

## [Unreleased]

## [4.1.3] - 2026-12-21

### Changed
- Works with `masilia/ibexa-blocks` 0.17 (`^0.13 || ^0.14 || ^0.15 || ^0.16 || ^0.17`). 0.17 only adds (the taxonomy fields of the tags and categories in the search and the lists) and removes nothing this package uses; the tests and PHPStan pass against 0.17.

## [4.1.2] - 2026-12-20

### Changed
- Works with `masilia/ibexa-blocks` 0.15 and 0.16 (`^0.13 || ^0.14 || ^0.15 || ^0.16`). They only add (the menu provider of the current page, the SEO head contract) and remove nothing this package uses; the tests and PHPStan pass against 0.16.
- CI and release use the shared workflows of `ibexa-dev-tools` 1.0.7 (it ignores the `api-platform/core` advisories).

## [4.1.1] - 2026-12-08

### Changed
- Requires `masilia/ibexa-ai` `^3.1` (it was `^3.0`: 3.0.0 needs the kit `^0.2`, which cannot be installed with `^1.0` that `masilia/ibexa-sites` 1.0 needs).
- Works with `masilia/ibexa-blocks` 0.14 (`^0.13 || ^0.14`). 0.14 removes the adapter of the Novactive menu manager and nothing else of what this package uses (the contracts of blocks); the tests run on both 0.13 and 0.14.

## [4.1.0] - 2026-12-06

### Changed
- Requires `masilia/ibexa-sites` `^1.0` (it was `^0.3`) and `masilia/ibexa-blocks` `^0.13` (it was `^0.9 || ^0.10 || ^0.11 || ^0.12`), and PHP `^8.3` (it was `>=8.3`, which also allowed PHP 9). The range of blocks is one version because `masilia/ibexa-sites` 1.0 refuses an older one (`conflict`), and a range that Composer could not install would only look wide. Update them together: `composer update masilia/ibexa-ai-craft masilia/ibexa-blocks masilia/ibexa-sites`. The capabilities, the conventions and what the assistant does are the same.
- The tools of the CI come from Packagist (`masilia/ibexa-dev-tools` `^1.0`: no `repositories` entry is left), the shared workflows are pinned to a tag, and the comparison with the previous version (`roave/backward-compatibility-check`) now stops a release that breaks the API without saying so.

## [4.0.2] - 2026-11-30

### Changed
- Works with `masilia/ibexa-blocks` 0.12 (`^0.9 || ^0.10 || ^0.11 || ^0.12`). Nothing else changes: 0.12 only moved the windows of the layout to the design and removed its notifications, which this package never used.

## [4.0.1] - 2026-11-30

### Changed
- Works with `masilia/ibexa-blocks` 0.11 (`^0.9 || ^0.10 || ^0.11`). Nothing else changes: 0.11 only removed the deprecated newsletter configuration, which this package never used.

## [4.0.0] - 2026-11-30

### Removed
- **Breaking:** the capability `newsletter.subscribers.list` is a capability of `masilia/ibexa-newsletter` (same name, same behaviour, with a skill of its own): install that package to keep it. The sentence about it leaves the skill of this package.

### Changed
- **Breaking:** requires `masilia/ibexa-blocks` `^0.9 || ^0.10` (it was `^0.8`), see [UPGRADE.md](UPGRADE.md). The conventions of the front office are read through its contract `Masilia\Contracts\IbexaBlocks\SharedConventions` instead of the `SettingsProvider` of its bundle.
- **Breaking:** requires `masilia/ibexa-ai` `^3.0` (it was `^2.0 || ^3.0`) and `masilia/ibexa-sites` `^0.3` (it was `^0.1 || ^0.2 || ^0.3`): the lower bounds were not tested, and a `--prefer-lowest` run is now part of the CI.
- The classes of the library (`src/lib`) and of the bundle (`src/bundle`) are marked `@internal`, with the exception of the bundle class: what a project can rely on is the contracts, the configuration, the console commands, the routes and the Twig functions, as it always was. Nothing changes at run time.
- The release workflow compares the version with the previous one (`roave/backward-compatibility-check`) and reports what it finds; it never stops a release.
- PHPStan refuses an import of a class of another Masilia package (the rule of the layers of `masilia/ibexa-dev-tools` 0.2): this package uses the others through their contracts.
- The code is formatted by PHP CS Fixer and refactored by Rector with the presets of `masilia/ibexa-dev-tools` (`@Symfony`, PHP 8.3, typed constants, attributes of Symfony), and the CI checks both. No behaviour changes.
- PHPStan runs at level 8 with the strict rules (the shared configuration of `masilia/ibexa-dev-tools`, a development dependency). What changes for a user:
- PHPStan has no baseline any more: the remarks were fixed (the `$items` of the model are typed as untrusted, two dead `is_iterable()` guards and a redundant `??` are gone).

## [3.0.0] - 2026-11-27

### Changed
- `newsletter.subscribers.list` takes an optional `list` (the `newsletter.list_id` of a site) and its rows say their list: the subscribers are per list since `masilia/ibexa-blocks` 0.8 (all the lists by default).
- **Breaking:** needs `masilia/ibexa-blocks` ^0.8 (UPGRADE.md), whose settings are per site. The conventions of the front office (page type, blocks field, items fields, groups) are read for the site of the request each time they are used, through the new `ConventionsSource` (`DependencyInjection\BlocksConventions` in the bundle); the compiler pass that copied them at compilation, and the `masilia_blocks.conventions` parameter it read, are gone. `Support\Conventions` is its own source, so a class that was given one still works.

## [2.3.3] - 2026-11-26

### Changed
- Works with `masilia/ibexa-ai` 3 and `masilia/ibexa-sites` 0.3 (their constraints are widened; no code changes).

## [2.3.2] - 2026-11-20

### Added
- Docs: a *Stay informed* section in the README: how to be told of new releases (GitHub Watch, the releases feed, `composer outdated`, Dependabot) and where to read what changes.

## [2.3.1] - 2026-11-20

### Fixed
- `site.create_structure` fills the `logo_text` field of the layout with the name of the site when the layout type has one: the socle of `masilia/ibexa-blocks` makes it required, and the build refused such a layout ("has required fields a new site cannot fill: logo_text").

## [2.3.0] - 2026-11-20

### Changed
- Accepts `masilia/ibexa-blocks` 0.6 (`^0.3 || … || ^0.6`). `site.create_structure` makes the folder of the blocks of the home and of the pages only when their content type is a container.
- The blocks of a page or of the home page are made in a folder under that page, named after it (`<page name> Blocks`, setting `conventions.blocks_folder_suffix`, shared with `masilia_ibexa_blocks`), found by the remote id `<page remote id>_blocks` and made when missing; before, they went in a folder called "<page name> items" that was found by its name. `site.create_structure` makes the folder of the home and of each page. `site.add_blocks` refuses a page that is not a container and says how to change it. The items of a block keep their own folder. Blocks that exist elsewhere are not moved.

## [2.2.3] - 2026-11-19

### Added
- Docs: a *With Symfony Flex* section in the README and in the skill: the Masilia recipes (`MasiliaLabs/recipes`) enable the bundle and write its route and config files on `composer require`.

## [2.2.2] - 2026-11-19

### Added
- An agent skill, `skills/masilia-ibexa-ai-craft`, for AI coding agents that work with the package; the README says how to install it.

## [2.2.1] - 2026-11-19

### Changed
- Accepts `masilia/ibexa-blocks` 0.5 (`^0.3 || ^0.4 || ^0.5`). No change of behaviour.

## [2.2.0] - 2026-11-17

### Added
- `items_field_by_type`: the field that holds the child items of the block types that do not call it `items` (for example `info_cards: cards`); blocks and the assistant read it.

### Changed
- Accepts `masilia/ibexa-blocks` `^0.3 || ^0.4` and `masilia/ibexa-sites` `^0.1 || ^0.2`, and declares the dependencies the code uses directly.
- Examples and test fixtures are neutral (no project names).

## [2.1.0] - 2026-11-15

### Added
- `site.config.*` capabilities (list, describe, create, update, set status, delete, default siteaccess) on `masilia/ibexa-sites`.

## [2.0.0] - 2026-11-14

### Changed
- **Breaking:** the implementation moves to `src/lib` and the bundle keeps the Symfony integration; requires `masilia/ibexa-ai` `^2.0`.

## [1.0.0] - 2026-11-14

### Added
- Page composition, themes, lists, newsletter and item kinds, on the contracts of `masilia/ibexa-blocks` 0.3.

### Changed
- **Breaking:** follows the 1.0 AI OS (tools are capabilities); `site.create_structure` is validated and runs in one transaction with the conventions' types.

## [0.1.0] - 2026-11-13

First release: how Masilia sites are built, for the Ibexa AI OS.

### Added
- `site.conventions`: how the pages of a site are built, mined from the pages themselves.
- A self-test scenario for the page-of-blocks flow.

[Unreleased]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/4.1.3...HEAD
[4.1.3]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/4.1.2...4.1.3
[4.1.2]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/4.1.1...4.1.2
[4.1.1]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/4.1.0...4.1.1
[4.1.0]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/4.0.2...4.1.0
[4.0.2]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/4.0.1...4.0.2
[4.0.1]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/4.0.0...4.0.1
[4.0.0]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/3.0.0...4.0.0
[3.0.0]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/2.3.3...3.0.0
[2.3.3]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/2.3.2...2.3.3
[2.3.2]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/2.3.1...2.3.2
[2.3.1]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/2.3.0...2.3.1
[2.3.0]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/2.2.3...2.3.0
[2.2.3]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/2.2.2...2.2.3
[2.2.2]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/2.2.1...2.2.2
[2.2.1]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/2.2.0...2.2.1
[2.2.0]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/2.1.0...2.2.0
[2.1.0]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/2.0.0...2.1.0
[2.0.0]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/1.0.0...2.0.0
[1.0.0]: https://github.com/MasiliaLabs/ibexa-ai-craft/compare/0.1.0...1.0.0
[0.1.0]: https://github.com/MasiliaLabs/ibexa-ai-craft/releases/tag/0.1.0
