# Nadal review checklist

Each section lists what to check and why. Severity hints: **C** critical,
**M** major, **m** minor. Adjust them to the real impact.

## Contents

1. Layers and module boundaries
2. Pieces and responsibilities
3. Data access
4. Laravel pitfalls
5. Correctness
6. Security basics
7. Tests
8. Migrations, config, and operations
9. Naming and documentation

## 1. Layers and module boundaries

- **M** `Application` uses `Request`, `JsonResponse`, `response()`, a
  `Resource`, `Auth::user()`, or an `Infrastructure` class. The use case must
  stay reusable from HTTP, commands, and jobs; the controller translates.
- **M** `Domain` depends on `Infrastructure`, `Request`, `Auth`, `response()`,
  or `abort()`.
- **M** A use case calls another use case. Move the shared logic to a service,
  rule, helper, listener, or repository method.
- **M** A module imports another module's internals (entity, concrete
  repository, controller, resource). Cross-context communication goes through a
  port (interface owned by the consumer), a read model, or an after-commit
  event, with IDs, scalars, or DTOs as parameters.
- **M** The change adds an entry to `architecture-baseline.php`. The baseline
  can only shrink; a new exception needs an architectural decision.
- **m** New code in `Shared` that is not really cross-cutting.

## 2. Pieces and responsibilities

| Piece | Should | Should not |
| --- | --- | --- |
| Controller | Receive the validated request, read auth/locale, call one injected use case, map the result to a Resource/status | `new` a use case, `app()` resolution, business rules, queries |
| Validator (FormRequest) | Declare rules, `prepareForValidation`, instantiate rules with injected dependencies | `new Repository`, `app(...)`, complex queries |
| Rule | One validation, dependencies by constructor | Resolve its own dependencies |
| Use case | Orchestrate one entrypoint, depend on contracts, return entity/DTO/collection/`void` | HTTP types, other use cases, Eloquent queries |
| Service | Shared logic with a clear name | Become a dumping ground of unrelated logic |
| Repository | Every Eloquent/`DB::table()` query of its owner, implement the `Domain/Contracts` interface, explicit return types | Business rules, misleading names (`isX` returning an entity) |
| Resource | Shape the HTTP response | Queries or business logic |
| Provider | Bind contracts to implementations | Logic |

```php
// Bad: controller builds its dependencies
public function store(StoreDrawValidator $request)
{
    $useCase = new CreateDraw(new DrawRepository(new Draw()));
}

// Good: injected use case, controller only translates
public function store(StoreDrawValidator $request, CreateDraw $createDraw): JsonResponse
{
    $draw = $createDraw->execute($request->validated());

    return (new DrawResource($draw))->response()->setStatusCode(201);
}
```

## 3. Data access

- **M** Eloquent or `DB::table()` outside a repository when a repository
  exists for that owner. Before adding a method, check whether an equivalent
  one already exists.
- **M** N+1: relations accessed inside loops or Resources without eager
  loading. Look at Resources that read relations and at loops over
  collections.

```php
// Bad: one query per draw
foreach ($draws as $draw) {
    $draw->tournament->name;
}

// Good: load once in the repository
$this->model->newQuery()->with('tournament')->get();
```

- **M** Unbounded reads (`all()`, `get()` on large tables) on endpoints that
  should paginate or filter.
- **M** Multi-write flows without a transaction, or a transaction that wraps
  external calls (mail, S3, HTTP).
- **m** Selecting all columns when a read model needs a few.

## 4. Laravel pitfalls

- **C** Mass assignment from raw input: `create($request->all())` or a model
  without a restrictive `$fillable`. Use `validated()` data.
- **C** Raw SQL with interpolated input in `DB::raw`, `whereRaw`,
  `orderByRaw`, or `selectRaw`. Use bindings.
- **M** Events, listeners, or jobs that act on data written in a transaction
  but are not dispatched after commit (`ShouldDispatchAfterCommit`,
  `afterCommit()`).
- **M** Jobs and listeners that are not idempotent or have no retry policy.
- **M** `env()` outside `config/` files; it returns `null` when config is
  cached.
- **m** Dates without an explicit timezone where the business rule depends on
  it.

## 5. Correctness

- **C** Wrong business result: scoring, ranking, draw progression, deadlines.
  Compare against `docs/` and `../docs/` (for example
  `../docs/calculo-ranking.md`, `../docs/tournament-draw.md`) when they cover
  the flow.
- **M** Unhandled `null`, empty collections, boundary values, and state
  transitions that are not allowed (for example, editing a finished draw).
- **M** Race conditions on concurrent writes (double submit, two jobs on the
  same record) without locks or unique constraints.
- **M** Errors swallowed or turned into the wrong HTTP status.

## 6. Security basics

The full assessment belongs to the `security-specialist` agent. Still flag
what is visible during the review:

- **C** Missing authorization: an endpoint or validator that lets a user act
  on another user's resources (`authorize()`, policies, ownership checks).
- **C** Secrets, tokens, or credentials in code, logs, or responses.
- **M** Resources that expose internal or personal fields (emails, tokens,
  flags) to the wrong audience.
- **M** User input reaching file paths, URLs, or redirects without
  validation.

## 7. Tests

- **M** Changed endpoint or entrypoint without an integration test under the
  module's `Infrastructure/.../Tests/Integration`.
- **M** Collaborator with behavior of its own (service, rule, helper,
  listener, event, mailable, concrete repository method) without a unit test
  under `Tests/Unit`.
- **M** Integration tests that mock internal pieces. Only external systems
  (mail, S3, payments, third-party APIs) may be faked.
- **M** No failure cases, or no assertion that a failed request leaves no
  writes and no side effects.
- **m** Repository tests that repeat inherited `BaseRepository` operations
  (`save`, `find`, `update`, `destroy`).
- **m** Unit tests that extend `Tests\TestCase` without needing the
  framework, or that hit the database when a double would do.
- **m** File order: happy paths, then failures, then private helpers.
- **m** Tests that assert implementation details instead of behavior.

## 8. Migrations, config, and operations

- **C** Editing an existing migration that may already run in production.
  Add a new migration instead.
- **M** Destructive migration (drop, rename, type change) without a data plan
  or a backward-compatible rollout.
- **M** New env variable, queue, schedule, or external service without
  documentation and `.env.example`.
- **M** Factory or unique-constraint changes that can break other tests.

## 9. Naming and documentation

- **m** Names that do not follow the conventions: use case `VerbObject`,
  `<Resource>Controller`, `<Action>Validator`, `<Entity>Repository` with
  `<Entity>RepositoryInterface`, `<Entity>Resource`, declarative rule names.
- **m** Magic numbers or strings for business values; use enums or named
  constants.
- **m** Changed HTTP contract without updated OpenAPI annotations, or a
  response-shape change not flagged for federer.
