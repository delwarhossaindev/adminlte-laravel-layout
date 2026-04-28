# AdminLTE 4 Laravel Starter

একটি প্রোডাকশন-রেডি **Laravel 10** অ্যাডমিন প্যানেল স্টার্টার, যা **AdminLTE v4.0.0-rc7** দিয়ে তৈরি। এতে রয়েছে authentication, **Spatie Laravel Permission** দিয়ে role-based access control এবং Users, Roles, Permissions এর জন্য সম্পূর্ণ CRUD module।

---

## ✨ ফিচার সমূহ

- 🎨 **AdminLTE 4** layout — sidebar, header, footer partials সহ (Bootstrap 5)
- 🔐 **Authentication** — Login, Register, Logout (custom controller, Breeze ছাড়াই)
- 🛡️ **Spatie Roles & Permissions** — granular permission-based access control
- 📋 **CRUD module** — Users, Roles, Permissions
- 🧭 **Permission-aware sidebar** — user এর permission অনুযায়ী menu item দেখানো / লুকানো হয়
- 🎯 **`@can` ও `@canany` Blade directive** — সব view এ permission-driven UI rendering
- 📜 **Auto-scroll sidebar** — sidebar বড় হলে active menu item এ automatic scroll করে
- 🌐 **Bangla / English localization** — `lang/en/`, `lang/bn/` translation file + session-based language switcher
- 🗄️ **Multi-database support** — MySQL, SQLite, PostgreSQL, MSSQL — `.env` দিয়ে switch (SQLite এ tested)
- 🎯 **Standard Blade layout** — `@yield` / `@section` / `@stack` / `@push`
- 🖼️ **Custom error page** (403, 404, 500, 503) — SVG illustration + translation সহ
- 📄 **Bootstrap 5 pagination**

---

## 📋 প্রয়োজনীয়তা

| প্রয়োজন | ভার্সন |
| --- | --- |
| PHP | ^8.1 |
| Composer | ^2.0 |
| MySQL / MariaDB | 5.7+ / 10.3+ |
| Node.js *(ঐচ্ছিক)* | ^18 |

---

## 🚀 ইনস্টলেশন

### ১. ক্লোন ও ডিপেন্ডেন্সি ইনস্টল

```bash
cd "d:/wamp64/www/New folder/adminlte-laravel-layout"
composer install
```

### ২. Environment সেটআপ

```bash
cp .env.example .env
php artisan key:generate
```

`.env` ফাইলে database credential বসাও:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### ৩. Migration ও seed run করো

```bash
php artisan migrate
php artisan db:seed
```

এতে role (`admin`, `manager`, `user`), permission, এবং দুইটি default user তৈরি হবে।

### ৪. Dev server চালাও

```bash
php artisan serve
```

ব্রাউজারে যাও **http://127.0.0.1:8000** — login page এ redirect হবে।

---

## 🔑 ডিফল্ট লগইন

| Email | Password | Role |
| --- | --- | --- |
| `admin@example.com` | `password` | admin (full access) |
| `manager@example.com` | `password` | manager (শুধু users.view/create/edit) |

---

## 📁 প্রোজেক্ট স্ট্রাকচার

```
adminlte-laravel-layout/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   └── RegisterController.php
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── UserController.php
│   │   │   │   ├── RoleController.php
│   │   │   │   └── PermissionController.php
│   │   │   └── LanguageController.php   (locale switching)
│   │   ├── Middleware/
│   │   │   └── SetLocale.php           (session-based locale)
│   │   └── Kernel.php                  (Spatie middleware alias register করা)
│   ├── Models/
│   │   └── User.php            (HasRoles trait যুক্ত)
│   └── Providers/
│       └── AppServiceProvider.php  (Schema length, Bootstrap pagination)
├── config/
│   ├── database.php            (mysql engine: InnoDB)
│   └── permission.php          (Spatie config)
├── lang/
│   ├── en/                     (English translations)
│   │   ├── common.php
│   │   ├── admin.php
│   │   └── auth.php
│   └── bn/                     (Bangla translations)
│       ├── common.php
│       ├── admin.php
│       └── auth.php
├── database/
│   ├── migrations/
│   │   └── *_create_permission_tables.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── RolePermissionSeeder.php
├── public/
│   ├── adminlte/               (AdminLTE 4 dist ফাইল)
│   │   ├── css/adminlte.min.css
│   │   ├── js/adminlte.min.js
│   │   └── assets/img/
│   └── svg/                    (Brand logo + error page illustration)
│       ├── laravel.svg
│       ├── 403.svg
│       ├── 404.svg
│       ├── 500.svg
│       └── 503.svg
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── admin.blade.php       (master layout)
│       │   ├── guest.blade.php       (auth page এর layout)
│       │   └── partials/
│       │       ├── head.blade.php
│       │       ├── header.blade.php
│       │       ├── sidebar.blade.php
│       │       ├── footer.blade.php
│       │       └── scripts.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── users/      (index, create, edit, show, _form)
│       │   ├── roles/      (index, create, edit, show, _form)
│       │   ├── permissions/(index, create, edit)
│       │   └── partials/flash.blade.php
│       └── errors/
│           ├── layout.blade.php
│           ├── 403.blade.php
│           ├── 404.blade.php
│           ├── 500.blade.php
│           └── 503.blade.php
└── routes/web.php
```

---

## 🔐 Role ও Permission

### ডিফল্ট Role

| Role | বিবরণ |
| --- | --- |
| `admin` | সব module এ full access |
| `manager` | শুধু user view, create, edit করতে পারে |
| `user` | কোনো admin permission নাই (self-register এর জন্য default) |

### ডিফল্ট Permission

৩ টা module এ মোট ১২ টা permission, naming convention `{module}.{action}`:

| Module | Action |
| --- | --- |
| `users` | `view`, `create`, `edit`, `delete` |
| `roles` | `view`, `create`, `edit`, `delete` |
| `permissions` | `view`, `create`, `edit`, `delete` |

### নতুন permission যোগ করতে

[database/seeders/RolePermissionSeeder.php](database/seeders/RolePermissionSeeder.php) এডিট করো:

```php
$modules = ['users', 'roles', 'permissions', 'posts']; // 'posts' যোগ করলে
$actions = ['view', 'create', 'edit', 'delete'];
```

তারপর re-seed করো:

```bash
php artisan db:seed --class=RolePermissionSeeder
```

অথবা UI থেকে সরাসরি `/admin/permissions` page এ giye manage করতে পারো।

---

## 🧭 Routes

### Public routes

| Method | URI | Name | বিবরণ |
| --- | --- | --- | --- |
| GET | `/` | — | dashboard / login এ redirect |
| GET | `/login` | `login` | login form দেখায় |
| POST | `/login` | — | user authenticate করে |
| GET | `/register` | `register` | register form দেখায় |
| POST | `/register` | — | নতুন user create করে |
| POST | `/logout` | `logout` | logout করে (auth দরকার) |
| GET | `/lang/{en\|bn}` | `lang.switch` | Language switch করে (session-based) |

### Admin routes (auth দরকার)

| Method | URI | Name | Permission |
| --- | --- | --- | --- |
| GET | `/admin/dashboard` | `admin.dashboard` | auth |
| `*` | `/admin/users` | `admin.users.*` | `users.{action}` |
| `*` | `/admin/roles` | `admin.roles.*` | `roles.{action}` |
| `*` | `/admin/permissions` | `admin.permissions.*` | `permissions.{action}` |

---

## 🎨 নিজের page এ Layout ব্যবহার

```blade
@extends('layouts.admin')

@section('title', 'My Page')
@section('page_title', 'Posts')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Posts</li>
@endsection

@section('content')
    @include('admin.partials.flash')

    <div class="card">
        <div class="card-header"><h3 class="card-title">My Content</h3></div>
        <div class="card-body">
            {{-- তোমার content এখানে --}}
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="...">
@endpush

@push('scripts')
    <script>
        // page-specific JS
    </script>
@endpush
```

---

## 🔒 Permission দিয়ে Route protect

### Controller এ (constructor middleware)

```php
public function __construct()
{
    $this->middleware('permission:posts.view',   ['only' => ['index', 'show']]);
    $this->middleware('permission:posts.create', ['only' => ['create', 'store']]);
    $this->middleware('permission:posts.edit',   ['only' => ['edit', 'update']]);
    $this->middleware('permission:posts.delete', ['only' => ['destroy']]);
}
```

### Route এ

```php
Route::resource('posts', PostController::class)
    ->middleware('permission:posts.view');

// অথবা role দিয়ে restrict করো
Route::get('/admin/reports', [ReportController::class, 'index'])
    ->middleware('role:admin');
```

### Blade এ

```blade
{{-- Single permission --}}
@can('posts.create')
    <a href="{{ route('admin.posts.create') }}">New Post</a>
@endcan

{{-- Any of multiple permissions --}}
@canany(['posts.view', 'posts.edit', 'posts.delete'])
    <th>Actions</th>
@endcanany

{{-- Role check --}}
@role('admin')
    <span>শুধু admin এর জন্য content</span>
@endrole
```

---

## 🌐 Localization (Bangla / English)

### বর্তমানে support করা locale

| Locale | কোড | File path |
| --- | --- | --- |
| English | `en` | `lang/en/{common,admin,auth}.php` |
| Bangla | `bn` | `lang/bn/{common,admin,auth}.php` |

### View এ translation ব্যবহার

```blade
{{ __('admin.dashboard') }}                      {{-- "Dashboard" বা "ড্যাশবোর্ড" --}}
{{ __('common.save') }}                          {{-- "Save" বা "সংরক্ষণ" --}}
{{ __('admin.welcome', ['name' => $user->name]) }} {{-- placeholder সহ --}}
```

### Controller এ

```php
return back()->with('success', __('common.created_successfully', ['item' => __('admin.user')]));
```

### Language switch করতে

Header এর dropdown থেকে EN / বাংলা select করো, অথবা সরাসরি URL hit করো:

```
GET /lang/en   → English
GET /lang/bn   → বাংলা
```

Selection session এ save হয়, পরের page load এ persist করে। [SetLocale middleware](app/Http/Middleware/SetLocale.php) প্রতি request এ locale set করে।

### নতুন locale যোগ করতে

1. `lang/{code}/` directory তৈরি করো (যেমন `lang/hi/` for হিন্দি)
2. `common.php`, `admin.php`, `auth.php` copy করে translate করো
3. [SetLocale.php](app/Http/Middleware/SetLocale.php) এর `$locales` array এ code add করো
4. [LanguageController](app/Http/Controllers/LanguageController.php) এর whitelist এ code add করো
5. [routes/web.php](routes/web.php) এর `whereIn('locale', ...)` array তে code add করো
6. [header.blade.php](resources/views/layouts/partials/header.blade.php) এর dropdown এ entry add করো

---

## 🗄️ Multi-Database Support

এই project test করা হয়েছে নিচের database driver এ:

| Driver | Status | `.env` config |
| --- | --- | --- |
| MySQL / MariaDB | ✅ Tested | `DB_CONNECTION=mysql` |
| SQLite | ✅ Tested | `DB_CONNECTION=sqlite` + `DB_DATABASE=database/database.sqlite` |
| PostgreSQL | ⚙️ Default Laravel support | `DB_CONNECTION=pgsql` |
| MSSQL (sqlsrv) | ⚙️ Default Laravel support | `DB_CONNECTION=sqlsrv` |

[AppServiceProvider.php](app/Providers/AppServiceProvider.php) এ `Schema::defaultStringLength(191)` শুধু MySQL এর জন্য conditional ভাবে apply হয় — অন্য DB তে interfere করে না। Permission migration এ `model_type` column এ explicit `125` length set কোনো DB তে break করে না।

### SQLite এ run করতে

```bash
touch database/database.sqlite
# .env এ change করো:
# DB_CONNECTION=sqlite
# DB_DATABASE=database/database.sqlite

php artisan migrate:fresh --seed
```

---

## 🛠️ সাধারণ সমস্যা ও সমাধান

### `1071 Specified key was too long; max key length is 1000 bytes`

WAMP / MariaDB এ default engine MyISAM হয়। এই project এ এটা ঠিক করা আছে নিচের দুইভাবে:

1. [config/database.php](config/database.php) এ InnoDB force করা — `'engine' => 'InnoDB'`
2. [AppServiceProvider](app/Providers/AppServiceProvider.php) এ `Schema::defaultStringLength(191)` set করা

### `Class "Spatie\Permission\..." not found`

```bash
composer dump-autoload
php artisan config:clear
```

### Permission table আগে থেকেই exist করছে

```bash
php artisan migrate:fresh --seed
```

⚠️ এটা **সব** table drop করে আবার seed করবে।

---

## 🧹 দরকারি Artisan কমান্ড

```bash
# সব cache clear
php artisan optimize:clear

# শুধু role ও permission re-seed
php artisan db:seed --class=RolePermissionSeeder

# সব route list দেখো
php artisan route:list

# permission cache reset (পরিবর্তন না দেখালে)
php artisan permission:cache-reset
```

---

## 📦 মূল প্যাকেজ

| Package | কাজ |
| --- | --- |
| [`laravel/framework`](https://laravel.com) | Application framework |
| [`spatie/laravel-permission`](https://spatie.be/docs/laravel-permission) | Role ও permission |
| [`laravel/sanctum`](https://laravel.com/docs/sanctum) | API authentication (preinstalled) |

### Frontend (CDN-based, build step লাগে না)

- [AdminLTE 4](https://adminlte.io) — local এ `public/adminlte/`
- [Bootstrap 5.3.7](https://getbootstrap.com) — CDN
- [Bootstrap Icons 1.13.1](https://icons.getbootstrap.com) — CDN
- [OverlayScrollbars 2.11](https://kingsora.github.io/OverlayScrollbars/) — CDN

---

## 📄 লাইসেন্স

এই project [MIT লাইসেন্স](https://opensource.org/licenses/MIT) এর অধীনে open-source।

AdminLTE ও [MIT লাইসেন্স](https://github.com/ColorlibHQ/AdminLTE/blob/master/LICENSE) এর অধীনে release করা।
