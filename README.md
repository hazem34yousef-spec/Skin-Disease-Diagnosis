# 🏥 مشروع تشخيص أمراض الجلد باستخدام الذكاء الاصطناعي

## 📝 نظرة عامة
هذا المشروع عبارة عن نظام ذكي لتشخيص أمراض الجلد باستخدام تقنيات التعلم العميق والرؤية الحاسوبية. يستطيع النظام تحليل صور الجلد وتصنيفها إلى عدة فئات من الأمراض الجلدية.

## 🎯 الأمراض التي يمكن تشخيصها
1. الإكزيما (Eczema)
2. سرطان الجلد (Skin Cancer)
3. حب الشباب (Acne)
4. الحالة الطبيعية (Normal)

## 🔧 المكونات التقنية للمشروع

### 1. تدريب النموذج (`train.py`)
#### التقنيات المستخدمة:
- 🤖 نموذج EfficientNet-B3 (نقل التعلم)
- 📊 مكتبة PyTorch للتعلم العميق
- 🎨 تقنيات تحسين الصور (Data Augmentation)

#### خطوات التدريب:
1. **تجهيز البيانات**:
   - تحميل الصور من مجلد `data/train`
   - تقسيم البيانات إلى تدريب وتحقق (80% - 20%)
   - تطبيق تحسينات على الصور مثل:
     * تغيير الحجم
     * التدوير العشوائي
     * عكس الصور أفقياً
     * تعديل الإضاءة والتباين

2. **إعداد النموذج**:
   - استخدام نموذج EfficientNet-B3 المدرب مسبقاً
   - تعديل الطبقة النهائية لتناسب عدد الفئات
   - إضافة طبقة Dropout لمنع التعلم المفرط

3. **عملية التدريب**:
   - عدد الحلقات: 20 حلقة
   - حجم الدفعة: 16 صورة
   - معدل التعلم: 0.0001
   - استخدام Early Stopping لتحسين الأداء

### 2. واجهة برمجة التطبيقات (`main.py`)
#### التقنيات المستخدمة:
- 🚀 FastAPI لإنشاء واجهة برمجة
- 🔄 CORS middleware للسماح بالطلبات من مصادر مختلفة
- 📸 معالجة الصور باستخدام PIL

#### النقاط النهائية (Endpoints):
1. **`/predict/`**
   - تحليل صورة واحدة
   - إرجاع التشخيص والتوصيات

2. **`/predict_multiple/`**
   - تحليل حتى 5 صور دفعة واحدة
   - حساب متوسط الثقة للتشخيص النهائي

#### المخرجات:
- التشخيص المحتمل
- نسبة الثقة في التشخيص
- وصف تفصيلي للحالة
- توصيات طبية

## 🚀 كيفية تشغيل المشروع

### 1. تثبيت المتطلبات:
```bash
pip install -r requirements.txt
```

### 2. تدريب النموذج:
```bash
python train.py
```

### 3. تشغيل واجهة البرمجة:
```bash
python -m uvicorn main:app --reload
```

## 📊 هيكل المجلدات
```
project/
├── data/
│   └── train/
│       ├── acne/
│       ├── eczema/
│       ├── skin_cancer/
│       └── normal/
├── models/
│   └── best_model.pth
├── main.py
├── train.py
└── requirements.txt
```

## 🔍 ملاحظات هامة
1. تأكد من وجود بطاقة رسومات NVIDIA للتدريب السريع
2. يجب أن تكون الصور بصيغة jpg أو png
3. الحد الأدنى لدقة الصور 224×224 بكسل
4. نسبة الثقة أقل من 0.6 تعتبر حالة طبيعية

## 📚 التحليل الأكاديمي التفصيلي للكود

### 🔬 تحليل ملف التدريب (train.py)

#### 1. المكتبات المستخدمة وإعداد البيئة
```python
import torch
import torch.nn as nn
from torchvision import datasets, transforms, models
from torch.utils.data import DataLoader, random_split
```
**التحليل الأكاديمي**: 
- استخدام مكتبة PyTorch كإطار عمل للتعلم العميق
- اختيار DataLoader لتحميل البيانات بكفاءة عالية
- استخدام random_split لتقسيم البيانات بشكل عشوائي

#### 2. إعداد معاملات التدريب (Hyperparameters)
```python
EPOCHS = 20
BATCH_SIZE = 16
LR = 1e-4
VAL_SPLIT = 0.2
```
**التحليل الأكاديمي**:
- EPOCHS: عدد دورات التدريب الكاملة
- BATCH_SIZE: حجم الدفعة المثالي للذاكرة والسرعة
- LR (Learning Rate): معدل التعلم المنخفض لضمان التقارب
- VAL_SPLIT: نسبة بيانات التحقق (20%)

#### 3. تحضير البيانات (Data Augmentation)
```python
train_transform = transforms.Compose([
    transforms.Resize(256),
    transforms.RandomResizedCrop(224),
    transforms.RandomHorizontalFlip(),
    transforms.RandomRotation(30),
    transforms.ColorJitter(brightness=0.2, contrast=0.2),
    transforms.ToTensor(),
    transforms.Normalize([0.485, 0.456, 0.406],
                       [0.229, 0.224, 0.225]),
])
```
**التحليل الأكاديمي**:
- تطبيق تقنيات تحسين البيانات لزيادة تنوع العينات
- استخدام معاملات تطبيع ImageNet القياسية
- تطبيق تحويلات عشوائية لتحسين قدرة التعميم

#### 4. بناء النموذج (Model Architecture)
```python
model = efficientnet_b3(weights=EfficientNet_B3_Weights.IMAGENET1K_V1)
for param in model.features.parameters():
    param.requires_grad = True
model.classifier = nn.Sequential(
    nn.Dropout(0.4),
    nn.Linear(in_feats, num_classes)
)
```
**التحليل الأكاديمي**:
- استخدام Transfer Learning من نموذج مدرب مسبقاً
- تفعيل Fine-tuning لجميع الطبقات
- إضافة Dropout لمنع Overfitting
- تخصيص الطبقة النهائية لعدد الفئات المطلوبة

#### 5. دالة التقييم (Evaluation)
```python
def evaluate(model, dataloader):
    model.eval()
    total, correct, total_loss = 0, 0, 0.0
    with torch.no_grad():
        for imgs, labels in dataloader:
            outputs = model(imgs)
            loss = criterion(outputs, labels)
            _, preds = torch.max(outputs, 1)
```
**التحليل الأكاديمي**:
- استخدام وضع التقييم لتعطيل Dropout
- حساب الخسارة والدقة على بيانات التحقق
- تعطيل حساب التدرج لتوفير الذاكرة

### 🔬 تحليل ملف الواجهة البرمجية (main.py)

#### 1. إعداد FastAPI
```python
app = FastAPI(title="AI Skin Disease Diagnosis API")
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
)
```
**التحليل الأكاديمي**:
- استخدام FastAPI لأدائه العالي
- تفعيل CORS للسماح بالطلبات من مصادر مختلفة
- إعداد الواجهة البرمجية بشكل آمن

#### 2. تحميل النموذج المدرب
```python
checkpoint = torch.load("models/best_model.pth", map_location=device)
model.load_state_dict(checkpoint["model_state_dict"])
model.eval()
```
**التحليل الأكاديمي**:
- تحميل أفضل نموذج تم حفظه أثناء التدريب
- نقل النموذج إلى الجهاز المناسب (CPU/GPU)
- تفعيل وضع التقييم للاستنتاج

#### 3. دالة التنبؤ الرئيسية
```python
def predict_image(image_bytes):
    image = Image.open(io.BytesIO(image_bytes)).convert("RGB")
    img_tensor = transform(image).unsqueeze(0).to(device)
    with torch.no_grad():
        outputs = model(img_tensor)
        probs = torch.nn.functional.softmax(outputs, dim=1)
```
**التحليل الأكاديمي**:
- تحويل الصورة إلى تنسور ثلاثي الأبعاد
- إضافة بُعد الدفعة (batch dimension)
- استخدام Softmax لتحويل المخرجات إلى احتمالات

#### 4. معالجة النتائج وإضافة التوصيات
```python
descriptions = {
    "eczema": {
        "description": "...",
        "recommendations": [...]
    }
}
```
**التحليل الأكاديمي**:
- ربط نتائج النموذج بقاعدة معرفية طبية
- تقديم توصيات مبنية على التشخيص
- إمكانية تحديث المعلومات الطبية

### 📊 نتائج وتحليلات نهائية

#### أداء النموذج:
1. **معايير التدريب**:
   - استخدام Cross-Entropy Loss
   - تحسين باستخدام Adam Optimizer
   - تطبيق Early Stopping

2. **تقنيات تحسين الأداء**:
   - Data Augmentation لزيادة حجم البيانات
   - Transfer Learning لتحسين الدقة
   - Fine-tuning للتخصيص

3. **مميزات النظام**:
   - سرعة المعالجة والتشخيص
   - دقة عالية في التصنيف
   - قابلية التوسع لأمراض جديدة

#### توصيات للتطوير المستقبلي:
1. زيادة حجم مجموعة البيانات
2. إضافة تقنيات Explainable AI
3. دمج معلومات طبية إضافية
4. تحسين واجهة المستخدم

### 1. معالجة الصور وتحضيرها
```python
transform = transforms.Compose([
    transforms.Resize(256),          # تغيير حجم الصورة إلى 256×256
    transforms.CenterCrop(224),      # اقتصاص مركز الصورة إلى 224×224
    transforms.ToTensor(),           # تحويل الصورة إلى تنسور
    transforms.Normalize([0.485, 0.456, 0.406],
                      [0.229, 0.224, 0.225]), # تطبيع القيم
])
```
**الشرح للأطباء**: هذه العملية تقوم بتحضير الصورة للتحليل عبر:
- توحيد حجم جميع الصور
- التركيز على منطقة الاهتمام في وسط الصورة
- تحويل القيم لتكون مناسبة للنموذج

### 2. دالة التشخيص الرئيسية
```python
def predict_image(image_bytes):
    image = Image.open(io.BytesIO(image_bytes)).convert("RGB")
    img_tensor = transform(image).unsqueeze(0).to(device)
    
    with torch.no_grad():
        outputs = model(img_tensor)
        probs = torch.nn.functional.softmax(outputs, dim=1)
        confidence, predicted = torch.max(probs, 1)
```
**الشرح للأطباء**: 
- تحويل الصورة المدخلة إلى صيغة يفهمها النموذج
- حساب احتمالية كل مرض
- تحديد التشخيص الأكثر احتمالاً مع نسبة الثقة
- إذا كانت نسبة الثقة أقل من 60%، يعتبر النظام الحالة طبيعية

### 3. النموذج المستخدم (EfficientNet-B3)
```python
model = efficientnet_b3(weights=EfficientNet_B3_Weights.IMAGENET1K_V1)
model.classifier = nn.Sequential(
    nn.Dropout(0.4),
    nn.Linear(in_feats, len(classes))
)
```
**الشرح للأطباء**: 
- استخدام نموذج متطور مدرب مسبقاً على ملايين الصور
- إضافة طبقة خاصة للتعرف على الأمراض الجلدية
- نسبة Dropout 0.4 تساعد في تجنب التشخيص الخاطئ

### 4. التوصيات والنتائج
```python
descriptions = {
    "eczema": {
        "description": "الإكزيما هي التهاب جلدي مزمن...",
        "recommendations": [
            "استخدام كريم مرطب غني بالسيراميد...",
            # توصيات أخرى
        ]
    },
    # أمراض أخرى
}
```
**الشرح للأطباء**: 
- لكل مرض وصف طبي دقيق
- توصيات علاجية أولية
- يمكن تحديث هذه التوصيات بسهولة

### 5. تحليل مجموعة صور
```python
@app.post("/predict_multiple/")
async def predict_multiple_images(files: List[UploadFile]):
    # التحقق من عدد الصور
    if len(files) > 5:
        return {"error": "الحد الأقصى هو 5 صور فقط."}
```
**الشرح للأطباء**: 
- إمكانية تحليل عدة صور للمريض نفسه
- حساب متوسط النتائج لتحسين دقة التشخيص
- حد أقصى 5 صور في كل تحليل

### 6. معايير الدقة في التدريب
```python
best_val_loss = float("inf")
patience = 5  # عدد المحاولات قبل التوقف
```
**الشرح للأطباء**: 
- تدريب النموذج حتى يصل لأفضل دقة ممكنة
- التوقف تلقائياً عند عدم التحسن لتجنب التعلم المفرط
- حفظ أفضل نسخة من النموذج فقط

## �🔒 الأمان والخصوصية
- لا يتم تخزين الصور المرسلة للتحليل
- جميع المعالجات تتم محلياً
- يمكن تشغيل النظام بدون اتصال بالإنترنت

## 📚 المراجع والموارد
- [PyTorch Documentation](https://pytorch.org/docs/stable/index.html)
- [FastAPI Documentation](https://fastapi.tiangolo.com/)
- [EfficientNet Paper](https://arxiv.org/abs/1905.11946)

## 🤝 المساهمة في المشروع
نرحب بمساهماتكم لتحسين دقة النموذج وتطوير الواجهة البرمجية. يمكنكم:
1. إضافة المزيد من فئات الأمراض الجلدية
2. تحسين واجهة API
3. إضافة المزيد من التوصيات الطبية
4. تحسين معالجة الصور

---
⚠️ **تنبيه**: هذا النظام مخصص للمساعدة فقط وليس بديلاً عن استشارة الطبيب المختص.⚠️ **تنبيه**: هذا النظام مخصص للمساعدة فقط وليس بديلاً عن استشارة الطبيب المختص.

## Screenshots

![Screenshot 1](screenshots/1.jpeg)
![Screenshot 2](screenshots/2.jpeg)
![Screenshot 3](screenshots/3.jpeg)
![Screenshot 4](screenshots/4.jpeg)