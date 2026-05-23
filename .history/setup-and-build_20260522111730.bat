@echo off
echo ======================================
echo Installing NPM dependencies...
echo ======================================
cd /d "c:\xampp\htdocs\Vipul\ecommerce-payments"
npm install

echo.
echo ======================================
echo Building CSS with Vite...
echo ======================================
npm run build

echo.
echo ======================================
echo Build Complete! CSS is ready.
echo ======================================
pause
