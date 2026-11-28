@echo off
title Auto Install Python 3.10
color 0A

:: التحقق من صلاحيات المسؤول
net session >nul 2>&1
if %errorLevel% == 0 (
    echo Administrator rights confirmed...
) else (
    color 0C
    echo =======================================================
    echo ERROR: Please run this script as Administrator!
    echo خطأ: يجب تشغيل هذا الملف كمسؤول!
    echo اضغط كليك يمين على الملف واختر "Run as administrator"
    echo =======================================================
    pause
    exit /b
)

echo ========================================================
echo   Auto Python 3.10 Installer ^& PATH Fixer
echo ========================================================
echo.

set PYTHON_URL=https://www.python.org/ftp/python/3.10.11/python-3.10.11-amd64.exe
set INSTALLER_PATH=%TEMP%\python_installer.exe

echo [1/3] Downloading Python 3.10.11 Installer...
curl -# -L -o "%INSTALLER_PATH%" "%PYTHON_URL%"

echo.
echo [2/3] Installing Python 3.10 silently and adding to PATH...
echo (جاري التثبيت في الخلفية، قد يستغرق دقيقة أو دقيقتين... يرجى الانتظار)
"%INSTALLER_PATH%" /quiet InstallAllUsers=1 PrependPath=1 Include_test=0

echo.
echo [3/3] Cleaning up...
del "%INSTALLER_PATH%"

echo.
echo ========================================================
echo SUCCESS: Python 3.10 has been installed and added to PATH!
echo تم تثبيت بايثون وإضافته للمسار بنجاح!
echo ========================================================
echo.
echo [IMPORTANT - هام جداً]
echo يجب إغلاق جميع نوافذ الـ CMD المفتوحة حالياً.
echo ثم افتح نافذة CMD جديدة لكي يتم تفعيل الإعدادات الجديدة.
echo وبعدها يمكنك تشغيل أوامر المشروع الخاص بك.
echo.
pause
