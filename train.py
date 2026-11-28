"""
=========================================================
🤖 AI Skin Disease Classifier - Training Script
=========================================================
هذا الملف مسؤول عن تدريب نموذج ذكاء اصطناعي لتصنيف
أمراض الجلد (acne - eczema - skin_cancer)
ويستخدم تقنيات احترافية لتحسين الدقة والتعميم.
=========================================================
"""

import os
import torch
import torch.nn as nn
from torchvision import datasets, transforms, models
from torch.utils.data import DataLoader, random_split
from tqdm import tqdm
import pandas as pd
from sklearn.metrics import classification_report
import numpy as np
import random

# ====================================================
# ⚙️ الإعدادات العامة
# ====================================================
DATA_DIR = "data/train"
MODEL_DIR = "models"
MODEL_PATH = os.path.join(MODEL_DIR, "best_model.pth")
EPOCHS = 20
BATCH_SIZE = 16
LR = 1e-4
VAL_SPLIT = 0.2  # نسبة البيانات المستخدمة للتحقق (validation)

DEVICE = torch.device("cuda" if torch.cuda.is_available() else "cpu")
print(f"🧠 Using device: {DEVICE}")

os.makedirs(MODEL_DIR, exist_ok=True)

# ====================================================
# 🎨 تجهيز البيانات + Augmentation
# ====================================================
train_transform = transforms.Compose([
    transforms.Resize(256),
    transforms.RandomResizedCrop(224, scale=(0.8, 1.0)),
    transforms.RandomHorizontalFlip(),
    transforms.RandomRotation(30),
    transforms.ColorJitter(brightness=0.2, contrast=0.2, saturation=0.2),
    transforms.ToTensor(),
    transforms.Normalize([0.485, 0.456, 0.406],
                         [0.229, 0.224, 0.225]),
])

val_transform = transforms.Compose([
    transforms.Resize(256),
    transforms.CenterCrop(224),
    transforms.ToTensor(),
    transforms.Normalize([0.485, 0.456, 0.406],
                         [0.229, 0.224, 0.225]),
])

# ====================================================
# 🧩 تحميل البيانات وتقسيمها Train / Validation
# ====================================================
full_dataset = datasets.ImageFolder(DATA_DIR, transform=train_transform)
num_classes = len(full_dataset.classes)
print("📂 Detected classes:", full_dataset.classes)

val_size = int(len(full_dataset) * VAL_SPLIT)
train_size = len(full_dataset) - val_size
train_dataset, val_dataset = random_split(full_dataset, [train_size, val_size])

# نغير transform الخاص بالـ validation
val_dataset.dataset.transform = val_transform

train_loader = DataLoader(train_dataset, batch_size=BATCH_SIZE, shuffle=True)
val_loader = DataLoader(val_dataset, batch_size=BATCH_SIZE, shuffle=False)

# ====================================================
# ⚙️ بناء النموذج (Transfer Learning + Fine-tuning)
# ====================================================
from torchvision.models import efficientnet_b3, EfficientNet_B3_Weights
model = efficientnet_b3(weights=EfficientNet_B3_Weights.IMAGENET1K_V1)

# السماح بتحديث جميع طبقات النموذج (Fine-Tuning كامل)
for param in model.features.parameters():
    param.requires_grad = True

# استبدال الطبقة النهائية
in_feats = model.classifier[1].in_features
model.classifier = nn.Sequential(
    nn.Dropout(0.4),
    nn.Linear(in_feats, num_classes)
)

model = model.to(DEVICE)

# ====================================================
# 📈 الدوال المساعدة
# ====================================================
criterion = nn.CrossEntropyLoss()
optimizer = torch.optim.Adam(model.parameters(), lr=LR)

def evaluate(model, dataloader):
    """حساب دقة النموذج على بيانات التحقق"""
    model.eval()
    total, correct, total_loss = 0, 0, 0.0
    all_labels, all_preds = [], []
    with torch.no_grad():
        for imgs, labels in dataloader:
            imgs, labels = imgs.to(DEVICE), labels.to(DEVICE)
            outputs = model(imgs)
            loss = criterion(outputs, labels)
            total_loss += loss.item() * imgs.size(0)

            _, preds = torch.max(outputs, 1)
            correct += (preds == labels).sum().item()
            total += labels.size(0)

            all_labels.extend(labels.cpu().numpy())
            all_preds.extend(preds.cpu().numpy())

    avg_loss = total_loss / len(dataloader.dataset)
    acc = correct / total
    return avg_loss, acc, all_labels, all_preds

# ====================================================
# 🚀 بدء التدريب مع Early Stopping
# ====================================================
best_val_loss = float("inf")
patience = 5
no_improve_epochs = 0

for epoch in range(1, EPOCHS + 1):
    model.train()
    total_loss, correct, total = 0.0, 0, 0

    pbar = tqdm(train_loader, desc=f"Epoch {epoch}/{EPOCHS}")
    for imgs, labels in pbar:
        imgs, labels = imgs.to(DEVICE), labels.to(DEVICE)
        preds = model(imgs)
        loss = criterion(preds, labels)

        optimizer.zero_grad()
        loss.backward()
        optimizer.step()

        total_loss += loss.item() * imgs.size(0)
        _, predicted = torch.max(preds, 1)
        correct += (predicted == labels).sum().item()
        total += labels.size(0)

    train_loss = total_loss / len(train_dataset)
    train_acc = correct / total

    val_loss, val_acc, all_labels, all_preds = evaluate(model, val_loader)

    print(f"✅ Epoch {epoch} | Train Loss={train_loss:.4f} | Val Loss={val_loss:.4f} | Val Acc={val_acc:.4f}")

    # Early Stopping: حفظ أفضل نموذج فقط
    if val_loss < best_val_loss:
        best_val_loss = val_loss
        no_improve_epochs = 0
        torch.save({
            "model_state_dict": model.state_dict(),
            "classes": full_dataset.classes
        }, MODEL_PATH)
        print(f"💾 Saved improved model at {MODEL_PATH}")
    else:
        no_improve_epochs += 1
        if no_improve_epochs >= patience:
            print("🛑 Early stopping triggered.")
            break

print("\n🏁 Training complete.")

# ====================================================
# 📊 إنشاء تقرير شامل بعد التدريب
# ====================================================
print("\n📈 Generating performance report...")

checkpoint = torch.load(MODEL_PATH, map_location=DEVICE)
model.load_state_dict(checkpoint["model_state_dict"])
model.eval()

val_loss, val_acc, all_labels, all_preds = evaluate(model, val_loader)
class_names = full_dataset.classes

report = classification_report(all_labels, all_preds, target_names=class_names, output_dict=True)
df_report = pd.DataFrame(report).transpose()

# عدد الصور في كل فئة
class_counts = [len(os.listdir(os.path.join(DATA_DIR, c))) for c in class_names]
df_report["samples_count"] = class_counts + [sum(class_counts), ""]

report_path = os.path.join(MODEL_DIR, "labels.csv")
df_report.to_csv(report_path, encoding='utf-8-sig')
print(f"📄 Report saved successfully at: {report_path}")
