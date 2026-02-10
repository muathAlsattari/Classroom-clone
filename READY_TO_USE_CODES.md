# 📋 أكواد جاهزة للاستخدام المباشر

يمكنك نسخ أي من الأكواد التالية واستخدامها مباشرة في مشروعك.

---

## 🎨 أزرار جاهزة

### الزر الأساسي:
```blade
<button class="px-6 py-3 bg-gradient-primary text-white rounded-lg hover:shadow-glow-primary transition-all font-semibold">
    <i class="fas fa-check mr-2"></i>اضغط هنا
</button>
```

### الزر الأحمر:
```blade
<button class="px-6 py-3 bg-gradient-accent text-white rounded-lg hover:shadow-glow-accent transition-all font-semibold">
    <i class="fas fa-trash mr-2"></i>حذف
</button>
```

### الزر الثانوي:
```blade
<button class="px-6 py-3 bg-gray-100 text-gray-900 border border-gray-300 rounded-lg hover:bg-gray-200 transition-all font-semibold">
    إلغاء
</button>
```

### الزر مع أيقونة:
```blade
<x-button variant="primary" size="lg" icon="<i class='fas fa-save'></i>">
    حفظ
</x-button>
```

---

## 🏷️ شارات جاهزة

### شارة نجاح:
```blade
<span class="inline-block px-4 py-2 bg-green-100 text-green-700 border border-green-200 rounded-full text-sm font-medium">
    <i class="fas fa-check mr-2"></i>مقبول
</span>
```

### شارة تنبيه:
```blade
<span class="inline-block px-4 py-2 bg-yellow-100 text-yellow-700 border border-yellow-200 rounded-full text-sm font-medium">
    <i class="fas fa-exclamation mr-2"></i>تنبيه
</span>
```

### شارة خطر:
```blade
<span class="inline-block px-4 py-2 bg-red-100 text-red-700 border border-red-200 rounded-full text-sm font-medium">
    <i class="fas fa-times mr-2"></i>مرفوض
</span>
```

### استخدام المكون:
```blade
<x-badge type="success" icon="<i class='fas fa-check'></i>">
    موافق
</x-badge>
```

---

## 📇 كاردات جاهزة

### كاردة بسيطة:
```blade
<div class="card-elevated bg-white rounded-xl p-6 shadow-card hover:shadow-card-hover transition-all">
    <div class="w-12 h-12 rounded-lg bg-primary-100 flex items-center justify-center mb-4">
        <i class="fas fa-book text-primary-600 text-lg"></i>
    </div>
    <h3 class="text-lg font-bold mb-2">العنوان</h3>
    <p class="text-gray-600 text-sm mb-4">الوصف والمحتوى هنا</p>
    <a href="#" class="text-primary-600 hover:text-primary-700 font-medium">اقرأ المزيد →</a>
</div>
```

### كاردة مع أيقونة ملونة:
```blade
<x-card-component 
    title="الفصول الدراسية"
    description="إدارة فصولك الدراسية"
    icon="<i class='fas fa-chalkboard'></i>"
    link="/classrooms"
    color="primary"
    action="فتح"
/>
```

### كاردة الإحصائيات:
```blade
<div class="card-elevated bg-white rounded-xl p-6 shadow-card hover:shadow-card-hover">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-gray-600 text-sm font-medium">الفصول النشطة</p>
            <p class="text-3xl font-bold text-primary-600 mt-2">12</p>
        </div>
        <div class="bg-primary-100 rounded-full p-4">
            <i class="fas fa-chalkboard text-primary-600 text-lg"></i>
        </div>
    </div>
</div>
```

---

## ⚡ إجراءات سريعة جاهزة

### إجراء واحد:
```blade
<x-quick-action 
    icon="<i class='fas fa-plus'></i>"
    label="إنشاء فصل"
    link="/classrooms/create"
    color="primary"
/>
```

### مجموعة إجراءات:
```blade
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <x-quick-action 
        icon="<i class='fas fa-plus'></i>"
        label="إنشاء"
        link="/create"
        color="primary"
    />
    
    <x-quick-action 
        icon="<i class='fas fa-tasks'></i>"
        label="مهام"
        link="/tasks"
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

## 📝 نماذج جاهزة

### حقل إدخال نص:
```blade
<div class="mb-4">
    <label class="block text-gray-700 font-semibold mb-2">الاسم</label>
    <input type="text" placeholder="أدخل الاسم" 
           class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors">
</div>
```

### حقل البريد الإلكتروني:
```blade
<div class="mb-4">
    <label class="block text-gray-700 font-semibold mb-2">البريد الإلكتروني</label>
    <input type="email" placeholder="example@email.com" 
           class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors">
</div>
```

### حقل النص الطويل:
```blade
<div class="mb-4">
    <label class="block text-gray-700 font-semibold mb-2">الرسالة</label>
    <textarea placeholder="أدخل الرسالة" rows="4"
              class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors"></textarea>
</div>
```

### قائمة منسدلة:
```blade
<div class="mb-4">
    <label class="block text-gray-700 font-semibold mb-2">اختر الخيار</label>
    <select class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors">
        <option>الخيار الأول</option>
        <option>الخيار الثاني</option>
        <option>الخيار الثالث</option>
    </select>
</div>
```

### نموذج كامل:
```blade
<form class="max-w-md">
    <div class="mb-4">
        <label class="block text-gray-700 font-semibold mb-2">الاسم</label>
        <input type="text" placeholder="أدخل الاسم" 
               class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors">
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-semibold mb-2">البريد الإلكتروني</label>
        <input type="email" placeholder="example@email.com" 
               class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors">
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-semibold mb-2">الرسالة</label>
        <textarea placeholder="أدخل الرسالة" rows="4"
                  class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors"></textarea>
    </div>

    <button type="submit" class="w-full px-6 py-3 bg-gradient-primary text-white rounded-lg hover:shadow-glow-primary transition-all font-semibold">
        إرسال
    </button>
</form>
```

---

## 🎬 رسوم متحركة جاهزة

### التلاشي:
```blade
<div class="animate-fade-in bg-primary-600 text-white p-4 rounded-lg">
    محتوى يتلاشى
</div>
```

### الانزلاق:
```blade
<div class="animate-slide-in-up bg-accent-600 text-white p-4 rounded-lg">
    محتوى ينزلق
</div>
```

### التكبير:
```blade
<div class="animate-scale-in bg-blue-600 text-white p-4 rounded-lg">
    محتوى يتكبر
</div>
```

### التوهج:
```blade
<div class="animate-pulse-glow bg-purple-600 text-white p-4 rounded-lg">
    محتوى يتوهج
</div>
```

### تأثير التحويم:
```blade
<div class="card-elevated bg-white p-4 rounded-lg shadow-card cursor-pointer hover:shadow-card-hover transition-all">
    مرر الماوس عليّ
</div>
```

---

## 🎨 ألوان جاهزة

### الألوان الأساسية:
```blade
<!-- أزرق -->
<div class="bg-primary-500">أزرق أساسي</div>
<div class="text-primary-600">نص أزرق</div>
<div class="border border-primary-200">حد أزرق فاتح</div>

<!-- أحمر -->
<div class="bg-accent-500">أحمر أساسي</div>
<div class="text-accent-700">نص أحمر غامق</div>
<div class="bg-accent-100">خلفية حمراء فاتحة</div>

<!-- أخضر -->
<div class="bg-green-500">أخضر</div>
<div class="bg-green-100">خلفية خضراء فاتحة</div>

<!-- أصفر -->
<div class="bg-yellow-500">أصفر</div>
<div class="bg-yellow-100">خلفية صفراء فاتحة</div>

<!-- رمادي -->
<div class="bg-gray-500">رمادي</div>
<div class="bg-gray-100">خلفية رمادية فاتحة</div>
```

---

## 📊 شبكات جاهزة

### شبكة ثنائية:
```blade
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>العنصر الأول</div>
    <div>العنصر الثاني</div>
</div>
```

### شبكة ثلاثية:
```blade
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div>العنصر الأول</div>
    <div>العنصر الثاني</div>
    <div>العنصر الثالث</div>
</div>
```

### شبكة رباعية:
```blade
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div>1</div>
    <div>2</div>
    <div>3</div>
    <div>4</div>
</div>
```

---

## 🧩 تخطيطات جاهزة

### رأس مع محتوى:
```blade
<div class="bg-gradient-primary text-white p-8 rounded-xl mb-8">
    <h1 class="text-4xl font-bold">عنوان الرأس</h1>
    <p class="text-white text-opacity-90">وصف الرأس</p>
</div>
```

### شريط جانبي مع محتوى:
```blade
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- الشريط الجانبي -->
    <div class="md:col-span-1">
        <div class="bg-white rounded-lg shadow-card p-6">
            محتوى الشريط الجانبي
        </div>
    </div>
    
    <!-- المحتوى الرئيسي -->
    <div class="md:col-span-2">
        <div class="bg-white rounded-lg shadow-card p-6">
            المحتوى الرئيسي
        </div>
    </div>
</div>
```

---

## 💡 نصائح مهمة

1. **استخدام المكونات**: استخدم `<x-button>` بدلاً من كتابة HTML كاملاً
2. **الفئات المخصصة**: استخدم `.card-elevated` و `.shadow-card` للتناسق
3. **الرسوم المتحركة**: أضف `animate-fade-in` للعناصر الديناميكية
4. **الألوان**: استخدم `text-primary-600` و `bg-primary-100` للتناسق

---

## 📚 المراجع السريعة

| الفئة | الاستخدام | مثال |
|-------|-----------|------|
| `.card-elevated` | كاردات بتأثيرات | `<div class="card-elevated">` |
| `.shadow-card` | ظل الكاردة | `<div class="shadow-card">` |
| `.text-gradient` | نص متدرج | `<h2 class="text-gradient">` |
| `.animate-*` | رسم متحرك | `<div class="animate-fade-in">` |
| `.bg-gradient-*` | خلفية متدرجة | `<div class="bg-gradient-primary">` |
| `.rounded-lg` | زوايا دائرية | `<div class="rounded-lg">` |

---

**استمتع بالتصميم الجديد! 🎉**
