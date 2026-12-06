# Persistence: factories, repository contracts and repositories

Creating an instance and storing it are separate responsibilities. A Factory
knows how to build a valid model; a Repository knows how to read and write it.
Neither knows about HTTP.

## Building instances

- When the instance only needs the validated data, build it in the controller
  with `new Model($data)` (attributes must be fillable).
- When building it involves logic (defaults, derived values, normalizing input,
  related data), create a Factory in `app/Factories/V1`, for example
  `App\Factories\V1\UserFactory`, with a method that returns an unsaved model:

```php
namespace App\Factories\V1;

class UserFactory
{
    /**
     * @param  array{name: string, email: string, password: string}  $data
     */
    public function make(array $data): User
    {
        return new User([
            'name' => trim($data['name']),
            'email' => strtolower($data['email']),
            'password' => $data['password'],
        ]);
    }
}
```

- A Factory does not save. It returns the instance so the Repository persists it.
- Do not confuse these with Eloquent model factories in `database/factories`,
  which only create test data. Domain factories live in `App\Factories\V1`.

## Repositories

- One repository per model in `app/Repositories/V1`, for example
  `App\Repositories\V1\UserRepository`. Models themselves are not versioned
  (`App\Models\User`).
- Every repository implements a contract in `app/Contracts/Repositories/V1`,
  named `<Model>RepositoryInterface`. The contract fixes the public methods:
  it declares every one of them with full parameter and return types (and
  array shapes in PHPDoc), and the repository has no public method that is
  not in it.
- The repository is the only place that writes to the database or builds
  queries for its model: `save()`, `delete()`, `findById()`, and named query
  methods such as `findByEmail()`.
- Methods receive and return models or collections, never request objects or
  arrays of raw input.
- Inject the contract, never the concrete class, through the constructor of
  controllers, services and jobs. Bind each contract to its repository in the
  `$bindings` property of `App\Providers\RepositoryServiceProvider` (create it
  with `make artisan c="make:provider RepositoryServiceProvider --no-interaction"`,
  which registers it in `bootstrap/providers.php`).

```php
namespace App\Contracts\Repositories\V1;

interface UserRepositoryInterface
{
    public function save(User $user): User;

    public function findById(int $id): User;
}
```

```php
namespace App\Repositories\V1;

class UserRepository implements UserRepositoryInterface
{
    public function save(User $user): User
    {
        $user->save();

        return $user;
    }

    public function findById(int $id): User
    {
        return User::query()->findOrFail($id);
    }
}
```

```php
namespace App\Providers;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        UserRepositoryInterface::class => UserRepository::class,
    ];
}
```
