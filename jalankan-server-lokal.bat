@echo off
cd /d "%~dp0"
where php >nul 2>nul
if errorlevel 1 (
  echo PHP tidak ditemukan di PATH.
  echo Jalankan melalui XAMPP: salin folder ini ke C:\xampp\htdocs\ lalu Start Apache.
  pause
  exit /b 1
)
echo Server lokal akan berjalan di http://localhost:8000/
echo Tekan Ctrl+C untuk menghentikan server.
php -S localhost:8000
pause
