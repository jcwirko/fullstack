# Fullstack API

Backend-only RESTful API built with Laravel 13 on PHP 8.5.

## Scope

- The Inertia/React starter kit files (`resources/js`, Vite, Tailwind, Wayfinder) are out of scope. Do not add or edit frontend code, and do not remove those packages without approval.
- Expose every endpoint as JSON under `routes/api.php` (create it with `php artisan install:api` if it does not exist yet), inside the `v1` group so URLs start with `/api/v1/`, using Form Requests for validation and Eloquent API Resources for responses.

## Clarify before implementing

When a feature or fix request leaves something open, ask the user before writing code instead of assuming. Guessing a requirement produces code that has to be rewritten, and the user prefers a short question over a wrong implementation.

Before implementing, check that the request defines at least:

- The endpoint: HTTP method, path and which resource it belongs to.
- The input fields and their validations (required, types, formats, lengths, uniqueness, custom rules).
- The response: status codes, fields returned and error cases.
- The flow: every action it triggers (persistence, emails, jobs, external calls) and in what order.
- Business rules and edge cases: conditions, limits, what happens with invalid or missing data.
- Authorization: who can call it.

If any of these is missing or ambiguous, ask concrete questions grouped in one message (for example: "Which validations does the email field have?") and wait for the answer. Do not invent validations, fields or behavior. When something has an obvious default that follows the existing rules, state the assumption in the plan so the user can correct it.

## Architecture rules

The project's architecture is defined in `.ai/rules/`: a versioned API (`/api/v1/...` routes and a `V1` subfolder and namespace in every API folder: controllers, requests, resources, rules, factories, repositories, services, adapters, Swagger and tests), one endpoint per flow, resource controllers that only coordinate, validation in Form Requests and custom Rules, Factories to build instances and Repositories to persist them, an L5 Swagger specification in `app/Swagger/V1/<Resource>` for every new or changed endpoint, and unit tests (`tests/Unit`, every method of every new class) plus integration tests (`tests/Integration/V1`, the full flow of every endpoint). Read `.ai/rules/index.md` and every rule file whose globs match the paths in scope before writing code. These rules take precedence over skills and generic guidelines.

## Design principles

Activate the `design-principles` skill for every feature, bug fix or refactor: plan the smallest change before coding and run its self-review checklist before declaring the work done.

## Workflow

To implement a feature or endpoint, follow the `feature` skill: clarify, plan, write the failing integration tests from the contract, build each V1 layer test-first with its unit tests (TDD), Swagger, checks (`make pint`, `make lint-check`, `make analyse`, `make test`, `make swagger`) and review. In Claude Code it delegates the failing integration tests to the `test-writer` agent and the review to the `reviewer` agent (`.claude/agents/`); for a review on request, use the `code-reviewer` skill.

## Environment

The app runs in Docker (`compose.yaml`). Run PHP, Artisan, Composer and tests inside the `fullstack-php` container, never on the host:

| Task                 | Command                                            |
| -------------------- | -------------------------------------------------- |
| Artisan              | `make artisan c="route:list"`                      |
| Tests                | `make test` or `make test f=<filter>`              |
| Unit tests           | `make test-unit`                                   |
| Integration tests    | `make test-integration`                            |
| Pint                 | `make pint`                                        |
| Style check          | `make lint-check`                                  |
| Static analysis      | `make analyse`                                     |
| OpenAPI docs         | `make swagger`                                     |
| Shell                | `make shell`                                       |
| Rebuild DB and seed  | `make fresh`                                       |
| Queue worker logs    | `make logs s=fullstack-queue`                      |
| Reload queue worker  | `make queue-restart` (required after code changes) |

When calling `docker compose` directly, prefix it with `USER_ID=$(id -u) GROUP_ID=$(id -g)`. Wherever the Boost guidelines below say `php artisan ...` or `vendor/bin/...`, run it through these commands.

- Database: MySQL (`fullstack-mysql`). Tests use in-memory SQLite (`phpunit.xml`), with `QUEUE_CONNECTION=sync` and `MAIL_MAILER=array`.
- Queue: `database` driver, processed by the `fullstack-queue` container.
- Mail: `MAIL_MAILER=log`.

## Maintenance

Do not run `php artisan boost:update` or `boost:install`. They regenerate frontend guidelines and skills that were removed on purpose.

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
