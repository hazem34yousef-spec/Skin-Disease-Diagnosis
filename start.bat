@echo off
title AI Project Launcher
color 0B
echo ==============================================
echo       Starting AI Project Servers...
echo ==============================================

:: تشغيل مشروع بايثون في نافذة مستقلة (بورت 8000)
echo [1] Starting Python Backend API (Port 8000)...
cd /d "C:\Users\lap shop\Desktop\AI"
start "Python API" cmd /k "venv\Scripts\activate && uvicorn main:app --host 0.0.0.0 --port 8000 --reload"

:: تشغيل مشروع لارافل في نافذة مستقلة (بورت 8001)
echo [2] Starting Laravel Frontend (Port 8001)...
cd /d "C:\Users\lap shop\Desktop\AI\ai frontend"
start "Laravel Frontend" cmd /k "php artisan serve --port=8001"

echo.
echo ==============================================
echo ✅ Both servers are launching in separate windows!
echo - Python URL:  http://127.0.0.1:8000/docs
echo - Laravel URL: http://127.0.0.1:8001
echo ==============================================
pause
