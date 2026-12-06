# Architecture

Every request follows the same path, and each layer has exactly one job. Keeping
the path fixed makes any feature easy to find and to review: you always know
where validation, creation, persistence and side effects live.

```text
Route (one endpoint per flow)
  -> Form Request          validates the input (app/Http/Requests/V1, app/Rules/V1)
                           and authorizes it through a Policy (app/Policies/V1)
  -> Controller            coordinates the calls, no business logic
       -> Factory          builds the model instance when it needs logic
       -> Repository       persists and queries models, always used through
                           its contract (app/Contracts/Repositories/V1)
       -> Service          business logic that does not belong to one model
       -> Adapter          wraps an external system (mail, third-party APIs)
  -> API Resource          shapes the JSON response
```

| Layer | Location | Responsibility |
| --- | --- | --- |
| Route | `routes/api.php`, inside the `v1` group | Maps one endpoint to one controller method |
| Form Request | `app/Http/Requests/V1` | All input validation and authorization |
| Rule | `app/Rules/V1` | Reusable custom validation, used only from Form Requests |
| Policy | `app/Policies/V1` | Authorization rules for one model, called from Form Requests |
| Controller | `app/Http/Controllers/V1` | Calls the other layers in order and returns a resource |
| Factory | `app/Factories/V1` | Builds a model instance when creating it involves logic |
| Repository contract | `app/Contracts/Repositories/V1` | Interface that fixes the public methods of one repository |
| Repository | `app/Repositories/V1` | All reads and writes to the database for one model, implementing its contract |
| Service | `app/Services/V1` | Business logic and calculations |
| Adapter | `app/Adapters/V1` | Communication with external systems |
| API Resource | `app/Http/Resources/V1` | Output shape of every response |
| Swagger | `app/Swagger/V1/<Resource>` | OpenAPI specification of each endpoint |
| Job | `app/Jobs/V1` | Side effects that run outside the request |
| Enum | `app/Enums` | Fixed sets of values, usually cast by models (not versioned) |
| Provider | `app/Providers` | Container bindings and registrations (not versioned) |

Create a folder only when the first class that belongs to it is needed.

Policies live under `V1`, so Laravel does not discover them by name: register
each one with `Gate::policy(Quiz::class, QuizPolicy::class)` in
`AppServiceProvider::boot()`. A Form Request authorizes through it:
`return $this->user()->can('update', $this->route('quiz'));`.

## API versioning

The API is versioned, and everything built for it lives under its version, so
a future `v2` can be added next to `v1` without touching it.

- Routes: every endpoint is registered inside the `v1` group of
  `routes/api.php`, so its URL starts with `/api/v1/<resource>`:

  ```php
  Route::prefix('v1')->name('v1.')->group(function () {
      Route::apiResource('users', UserController::class);
  });
  ```

- Folders: every folder created for the API has a `V1` subfolder, and the
  namespace follows it: `app/Http/Controllers/V1/UserController.php` is
  `App\Http\Controllers\V1\UserController`. This applies to Controllers,
  Requests, Resources, Rules, Policies, Factories, Contracts, Repositories,
  Services, Adapters, Swagger, and any other folder the API needs (Jobs, Mail,
  Events, Listeners). In folders with subgroups, `V1` goes after the subgroup:
  `app/Contracts/Repositories/V1/UserRepositoryInterface.php`.
- Tests mirror the same structure: `tests/Unit/<Layer>/V1/...` and
  `tests/Integration/V1/<Resource>/...`.
- Not versioned, because they describe the stored data shared by every
  version: Eloquent models (`app/Models`), the enums they cast to, everything in
  `database/` (migrations, seeders, model factories) and service providers.
