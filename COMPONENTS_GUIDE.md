# 🎨 دليل استخدام المكونات (Components)

## المقدمة
تم إنشاء مجموعة من المكونات القابلة لإعادة الاستخدام لتسهيل بناء الواجهات الجميلة والمتسقة في جميع أنحاء التطبيق.

---

## 1️⃣ مكون الزر (Button)

### الاستخدام الأساسي:
```blade
<x-button variant="primary" size="md">
    انقر هنا
</x-button>
```

### الخيارات المتاحة:

#### Variants (الأنماط):
- `primary` - الزر الأساسي (أزرق متدرج)
- `accent` - زر أحمر متدرج
- `secondary` - زر ثانوي (رمادي)
- `ghost` - زر شفاف
- `danger` - زر خطير (أحمر فاتح)
- `success` - زر نجاح (أخضر فاتح)

#### Sizes (الأحجام):
- `sm` - صغير
- `md` - متوسط (افتراضي)
- `lg` - كبير
- `xl` - جداً كبير

#### المعاملات الإضافية:
- `icon` - أيقونة HTML
- `loading` - حالة التحميل (true/false)
- `disabled` - تعطيل الزر

### أمثلة:
```blade
<!-- زر مع أيقونة -->
<x-button variant="primary" icon="<i class='fas fa-save'></i>">
    حفظ
</x-button>

<!-- زر في حالة التحميل -->
<x-button variant="primary" :loading="$isSaving">
    جاري الحفظ...
</x-button>

<!-- زر معطل -->
<x-button variant="secondary" disabled>
    معطل
</x-button>

<!-- زر خطر -->
<x-button variant="danger" icon="<i class='fas fa-trash'></i>">
    حذف
</x-button>
```

---

## 2️⃣ مكون الشارة (Badge)

### الاستخدام الأساسي:
```blade
<x-badge type="primary" size="md">
    جديد
</x-badge>
```

### الخيارات المتاحة:

#### Types (الأنواع):
- `primary` - أزرق أساسي
- `accent` - أحمر
- `success` - أخضر
- `danger` - أحمر غامق
- `warning` - أصفر
- `info` - أزرق فاتح
- `default` - رمادي

#### Sizes (الأحجام):
- `sm` - صغيرة جداً
- `md` - متوسطة (افتراضية)
- `lg` - كبيرة

### أمثلة:
```blade
<!-- شارة بسيطة -->
<x-badge type="success">مقبول</x-badge>

<!-- شارة مع أيقونة -->
<x-badge type="accent" icon="<i class='fas fa-star'></i>">
    نجم
</x-badge>

<!-- شارة كبيرة -->
<x-badge type="info" size="lg">
    معلومات مهمة
</x-badge>
```

---

## 3️⃣ مكون الكاردة (Card Component)

### الاستخدام الأساسي:
```blade
<x-card-component 
    title="عنوان الكاردة"
    description="وصف الكاردة"
    color="primary"
    link="/path/to/page"
    action="عرض"
>
    محتوى إضافي هنا
</x-card-component>
```

### المعاملات:
- `title` - عنوان الكاردة (مطلوب)
- `description` - وصف الكاردة
- `icon` - أيقونة HTML
- `color` - اللون (primary, accent, etc.)
- `link` - رابط الكاردة
- `action` - نص الزر

### أمثلة:
```blade
<!-- كاردة بسيطة -->
<x-card-component 
    title="الفصول الدراسية"
    description="إدارة فصولك الدراسية"
    icon="<i class='fas fa-chalkboard'></i>"
    link="/classrooms"
    color="primary"
    action="الذهاب"
/>

<!-- كاردة مع محتوى -->
<x-card-component 
    title="الإحصائيات"
    color="accent"
>
    <div class="text-center">
        <p class="text-3xl font-bold text-accent-600">125</p>
        <p class="text-gray-600">طالب نشط</p>
    </div>
</x-card-component>
```

---

## 4️⃣ مكون الإجراء السريع (Quick Action)

### الاستخدام الأساسي:
```blade
<x-quick-action 
    icon="<i class='fas fa-plus'></i>"
    label="إنشاء جديد"
    link="/create"
    color="primary"
/>
```

### المعاملات:
- `icon` - أيقونة HTML (مطلوبة)
- `label` - نص الإجراء (مطلوب)
- `link` - رابط الإجراء (مطلوب)
- `color` - اللون (primary, accent, etc.)

### أمثلة:
```blade
<!-- مجموعة إجراءات سريعة -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <x-quick-action 
        icon="<i class='fas fa-plus'></i>"
        label="إنشاء فصل"
        link="/classrooms/create"
        color="primary"
    />
    
    <x-quick-action 
        icon="<i class='fas fa-tasks'></i>"
        label="مهام جديدة"
        link="/classwork/create"
        color="accent"
    />
    
    <x-quick-action 
        icon="<i class='fas fa-users'></i>"
        label="الطلاب"
        link="/students"
        color="blue"
    />
    
    <x-quick-action 
        icon="<i class='fas fa-chart-bar'></i>"
        label="التقارير"
        link="/reports"
        color="green"
    />
</div>
```

---

## 🎯 أمثلة عملية

### مثال 1: صفحة لوحة التحكم
```blade
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl">لوحة التحكم</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">
        <!-- الإجراءات السريعة -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <x-quick-action icon="<i class='fas fa-plus'></i>" label="إنشاء" link="#" color="primary" />
            <x-quick-action icon="<i class='fas fa-tasks'></i>" label="مهام" link="#" color="accent" />
        </div>

        <!-- الكاردات -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <x-card-component title="الفصول" description="عدد الفصول" color="primary" />
            <x-card-component title="الطلاب" description="عدد الطلاب" color="accent" />
            <x-card-component title="المهام" description="المهام المعلقة" color="blue" />
        </div>

        <!-- الأزرار -->
        <div class="flex gap-4">
            <x-button variant="primary" size="lg" icon="<i class='fas fa-save'></i>">
                حفظ
            </x-button>
            <x-button variant="secondary">
                إلغاء
            </x-button>
        </div>
    </div>
</x-app-layout>
```

### مثال 2: قائمة مع شارات
```blade
@foreach($students as $student)
    <div class="flex items-center justify-between p-4 bg-white rounded-lg">
        <div>
            <h4 class="font-bold">{{ $student->name }}</h4>
            <p class="text-gray-600">{{ $student->email }}</p>
        </div>
        <div class="flex gap-2">
            <x-badge type="success" size="sm">{{ $student->grade }}</x-badge>
            <x-badge type="info" size="sm">{{ $student->status }}</x-badge>
        </div>
    </div>
@endforeach
```

---

## 🎨 الألوان المدعومة

```
primary     - أزرق أساسي (#0ea5e9)
accent      - أحمر (#ef4444)
success     - أخضر (#10b981)
danger      - أحمر غامق (#dc2626)
warning     - أصفر (#f59e0b)
info        - أزرق فاتح (#3b82f6)
gray        - رمادي (#6b7280)
```

---

## 📚 نصائح مهمة

1. **استخدام الأيقونات**: استخدم Font Awesome أو أي مكتبة أيقونات أخرى
2. **التناسق**: حافظ على استخدام نفس الألوان في جميع أنحاء التطبيق
3. **الاستجابة**: المكونات تدعم التصميم المستجيب تلقائياً
4. **إعادة الاستخدام**: أعِد استخدام المكونات بدلاً من كتابة HTML جديد

---

## 🔧 التخصيص

يمكنك تخصيص المكونات بإضافة فئات CSS إضافية:

```blade
<x-button variant="primary" class="w-full">
    ملء الشاشة
</x-button>

<x-card-component 
    title="ملخص"
    class="col-span-2"
>
    محتوى
</x-card-component>
```

---

**تم إنشاء هذا الدليل بنجاح! 📖**
