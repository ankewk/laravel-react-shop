@echo off
echo 🚀 启动Laravel React电商系统 (本地开发模式)

REM 检查必要工具
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ PHP未安装，请先安装PHP 8.1+
    pause
    exit /b 1
)

composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Composer未安装，请先安装Composer
    pause
    exit /b 1
)

node --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Node.js未安装，请先安装Node.js 16+
    pause
    exit /b 1
)

npm --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ npm未安装，请先安装npm
    pause
    exit /b 1
)

REM 设置后端
echo 🔧 设置Laravel后端...
cd backend

REM 安装PHP依赖
if not exist "vendor" (
    echo 📦 安装PHP依赖...
    composer install
)

REM 设置环境配置
if not exist ".env" (
    echo 📝 创建环境配置文件...
    copy .env.example .env
    php artisan key:generate
)

REM 检查数据库连接并运行迁移
echo 🗄️ 设置数据库...
php artisan migrate --seed

REM 启动Laravel开发服务器
echo 🎯 启动Laravel开发服务器...
start /b php artisan serve --host=127.0.0.1 --port=8000

cd ..

REM 设置前端
echo 🔧 设置React前端...
cd frontend

REM 安装Node.js依赖
if not exist "node_modules" (
    echo 📦 安装Node.js依赖...
    npm install
)

REM 启动React开发服务器
echo 🎯 启动React开发服务器...
start /b npm start

cd ..

echo ✅ 系统启动完成!
echo.
echo 📋 服务地址:
echo    前端: http://localhost:3000
echo    后端API: http://localhost:8000
echo.
echo 🛑 停止服务请关闭命令行窗口
pause