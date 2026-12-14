# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Changed
- ci: use the upgrade-status:analyze command name

## [1.3.5] - 2026-12-14
### Added
- build(deps): allow drupal/coder ^9

### Changed
- ci: test Drupal 11.4 as a stable version
- build(docker): use Drupal 11.4 as default base image
- ci: run Upgrade Status on Drupal 11.4
- docs(gitlab-ci): refresh outdated Drupal versions in comments
- ci(gitlab): ignore the toolbar module deprecation on Drupal 11.5
- fix: make the toolbar module an optional dependency
- ci: test Drupal 11.5 as a stable version
- build(docker): use Drupal 11.5 as default base image
- ci(gitlab): always run the next minor Drupal version
- docs(gitlab-ci): refresh outdated Drupal versions in comments

### Removed
- ci: remove PhpDeprecationDetector (phpdd) job, tool and docs

### Fixed
- fix(ci): use the PHPMD 3 `analyze` command

## [1.3.4] - 2026-10-15
### Changed
- build(docker): use Drupal 11.3 as default base image
- ci(styles): run code styles jobs on PHP 8.4
- fix permission names and supported Drupal versions in README
- test(phpunit): add Group attributes next to @group annotations
- refactor(php): mark internal classes as final
- refactor(hooks): migrate to attribute-based OOP hooks
- refactor(php): use constructor property promotion
- ci(phpcs): exclude generated gitlab_templates_version.txt
- fix(gitlab-ci): strip all PHPUnit attributes for phpstan on previous major
- docs(gitlab-ci): refresh outdated Drupal versions in comments

### Fixed
- add codesniffer to the cspell project dictionary
- fix(routing): drop non-existing permission from the overview route
- fix(settings): validate deploy hook URLs
- fix(config): declare the deploy hooks sequence schema with the current syntax

## [1.3.3] - 2026-05-18
### Added
- add experimental coverage of Drupal 11.4

### Changed
- add PHPUnit 10 PHP attributes (`#[RunTestsInSeparateProcesses]`) to all test classes
- run upgrade-status against Drupal 11.3

## [1.3.2] - 2026-02-13
### Added
- add official support of drupal 10.6
- add official support of drupal 11.3

### Changed
- add sirbrillig to cspell words
- deprecation Notice: Function curl_close is deprecated since 8.5 what a NOP since 8.0.0

## [1.3.1] - 2025-11-07
### Added
- add official support of drupal 10.5
- add official support of drupal 11.2

### Fixed
- fix dependabot file

### Removed
- drop coverage of Drupal 10.0.x
- drop coverage of Drupal 10.1.x
- drop coverage of Drupal 10.2.x
- drop coverage of Drupal 10.3.x
- drop coverage of Drupal 10.4.x

## [1.3.0] - 2025-06-03
### Removed
- drop support of Drupal 9.x

## [1.2.0] - 2025-02-26
### Added
- add coverage of Drupal 10.2.x
- add Drupal GitlabCI
- add phpstan.neon in order to ignore new static() errors
- add cpsell prject words for Gitlab-CI
- add official stable support for drupal 10.4
- add official stable support for drupal 11.1

### Removed
- drop tests support on Drupal <= 9.4
- remove legacy version annotation on docker-compose.yml

### Fixed
- fix phpcs use statements sorted alphabetically
- fix usage of print_r

### Changed
- run & fix css using stylelintrc from Drupal core
- update Docker MariaDB 10.3 -> 10.6

## [1.1.0] - 2022-12-02
### Added
- add official support of drupal 9.5 & 10.0

### Removed
- drop support of drupal below 9.3.x
- remove satackey/action-docker-layer-caching on Github Actions

### Fixed
- issue #3285626 by viniciuscosta, mrinalini9, bruno.bicudo, akshaydalvi212, sourabhjain, Arturo1007, wengerk, RenatoCostaDev, beatrizramos: Fix Coding Standards

## [1.0.0] - 2022-10-21
### Added
- add dependabot for Github Action dependency
- update changelog form to follow keepachangelog format
- run tests CI (Github Actions) on all push
- drop support of Drupal 8 and better support of Drupal 9+
- add job Upgrade Status to Github Actions

### Changed
- disable deprecation notice PHPUnit

## [1.0.0-rc1] - (2020-08-10)
### Added
- first alpha release of Vercel Deploy

[Unreleased]: https://github.com/antistatique/drupal-vercel-deploy/compare/1.3.5...HEAD
[1.3.5]: https://github.com/antistatique/drupal-vercel-deploy/compare/1.3.4...1.3.5
[1.3.4]: https://github.com/antistatique/drupal-vercel-deploy/compare/1.3.3...1.3.4
[1.3.3]: https://github.com/antistatique/drupal-vercel-deploy/compare/1.3.2...1.3.3
[1.3.2]: https://github.com/antistatique/drupal-vercel-deploy/compare/1.3.1...1.3.2
[1.3.1]: https://github.com/antistatique/drupal-vercel-deploy/compare/1.3.0...1.3.1
[1.3.0]: https://github.com/antistatique/drupal-vercel-deploy/compare/1.2.0...1.3.0
[1.2.0]: https://github.com/antistatique/drupal-vercel-deploy/compare/1.1.0...1.2.0
[1.1.0]: https://github.com/antistatique/drupal-vercel-deploy/compare/1.0.0...1.1.0
[1.0.0]: https://github.com/antistatique/drupal-vercel-deploy/compare/1.0.0-rc1...1.0.0
[1.0.0-rc1]: https://github.com/antistatique/drupal-vercel-deploy/releases/tag/1.0.0-rc1
