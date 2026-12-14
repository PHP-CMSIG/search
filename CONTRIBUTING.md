# Contributing to SEAL

Thank you for contributing! Develop changes in this monorepository, where the core,
adapters, and framework integrations can be tested together.

## Repository structure

| Directory | Contents |
| --- | --- |
| [`packages/seal/`](packages/seal/) | Core engine, schema, search conditions, shared adapter testing helpers, and core tests. |
| [`packages/`](packages/) | Search engine adapters and the Memory, Multi, and Read-Write adapters. |
| [`integrations/`](integrations/) | Symfony, Laravel, Spiral, Mezzio, and Yii integration packages. |
| [`.examples/`](.examples/) | Example framework applications and their integration tests. |
| [`docs/`](docs/) | User documentation, built with Sphinx. |
| [`.github/workflows/`](.github/workflows/) | CI commands and the test matrix. |

Packages have their own `composer.json`, dependencies, and development scripts.
Composer path repositories link local SEAL dependencies using symlinks, so changes
to the core are available to adapters and example applications without publishing
a release. Check the relevant package's `repositories` configuration when working
across packages.

## Prerequisites

- Use PHP 8.2 and Composer 2 for development, matching lint CI. Individual packages
  and dependency versions may have additional PHP or extension requirements; see
  their `composer.json` files and Composer's installation output.
- Install Docker with Docker Compose when testing adapters or examples that use
  external search services.
- Install Python 3.12 when building the documentation, matching documentation CI.

## Install dependencies

First fork [PHP-CMSIG/search](https://github.com/PHP-CMSIG/search) to your own
GitHub account and clone your fork. All contributors, including core maintainers,
must commit and push changes to their own fork and open pull requests from it.

Run the following commands from the repository root. On a feature branch based on
`0.12`, set the Composer root version so local path packages satisfy the `^0.12`
dependency constraints:

```bash
export COMPOSER_ROOT_VERSION=0.12.x-dev
```

Use the corresponding version when contributing to another release branch.

To install dependencies throughout the monorepository:

```bash
composer install
```

The root Composer install script uses `schranz/mono` to run `composer install` in
the packages, integrations, and example applications. This can require extensions
used by several different frameworks and search clients.

For a focused core change, install only its dependencies instead:

```bash
cd packages/seal
composer install
```

Use the same approach with the directory of the adapter, integration, or example
you are changing. Composer installs its local package dependencies through the
configured path repositories.

## Run tests and checks

From the package directory (for example, `packages/seal`), run:

```bash
composer test
composer lint
```

`lint` runs PHPStan, PHP CS Fixer and Rector in dry-run mode, and Composer
validation. To apply formatting and Rector changes, run:

```bash
composer fix
```

Review the resulting diff and rerun tests and lint. Navigate to the affected
package directory to run its scripts. The core and Memory adapter
tests do not need an external search service, making them useful starting points.

Return to the repository root before running checks across the monorepository.
For example, from `packages/seal`:

```bash
cd ../..
```

After installing dependencies at the root, start the shared search services and
run all tests:

```bash
export ALGOLIA_DSN='algolia://YOUR_APPLICATION_ID:YOUR_ADMIN_API_KEY'
docker compose up --wait
composer test
docker compose down
```

The root [`docker-compose.yml`](docker-compose.yml) provides Elasticsearch,
OpenSearch, Meilisearch, Redis, Typesense, and Solr for both adapter tests and
example applications. Elasticsearch uses port `9200` and OpenSearch uses `9201`.
Stop any package or example Compose stacks first so their published ports do not
conflict with the root stack. Run `docker compose down` when finished, including
after a failed test run.

[Algolia](https://www.algolia.com/) is a hosted service and requires credentials
for your own test account; the root Compose stack does not provide it. Algolia
offers a [free plan](https://www.algolia.com/pricing/free-plan) that you can use
for development and testing within its usage limits. Export `ALGOLIA_DSN` in the
shell running `composer test`, replacing the placeholders above with your credentials.

Run repository-wide lint or apply fixes from the root with:

```bash
composer lint
composer fix
```

Repository-wide tests require the search services and credentials used by the
individual suites. Start with checks for the packages affected by your change.
Framework integration behavior is also tested in the corresponding `.examples/`
application; consult [the test workflow](.github/workflows/test.yml) for the suites
run by CI.

## Test with a search service

Service-backed adapters provide Docker Compose configuration in their directory.
Use these for testing one adapter without starting the full root stack.
For example, starting from the repository root, test Meilisearch with:

```bash
cd packages/seal-meilisearch-adapter
composer install
docker compose up --wait
composer test
docker compose down
```

Run the shutdown command when finished, including after a failed test run.
The package's `phpunit.xml.dist` defines its default connection settings; inspect
that file and its Docker Compose configuration for hosts, ports, and credentials.
For hosted services such as Algolia, provide your own test-service credentials
through the environment variables used by the suite. Keep credentials out of Git
and use a service or account intended for tests, which create and remove indexes.

## Build the documentation

From the repository root, create a Python environment outside the checkout and
install the documentation dependencies:

```bash
python3 -m venv ../seal-docs-venv
source ../seal-docs-venv/bin/activate
python -m pip install -r docs/requirements.txt
composer build-docs
```

Open `docs/_build/index.html` to preview the generated documentation.

## Submit a pull request

- In your own fork, branch from the release branch you intend to target, commit
  and push your changes there, and open a PR against that release branch in
  `PHP-CMSIG/search`. This workflow applies to everyone, including core maintainers;
  do not push contribution branches directly to the upstream repository.
- Follow the surrounding code style and add or update tests alongside the affected
  package's existing tests. Check affected adapters or example applications when
  changing shared behavior.
- Update user documentation for changes to public behavior or APIs.
- Describe the problem, the resulting behavior, and which tests and lint checks
  you ran. Mention any relevant checks you could not run, such as suites requiring
  unavailable services.
