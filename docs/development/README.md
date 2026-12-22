# Development

## Setup

Use Docker and Make, or reopen the repository in a Dev Container. The Dev
Container runs `make setup` automatically. On the host, start with the same
command. It builds the PHP image and resolves the local Composer dependencies.

```sh
make setup
make lint
make test
```

`make ci` runs lint and tests together after setup. Run `make help` to list
project commands and `make shell` to open a terminal in the PHP image.
Pass PHPUnit arguments with `make test ARGS='--coverage-text'`.

The default image uses the newest stable PHP version allowed by
`composer.json`. The resolver comes from the same commit as the PHP CI workflow
in `.github/workflows/__checks.yml`. Rerun setup to pick up a new patch.

The image includes GD with JPEG support, Intl, ZIP and PCOV. To use a specific
compatible PHP patch, pass the same `PHP_VERSION` to setup and subsequent
commands.

## Using PHP on the host

Use PHP 8.4 with GD and JPEG support. The Composer platform setting targets
PHP 8.4.0 so dependency resolution also works in the newer Super-Linter
runtime. Check the real PHP version and installed extensions locally.

```sh
composer install --no-scripts --no-plugins
composer check-platform-reqs
composer lint
composer test
```

The shared workflow adds JUnit and Cobertura output to the same PHPUnit
command. To inspect coverage locally, enable Xdebug coverage or PCOV and run
`composer test -- --coverage-text`. Tests use local fixtures and clean up their
generated asset directories.

## Continuous integration

[Main CI](../../.github/workflows/main-ci.yml) runs on pushes to `master` and
manual dispatches. [Pull request CI](../../.github/workflows/pull-request-ci.yml)
runs on pull requests and merge groups. Both entry points and release validation
call the [shared workflow](../../.github/workflows/__shared-ci.yml).

Add jobs to [CI checks](../../.github/workflows/__checks.yml). Super-Linter
checks changed files on pull requests and the full tree on other events.
Repository checks also run CodeQL for GitHub Actions and verify action pins.
Configure individual tools in
[.github/linters](../../.github/linters) and [biome.json](../../biome.json).
Keep bundled assets and expected output under `tests/_files/` unchanged.
PHPUnit compares these fixtures directly.

PHP CI selects the runtime from Composer, validates syntax and package metadata,
runs PHPUnit and installs a source archive in an isolated Composer consumer.
The [package check](../../tests/check-package.php) verifies that the installed
module exposes both CLI commands and can autoload its factories.

The shared workflow publishes one report even when checks fail. The final CI
check requires both the checks and report publication to succeed.

Dependabot updates Composer dependencies, GitHub Actions and Dev Container
features. Renovate tracks the Dockerfile, including Debian packages and PCOV.
Pull request titles use Conventional Commits.

## Releases

Run the Release workflow manually, or let its weekly schedule check for changes.
The shared preparation workflow derives the version from conventional changes.
Without a relevant change, only a manual run with `force` publishes a release.
Publication requires successful validation and creates the version tag and
GitHub release. Composer package versions come from tags.

Packagist must be connected to this repository to import new tags. The optional
`CHANGELOG_SUMMARY` secret configures release summaries through the shared
HoverKraft publishing actions. Release preparation on pull requests only
maintains release metadata; it does not publish packages.
