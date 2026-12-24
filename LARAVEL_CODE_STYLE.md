# Laravel Code Style Guide

Use this guide when adding a simple Laravel CRUD feature or a one-to-one / one-to-many relationship in another project. Replace `Product`, `Category`, and field names with the names used by that project.

## Style rules

- Keep controller actions separate: `index`, `create`, `store`, `show`, `edit`, `update`, and `destroy`.
- Validate request data into a `$validated` variable before saving.
- Use `Model::create($validated)` for new records and `$model->update($validated)` for edits.
- Add every mass-assigned column to the model's `$fillable` list.
- Use normal Laravel redirects and named routes.
- Keep Blade tags readable. Put opening and closing tags on separate lines and indent nested elements.
- Show validation messages beside the matching form field.
- Keep relationship methods in the model that owns the relationship.
- Do not add relationships that the feature does not need.

## Example CRUD: Product

This example assumes a `products` table with `name`, `description`, `price`, and `is_active` columns. Add a migration before using the model.

### Model: `app/Models/Product.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
```

### Controller: `app/Http/Controllers/ProductController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product added successfully.');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
```

The `boolean` helper handles an unchecked checkbox as `false`. The validation rule accepts the normal checkbox values (`0`, `1`, `true`, `false`, `on`, and `off`).

### Routes: `routes/web.php`

```php
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
```

### Create form: `resources/views/products/create.blade.php`

```blade
@extends('layouts.app')

@section('title', 'Add Product')

@section('main-content')
    <div class="card">
        <div class="card-body">
            <h1>
                Add product
            </h1>

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Name
                    </label>
                    <input
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror"
                    >
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">
                        Description
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">
                        Price
                    </label>
                    <input
                        id="price"
                        name="price"
                        type="number"
                        step="0.01"
                        value="{{ old('price') }}"
                        class="form-control @error('price') is-invalid @enderror"
                    >
                    @error('price')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input
                        id="is_active"
                        name="is_active"
                        type="checkbox"
                        value="1"
                        class="form-check-input"
                        @checked(old('is_active', true))
                    >
                    <label for="is_active" class="form-check-label">
                        Active
                    </label>
                </div>

                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Add product
                </button>
            </form>
        </div>
    </div>
@endsection
```

### Edit form

Use the same fields as the create form. Set the action to the update route, add `@method('PUT')`, and use `old()` with the saved value:

```blade
<form action="{{ route('products.update', $product) }}" method="POST">
    @csrf
    @method('PUT')

    <input
        name="name"
        value="{{ old('name', $product->name) }}"
        class="form-control"
    >

    <button type="submit" class="btn btn-primary">
        Save changes
    </button>
</form>
```

### Index table actions

```blade
<a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary">
    View
</a>

<a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">
    Edit
</a>

<form action="{{ route('products.destroy', $product) }}" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-sm btn-outline-danger">
        Delete
    </button>
</form>
```

## One-to-one relationship

Example: one `User` has one `UserProfile`, and one profile belongs to one user.

### Migration

Create the parent table first. The related table has a unique foreign key so each user can have only one profile.

```php
Schema::create('user_profiles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
    $table->string('phone')->nullable();
    $table->text('bio')->nullable();
    $table->timestamps();
});
```

### Models

Add the relationship method to `User`:

```php
use Illuminate\Database\Eloquent\Relations\HasOne;

public function profile(): HasOne
{
    return $this->hasOne(UserProfile::class);
}
```

Add the inverse method to `UserProfile`:

```php
use Illuminate\Database\Eloquent\Relations\BelongsTo;

public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
```

### Save profile fields

```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'phone' => 'nullable|string|max:30',
    'bio' => 'nullable|string|max:2000',
]);

$user->update([
    'name' => $validated['name'],
]);

$user->profile()->updateOrCreate(
    ['user_id' => $user->id],
    [
        'phone' => $validated['phone'] ?? null,
        'bio' => $validated['bio'] ?? null,
    ]
);
```

`updateOrCreate` creates the profile the first time and updates it on later saves.

## One-to-many relationship

Example: one `User` has many `Post` records, and each post belongs to one user.

### Migration

```php
Schema::create('posts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->text('body')->nullable();
    $table->timestamps();
});
```

### Models

Add to `User`:

```php
use Illuminate\Database\Eloquent\Relations\HasMany;

public function posts(): HasMany
{
    return $this->hasMany(Post::class);
}
```

Add to `Post`:

```php
use Illuminate\Database\Eloquent\Relations\BelongsTo;

public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
```

### Create a post for a user

The relationship fills in `user_id` for you:

```php
$validated = $request->validate([
    'title' => 'required|string|max:255',
    'body' => 'nullable|string|max:5000',
]);

$user->posts()->create($validated);
```

### List a user's posts

```php
$user->load('posts');

return view('users.show', compact('user'));
```

```blade
@forelse ($user->posts as $post)
    <article class="border rounded p-3 mb-3">
        <h2 class="h5">
            {{ $post->title }}
        </h2>
        <p>
            {{ $post->body }}
        </p>
    </article>
@empty
    <p>
        No posts have been added.
    </p>
@endforelse
```

### Update and delete a related post

Make sure the post belongs to the current user before changing it. A simple route model binding approach is to find the post through the user's relationship:

```php
$post = $user->posts()->findOrFail($postId);

$validated = $request->validate([
    'title' => 'required|string|max:255',
    'body' => 'nullable|string|max:5000',
]);

$post->update($validated);
```

```php
$post = $user->posts()->findOrFail($postId);
$post->delete();
```

## Naming and foreign keys

Laravel uses these conventional names automatically:

| Relationship | Foreign key column | Related table |
| --- | --- | --- |
| `User hasOne UserProfile` | `user_id` | `user_profiles` |
| `User hasMany Post` | `user_id` | `posts` |

When using different names, pass the foreign key as the second relationship argument, for example `hasMany(Post::class, 'owner_id')`.

## Basic checks after adding code

```bash
php artisan migrate
php artisan route:list
php artisan view:cache
```
