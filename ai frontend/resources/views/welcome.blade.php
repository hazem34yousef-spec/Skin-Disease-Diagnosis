<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>نظام تشخيص أمراض الجلد بالذكاء الاصطناعي</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'tajawal': ['Tajawal', 'sans-serif'],
                    },
                    colors: {
                        'primary': '#3b82f6',
                        'primary-dark': '#2563eb',
                        'secondary': '#10b981',
                        'warning': '#f59e0b',
                        'danger': '#ef4444',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
        }

        .loader {
            border-top-color: #3b82f6;
            -webkit-animation: spinner 1.5s linear infinite;
            animation: spinner 1.5s linear infinite;
        }

        @-webkit-keyframes spinner {
            0% { -webkit-transform: rotate(0deg); }
            100% { -webkit-transform: rotate(360deg); }
        }

        @keyframes spinner {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .diagnosis-card {
            transition: all 0.3s ease;
        }

        .diagnosis-card:hover {
            transform: translateY(-5px);
        }

        /* تحسينات للهواتف المحمولة */
        @media (max-width: 640px) {
            .mobile-full {
                width: 100% !important;
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }

            .mobile-text-sm {
                font-size: 0.875rem !important;
            }

            .mobile-text-lg {
                font-size: 1.125rem !important;
            }
        }

        /* تنسيق معرض الصور */
        .image-gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .image-item {
            position: relative;
            width: 100px;
            height: 100px;
            border-radius: 0.375rem;
            overflow: hidden;
        }

        .image-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-item .remove-btn {
            position: absolute;
            top: 0.25rem;
            right: 0.25rem;
            background-color: rgba(239, 68, 68, 0.8);
            color: white;
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        /* تنسيق نتائج متعددة */
        .results-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .result-card {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 1rem;
            background-color: #f9fafb;
        }

        .result-card:not(:last-child) {
            margin-bottom: 1rem;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex justify-between items-center">
                    <h1 class="text-3xl font-bold text-gray-900">نظام تشخيص أمراض الجلد</h1>
                    <div class="text-sm text-gray-500">مدعوم بالذكاء الاصطناعي</div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Upload Section -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold mb-4">تحليل صور جديدة</h2>
                        <p class="text-gray-600 mb-6">قم بتحميل ما يصل إلى 5 صور للمنطقة المصابة للحصول على تشخيص أكثر دقة</p>

                        <form id="uploadForm" class="space-y-4">
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center" id="dropZone">
                                <div id="uploadIcon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600">اسحب الصور هنا أو استخدم أحد الخيارات التالية</p>
                                    <div class="flex flex-col sm:flex-row justify-center gap-2 mt-2">
                                        <label class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm font-medium rounded-md hover:bg-primary-dark cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span>اختر صور</span>
                                            <input type="file" id="fileInput" class="hidden" accept="image/*" multiple>
                                        </label>
                                        <button type="button" id="cameraBtn" class="inline-flex items-center px-4 py-2 bg-secondary text-white text-sm font-medium rounded-md hover:bg-green-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span>التقط صورة</span>
                                        </button>
                                    </div>

                                    <!-- Camera Modal -->
                                    <div id="cameraModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
                                        <div class="bg-white rounded-lg p-6 max-w-lg w-full mx-4">
                                            <div class="flex justify-between items-center mb-4">
                                                <h3 class="text-lg font-medium">التقاط صورة</h3>
                                                <button id="closeCameraBtn" class="text-gray-500 hover:text-gray-700">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="relative">
                                                <video id="cameraPreview" class="w-full rounded-lg" autoplay playsinline></video>
                                                <canvas id="captureCanvas" class="hidden"></canvas>
                                            </div>
                                            <div class="flex justify-center mt-4 gap-2">
                                                <button id="switchCameraBtn" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                    </svg>
                                                </button>
                                                <button id="takePictureBtn" class="px-6 py-2 bg-primary text-white rounded-md hover:bg-primary-dark">
                                                    التقاط
                                                </button>
                                            </div>
                                            <p class="text-sm text-gray-500 text-center mt-2">
                                                <span id="imageCount">0</span> من 5 صور
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div id="previewContainer" class="hidden mt-4">
                                    <div id="imageGallery" class="image-gallery"></div>
                                    <button type="button" id="removeAllImages" class="mt-2 text-sm text-red-600 hover:text-red-800">
                                        إزالة جميع الصور
                                    </button>
                                </div>
                            </div>

                            <div class="flex justify-center">
                                <button type="submit" id="analyzeBtn" class="px-6 py-3 bg-primary text-white font-medium rounded-md hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50" disabled>
                                    تحليل الصور
                                </button>
                            </div>
                        </form>

                        <!-- Loading Indicator -->
                        <div id="loadingIndicator" class="hidden mt-6 text-center">
                            <div class="loader mx-auto border-4 border-gray-300 rounded-full w-12 h-12"></div>
                            <p class="mt-3 text-gray-600">جاري تحليل الصور...</p>
                        </div>
                    </div>

                    <!-- Results Section -->
                    <div id="resultsSection" class="bg-white rounded-lg shadow-md p-6 hidden">
                        <h2 class="text-xl font-semibold mb-4">نتائج التحليل</h2>

                        <div id="diagnosisResult" class="space-y-6">
                            <!-- Results will be displayed here -->
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <h3 class="text-lg font-medium mb-3">التوصيات الطبية</h3>
                            <ul id="recommendationsList" class="list-disc list-inside space-y-2 text-gray-700">
                                <!-- Recommendations will be displayed here -->
                            </ul>
                        </div>

                        <div class="mt-8 text-center">
                            <button id="newAnalysisBtn" class="px-4 py-2 bg-gray-200 text-gray-800 font-medium rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                تحليل صور جديدة
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Information Cards -->
                <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-white rounded-lg shadow-md p-6 diagnosis-card">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium mb-2">كيف يعمل النظام؟</h3>
                        <p class="text-gray-600">
                            يستخدم النظام تقنيات الذكاء الاصطناعي المتقدمة لتحليل صور الجلد وتحديد الأمراض المحتملة بدقة عالية. تحليل عدة صور للحالة يزيد من دقة التشخيص.
                        </p>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6 diagnosis-card">
                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium mb-2">خصوصية البيانات</h3>
                        <p class="text-gray-600">
                            نحن نهتم بخصوصية بياناتك. جميع الصور المرفوعة يتم معالجتها بشكل آمن ولا يتم تخزينها بعد التحليل.
                        </p>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6 diagnosis-card">
                        <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium mb-2">تنبيه هام</h3>
                        <p class="text-gray-600">
                            هذا النظام مساعد فقط ولا يغني عن زيارة الطبيب. استشر أخصائي الجلدية دائمًا للتشخيص النهائي.
                        </p>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="text-center text-gray-500 text-sm">
                    &copy; {{ date('Y') }} نظام تشخيص أمراض الجلد بالذكاء الاصطناعي. جميع الحقوق محفوظة.
                </div>
            </div>
        </footer>
    </div>

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', async function() {
                // التحقق من دعم الكاميرا عند تحميل الصفحة
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    // إخفاء زر الكاميرا إذا كانت غير مدعومة
                    cameraBtn.style.display = 'none';
                }
            const fileInput = document.getElementById('fileInput');
            const dropZone = document.getElementById('dropZone');
            const uploadIcon = document.getElementById('uploadIcon');
            const previewContainer = document.getElementById('previewContainer');
            const imageGallery = document.getElementById('imageGallery');
            const removeAllImagesBtn = document.getElementById('removeAllImages');
            const analyzeBtn = document.getElementById('analyzeBtn');
            const uploadForm = document.getElementById('uploadForm');
            const loadingIndicator = document.getElementById('loadingIndicator');
            const resultsSection = document.getElementById('resultsSection');
            const diagnosisResult = document.getElementById('diagnosisResult');
            const recommendationsList = document.getElementById('recommendationsList');
            const newAnalysisBtn = document.getElementById('newAnalysisBtn');

            // متغيرات عامة
            let selectedFiles = [];
            let stream = null;
            let facingMode = 'environment'; // الكاميرا الخلفية افتراضياً

            // Camera functions
            const cameraBtn = document.getElementById('cameraBtn');
            const cameraModal = document.getElementById('cameraModal');
            const closeCameraBtn = document.getElementById('closeCameraBtn');
            const cameraPreview = document.getElementById('cameraPreview');
            const captureCanvas = document.getElementById('captureCanvas');
            const takePictureBtn = document.getElementById('takePictureBtn');
            const switchCameraBtn = document.getElementById('switchCameraBtn');
            const imageCountDisplay = document.getElementById('imageCount');

            // فتح الكاميرا
            async function openCamera() {
                try {
                    if (stream) {
                        stream.getTracks().forEach(track => track.stop());
                    }

                    stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: facingMode },
                        audio: false
                    });

                    cameraPreview.srcObject = stream;
                } catch (error) {
                    console.error('خطأ في الوصول إلى الكاميرا:', error);

                    // إغلاق النافذة المنبثقة في حالة الخطأ
                    cameraModal.classList.add('hidden');
                    cameraModal.classList.remove('flex');

                    if (error.name === 'NotAllowedError') {
                        showCameraInstructions();
                    } else if (error.name === 'NotFoundError') {
                        alert('لم يتم العثور على كاميرا متصلة بجهازك. يرجى التأكد من توصيل الكاميرا وتشغيلها.');
                    } else {
                        alert('حدث خطأ في الوصول إلى الكاميرا. يرجى المحاولة مرة أخرى.');
                    }
                }
            }

            // تبديل الكاميرا
            switchCameraBtn.addEventListener('click', () => {
                facingMode = facingMode === 'environment' ? 'user' : 'environment';
                openCamera();
            });

            // طلب صلاحيات الكاميرا مباشرة
            async function requestCameraPermission() {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                    stream.getTracks().forEach(track => track.stop());
                    return true;
                } catch (error) {
                    if (error.name === 'NotAllowedError') {
                        // تم رفض الوصول للكاميرا
                        showCameraInstructions();
                    } else if (error.name === 'NotFoundError') {
                        // الكاميرا غير متوفرة
                        alert('لم يتم العثور على كاميرا متصلة بجهازك. يرجى التأكد من توصيل الكاميرا وتشغيلها.');
                    } else {
                        // أخطاء أخرى
                        console.error('Camera error:', error);
                        alert('حدث خطأ في الوصول إلى الكاميرا. يرجى المحاولة مرة أخرى.');
                    }
                    return false;
                }
            }

            // عرض إرشادات تفعيل الكاميرا
            function showCameraInstructions() {
                const instructionsHTML = `
                    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" id="instructionsDialog">
                        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
                            <div class="text-center">
                                <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold mb-4">تفعيل صلاحيات الكاميرا</h3>
                                <div class="text-right bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                                    <p class="text-sm text-blue-800 mb-3">لتفعيل الكاميرا، اتبع الخطوات التالية:</p>
                                    <ol class="text-sm text-blue-700 list-decimal list-inside space-y-2">
                                        <li>انظر إلى شريط العنوان في المتصفح</li>
                                        <li>ستجد أيقونة الكاميرا 📷 أو القفل 🔒</li>
                                        <li>انقر على الأيقونة</li>
                                        <li>اختر "السماح" أو "Allow"</li>
                                        <li>انتظر قليلاً حتى يتم تفعيل الكاميرا</li>
                                    </ol>
                                </div>
                                <button id="closeInstructions" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-primary-dark">
                                    حسناً، فهمت
                                </button>
                            </div>
                        </div>
                    </div>
                `;

                document.body.insertAdjacentHTML('beforeend', instructionsHTML);
                const dialog = document.getElementById('instructionsDialog');
                const closeBtn = document.getElementById('closeInstructions');

                closeBtn.addEventListener('click', () => {
                    dialog.remove();
                });
            }

            // التحقق من صلاحيات الكاميرا
            async function checkCameraPermissions() {
                try {
                    // Check if permissions API is supported
                    if (navigator.permissions && navigator.permissions.query) {
                        const result = await navigator.permissions.query({ name: 'camera' });

                        if (result.state === 'granted') {
                            return true;
                        } else if (result.state === 'prompt') {
                            // Show our custom dialog first
                            const userChoice = await showPermissionsDialog();
                            if (!userChoice) return false;

                            // If user agrees, browser will show its native permission prompt
                            try {
                                const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                                stream.getTracks().forEach(track => track.stop());
                                return true;
                            } catch {
                                return false;
                            }
                        } else {
                            return false;
                        }
                    } else {
                        // Fallback for browsers that don't support permissions API
                        const userChoice = await showPermissionsDialog();
                        if (!userChoice) return false;

                        try {
                            const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                            stream.getTracks().forEach(track => track.stop());
                            return true;
                        } catch {
                            return false;
                        }
                    }
                } catch (error) {
                    console.error('Error checking camera permissions:', error);
                    alert(`
                        لا يمكن الوصول إلى الكاميرا. يُرجى اتباع الخطوات التالية:

                        1. انقر على أيقونة القفل أو الكاميرا في شريط العنوان
                        2. اختر "السماح" أو "Allow" من القائمة المنسدلة
                        3. قم بتحديث الصفحة وحاول مرة أخرى

                        إذا استمرت المشكلة، تأكد من:
                        - تشغيل الكاميرا وتوصيلها بشكل صحيح
                        - عدم استخدام الكاميرا من قبل تطبيق آخر
                    `);
                    return false;
                }
            }

            // فتح نافذة الكاميرا
            cameraBtn.addEventListener('click', async () => {
                // التحقق من دعم الكاميرا
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    alert('عذراً، متصفحك لا يدعم استخدام الكاميرا');
                    // إخفاء زر الكاميرا
                    cameraBtn.style.display = 'none';
                    return;
                }

                // طلب صلاحيات الكاميرا مباشرة
                const hasPermission = await requestCameraPermission();

                if (hasPermission) {
                    cameraModal.classList.remove('hidden');
                    cameraModal.classList.add('flex');
                    openCamera();
                    updateImageCount();
                }
            });

            // إغلاق نافذة الكاميرا
            closeCameraBtn.addEventListener('click', () => {
                cameraModal.classList.add('hidden');
                cameraModal.classList.remove('flex');
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }
            });

            // التقاط صورة
            takePictureBtn.addEventListener('click', () => {
                if (selectedFiles.length >= 5) {
                    alert('لقد وصلت إلى الحد الأقصى (5 صور)');
                    return;
                }

                const canvas = captureCanvas;
                const context = canvas.getContext('2d');

                // ضبط حجم الكانفاس ليطابق حجم الفيديو
                canvas.width = cameraPreview.videoWidth;
                canvas.height = cameraPreview.videoHeight;

                // رسم الصورة على الكانفاس
                context.drawImage(cameraPreview, 0, 0, canvas.width, canvas.height);

                // تحويل الصورة إلى ملف
                canvas.toBlob((blob) => {
                    const file = new File([blob], `camera_${Date.now()}.jpg`, { type: 'image/jpeg' });
                    handleFiles([file]);
                    updateImageCount();
                }, 'image/jpeg');
            });

            // تحديث عداد الصور
            function updateImageCount() {
                imageCountDisplay.textContent = selectedFiles.length;
            }

            // Handle file selection
            fileInput.addEventListener('change', function(e) {
                handleFiles(e.target.files);
            });

            // Handle drag and drop
            dropZone.addEventListener('dragover', function(e) {
                e.preventDefault();
                dropZone.classList.add('border-primary');
            });

            dropZone.addEventListener('dragleave', function() {
                dropZone.classList.remove('border-primary');
            });

            dropZone.addEventListener('drop', function(e) {
                e.preventDefault();
                dropZone.classList.remove('border-primary');

                if (e.dataTransfer.files.length) {
                    handleFiles(e.dataTransfer.files);
                }
            });

            // Remove all images
            removeAllImagesBtn.addEventListener('click', function() {
                selectedFiles = [];
                fileInput.value = '';
                imageGallery.innerHTML = '';
                previewContainer.classList.add('hidden');
                uploadIcon.classList.remove('hidden');
                analyzeBtn.disabled = true;
                updateImageCount();
            });

            // Handle form submission
            uploadForm.addEventListener('submit', function(e) {
                e.preventDefault();

                if (selectedFiles.length === 0) return;

                // Show loading indicator
                loadingIndicator.classList.remove('hidden');
                analyzeBtn.disabled = true;

                // Clear previous results
                diagnosisResult.innerHTML = '';
                recommendationsList.innerHTML = '';

                // Process each file
                const promises = selectedFiles.map((file, index) => {
                    return processFile(file);
                });

                // Wait for all files to be processed
                Promise.all(promises)
                    .then(() => {
                        // Hide loading indicator
                        loadingIndicator.classList.add('hidden');

                        // Show results section
                        resultsSection.classList.remove('hidden');
                        resultsSection.classList.add('fade-in');
                    })
                    .catch(error => {
                        // Hide loading indicator
                        loadingIndicator.classList.add('hidden');

                        // Show error message
                        alert('حدث خطأ: ' + error.message);
                        analyzeBtn.disabled = false;
                    });
            });

            // Process a single file
            function processFile(file) {
                return new Promise((resolve, reject) => {
                    // Create form data
                    const formData = new FormData();
                    formData.append('file', file);

                    // Send request to API
                    fetch('http://localhost:8000/predict/', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('حدث خطأ أثناء تحليل الصورة');
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Display result for this image
                        displayResult(data, file);
                        resolve();
                    })
                    .catch(error => {
                        reject(error);
                    });
                });
            }

            // New analysis button
            newAnalysisBtn.addEventListener('click', function() {
                // Reset form
                selectedFiles = [];
                fileInput.value = '';
                imageGallery.innerHTML = '';
                previewContainer.classList.add('hidden');
                uploadIcon.classList.remove('hidden');
                analyzeBtn.disabled = true;
                updateImageCount();

                // Hide results section
                resultsSection.classList.add('hidden');
            });

            // Handle files
            function handleFiles(files) {
                if (files.length) {
                    // Convert FileList to array and filter for images only
                    const newFiles = Array.from(files).filter(file => file.type.startsWith('image/'));

                    if (newFiles.length === 0) {
                        alert('الرجاء اختيار ملفات صور صالحة');
                        return;
                    }

                    // التحقق من عدد الصور (الحد الأقصى 5)
                    if (selectedFiles.length + newFiles.length > 5) {
                        alert('يمكنك تحميل 5 صور كحد أقصى. الرجاء اختيار عدد أقل من الصور.');
                        return;
                    }

                    // Add new files to selected files
                    selectedFiles = [...selectedFiles, ...newFiles];

                    // Clear gallery
                    imageGallery.innerHTML = '';

                    // تحديث عداد الصور
                    updateImageCount();

                    // Display previews
                    selectedFiles.forEach((file, index) => {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const imageItem = document.createElement('div');
                            imageItem.className = 'image-item';
                            imageItem.innerHTML = `
                                <img src="${e.target.result}" alt="صورة ${index + 1}">
                                <div class="remove-btn" data-index="${index}">×</div>
                            `;
                            imageGallery.appendChild(imageItem);

                            // Add event listener to remove button
                            imageItem.querySelector('.remove-btn').addEventListener('click', function() {
                                const idx = parseInt(this.getAttribute('data-index'));
                                removeImage(idx);
                            });
                        };
                        reader.readAsDataURL(file);
                    });

                    uploadIcon.classList.add('hidden');
                    previewContainer.classList.remove('hidden');
                    analyzeBtn.disabled = false;
                }
            }

            // Remove a specific image
            function removeImage(index) {
                selectedFiles.splice(index, 1);

                // If no files left, reset the form
                if (selectedFiles.length === 0) {
                    fileInput.value = '';
                    previewContainer.classList.add('hidden');
                    uploadIcon.classList.remove('hidden');
                    analyzeBtn.disabled = true;
                    updateImageCount();
                    return;
                }

                // Redraw the gallery
                imageGallery.innerHTML = '';
                selectedFiles.forEach((file, idx) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const imageItem = document.createElement('div');
                        imageItem.className = 'image-item';
                        imageItem.innerHTML = `
                            <img src="${e.target.result}" alt="صورة ${idx + 1}">
                            <div class="remove-btn" data-index="${idx}">×</div>
                        `;
                        imageGallery.appendChild(imageItem);

                        // Add event listener to remove button
                        imageItem.querySelector('.remove-btn').addEventListener('click', function() {
                            const i = parseInt(this.getAttribute('data-index'));
                            removeImage(i);
                        });
                    };
                    reader.readAsDataURL(file);
                });
            }

            // Display result for a single image
            function displayResult(data, file) {
                // Create a reader to get the image data
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Set diagnosis color based on condition
                    let diagnosisColor = 'bg-green-100 text-green-800';
                    let diagnosisTitle = 'حالة طبيعية';

                    if (data.diagnosis === 'eczema') {
                        diagnosisColor = 'bg-yellow-100 text-yellow-800';
                        diagnosisTitle = 'إكزيما';
                    } else if (data.diagnosis === 'skin_cancer') {
                        diagnosisColor = 'bg-red-100 text-red-800';
                        diagnosisTitle = 'سرطان الجلد';
                    } else if (data.diagnosis === 'acne') {
                        diagnosisColor = 'bg-blue-100 text-blue-800';
                        diagnosisTitle = 'حب الشباب';
                    }

                    // Create result element
                    const resultDiv = document.createElement('div');
                    resultDiv.className = 'mb-6 pb-6 border-b border-gray-200 last:border-0';
                    resultDiv.innerHTML = `
                        <div class="flex items-start">
                            <div class="w-20 h-20 rounded-md overflow-hidden shrink-0 ml-4">
                                <img src="${e.target.result}" alt="صورة" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <span class="px-3 py-1 rounded-full text-sm font-medium ${diagnosisColor}">
                                        ${diagnosisTitle}
                                    </span>
                                    <span class="mr-2 text-sm text-gray-500">
                                        نسبة الثقة: ${Math.round(data.confidence * 100)}%
                                    </span>
                                </div>
                                <p class="text-gray-700 mb-4">
                                    ${data.description}
                                </p>
                                <div>
                                    <h4 class="text-sm font-medium mb-2">التوصيات:</h4>
                                    <ul class="list-disc list-inside space-y-1 text-sm text-gray-700">
                                        ${data.recommendations.map(rec => `<li>${rec}</li>`).join('')}
                                    </ul>
                                </div>
                            </div>
                        </div>
                    `;

                    diagnosisResult.appendChild(resultDiv);
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
