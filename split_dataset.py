import os, shutil, random
from pathlib import Path
import argparse

parser = argparse.ArgumentParser()
parser.add_argument('--src', type=str, default='data/raw')
parser.add_argument('--dst', type=str, default='data')
parser.add_argument('--val_ratio', type=float, default=0.2)
args = parser.parse_args()

src = Path(args.src)
dst = Path(args.dst)
train_dir = dst / 'train'
val_dir = dst / 'val'

if not src.exists():
    print("Source folder not found:", src)
    exit(1)

for cls in os.listdir(src):
    src_cls = src / cls
    if not src_cls.is_dir():
        continue
    imgs = [p for p in src_cls.iterdir() if p.is_file()]
    random.shuffle(imgs)
    cut = int(len(imgs) * (1 - args.val_ratio))
    tr = imgs[:cut]
    va = imgs[cut:]
    (train_dir / cls).mkdir(parents=True, exist_ok=True)
    (val_dir / cls).mkdir(parents=True, exist_ok=True)
    for f in tr:
        shutil.copy(f, train_dir / cls / f.name)
    for f in va:
        shutil.copy(f, val_dir / cls / f.name)

print("Dataset split done. Train & Val directories created under", dst)
