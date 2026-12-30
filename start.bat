@echo off
title Toko XCORA By Pilar Cerah Sejahtera - Laravel MVC + Filament Admin
echo Menjalankan server Toko XCORA By Pilar Cerah Sejahtera...
echo Halaman Katalog : http://127.0.0.1:8000
echo Halaman Admin   : http://127.0.0.1:8000/admin
echo.
pushd "%~dp0public"
php -S 127.0.0.1:8000 ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
popd
pause
