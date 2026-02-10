<!-- ============================================
   صفحة أمثلة التصميم - Design Examples Page
   ============================================ -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أمثلة التصميم - GSG Classroom</title>
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
    @vite(['resources/css/app.css', 'resources/css/custom.css'])
    <style>
        .demo-section {
            padding: 2rem;
            margin: 2rem 0;
            background: white;
            border-radius: 1rem;
            border-left: 4px solid #0ea5e9;
        }
        
        .demo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }
        
        .demo-item {
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>
<body class="bg-gradient-light">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold mb-4">
                <span class="text-gradient">أمثلة التصميم</span>
            </h1>
            <p class="text-xl text-gray-600">مجموعة شاملة من الأمثلة والأنماط المتاحة</p>
        </div>

        <!-- ============================================
           الأزرار - Buttons Section
           ============================================ -->
        <div class="demo-section">
            <h2 class="text-2xl font-bold mb-4">🔘 الأزرار</h2>
            
            <div class="demo-grid">
                <!-- Primary Button -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">زر أساسي</h3>
                    <button class="px-6 py-3 bg-gradient-primary text-white rounded-lg hover:shadow-glow-primary transition-all">
                        الأساسي
                    </button>
                </div>

                <!-- Accent Button -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">زر أحمر</h3>
                    <button class="px-6 py-3 bg-gradient-accent text-white rounded-lg hover:shadow-glow-accent transition-all">
                        أحمر
                    </button>
                </div>

                <!-- Success Button -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">زر نجاح</h3>
                    <button class="px-6 py-3 bg-green-100 text-green-700 border border-green-300 rounded-lg hover:bg-green-200 transition-all">
                        ✓ نجاح
                    </button>
                </div>

                <!-- Danger Button -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">زر خطر</h3>
                    <button class="px-6 py-3 bg-red-100 text-red-700 border border-red-300 rounded-lg hover:bg-red-200 transition-all">
                        حذف
                    </button>
                </div>

                <!-- Ghost Button -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">زر شفاف</h3>
                    <button class="px-6 py-3 bg-transparent border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition-all">
                        شفاف
                    </button>
                </div>

                <!-- Disabled Button -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">زر معطل</h3>
                    <button class="px-6 py-3 bg-gray-200 text-gray-400 rounded-lg cursor-not-allowed" disabled>
                        معطل
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================
           الشارات - Badges Section
           ============================================ -->
        <div class="demo-section">
            <h2 class="text-2xl font-bold mb-4">🏷️ الشارات</h2>
            
            <div class="demo-grid">
                <!-- Primary Badge -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">شارة أساسية</h3>
                    <span class="inline-block px-4 py-2 bg-primary-100 text-primary-700 border border-primary-200 rounded-full text-sm font-medium">
                        <i class="fas fa-star me-2"></i>أساسي
                    </span>
                </div>

                <!-- Success Badge -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">شارة نجاح</h3>
                    <span class="inline-block px-4 py-2 bg-green-100 text-green-700 border border-green-200 rounded-full text-sm font-medium">
                        <i class="fas fa-check me-2"></i>مقبول
                    </span>
                </div>

                <!-- Warning Badge -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">شارة تنبيه</h3>
                    <span class="inline-block px-4 py-2 bg-yellow-100 text-yellow-700 border border-yellow-200 rounded-full text-sm font-medium">
                        <i class="fas fa-exclamation me-2"></i>تنبيه
                    </span>
                </div>

                <!-- Danger Badge -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">شارة خطر</h3>
                    <span class="inline-block px-4 py-2 bg-red-100 text-red-700 border border-red-200 rounded-full text-sm font-medium">
                        <i class="fas fa-times me-2"></i>مرفوض
                    </span>
                </div>

                <!-- Info Badge -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">شارة معلومات</h3>
                    <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 border border-blue-200 rounded-full text-sm font-medium">
                        <i class="fas fa-info me-2"></i>معلومة
                    </span>
                </div>

                <!-- Accent Badge -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">شارة أحمر</h3>
                    <span class="inline-block px-4 py-2 bg-accent-100 text-accent-700 border border-accent-200 rounded-full text-sm font-medium">
                        <i class="fas fa-fire me-2"></i>جديد
                    </span>
                </div>
            </div>
        </div>

        <!-- ============================================
           الكاردات - Cards Section
           ============================================ -->
        <div class="demo-section">
            <h2 class="text-2xl font-bold mb-4">📇 الكاردات</h2>
            
            <div class="demo-grid">
                <!-- Basic Card -->
                <div class="card-elevated bg-white rounded-xl p-6 shadow-card hover:shadow-card-hover transition-all">
                    <div class="w-12 h-12 rounded-lg bg-primary-100 flex items-center justify-center mb-4">
                        <i class="fas fa-book text-primary-600 text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">كاردة أساسية</h3>
                    <p class="text-gray-600 text-sm mb-4">هذه كاردة بتصميم احترافي وجميل</p>
                    <a href="#" class="text-primary-600 hover:text-primary-700 font-medium">اقرأ المزيد →</a>
                </div>

                <!-- Success Card -->
                <div class="card-elevated bg-white rounded-xl p-6 shadow-card hover:shadow-card-hover transition-all">
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center mb-4">
                        <i class="fas fa-check-circle text-green-600 text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">النجاح</h3>
                    <p class="text-gray-600 text-sm mb-4">عملية ناجحة وتم إكمالها</p>
                    <a href="#" class="text-green-600 hover:text-green-700 font-medium">عرض النتيجة →</a>
                </div>

                <!-- Warning Card -->
                <div class="card-elevated bg-white rounded-xl p-6 shadow-card hover:shadow-card-hover transition-all">
                    <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center mb-4">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2">تنبيه</h3>
                    <p class="text-gray-600 text-sm mb-4">يوجد شيء يتطلب انتباهك</p>
                    <a href="#" class="text-yellow-600 hover:text-yellow-700 font-medium">اتخذ إجراء →</a>
                </div>
            </div>
        </div>

        <!-- ============================================
           الألوان - Colors Section
           ============================================ -->
        <div class="demo-section">
            <h2 class="text-2xl font-bold mb-4">🎨 الألوان</h2>
            
            <div class="demo-grid">
                <!-- Primary Colors -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">الأزرق الأساسي</h3>
                    <div class="flex gap-2 flex-wrap">
                        <div class="w-12 h-12 bg-primary-50 rounded border-2 border-primary-500" title="primary-50"></div>
                        <div class="w-12 h-12 bg-primary-100 rounded border-2 border-primary-500" title="primary-100"></div>
                        <div class="w-12 h-12 bg-primary-500 rounded border-2 border-primary-500" title="primary-500"></div>
                        <div class="w-12 h-12 bg-primary-700 rounded border-2 border-primary-500" title="primary-700"></div>
                        <div class="w-12 h-12 bg-primary-900 rounded border-2 border-primary-500" title="primary-900"></div>
                    </div>
                </div>

                <!-- Accent Colors -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">الأحمر الثانوي</h3>
                    <div class="flex gap-2 flex-wrap">
                        <div class="w-12 h-12 bg-accent-50 rounded border-2 border-accent-500" title="accent-50"></div>
                        <div class="w-12 h-12 bg-accent-100 rounded border-2 border-accent-500" title="accent-100"></div>
                        <div class="w-12 h-12 bg-accent-500 rounded border-2 border-accent-500" title="accent-500"></div>
                        <div class="w-12 h-12 bg-accent-700 rounded border-2 border-accent-500" title="accent-700"></div>
                        <div class="w-12 h-12 bg-accent-900 rounded border-2 border-accent-500" title="accent-900"></div>
                    </div>
                </div>

                <!-- Support Colors -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">ألوان الدعم</h3>
                    <div class="flex gap-2 flex-wrap">
                        <div class="w-12 h-12 bg-green-500 rounded" title="success"></div>
                        <div class="w-12 h-12 bg-yellow-500 rounded" title="warning"></div>
                        <div class="w-12 h-12 bg-red-500 rounded" title="danger"></div>
                        <div class="w-12 h-12 bg-blue-500 rounded" title="info"></div>
                        <div class="w-12 h-12 bg-gray-500 rounded" title="gray"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================
           الرسوم المتحركة - Animations Section
           ============================================ -->
        <div class="demo-section">
            <h2 class="text-2xl font-bold mb-4">✨ الرسوم المتحركة</h2>
            
            <div class="demo-grid">
                <!-- Fade In -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">التلاشي (Fade In)</h3>
                    <div class="animate-fade-in bg-gradient-primary text-white p-4 rounded-lg">
                        محتوى يتلاشى
                    </div>
                </div>

                <!-- Slide Up -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">الانزلاق (Slide In)</h3>
                    <div class="animate-slide-in-up bg-gradient-accent text-white p-4 rounded-lg">
                        محتوى ينزلق
                    </div>
                </div>

                <!-- Scale In -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">التكبير (Scale In)</h3>
                    <div class="animate-scale-in bg-blue-500 text-white p-4 rounded-lg">
                        محتوى يتكبر
                    </div>
                </div>

                <!-- Pulse Glow -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">التوهج (Pulse Glow)</h3>
                    <div class="animate-pulse-glow bg-purple-500 text-white p-4 rounded-lg">
                        محتوى يتوهج
                    </div>
                </div>

                <!-- Hover Effect -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">تأثير التحويم (Hover)</h3>
                    <div class="card-elevated bg-white p-4 rounded-lg shadow-card cursor-pointer">
                        مرر الماوس عليّ ↑
                    </div>
                </div>

                <!-- Transform -->
                <div class="demo-item">
                    <h3 class="font-semibold mb-3">التحويل (Transform)</h3>
                    <div class="transform hover:scale-110 hover:rotate-3 transition-all bg-orange-500 text-white p-4 rounded-lg cursor-pointer">
                        مرر الماوس عليّ ↑
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================
           النماذج - Forms Section
           ============================================ -->
        <div class="demo-section">
            <h2 class="text-2xl font-bold mb-4">📝 النماذج</h2>
            
            <form class="max-w-md">
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">الاسم</label>
                    <input type="text" placeholder="أدخل اسمك" 
                           class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">البريد الإلكتروني</label>
                    <input type="email" placeholder="أدخل بريدك الإلكتروني" 
                           class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">الرسالة</label>
                    <textarea placeholder="أدخل رسالتك" rows="4"
                              class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors"></textarea>
                </div>

                <button type="submit" class="w-full px-6 py-3 bg-gradient-primary text-white rounded-lg hover:shadow-glow-primary transition-all font-semibold">
                    إرسال
                </button>
            </form>
        </div>

        <!-- Footer -->
        <div class="text-center mt-12 pb-8">
            <p class="text-gray-600">
                <i class="fas fa-info-circle me-2"></i>
                هذه الصفحة تحتوي على أمثلة لجميع عناصر التصميم المتاحة
            </p>
        </div>
    </div>
</body>
</html>
