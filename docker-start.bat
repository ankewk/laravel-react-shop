@echo off
echo 🚀 启动Laravel React电商系统 (Docker模式)

REM 检查Docker是否安装
docker --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Docker未安装，请先安装Docker
    pause
    exit /b 1
)

docker-compose --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Docker Compose未安装，请先安装Docker Compose
    pause
    exit /b 1
)

REM 停止可能运行的容器
echo 🛑 停止现有容器...
docker-compose down

REM 构建和启动容器
echo 🔨 构建Docker镜像...
docker-compose build

echo 🎯 启动服务...
docker-compose up -d

REM 等待MySQL启动
echo ⏳ 等待数据库启动...
timeout /t 30 /nobreak

REM 设置Laravel
echo 🔧 配置Laravel后端...
docker-compose exec backend php artisan key:generate
docker-compose exec backend php artisan migrate --force
docker-compose exec backend php artisan db:seed --force

echo ✅ 系统启动完成!
echo.
echo 📋 服务地址:
echo    前端: http://localhost:3000
echo    后端API: http://localhost:8000
echo    数据库: localhost:3306
echo.
echo 🔧 管理命令:
echo    查看日志: docker-compose logs -f
echo    停止服务: docker-compose down
echo    重启服务: docker-compose restart
pause