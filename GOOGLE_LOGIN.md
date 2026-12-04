# Login with Google — Simple Laravel Guide

This guide follows this project's code style: simple controller methods, Eloquent queries, Blade views, and named routes. All authentication code stays in `AuthController`.

Google login is already added to this project. The setup commands below are for understanding or rebuilding it in another project; do not add duplicate routes or migrations here.

## 1. Install Socialite

```bash
composer require laravel/socialite
```

Socialite handles the redirect to Google and reads the Google account after the user returns.

## 2. Configure Google credentials

Add your own OAuth credentials to `.env`:

```dotenv
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

The redirect URI registered for your Google OAuth client must match this callback URL exactly. Use the same hostname when opening the application; `localhost` and `127.0.0.1` are different hosts.

Keep the real client secret in `.env`, not in this guide or Git.

In `config/services.php`, add this inside the returned array:

```php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_REDIRECT_URI'),
],
```

After changing configuration:

```bash
php artisan config:clear
```

## 3. Add the Google ID column

This project already has:

`database/migrations/2026_12_04_053516_add_provider_ids_to_users_table.php`

Its `up()` method adds a nullable, unique Google ID:

```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('google_id')->nullable()->unique()->after('email');
    });
}
```

For a new project, generate a migration first:

```bash
php artisan make:migration add_google_id_to_users_table --table=users
```

Use the `up()` method above and this rollback method:

```php
public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('google_id');
    });
}
```

Apply pending migrations:

```bash
php artisan migrate
```

Normal email-and-password users can leave `google_id` empty.

## 4. Update the User model

In `app/Models/User.php`, include `google_id` in the existing fillable array:

```php
protected $fillable = [
    'name',
    'role',
    'email',
    'password',
    'google_id',
];
```

Keep the existing hidden fields and casts.

## 5. Add Google login to AuthController

File: `app/Http/Controllers/AuthController.php`

These are the imports used by the Google login methods. Add only imports that are missing:

```php
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;
```

Add these methods inside your existing `AuthController`. Keep the normal login, registration, and logout methods.

```php
public function redirectToGoogle()
{
    return Socialite::driver('google')->redirect();
}

public function handleGoogleCallback(Request $request)
{
    $googleUser = Socialite::driver('google')->user();

    $user = User::where('google_id', $googleUser->id)->first();

    if (!$user) {
        $user = User::create([
            'name' => $googleUser->name,
            'email' => $googleUser->email,
            'google_id' => $googleUser->id,
            'password' => Hash::make(Str::random(64)),
            'role' => 'user',
        ]);
    }

    Auth::login($user);
    $request->session()->regenerate();

    return $user->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.dashboard');
}
```

### How this code works

1. `redirectToGoogle()` sends the visitor to Google.
2. Google returns the visitor to your callback route.
3. `user()` reads the Google account details.
4. The query finds an existing user by their Google ID.
5. If no user exists, the code creates a normal user account.
6. Laravel logs the user in and regenerates the session ID.
7. The user's role determines which dashboard opens.

### Why the random password is needed

The existing database requires a value in the `password` column. Google does not provide the person's Google password.

```php
'password' => Hash::make(Str::random(64)),
```

This creates a random application password and stores only its hash. It fixes:

```text
Field 'password' doesn't have a default value
```

The user continues signing in through Google. This is not their Google password, and the application does not display or send the random password.

## 6. Add the routes

File: `routes/web.php`

Keep this import:

```php
use App\Http\Controllers\AuthController;
```

Place these routes inside your existing `guest` middleware group:

```php
Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])
    ->name('auth.google.redirect');

Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])
    ->name('auth.google.callback');
```

Both login and registration use the same Google routes. The callback creates an account only when its Google ID is not already stored.

## 7. Add the button to both pages

A simple Blade button:

```blade
<a href="{{ route('auth.google.redirect') }}" class="google-button">
    Continue with Google
</a>
```

In this project, the styled Google button is already in:

`resources/views/auth/google.blade.php`

Both `auth/login.blade.php` and `auth/register.blade.php` display it with:

```blade
@include('auth.google')
```

The styles are in `public/css/auth.css`.

## 8. Check the flow

```bash
php artisan test --filter=GoogleLoginTest
php artisan test
```

The Google test simulates Google's response. It checks that a new account receives a hashed password, signs in successfully, and is reused on the next login.

To check the real integration, open the login page, select **Continue with Google**, and complete Google's sign-in flow. This requires working Google OAuth credentials.

## Current limitation: an email already registered normally

The current callback searches by `google_id`, not by email. If the same email already belongs to a normal account with no Google ID, creating another account will hit the unique email constraint.

Use email-and-password login for that existing account. Linking an existing account to Google needs a separate authenticated linking flow; this guide does not implement that feature.