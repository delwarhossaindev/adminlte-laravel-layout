# 📜 Prompt History — AdminLTE 4 Laravel Starter

এই file এ user এর দেওয়া সব command / request এবং সেই অনুযায়ী কী implement করা হয়েছে তার একটা chronological record আছে।

---

## 🗓️ Session Date: 2026-04-28

---

## 1️⃣ AdminLTE 4 Layout Setup

**🗣️ Command:**
> AdminLTE-4.0.0-rc7 ekhan theke niye adminlte-laravel-layout er admin layout design kore dao standard format follow korba

**✅ যা করা হয়েছে:**
- AdminLTE 4 dist (`css`, `js`, `assets/img`) → `public/adminlte/` এ copy
- Standard Laravel Blade structure তৈরি:
  - `resources/views/layouts/admin.blade.php` (master layout)
  - `resources/views/layouts/partials/` — head, header, sidebar, footer, scripts
  - `resources/views/admin/dashboard.blade.php` (sample page)
- `routes/web.php` এ `/admin/dashboard` route add
- `@yield`, `@section`, `@stack`, `@push` directive ব্যবহার

---

## 2️⃣ Public SVG Use

**🗣️ Command:**
> public /svg use koro

**✅ যা করা হয়েছে:**
- Sidebar brand logo: `AdminLTELogo.png` → `public/svg/laravel.svg`
- Custom error pages তৈরি (403, 404, 500, 503) — `public/svg/{code}.svg` automatically use করে
- `resources/views/errors/layout.blade.php` (base layout)

---

## 3️⃣ Auth + Spatie Role/Permission + CRUD

**🗣️ Command:**
> Auth, spaite role permission abong crud operation kore dao

**✅ যা করা হয়েছে:**

### Auth scaffolding
- `LoginController` (`/login`, `/logout`)
- `RegisterController` (`/register`)
- `resources/views/layouts/guest.blade.php` (auth layout)
- `resources/views/auth/{login,register}.blade.php`

### Spatie Laravel Permission
- `composer require spatie/laravel-permission`
- `User` model এ `HasRoles` trait যোগ
- `vendor:publish` দিয়ে config + migration publish
- Migration run + `RolePermissionSeeder` তৈরি — 12 permission, 3 role (admin, manager, user)
- 2 default user seed: `admin@example.com`, `manager@example.com` (password: `password`)
- `Kernel.php` এ middleware alias register: `role`, `permission`, `role_or_permission`

### Database fix
- `config/database.php` এ `'engine' => 'InnoDB'` force (WAMP MySQL default ছিল MyISAM)
- `Schema::defaultStringLength(191)` AppServiceProvider এ

### CRUD modules
- 3 controller (`UserController`, `RoleController`, `PermissionController`) — constructor middleware সহ
- 13 Blade view: index, create, edit, show, _form (each module)
- `admin/partials/flash.blade.php` — success/error/validation alert
- Bootstrap 5 pagination enabled (`Paginator::useBootstrapFive()`)

---

## 4️⃣ Auto-scroll Sidebar

**🗣️ Command:**
> sidebar jodi meun onek bor hoy auto scroll kore oi meun te focus korbe

**✅ যা করা হয়েছে:**
- `scripts.blade.php` এ JavaScript add — page load এ:
  - Active link খুঁজে বের করে (`.sidebar-menu .nav-link.active`)
  - Parent treeview গুলো auto-open করে
  - OverlayScrollbars-aware viewport detect করে
  - Item যদি visible না থাকে, center এ scroll করে
- Visibility check (already visible হলে scroll করে না)

---

## 5️⃣ README.md Create

**🗣️ Command:**
> Readme.md doc create kore dao

**✅ যা করা হয়েছে:**
- পূর্ণ project documentation (English) — feature, install, structure, routes, permission, troubleshooting
- Code example, table, table of content সহ

---

## 6️⃣ Bangla Translation of README

**🗣️ Command:**
> iconic bangla kore dao

**✅ যা করা হয়েছে:**
- README.md সম্পূর্ণ Bangla তে translate
- Technical term (controller, route, middleware, etc.) English এ রাখা — developer convention

---

## 7️⃣ Feature Audit Request

**🗣️ Command:** *(checklist দিয়ে জিজ্ঞেস করেছিলেন কোনগুলো actually implement আছে)*
> 📝 CRUD interface — Users, Roles, Permissions
> 👁️ Permission-aware sidebar
> 🎯 @can / @canany Blade directives
> ❌ Custom Sneat-styled error pages
> 🗄️ Multi-database support
> 📄 Bootstrap 5 pagination
> 🌐 Bangla/English ready
> egulo implement kora ache kina

**✅ যা করা হয়েছে:**
- Honest audit report দিয়েছি — কোনগুলো done, partial, missing
- ✅ Done: CRUD, permission-aware sidebar, Bootstrap 5 pagination
- ⚠️ Partial: `@canany` (নাই), error page style ("Sneat-styled" ভুল claim — actual AdminLTE), multi-DB (default Laravel only, project-specific কিছু নাই)
- ❌ Not done: Bangla/English localization (no `lang/` folder, no `__()` calls)

---

## 8️⃣ Implement Missing Features

**🗣️ Command:**
> koro

**✅ যা করা হয়েছে:**

### `@canany` directive
- Sidebar এ "Access Control" header এ `@canany(['users.view', 'roles.view', 'permissions.view'])`
- Dashboard এ stat cards row এ `@canany`
- Users/Roles/Permissions index এ "Actions" column conditional render

### Multi-Database support (Real)
- `Schema::defaultStringLength(191)` MySQL-only conditional করা হয়েছে
- Permission migration এ `model_type` column এ explicit `125` length — সব DB এ compatible
- **SQLite এ tested** ✅
- MySQL InnoDB engine config — শুধু mysql section এ scoped

### Bangla / English Localization
- `lang/en/` ও `lang/bn/` directory + `common.php`, `admin.php`, `auth.php` translation file
- `SetLocale` middleware — session-based locale handling
- `LanguageController` + `/lang/{en|bn}` route
- Header এ language switcher dropdown (EN / বাংলা)
- Login page এ inline switcher
- **সব view এ `__()` helper** — sidebar, header, footer, dashboard, CRUD, error pages, auth
- Controller এর flash message translate
- README.md এ "🌐 Localization" + "🗄️ Multi-Database Support" section add

### Live test result
- `EN login: 200`
- `Switch BN: 200`
- `সাইন ইন` render verified ✅

---

## 9️⃣ Prompt History Doc

**🗣️ Command:**
> ami ovarall je command gulo dishi tar ekta doc file dao

**✅ যা করা হয়েছে:**
- এই file (`docs/PROMPT_HISTORY.md`) তৈরি — সব command এর chronological record

---

## 📊 Overall Summary

| # | Command (Banglish) | Outcome |
| --- | --- | --- |
| 1 | AdminLTE 4 layout setup | ✅ Done — Blade partials, assets, dashboard |
| 2 | public/svg use koro | ✅ Done — sidebar logo + error pages |
| 3 | Auth + Spatie + CRUD | ✅ Done — full implementation, 12 permissions, 3 roles |
| 4 | Sidebar auto-scroll | ✅ Done — JS-based, OverlayScrollbars-aware |
| 5 | README.md create | ✅ Done — English documentation |
| 6 | Bangla translate | ✅ Done — README in Bangla |
| 7 | Feature audit | ✅ Done — honest report given |
| 8 | Implement missing | ✅ Done — @canany, multi-DB, localization |
| 9 | Prompt history doc | ✅ Done — এই file |

---

## 🗂️ Final Project File Tree (Major Additions)

```
adminlte-laravel-layout/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/{Dashboard,User,Role,Permission}Controller.php
│   │   │   ├── Auth/{Login,Register}Controller.php
│   │   │   └── LanguageController.php
│   │   ├── Middleware/SetLocale.php
│   │   └── Kernel.php
│   ├── Models/User.php (HasRoles trait)
│   └── Providers/AppServiceProvider.php
├── config/
│   ├── database.php (InnoDB)
│   └── permission.php (Spatie)
├── database/
│   ├── migrations/*_create_permission_tables.php
│   └── seeders/{Database,RolePermission}Seeder.php
├── docs/
│   └── PROMPT_HISTORY.md   ← এই file
├── lang/
│   ├── en/{common,admin,auth}.php
│   └── bn/{common,admin,auth}.php
├── public/
│   ├── adminlte/{css,js,assets/img}/
│   └── svg/{laravel,403,404,500,503}.svg
├── resources/
│   └── views/
│       ├── layouts/{admin,guest}.blade.php
│       ├── layouts/partials/{head,header,sidebar,footer,scripts}.blade.php
│       ├── auth/{login,register}.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── users/{index,create,edit,show,_form}.blade.php
│       │   ├── roles/{index,create,edit,show,_form}.blade.php
│       │   ├── permissions/{index,create,edit}.blade.php
│       │   └── partials/flash.blade.php
│       └── errors/{layout,403,404,500,503}.blade.php
├── routes/web.php
├── README.md
└── composer.json (spatie/laravel-permission added)
```

---

**📌 Note:** এই file project history record এর জন্য — পরবর্তীতে কে কোন stage এ কী request করেছিল তা দেখার জন্য reference হিসেবে কাজে আসবে।
