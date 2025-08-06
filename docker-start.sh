#!/bin/bash

echo "🚀 启动Laravel React电商系统 (Docker模式)"

# 检查Docker是否安装
if ! command -v docker &> /dev/null; then
    echo "❌ Docker未安装，请先安装Docker"
    exit 1
fi

if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose未安装，请先安装Docker Compose"
    exit 1
fi

# 停止可能运行的容器
echo "🛑 停止现有容器..."
docker-compose down

# 构建和启动容器
echo "🔨 构建Docker镜像..."
docker-compose build

echo "🎯 启动服务..."
docker-compose up -d

# 等待MySQL启动
echo "⏳ 等待数据库启动..."
sleep 30

# 设置Laravel
echo "🔧 配置Laravel后端..."
docker-compose exec backend cp .env.docker .env || true
docker-compose exec backend php artisan key:generate
docker-compose exec backend php artisan migrate --force
docker-compose exec backend php artisan db:seed --force || true

echo "✅ 系统启动完成!"
echo ""
echo "📋 服务地址:"
echo "   前端: http://localhost:3000"
echo "   后端API: http://localhost:8000"
echo "   数据库: localhost:3306"
echo ""
echo "🔧 管理命令:"
echo "   查看日志: docker-compose logs -f"
echo "   停止服务: docker-compose down"
echo "   重启服务: docker-compose restart"