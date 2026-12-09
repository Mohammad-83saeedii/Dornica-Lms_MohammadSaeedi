# Dornica LMS — سامانه دوره‌های آموزشی

پروژه‌ی آزمون شرکت البرز افزار طبرستان (Dornica). یک سایت آموزشی با **Laravel** که بازدیدکننده دوره‌ها را می‌بیند، کاربر در دوره‌ها (رایگان) ثبت‌نام می‌کند و به جلسات دسترسی پیدا می‌کند، و مدیران از یک پنل جدا محتوا را مدیریت می‌کنند.

این فایل برای کسی نوشته شده که می‌خواهد پروژه را **بخواند، اجرا کند و بفهمد چرا این‌طور ساخته شده**. هر بخش اول می‌گوید «سناریو چه می‌خواست»، بعد «چه کردیم و چرا»، و بعد «کدش کجاست».

## فهرست

1. خلاصه‌ی سناریو و تصمیم‌های اصلی
2. فناوری‌ها
3. راه‌اندازی
4. حساب‌های آزمایشی
5. احراز هویت: دو جدول، دو ورود جدا
6. پایگاه داده و Migrationها
7. مدل‌ها (Models)
8. Seederها
9. مسیرها و کنترلرها
10. قوانین کسب‌وکار و محل پیاده‌سازی
11. امکانات ویژه (اختیاری)
12. فایل‌های ظاهری (CSS/JS)
13. آزمایش دستی
14. محدودیت‌ها و کارهای ناتمام
15. ساختار پوشه‌ها

---

## ۱. خلاصه‌ی سناریو و تصمیم‌های اصلی

**سناریو:** سایتی که در آن بازدیدکننده دوره‌ها را می‌بیند؛ کاربر در یک دوره ثبت‌نام می‌کند و سپس به جلسات آن دسترسی پیدا می‌کند. همه‌ی دوره‌ها رایگان‌اند و درگاه پرداخت لازم نیست.

| موضوع | سناریو می‌گوید | تصمیم ما و دلیلش |
|---|---|---|
| مدیران | دو نقش ساده: «مدیر کل» (همه‌ی بخش‌ها) و «مدیر محتوا» (فقط دسته‌بندی، دوره و جلسه). صفحه‌ی مدیریت نقش لازم نیست؛ حساب‌ها در Seeder ساخته شوند | مدیران در **جدول جدا (`admins`)** با **guard جدا (`admin`)** هستند، نه یک ستون نقش روی کاربران. دلیل: ورود مدیر از ورود کاربر کاملاً جدا باشد و یک کاربر عادی هرگز نتواند به پنل برسد. نقش هر مدیر یک ستون ساده‌ی `role` است |
| دسترسی | دسترسی‌ها در سمت سرور بررسی شود | پنهان کردن منو کافی نیست؛ هر مسیر `/admin` پشت middleware است (بخش ۵) |
| دوره‌ی پیش‌نویس | در فهرست عمومی نمایش داده نشود | scope به نام `published()` در مدل `Course` و استفاده‌ی آن در فهرست عمومی و صفحه‌ی اصلی |
| دوره‌ی ثبت‌نام‌دار | قابل حذف نیست. اگر پیش‌نویس شود، ثبت‌نام‌شده‌ها همچنان آن را در پنل خود می‌بینند و به جلساتش دسترسی دارند | حذف در سرور رد می‌شود و در پنل، دکمه کمرنگ و غیرفعال است و با hover دلیلش را می‌نویسد. «دوره‌های من» فیلتر وضعیت ندارد |
| ثبت‌نام | یک سفارش با مبلغ صفر و وضعیت «تکمیل‌شده»؛ ثبت‌نام تکراری ساخته نشود؛ پس از ثبت‌نام به‌جای دکمه، لینک مشاهده دوره نمایش داده شود | ثبت‌نام و سفارش در **یک تراکنش**؛ علاوه بر بررسی در کد، **ایندکس یکتا** روی (کاربر، دوره) در دیتابیس |
| جلسات | پیش‌نمایش رایگان برای همه؛ جلسه‌ی غیرپیش‌نمایش فقط برای ثبت‌نام‌شده‌ی همان دوره و مدیر؛ کنترل در سرور | منطق در `EnrollmentController@showSession`؛ لینک ویدیو فقط در view جلسه رندر می‌شود، پس قبل از رد شدن از چک‌ها لو نمی‌رود |
| حذف دسته‌بندی | دسته‌بندی دارای دوره حذف نمی‌شود | بررسی در `CategoryController@destroy` |
| تصویر دوره | JPG/PNG/WebP و حداکثر ۲ مگابایت | قانون `image`، `mimes:jpg,jpeg,png,webp`، `max:2048` در Form Requestها |
| ویدیو | فقط لینک؛ آپلود ویدیو و سرویس پخش لازم نیست | فقط `video_url` ذخیره می‌شود و در صفحه‌ی جلسه نمایش داده می‌شود (آپارات یا فایل مستقیم) |

---

## ۲. فناوری‌ها

- PHP 8.3+ و Laravel 13
- MySQL (پیش‌فرض `.env.example` روی SQLite است؛ هر دو کار می‌کنند)
- Blade برای صفحات
- Tailwind (CDN)، Swiper، Font Awesome و فونت Vazirmatn (همه از CDN)
- `openspout/openspout` برای خروجی Excel

---

## ۳. راه‌اندازی

```bash
git clone https://gitea.dornicafile.ir/MohammadSaeedi/MohammadSaeedi.git
cd MohammadSaeedi

composer install
cp .env.example .env
php artisan key:generate
```

در `.env` اطلاعات پایگاه داده را بگذارید (یک دیتابیس خالی از قبل بسازید):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dornica_lms
DB_USERNAME=root
DB_PASSWORD=
```

سپس:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

آدرس‌ها:

- سایت کاربران: <http://127.0.0.1:8000>
- ورود مدیران: <http://127.0.0.1:8000/admin/login>

### `migrate --seed` یا `migrate:fresh --seed`؟

- `php artisan migrate --seed`: جدول‌های ناقص را می‌سازد و Seederها را اجرا می‌کند. روی دیتابیس تازه یا موجود امن است.
- `php artisan migrate:fresh --seed`: **همه‌ی جدول‌ها را پاک می‌کند**، دوباره می‌سازد و Seeder می‌زند. فقط برای محیط توسعه و برای رسیدن به یک وضعیت تمیز. روی دیتابیس واقعی هرگز اجرا نکنید.

> Seederها `firstOrCreate` / `updateOrCreate` استفاده می‌کنند، پس اجرای دوباره‌شان رکورد تکراری نمی‌سازد (ولی رمز حساب‌های نمونه را دوباره روی `password` می‌گذارد).

### نکته

سشن‌ها در دیتابیس ذخیره می‌شوند (`SESSION_DRIVER=database`)؛ پس `migrate` حتماً باید اجرا شده باشد وگرنه سایت خطا می‌دهد.

---

## ۴. حساب‌های آزمایشی

رمز همه: `password`

| نقش | ایمیل | ورود از |
|---|---|---|
| مدیر کل | `superadmin@dornica.test` | `/admin/login` |
| مدیر محتوا | `admin@dornica.test` | `/admin/login` |
| کاربر + ویژگی مدرس | `mentor@dornica.test` | `/login` |
| کاربر عادی | `student@dornica.test` | `/login` |

> فقط برای توسعه و آزمایش. در محیط واقعی از این رمزها اسافاده نمیشه .

---

## ۵. احراز هویت: دو جدول، دو ورود جدا

**چرا؟** مدیر فنی گفت مدیران و کاربران باید دو موجودیت جدا باشند: جدول `admins` و جدول `users`، با ورود جدا. اگر نقش مدیر فقط یک ستون روی `users` بود، ثبت‌نام عادی هم می‌توانست به پنل نزدیک شود. با جدا بودن، یک کاربر عادی **ساختاری** مدیر نمی‌شود.

```
کاربر عادی  ──►  /login        ──►  guard "web"    ──►  جدول users
مدیر        ──►  /admin/login  ──►  guard "admin"  ──►  جدول admins
```

| قطعه | فایل | کار |
|---|---|---|
| تعریف guardها و providerها | `config/auth.php` | guard با نام `admin` و provider روی مدل `Admin` |
| مدل مدیر | `app/Models/Admin.php` | `isSuperAdmin()` و `isAdmin()` بر اساس ستون `role` |
| ورود/خروج مدیر | `app/Http/Controllers/Admin/AdminAuthController.php` | `Auth::guard('admin')->attempt(...)`، فقط مدیر فعال (`is_active`) |
| ورود/خروج کاربر | `app/Http/Controllers/Auth/AuthController.php` | ورود روی guard `web` |
| کنترل نقش مدیر | `app/Http/Middleware/EnsureAdminRole.php` (alias: `admin.role`) | اگر مدیر وارد نباشد، غیرفعال باشد یا نقشش مجاز نباشد، ۴۰۳ |
| مهمانِ بخش مدیریت | `bootstrap/app.php` → `redirectGuestsTo` | مهمان در `/admin/*` به `/admin/login` می‌رود |
| مدیرِ واردشده در صفحه‌ی ورود | `bootstrap/app.php` → `redirectUsersTo` | به داشبورد مدیریت برمی‌گردد |

**دسترسی‌ها:**

- `admin.role:super_admin,admin` ← دسته‌بندی‌ها، دوره‌ها، جلسات
- `admin.role:super_admin` ← داشبورد آماری، کاربران، سفارش‌ها، خروجی Excel

---

## ۶. پایگاه داده و Migrationها

```mermaid
erDiagram
    users ||--o{ enrollments : "ثبت‌نام می‌کند"
    users ||--o{ orders : "سفارش دارد"
    users ||--o{ courses : "مدرس است (teacher_id)"
    admins ||--o{ courses : "سازنده است (created_by)"
    categories ||--o{ courses : "دارد"
    courses ||--o{ course_sessions : "جلسه دارد"
    courses ||--o{ enrollments : "دارد"
    courses ||--o{ orders : "دارد"
```

| Migration | چه می‌سازد / چرا |
|---|---|
| `create_roles_table` | جدول نقش‌ها (باقی‌مانده از طراحی اول؛ بخش ۱۴ را ببینید) |
| `create_users_table` | کاربران: نام، نام خانوادگی، ایمیل یکتا، موبایل یکتا، رمز |
| `create_categories_table` | دسته‌بندی‌ها |
| `create_courses_table` | دوره‌ها: عنوان، `slug` یکتا، تصویر، توضیح کوتاه/کامل، `status` (draft/published)، دسته‌بندی، مدرس |
| `create_course_sessions_table` | جلسات: عنوان، توضیح کوتاه، `session_order`، `video_url`، `is_free_preview`. **یکتا روی (course_id, session_order)** تا ترتیب در هر دوره تکراری نشود |
| `create_enrollments_table` | ثبت‌نام‌ها. **یکتا روی (user_id, course_id)** تا کاربر دو بار در یک دوره ثبت‌نام نکند؛ `course_id` با `restrictOnDelete` تا دوره‌ی ثبت‌نام‌دار حذف نشود |
| `create_orders_table` | سفارش‌ها: `amount` (پیش‌فرض ۰) و `status` (پیش‌فرض completed) |
| `add_soft_deletes_to_tables` | حذف نرم روی دسته‌بندی، دوره، جلسه و کاربر |
| `create_admins_table` | **جدول مدیران**: نام، ایمیل یکتا، رمز، `role` (super_admin/admin)، `is_active` |
| `create_sessions_table` | سشن‌ها در دیتابیس |
| `add_is_teacher_to_users_table` | مدرس نقش جدا نیست؛ فقط یک ویژگی کاربر است (`is_teacher`) |
| `add_created_by_to_courses_table` | سازنده‌ی دوره |
| `add_profile_photo_to_users_table` | عکس پروفایل کاربر |
| `change_created_by_foreign_to_admins_on_courses_table` | سازنده‌ی دوره حالا یک **مدیر** است (کلید خارجی به `admins`). مقدارهای قدیمی که در `admins` نیستند `null` می‌شوند، پس روی دیتابیس موجود هم بدون `fresh` اجرا می‌شود |

---

## ۷. مدل‌ها (Models)

| مدل | رابطه‌ها و نکته‌ها |
|---|---|
| `User` | `enrolledCourses()` (از طریق enrollments)، `enrollments()`، `orders()`، `courses()` (به‌عنوان مدرس). حذف نرم. `isTeacher()` |
| `Admin` | مدل احراز هویت مدیران. `isSuperAdmin()`، `isAdmin()`؛ `is_active` و رمز هش‌شده (`casts`) |
| `Category` | `courses()`. حذف نرم |
| `Course` | `category()`، `teacher()`، `creator()`، `sessions()`، `enrollments()`، `students()`. scope به نام `published()`، `imageUrl` برای نمایش تصویر. حذف نرم |
| `CourseSession` | `course()`. `videoLink` و `aparatHash` برای نمایش ویدیو. حذف نرم |
| `Enrollment` | `user()` و `course()` |
| `Order` | `user()` و `course()`. `statusLabel` و `statusClass` برای نمایش وضعیت |
| `Role` | باقی‌مانده از طراحی اول (بخش ۱۴) |

Enumها در `app/Enums`: `CourseStatus` (draft / published) و `RoleName` (super_admin / admin / user).

---

## ۸. Seederها

سناریو می‌گوید حداقل دو کاربر، یک مدیر، سه دوره و چند جلسه با داده‌ی آزمایشی ساخته شود. `DatabaseSeeder` به این ترتیب اجرا می‌کند:

| Seeder | چه می‌سازد |
|---|---|
| `RoleSeeder` | نقش‌ها |
| `UserSeeder` | دو کاربر: `mentor@dornica.test` (مدرس) و `student@dornica.test` |
| `AdminSeeder` | دو مدیر: `superadmin@dornica.test` و `admin@dornica.test` |
| `CategorySeeder` | چهار دسته: برنامه‌نویسی، طراحی وب، گرافیک و طراحی، کسب‌وکار |
| `CourseSeeder` | **سه دوره**: «دوره جامع لاراول» و «برنامه‌نویسی شی‌گرا در PHP» (منتشرشده) و «طراحی وب ریسپانسیو» (**پیش‌نویس**) |
| `CourseSessionSeeder` | برای هر دوره **سه جلسه**؛ جلسه‌ی اول پیش‌نمایش رایگان است |

دوره‌ی پیش‌نویس عمداً هست تا قانون «پیش‌نویس در فهرست عمومی نیست» قابل آزمایش باشد.

---

## ۹. مسیرها و کنترلرها

**عمومی**

| مسیر | کنترلر |
|---|---|
| `GET /` | `HomeController@index` |
| `GET /courses` | `CourseController@index` |
| `GET /courses/{slug}` | `CourseController@show` |
| `GET /courses/{slug}/sessions/{id}` | `EnrollmentController@showSession` |
| `/register`، `/login` (مهمان) | `Auth\AuthController` |

**کاربر واردشده** (middleware `auth` و `role` با نقش کاربر)

| مسیر | کنترلر |
|---|---|
| `POST /logout` | `AuthController@logout` |
| `GET/PUT /profile` | `Auth\ProfileController` |
| `GET /dashboard` | `User\DashboardController` |
| `GET /my-courses` | `EnrollmentController@myCourses` |
| `POST /courses/{slug}/enroll` | `EnrollmentController@store` |
| `GET /orders` | `OrderController@index` |

**پنل مدیریت** (guard `admin`)

| مسیر | دسترسی | کنترلر |
|---|---|---|
| `/admin/login`، `/admin/logout` | — | `Admin\AdminAuthController` |
| `/admin` | مدیر کل | `Admin\DashboardController` |
| `/admin/categories` | هر دو نقش | `Admin\CategoryController` |
| `/admin/courses` | هر دو نقش | `Admin\CourseController` |
| `/admin/courses/{course}/sessions` | هر دو نقش | `Admin\CourseSessionController` |
| `/admin/users` | مدیر کل | `Admin\UserController` |
| `/admin/orders`، `/admin/orders/export` | مدیر کل | `Admin\OrderController` |

اعتبارسنجی همه‌ی فرم‌ها در `app/Http/Requests` است (ثبت‌نام، ورود، ویرایش پروفایل، دسته‌بندی، دوره، جلسه). مدیر محتوا پس از ورود به `/admin` به فهرست دوره‌ها هدایت می‌شود، چون داشبورد آماری فقط برای مدیر کل است.

---

## ۱۰. قوانین کسب‌وکار و محل پیاده‌سازی

| قانون | فایل |
|---|---|
| فیلدهای ثبت‌نام و اعتبارسنجی (ایمیل و موبایل یکتا، رمز ≥ ۸، تکرار رمز) | `Requests/Auth/RegisterRequest.php` |
| تغییر رمز فقط با رمز فعلی | `Requests/Auth/UpdateProfileRequest.php` |
| فقط دوره‌ی منتشرشده در فهرست و صفحه‌ی اصلی | `Course::scopePublished`، `CourseController@index`، `HomeController` |
| دوره‌ی پیش‌نویس برای غیرثبت‌نام‌شده و غیرمدیر ۴۰۴ | `CourseController@show` |
| دوره‌ی محبوب = بیشترین ثبت‌نام؛ در تساوی، جدیدتر اول | `HomeController` (`orderByDesc('enrollments_count')` سپس `created_at`) |
| ثبت‌نام + سفارش صفر ریالی در یک تراکنش | `EnrollmentController@store` (`DB::transaction`) |
| جلوگیری از ثبت‌نام تکراری | همان متد + ایندکس یکتا در `create_enrollments_table` |
| ثبت‌نام در دوره‌ی منتشرنشده ممکن نیست | `EnrollmentController@store` |
| «دوره‌های من» شامل دوره‌های پیش‌نویس‌شده هم هست | `EnrollmentController@myCourses` (بدون فیلتر وضعیت) |
| کنترل دسترسی به جلسه (پیش‌نمایش / ثبت‌نام‌شده / مدیر) | `EnrollmentController@showSession` |
| دوره‌ی دارای ثبت‌نام حذف نمی‌شود | `Admin\CourseController@destroy` + دکمه‌ی کمرنگ با tooltip در `admin/courses/index.blade.php` |
| دسته‌بندی دارای دوره حذف نمی‌شود | `Admin\CategoryController@destroy` |
| تصویر ≤ ۲MB و فقط JPG/PNG/WebP | `Requests/Admin/StoreCourseRequest.php` و `UpdateCourseRequest.php` |
| جستجوی کاربران با نام/ایمیل و سفارش‌ها با نام کاربر/عنوان دوره | `Admin\UserController`، `Admin\OrderController` |
| هر کاربر فقط سفارش‌های خودش را می‌بیند | `OrderController@index` (از `$user->orders()`) |

---

## ۱۱. امکانات ویژه (اختیاری)

- **نمودار ثبت‌نام ۱۰ روز اخیر** با روزهای بدون ثبت‌نام (مقدار صفر): داشبورد مدیر کل، متد `enrollmentChart()` در `Admin\DashboardController`.
- **خروجی Excel سفارش‌ها** با رعایت جستجوی اعمال‌شده: `Admin\OrderController@export`. از همان `filteredQuery` فهرست استفاده می‌کند، پس خروجی دقیقاً همان چیزی است که روی صفحه فیلتر شده.

---

## ۱۲. فایل‌های ظاهری (CSS/JS)

سناریو اجازه‌ی قالب آماده و کتابخانه‌ی CSS می‌دهد. صفحات از **CDN** استفاده می‌کنند:

- Tailwind (`cdn.tailwindcss.com`)
- Swiper (CSS و JS)
- Font Awesome
- فونت Vazirmatn

بنابراین **نیازی به `npm install` یا `npm run build` نیست**؛ فقط به اینترنت نیاز است. فایل‌های `resources/css/app.css` و `resources/js/app.js` و دستور `@vite` فقط در `welcome.blade.php` (صفحه‌ی پیش‌فرض Laravel که مسیری به آن وصل نیست) استفاده شده‌اند.

---

## ۱۳. آزمایش دستی

بعد از `migrate --seed`، در Incognito:

**مهمان**
- جلسه‌ی پیش‌نمایش (اولین جلسه‌ی هر دوره) بدون ورود نمایش داده می‌شود.
- جلسه‌ی غیرپیش‌نمایش به `/login` می‌برد.
- «طراحی وب ریسپانسیو» (پیش‌نویس) در `/courses` نیست و آدرس مستقیمش ۴۰۴ می‌دهد.
- کلیک روی «ثبت‌نام در دوره» مهمان را به ورود می‌برد.

**کاربر (`student@dornica.test`)**
- ثبت‌نام در یک دوره ← سفارش صفر ریالی «تکمیل‌شده» ساخته می‌شود و دوره در «دوره‌های من» می‌آید.
- ثبت‌نام دوباره ← سفارش تکراری ساخته نمی‌شود و پیام نمایش داده می‌شود.
- جلسات غیرپیش‌نمایش دوره‌ای که ثبت‌نام نکرده ← به صفحه‌ی دوره برمی‌گردد.
- ورود به `/admin/login` با این حساب پذیرفته نمی‌شود.

**مدیر محتوا (`admin@dornica.test`)**
- فقط دسته‌بندی‌ها و دوره‌ها (و جلسات) را می‌بیند.
- `/admin/users` و `/admin/orders` ← ۴۰۳.
- دوره‌ی دارای ثبت‌نام را نمی‌تواند حذف کند (دکمه کمرنگ است).
- تصویر بزرگ‌تر از ۲MB یا با فرمت غیرمجاز رد می‌شود.

**مدیر کل (`superadmin@dornica.test`)**
- داشبورد با آمار و نمودار؛ کاربران و سفارش‌ها با جستجو؛ دانلود Excel.

**دوره‌ی پیش‌نویس‌شده:** یک دوره‌ی ثبت‌نام‌شده را پیش‌نویس کنید؛ کاربر باید هنوز آن را در «دوره‌های من» ببیند و جلساتش را باز کند، ولی در فهرست عمومی نباشد.

---

## ۱۴. محدودیت‌ها و کارهای ناتمام

- **باقی‌مانده‌ی طراحی اول:** جدول `roles` و ستون `users.role_id` هنوز وجود دارند (کاربران عادی همگی نقش `user` دارند). مدیران کاملاً از این‌ها جدا شده‌اند و از جدول `admins` می‌آیند. پاک‌سازی کامل `role_id` از `users` به‌خاطر کمبود زمان انجام نشد؛ اثری روی رفتار سایت ندارد.
- **تست خودکار:** فقط تست‌های پیش‌فرض Laravel. بررسی اصلی قوانین، دستی است (بخش ۱۳).
- **ایمیل و بازیابی رمز:** طبق سناریو خارج از محدوده است.
- **حذف جلسه قطعی است:** ایندکس یکتای ترتیب جلسه ردیف‌های حذف‌شده‌ی نرم را هم می‌شمارد؛ برای همین جلسه‌ها «حذف نرم» نمی‌شوند.
- **ویدیو:** نمایش با تگ ویدیو یا آپارات است و برای فایل مستقیم، لینک مستقیم لازم است.
- **وابستگی به اینترنت:** استایل و فونت از CDN بارگذاری می‌شود.
- **سشن مشترک مرورگر:** ادمین و کاربر دو guard جدا دارند ولی در یک مرورگر یک کوکی سشن مشترک دارند. این باعث می‌شود مدیر بتواند جلسه‌ها و دوره‌های پیش‌نویس را در سایت عمومی هم ببیند (طبق سناریو).

---

## ۱۵. ساختار پوشه‌ها

| مسیر | کاربرد |
|---|---|
| `app/Models` | مدل‌ها (بخش ۷) |
| `app/Enums` | `CourseStatus` و `RoleName` |
| `app/Http/Controllers` | کنترلرها: عمومی، `Auth`، `User`، `Admin` |
| `app/Http/Requests` | اعتبارسنجی ورودی‌ها |
| `app/Http/Middleware` | `EnsureAdminRole` و `EnsureUserHasRole` |
| `bootstrap/app.php` | alias میان‌افزارها و مسیر هدایت مهمان/کاربر واردشده |
| `config/auth.php` | guardهای `web` و `admin` |
| `database/migrations` | ساختار جدول‌ها (بخش ۶) |
| `database/seeders` | داده‌ی آزمایشی (بخش ۸) |
| `resources/views` | صفحات: `layouts/app` (کاربران)، `layouts/admin` (پنل)، `admin/*`، `courses/*`، `my-courses/*`، `orders/*` |
| `routes/web.php` | همه‌ی مسیرها |

---

**نام پروژه:** Dornica LMS  
**تاریخ مستندات:** ۱۴۰۵/۰۹/۱۸


