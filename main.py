from fastapi import FastAPI, File, UploadFile
from fastapi.responses import JSONResponse
from fastapi.middleware.cors import CORSMiddleware
import torch
from torchvision import transforms
from torchvision.models import efficientnet_b3, EfficientNet_B3_Weights
from PIL import Image
import io
import torch.nn as nn
from typing import List
from transformers import CLIPProcessor, CLIPModel

# ==========================================================
# 🚀 إعداد التطبيق
# ==========================================================
app = FastAPI(title="AI Skin Disease Diagnosis API")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# ==========================================================
# ⚙️ إعداد الجهاز والنموذج
# ==========================================================
device = torch.device("cuda" if torch.cuda.is_available() else "cpu")

# تحميل نموذج CLIP للفحص المسبق (Gatekeeper)
clip_model_id = "openai/clip-vit-base-patch32"
clip_model = CLIPModel.from_pretrained(clip_model_id).to(device)
clip_processor = CLIPProcessor.from_pretrained(clip_model_id)

# ==========================================================
# 🧠 إعداد بوابة CLIP الذكية (Prompt Ensembling)
# ==========================================================
# نضع عدة نصوص لكل فئة لزيادة دقة الفهم لدى النموذج
clip_categories = {
    "normal": [
        "a photo of a normal, healthy human hand or palm",
        "a photo of perfectly clear and healthy human skin",
        "a photo of a normal human arm, leg, or face without disease"
    ],
    "disease": [
        "a close-up photo of a human skin disease or skin infection",
        "a close-up photo of a skin rash, redness, or eczema",
        "a close-up photo of skin cancer or melanoma",
        "a close-up photo of severe acne or pimples"
    ],
    "not_skin": [
        "a photo of a landscape, nature, or animal",
        "a photo of an everyday object, tool, or device",
        "a photo of an official document, ID card, paper, or passport",
        "a photo of text, numbers, handwriting, or barcode",
        "a photo of clothing, fabric, furniture, or a room"
    ]
}

# تجميع النصوص
all_clip_prompts = []
prompt_to_category = []
for category, prompts in clip_categories.items():
    for p in prompts:
        all_clip_prompts.append(p)
        prompt_to_category.append(category)

# أوصاف طبية دقيقة للأمراض لنموذج CLIP كطبيب استشاري
disease_prompts_map = {
    "acne": "a close-up photo of acne, pimples, or blemishes on skin",
    "eczema": "a close-up photo of eczema, dermatitis, dry or itchy red skin",
    "skin_cancer": "a close-up photo of melanoma or skin cancer tumor"
}

# تحميل النموذج المحفوظ
checkpoint = torch.load("models/best_model.pth", map_location=device)
classes = checkpoint["classes"]

# بناء نفس النموذج المستخدم في التدريب
model = efficientnet_b3(weights=EfficientNet_B3_Weights.IMAGENET1K_V1)
in_feats = model.classifier[1].in_features
model.classifier = nn.Sequential(
    nn.Dropout(0.4),
    nn.Linear(in_feats, len(classes))
)
model.load_state_dict(checkpoint["model_state_dict"])
model.to(device)
model.eval()

# ==========================================================
# 🎨 تحضير الصورة (نفس Transform التدريب)
# ==========================================================
transform = transforms.Compose([
    transforms.Resize(256),
    transforms.CenterCrop(224),
    transforms.ToTensor(),
    transforms.Normalize([0.485, 0.456, 0.406],
                         [0.229, 0.224, 0.225]),
])

# ==========================================================
# 📋 أوصاف الحالات الطبية
# ==========================================================
descriptions = {
    "eczema": {
        "description": (
            "الإكزيما هي التهاب جلدي مزمن يسبب احمرارًا وحكة وتشققًا في الجلد. "
            "قد تتفاقم بسبب الحساسية أو التوتر أو الجفاف الزائد."
        ),
        "recommendations": [
            "استخدام كريم مرطب غني بالسيراميد مرتين يوميًا.",
            "تجنب الصابون القاسي والماء الساخن.",
            "ارتداء ملابس قطنية.",
            "استشارة طبيب الجلدية في حال الالتهاب أو العدوى."
        ]
    },
    "skin_cancer": {
        "description": (
            "سرطان الجلد هو نمو غير طبيعي لخلايا الجلد نتيجة التعرض الطويل للأشعة فوق البنفسجية. "
            "قد يظهر كبقعة داكنة أو جرح لا يلتئم أو شامة متغيرة الشكل أو لون."
        ),
        "recommendations": [
            "مراجعة طبيب الجلدية فورًا لإجراء فحص دقيق وربما خزعة.",
            "استخدام واقي شمسي بمعامل حماية SPF 50 يوميًا.",
            "تجنب التعرض للشمس وقت الذروة.",
            "عدم العبث بالشامات أو البقع الجلدية."
        ]
    },
    "acne": {
        "description": (
            "حب الشباب هو التهاب في بصيلات الشعر والغدد الدهنية يظهر عادة على الوجه أو الظهر أو الصدر. "
            "يحدث بسبب زيادة إفراز الزيوت أو انسداد المسام أو العدوى البكتيرية."
        ),
        "recommendations": [
            "غسل الوجه بغسول لطيف مرتين يوميًا.",
            "تجنب لمس أو فرقعة الحبوب.",
            "استخدام كريمات تحتوي على بنزويل بيروكسيد أو ريتينويد بعد استشارة الطبيب.",
            "استشارة طبيب الجلدية في الحالات الشديدة."
        ]
    },
    "normal": {
        "description": (
            "الجلد يبدو في حالة صحية طبيعية دون أي مؤشرات على أمراض جلدية."
        ),
        "recommendations": [
            "الحفاظ على ترطيب الجلد يوميًا.",
            "استخدام واقي شمس مناسب.",
            "اتباع نظام غذائي متوازن.",
            "إجراء فحص دوري كل 6 أشهر."
        ]
    }
}

# ==========================================================
# 🔥 تسريع أول طلب (Warm-up)
# ==========================================================
@app.on_event("startup")
async def warmup_models():
    print("🚀 جاري تهيئة النماذج (Warm-up) لتسريع الطلب الأول...")
    try:
        dummy_image = Image.new('RGB', (224, 224), color='white')
        
        # 1. Warm-up CLIP
        inputs = clip_processor(text=["test"], images=dummy_image, return_tensors="pt", padding=True).to(device)
        with torch.no_grad():
            clip_model(**inputs)
            
        # 2. Warm-up EfficientNet
        img_tensor = transform(dummy_image).unsqueeze(0).to(device)
        with torch.no_grad():
            model(img_tensor)
            
        print("✅ اكتملت التهيئة بنجاح! السيرفر جاهز الآن للعمل بأقصى سرعة.")
    except Exception as e:
        print(f"⚠️ فشلت التهيئة المسبقة: {e}")

# ==========================================================
# 🔍 دالة المساعدة للتحليل
# ==========================================================
def predict_image(image_bytes):
    image = Image.open(io.BytesIO(image_bytes)).convert("RGB")

    # 1️⃣ فحص مسبق باستخدام CLIP بتقنية (Prompt Ensembling)
    inputs = clip_processor(text=all_clip_prompts, images=image, return_tensors="pt", padding=True).to(device)
    with torch.no_grad():
        clip_outputs = clip_model(**inputs)
        probs_clip = clip_outputs.logits_per_image.softmax(dim=1)[0]

    # تجميع الاحتمالات لكل فئة
    category_scores = {"normal": 0.0, "disease": 0.0, "not_skin": 0.0}
    for i, score in enumerate(probs_clip):
        category_scores[prompt_to_category[i]] += score.item()

    best_category = max(category_scores, key=category_scores.get)
    gatekeeper_confidence = category_scores[best_category]

    if best_category == "not_skin":
        # صورة لأشياء أخرى أو مناظر
        return "not_skin", gatekeeper_confidence
    elif best_category == "normal":
        # صورة جلد إنسان سليم
        return "normal", gatekeeper_confidence

    # 2️⃣ الصورة تصنفت كمرض جلدي، نمررها للنموذج الأساسي لتحديد المرض
    img_tensor = transform(image).unsqueeze(0).to(device)

    with torch.no_grad():
        outputs = model(img_tensor)
        probs_effnet = torch.nn.functional.softmax(outputs, dim=1)[0]

    # 3️⃣ استشارة CLIP كطبيب ثانٍ (Ensemble)
    disease_prompts = [disease_prompts_map.get(cls, f"a close-up photo of {cls} skin disease") for cls in classes]
    inputs_disease = clip_processor(text=disease_prompts, images=image, return_tensors="pt", padding=True).to(device)

    with torch.no_grad():
        clip_outputs_disease = clip_model(**inputs_disease)
        probs_clip_disease = clip_outputs_disease.logits_per_image.softmax(dim=1)[0]

    # 4️⃣ دمج القرارين معاً بنسب متفاوتة (مثلاً 60% لنموذجك المتخصص، 40% للاستشاري CLIP)
    weight_effnet = 0.60
    weight_clip = 0.40

    final_probs = (probs_effnet * weight_effnet) + (probs_clip_disease * weight_clip)

    predicted_idx = torch.argmax(final_probs).item()
    label = classes[predicted_idx]
    confidence = final_probs[predicted_idx].item()

    return label, confidence

# ==========================================================
# 🧠 Endpoint - تحليل صورة واحدة
# ==========================================================
@app.post("/predict/")
async def predict_skin_condition(file: UploadFile = File(...)):
    try:
        image_bytes = await file.read()
        label, confidence = predict_image(image_bytes)

        if label == "not_skin":
            return JSONResponse({
                "diagnosis": "normal",
                "description": "أنا هنا لتشخيص المرض الجلدي فقط.",
                "recommendations": [],
                "confidence": round(confidence, 3)
            })

        result = descriptions.get(label, {"description": "غير معروف", "recommendations": []})
        return JSONResponse({
            "diagnosis": label,
            "description": result["description"],
            "recommendations": result["recommendations"],
            "confidence": round(confidence, 3)
        })
    except Exception as e:
        return JSONResponse(status_code=500, content={"error": str(e)})

# ==========================================================
# 🧠 Endpoint - تحليل عدة صور دفعة واحدة
# ==========================================================
@app.post("/predict_multiple/")
async def predict_multiple_images(files: List[UploadFile] = File(...)):
    try:
        if not files:
            return JSONResponse(status_code=400, content={"error": "لم يتم تقديم أي صور."})
        if len(files) > 5:
            return JSONResponse(status_code=400, content={"error": "الحد الأقصى هو 5 صور فقط."})

        results = []
        for file in files:
            image_bytes = await file.read()
            label, confidence = predict_image(image_bytes)
            results.append({"label": label, "confidence": confidence})

        # حساب النتيجة النهائية بناءً على المتوسط
        all_possible_classes = classes + ["not_skin", "normal"]
        class_confidences = {cls: 0 for cls in all_possible_classes}
        for r in results:
            class_confidences[r["label"]] += r["confidence"]

        for cls in class_confidences:
            class_confidences[cls] /= len(files)

        final_label = max(class_confidences, key=class_confidences.get)
        final_conf = class_confidences[final_label]

        result = descriptions.get(final_label, {"description": "غير معروف", "recommendations": []})

        if final_label == "not_skin":
            return JSONResponse({
                "diagnosis": "normal",
                "confidence": round(final_conf, 3),
                "description": "أنا هنا لتشخيص المرض الجلدي فقط.",
                "recommendations": [],
                "details": results
            })

        return JSONResponse({
            "diagnosis": final_label,
            "confidence": round(final_conf, 3),
            "description": result["description"],
            "recommendations": result["recommendations"],
            "details": results
        })
    except Exception as e:
        return JSONResponse(status_code=500, content={"error": str(e)})

# ==========================================================
# 🏠 الصفحة الرئيسية
# ==========================================================
@app.get("/")
def root():
    return {"message": "✅ Skin Diagnosis API (EfficientNet-B3) is running successfully!"}
