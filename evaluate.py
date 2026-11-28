import torch
import os
import pandas as pd
from torchvision import transforms, models
from PIL import Image

# ==============================
# ⚙️ إعدادات عامة
# ==============================
MODEL_PATH = "models/model.pth"      # ملف الموديل
DATA_DIR = "data/train"              # مجلد الصور
OUTPUT_PATH = "labels_clear_report.csv"  # التقرير النهائي
FINAL_LOSS = 0.3329
FINAL_ACCURACY = 0.8982

# ==============================
# 🧠 تحميل الموديل
# ==============================
device = torch.device("cuda" if torch.cuda.is_available() else "cpu")

if not os.path.exists(MODEL_PATH):
    raise FileNotFoundError(f"❌ الموديل غير موجود في: {MODEL_PATH}")

checkpoint = torch.load(MODEL_PATH, map_location=device)
classes = checkpoint.get("classes", ["acne", "eczema", "skin_cancer"])

model = models.efficientnet_b0(weights=None)
model.classifier[1] = torch.nn.Linear(model.classifier[1].in_features, len(classes))
model.load_state_dict(checkpoint["model_state_dict"])
model.to(device)
model.eval()

print(f"🧠 Model loaded successfully on {device}.")
print(f"📂 Classes detected: {classes}")

# ==============================
# 🖼️ تجهيز الصور
# ==============================
if not os.path.exists(DATA_DIR):
    raise FileNotFoundError(f"❌ مجلد الصور غير موجود: {DATA_DIR}")

transform = transforms.Compose([
    transforms.Resize((224, 224)),
    transforms.ToTensor(),
])

data = []

# ==============================
# 🔍 التنبؤ على الصور
# ==============================
for class_name in os.listdir(DATA_DIR):
    class_dir = os.path.join(DATA_DIR, class_name)
    if not os.path.isdir(class_dir):
        continue

    images = [f for f in os.listdir(class_dir) if f.lower().endswith(('.jpg', '.jpeg', '.png'))]
    print(f"🔍 Processing {class_name}: {len(images)} images")

    for img_name in images:
        img_path = os.path.join(class_dir, img_name)
        image = Image.open(img_path).convert("RGB")
        image = transform(image).unsqueeze(0).to(device)

        with torch.no_grad():
            outputs = model(image)
            _, predicted = torch.max(outputs, 1)
            predicted_label = classes[predicted.item()]

        relative_path = f"/{class_name}/{img_name}"

        data.append({
            "image_path": relative_path,
            "actual_class": predicted_label,
            "details": f"Loss={FINAL_LOSS:.4f}, Accuracy={FINAL_ACCURACY:.4f}"
        })

# ==============================
# 📊 إنشاء التقرير النهائي
# ==============================
if data:
    df = pd.DataFrame(data)
    df.to_csv(OUTPUT_PATH, index=False, header=False)
    print(f"✅ Report saved to {OUTPUT_PATH}")
else:
    print("⚠️ لم يتم العثور على صور في المجلد المحدد.")
