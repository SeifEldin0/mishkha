# 📚 دليل التثبيت والتشغيل الشامل

## الوضع الحالي ✅

كلا التطبيقين جاهزان للعمل:

### Backend (Laravel API)
- **الحالة:** ✅ قيد التشغيل
- **المنفذ:** 8000
- **الـ URL:** `http://127.0.0.1:8000`
- **الـ API:** `http://127.0.0.1:8000/api`
- **البيانات:** 15 منتج و 7 أقسام متاحة

### Frontend (Vue 3)
- **الحالة:** ✅ قيد التشغيل
- **المنفذ:** 5173 أو 5174
- **الـ URL:** `http://localhost:5173` أو `http://localhost:5174`

---

## 🚀 كيفية التشغيل

### 1. تشغيل Backend (Laravel)

```bash
cd D:\meshkaah\testBackend
php artisan serve --host=127.0.0.1 --port=8000
```

أو ببساطة:
```bash
cd testBackend
php artisan serve
```

### 2. تشغيل Frontend (Vue 3)

في محطة طرفية جديدة:

```bash
cd D:\meshkaah\testFront
npm run dev
```

---

## 📊 البيانات المتاحة

### المنتجات (15 منتج)
1. LaptopSeio from Seio - 19,965.99
2. Yoga Mat - 180.00
3. Running Shoes - 750.00
4. Football - 200.00
5. Kitchen Knife Set - 550.00
6. Coffee Maker - 650.00
7. Blender - 450.00
8. Design Patterns - 280.00
9. Clean Code - 300.00
10. Laravel Guide - 250.00
... و 5 منتجات أخرى

### الأقسام (7 أقسام)
1. **Electronics** (الإلكترونيات)
2. **Clothing** (الملابس)
3. **Books** (الكتب)
4. **Home & Kitchen** (المنزل والمطبخ)
5. **Sports** (الرياضة)
6. **Admin Test Category** (قسم اختبار الإدارة)
7. **ElectronicsSIEF** (إلكترونيات SIEF)

---

## 🎨 الميزات الرئيسية

### صفحة المتجر (Home)
- عرض جميع المنتجات في شبكة حديثة
- فلاتر متقدمة:
  - 🔍 البحث عن المنتجات بالاسم
  - 📂 التصفية حسب القسم
  - 💰 تصفية حسب نطاق السعر

### صفحة تفاصيل المنتج
- معلومات كاملة عن المنتج
- صورة/رمز المنتج
- السعر والوصف
- رابط إلى القسم
- أزرار العمل

### صفحة القسم
- عرض جميع المنتجات في قسم معين
- التصفية حسب السعر
- البحث داخل القسم

### لوحة الإدارة

#### إدارة الأقسام
- عرض جميع الأقسام بصيغة بطاقات
- إنشاء قسم جديد
- تعديل اسم وصف القسم
- حذف الأقسام (مع تأكيد)
- عرض عدد المنتجات في كل قسم

#### إدارة المنتجات
- عرض جميع المنتجات في جدول
- إنشاء منتج جديد
- تعديل المنتجات
- حذف المنتجات
- ارتباط سريع إلى الفئة

---

## 🔌 نقاط الـ API

### المنتجات
```
GET    /api/products                    - الحصول على جميع المنتجات
GET    /api/products/{id}              - الحصول على منتج واحد
POST   /api/products                    - إنشاء منتج جديد
PUT    /api/products/{id}              - تحديث منتج
DELETE /api/products/{id}              - حذف منتج
```

### الأقسام
```
GET    /api/categories                  - الحصول على جميع الأقسام
GET    /api/categories/{id}            - الحصول على قسم واحد
POST   /api/categories                  - إنشاء قسم جديد
PUT    /api/categories/{id}            - تحديث قسم
DELETE /api/categories/{id}            - حذف قسم
```

### معاملات الفلترة والبحث

#### البحث بالاسم
```
GET /api/products?filter[name]=laptop
```

#### التصفية حسب القسم
```
GET /api/products?filter[category_id]=1
```

#### تصفية حسب السعر
```
GET /api/products?filter[min_price]=100&filter[max_price]=1000
```

#### الدمج مع معاملات أخرى
```
GET /api/products?include=category&per_page=20&sort=-price
```

---

## 🎯 الخطوات الأولى

### 1. التأكد من تشغيل البدايات
الخادم المحلي يعمل عادة بهذه المنافذ:
- Backend: http://127.0.0.1:8000
- Frontend: http://localhost:5173

### 2. زيارة التطبيق
افتح المتصفح وانتقل إلى:
```
http://localhost:5173
```

### 3. استكشاف الميزات
- انقر على "المتجر" لرؤية جميع المنتجات
- جرب الفلاتر (البحث، السعر، القسم)
- انقر على منتج لرؤية تفاصيله
- انتقل إلى "إدارة الأقسام" أو "إدارة المنتجات"

---

## 🐛 استكشاف الأخطاء

### المشكلة: لا يمكن الاتصال بـ Backend

**الحل:**
```bash
# تأكد من تشغيل Laravel
cd testBackend
php artisan serve
```

### المشكلة: المنفذ 8000 مشغول

**الحل:**
```bash
php artisan serve --port=8001
```

ثم حدث الـ URL في `src/api/axios.ts`:
```typescript
baseURL: "http://127.0.0.1:8001/api"
```

### المشكلة: المنفذ 5173 مشغول

**الحل:**
```bash
npm run dev -- --port 5174
```

### المشكلة: No products showing

**الحل:**
1. تأكد من تشغيل Backend
2. تأكد من أن قاعدة البيانات بها بيانات:
```bash
php artisan db:seed
```

---

## 📝 سجل التصميم

### الألوان الأساسية
- **اللون الأساسي:** أزرق (#2563eb)
- **اللون الثانوي:** رمادي (#f3f4f6)
- **اللون الخطر:** أحمر (#ef4444)
- **اللون النجاح:** أخضر (#10b981)

### الخطوط
- الخط الأساسي: النظام الافتراضي (San Francisco, Segoe UI, etc.)
- حجم الخط الأساسي: 16px
- ارتفاع السطر: 1.5

### التخطيط
- العرض الأقصى: 1280px (max-w-7xl)
- الحاشية: 1rem (16px)
- الفجوات بين العناصر: 1rem - 2rem

### التصميم الاستجابي
```
Mobile: 1 column
Tablet (md): 2-3 columns
Desktop (lg): 3 columns
Large desktop (xl): 4 columns
```

---

## 🔧 التقنيات المستخدمة

### Backend
- Laravel 11
- PHP 8.2+
- MySQL/SQLite
- Spatie Query Builder (للفلترة)
- Repository Pattern

### Frontend
- Vue 3
- TypeScript
- Vue Router 4
- Axios (HTTP client)
- Tailwind CSS v4
- Vite (Build tool)

---

## 📞 الدعم

للحصول على مساعدة أو تقارير عن الأخطاء، تأكد من:

1. ✅ تشغيل كلا الخادمين (Backend و Frontend)
2. ✅ عدم وجود أخطاء في وحدة تحكم المتصفح (F12)
3. ✅ عدم وجود أخطاء في سجل الخادم
4. ✅ القيام بإعادة تنشيط الصفحة (Ctrl+R أو Cmd+R)
5. ✅ مسح ذاكرة التخزين المؤقتة (Ctrl+Shift+Delete)

---

## 📦 الملفات الرئيسية

### Frontend
```
src/
├── components/      # المكونات (ProductCard, FilterPanel, etc.)
├── views/          # الصفحات (Home, Admin, etc.)
├── services/       # خدمات API
├── composables/    # منطق Vue reusable
├── types/          # أنواع TypeScript
├── api/            # إعدادات Axios
└── router/         # جهاز التوجيه
```

### Backend
```
app/
├── Models/         # نماذج Eloquent
├── Http/
│   ├── Controllers/
│   └── Resources/  # API Resources
└── Repositories/   # Repository Pattern
```

---

## 🎓 الخطوات التالية

1. **تحسين الصور:** استبدال الرموز التعبيرية بصور حقيقية
2. **إضافة المصادقة:** نموذج تسجيل الدخول والتسجيل
3. **سلة التسوق:** تطبيق وظيفة شاملة للسلة
4. **المدفوعات:** إضافة بوابة دفع
5. **التقييمات:** نظام تقييمات وتعليقات
6. **البحث المتقدم:** بحث أكثر تعقيداً وتصفيات

---

**تاريخ الإنشاء:** 2026-03-02
**الإصدار:** 1.0.0
**الحالة:** جاهز للاستخدام ✅
