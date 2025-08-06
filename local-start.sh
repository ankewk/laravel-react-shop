#!/bin/bash

echo "🚀 启动Laravel React电商系统 (本地开发模式)"

# 检查必要工具
if ! command -v php &> /dev/null; then
    echo "❌ PHP未安装，请先安装PHP 8.1+"
    exit 1
fi

if ! command -v composer &> /dev/null; then
    echo "❌ Composer未安装，请先安装Composer"
    exit 1
fi

if ! command -v node &> /dev/null; then
    echo "❌ Node.js未安装，请先安装Node.js 16+"
    exit 1
fi

if ! command -v npm &> /dev/null; then
    echo "❌ npm未安装，请先安装npm"
    exit 1
fi

# 设置后端
echo "🔧 设置Laravel后端..."
cd backend

# 安装PHP依赖
if [ ! -d "vendor" ]; then
    echo "📦 安装PHP依赖..."
    composer install
fi

# 设置环境配置
if [ ! -f ".env" ]; then
    echo "📝 创建环境配置文件..."
    cp .env.example .env
    php artisan key:generate
fi

# 检查数据库连接并运行迁移
echo "🗄️ 设置数据库..."
php artisan migrate --seed || echo "⚠️ 数据库迁移失败，请检查数据库配置"

# 启动Laravel开发服务器
echo "🎯 启动Laravel开发服务器..."
php artisan serve --host=127.0.0.1 --port=8000 &
LARAVEL_PID=$!

cd ..

# 设置前端
echo "🔧 设置React前端..."
cd frontend

# 安装Node.js依赖
if [ ! -d "node_modules" ]; then
    echo "📦 安装Node.js依赖..."
    npm install
fi

# 启动React开发服务器
echo "🎯 启动React开发服务器..."
npm start &
REACT_PID=$!

cd ..

echo "✅ 系统启动完成!"
echo ""
echo "📋 服务地址:"
echo "   前端: http://localhost:3000"
echo "   后端API: http://localhost:8000"
echo ""
echo "🛑 停止服务请按 Ctrl+C"

# 等待用户中断
wait