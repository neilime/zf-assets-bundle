# Development

Use the PHP and Composer dependencies declared in
[composer.json](../../composer.json). Tests also require GD with JPEG support.

```sh
composer install --no-scripts --no-plugins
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

Add jobs to [CI checks](../../.github/workflows/__checks.yml). Repository
quality checks run Super-Linter, CodeQL for GitHub Actions and action pinning.
PHP CI selects the runtime from Composer, validates syntax and package metadata,
runs PHPUnit and installs a source archive in an isolated Composer consumer.
PHPUnit exercises the bundled asset fixtures and expected output files directly.
The shared workflow publishes one report even when checks fail. The final CI
check requires both the checks and report publication to succeed.

Dependabot maintains Composer dependencies and GitHub Actions. Pull request
titles use Conventional Commits.

## Releases

Run the Release workflow manually, or let its weekly schedule check for changes.
The shared preparation workflow derives the version from conventional changes;
no relevant change skips publication unless a manual run requests `force`.
Publication requires successful validation and creates the version tag and
GitHub release. Composer package versions come from tags.

Packagist must be connected to this repository to import new tags. The optional
`CHANGELOG_SUMMARY` secret configures release summaries through the shared
HoverKraft publishing actions. Release preparation on pull requests only
maintains release metadata; it does not publish packages.
