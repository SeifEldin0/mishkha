# Test Backend - Laravel API

مشروع Laravel API لإدارة المنتجات والفئات مع نظام مصادقة.

## المتطلبات Requirements

- PHP >= 8.2
- Composer
- MySQL أو قاعدة بيانات أخرى
- Git

## خطوات التشغيل Installation Steps

### 1. استنساخ المشروع Clone the Project

```bash
git clone <repository-url>
cd testBackend
```

### 2. تثبيت الاعتماديات Install Dependencies

```bash
composer install
```

### 3. إعداد ملف البيئة Setup Environment File

```bash
# نسخ ملف البيئة
cp .env.example .env

# توليد مفتاح التطبيق
php artisan key:generate
```

### 4. إعداد قاعدة البيانات Database Configuration

قم بتحديث ملف `.env` بمعلومات قاعدة البيانات الخاصة بك:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. تشغيل الهجرات والسيدر Run Migrations & Seeders

```bash
# تشغيل الهجرات لإنشاء الجداول
php artisan migrate

# تشغيل السيدر لإضافة بيانات تجريبية
php artisan db:seed
```

### 6. تشغيل السيرفر Start the Server

```bash
php artisan serve
```

السيرفر سيعمل على: `http://localhost:8000`

## بيانات الدخول الافتراضية Default Login Credentials

بعد تشغيل السيدر، سيتم إنشاء المستخدمين التاليين:

**مستخدم أدمن (Admin User):**
- Email: `admin@example.com`
- Password: `password`
- Role: `admin`

**مستخدم عادي (Regular User):**
- Email: `user@example.com`
- Password: `password`
- Role: `user`

## هيكل المشروع Project Structure
 
## تم تنفيذ المشروع كهيكل مشروع كبير 
```
app/
├── Http/
│   ├── Controllers/     # المتحكمات
│   ├── Middleware/      # الوسيطات
│   ├── Requests/        # طلبات التحقق
│   └── Resources/       # موارد API
├── Models/              # نماذج قاعدة البيانات
├── Policies/            # سياسات التفويض
└── Repositories/        # مستودعات البيانات

database/
├── migrations/          # هجرات قاعدة البيانات
└── seeders/            # بيانات تجريبية

routes/
└── api.php             # مسارات API
```

## نقاط النهاية الرئيسية Main API Endpoints

### المصادقة Authentication
```
POST /api/register       # تسجيل مستخدم جديد
POST /api/login          # تسجيل الدخول
POST /api/logout         # تسجيل الخروج
```

### الفئات Categories
```
GET    /api/categories       # عرض جميع الفئات
POST   /api/categories       # إضافة فئة جديدة (Admin only)
GET    /api/categories/{id}  # عرض فئة محددة
PUT    /api/categories/{id}  # تحديث فئة (Admin only)
DELETE /api/categories/{id}  # حذف فئة (Admin only)
```

### المنتجات Products
```
GET    /api/products       # عرض جميع المنتجات
POST   /api/products       # إضافة منتج جديد (Admin only)
GET    /api/products/{id}  # عرض منتج محدد
PUT    /api/products/{id}  # تحديث منتج (Admin only)
DELETE /api/products/{id}  # حذف منتج (Admin only)
```

## الأوامر المفيدة Useful Commands

```bash
# مسح الكاش
php artisan cache:clear

# مسح كاش التكوين
php artisan config:clear

# مسح كاش المسارات
php artisan route:clear

# عرض جميع المسارات
php artisan route:list

# تشغيل الاختبارات
php artisan test
```

## اختبار API باستخدام Postman Testing with Postman

تم إنشاء ملف Postman Collection في المشروع باسم `postman_collection.json`

### خطوات الاستيراد Import Steps:

1. افتح Postman
2. اضغط على **Import**
3. اختر ملف `postman_collection.json`
4. سيتم استيراد جميع نقاط النهاية تلقائياً

### الاستخدام Usage:

1. **تسجيل الدخول Login:**
   - استخدم طلب "Login" مع بيانات الأدمن أو المستخدم العادي
   - سيتم حفظ الجلسة تلقائياً في Cookies

2. **اختبار النقاط Endpoints:**
   - جميع الطلبات ستستخدم الـ Cookies المحفوظة من تسجيل الدخول
   - الطلبات المكتوب عليها (Admin Only) تحتاج صلاحيات أدمن

3. **المتغيرات Variables:**
   - يمكن تعديل `base_url` من متغيرات المجموعة
   - القيمة الافتراضية: `http://localhost:8000`

## الترخيص License

هذا المشروع مفتوح المصدر ومرخص تحت [MIT license](https://opensource.org/licenses/MIT).
