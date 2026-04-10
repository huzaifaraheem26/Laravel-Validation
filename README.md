# ⚡ Laravel Validation Project

A Laravel project demonstrating **Form Validation**, **File Upload Validation**, and **Events & Broadcasting** — built as part of a university assignment.

---

## 🛠️ Built With

- Laravel 13
- PHP 8.3
- MySQL
- Bootstrap 5

---

## 🚀 Getting Started

### Requirements
- PHP >= 8.1
- Composer
- MySQL
- Laravel 13

### Installation

```bash
# Clone the repository
git clone https://github.com/YOUR_USERNAME/laravel-validation.git

# Go into the project folder
cd laravel-validation

# Install dependencies
composer install

# Copy env file
cp .env.example .env

# Generate app key
php artisan key:generate
```

### Database Setup

Edit your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=validation_app
DB_USERNAME=root
DB_PASSWORD=
```

Then run migrations:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

Open in browser: `http://127.0.0.1:8000`

---

## 📋 Section 1 — Data Validation

All form fields are validated before saving to the database. Validation is handled using a **Form Request Class** (`UserRequest.php`) — keeping rules clean and separate from the controller.

| Field | Rules |
|-------|-------|
| `name` | required, min:5, max:50 |
| `email` | required, valid email, unique |
| `age` | required, integer, min:18, max:100 |

**How it works:**

```php
// app/Http/Requests/UserRequest.php
public function rules(): array
{
    return [
        'name'  => 'required|min:5|max:50',
        'email' => 'required|email|unique:users,email',
        'age'   => 'required|integer|min:18|max:100',
    ];
}
```

Error messages are shown dynamically using `@foreach` loop in Blade:

```blade
@foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
@endforeach
```

---

## 🖼️ Section 2 — File / Image Validation

Profile photo upload is validated for **file type** and **file size** before storing.

| Rule | Value |
|------|-------|
| Allowed formats | JPG, JPEG, PNG, WebP |
| Max file size | 2MB (2048 KB) |

> **Why WebP?** WebP images download faster and have smaller file sizes compared to JPG/PNG — making them ideal for web use.

**Validation Rule:**

```php
'profile_photo' => [
    'required',
    'file',
    'mimes:jpg,jpeg,png,webp',
    'max:2048',
],
```

**Storing the file:**

```php
$path = $request->file('profile_photo')->store('photos', 'public');
```

Files are stored in `storage/app/public/photos/` and accessed via `storage/` symlink.

---

## ⚡ Events & Broadcasting

A `UserRegistered` event fires automatically when a new user is created.

```php
event(new UserRegistered($user));
```

**Broadcasting Channels:**

| Channel Type | Usage |
|---|---|
| `new Channel('users')` | Public — anyone can listen |
| `new PrivateChannel('users.1')` | Private — authenticated users only |
| `new PresenceChannel('dashboard')` | Presence — shows who is online |

---

## 📂 Project Structure

```
app/
├── Http/
│   ├── Controllers/UserController.php
│   └── Requests/UserRequest.php
├── Events/UserRegistered.php
├── Listeners/SendWelcomeNotification.php
└── Models/User.php
resources/views/
├── layouts/app.blade.php
└── users/
    ├── create.blade.php
    ├── edit.blade.php
    ├── index.blade.php
    └── upload.blade.php
```

---

## 🔗 Links

- 🌐 **Live Demo:** [View Project](https://github.com/YOUR_USERNAME/laravel-validation)
- 💻 **GitHub Repo:** [github.com/YOUR_USERNAME/laravel-validation](https://github.com/YOUR_USERNAME/laravel-validation)
- 📧 **Contact:** your.email@example.com

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
