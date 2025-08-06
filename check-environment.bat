@echo off
echo 🔍 检查Laravel React电商系统环境依赖
echo =========================================

echo.
echo 🐳 Docker环境检查:

docker --version >nul 2>&1
if %errorlevel% equ 0 (
    echo ✅ Docker 已安装
    docker --version
) else (
    echo ❌ Docker 未安装
)

docker-compose --version >nul 2>&1
if %errorlevel% equ 0 (
    echo ✅ Docker Compose 已安装
    docker-compose --version
) else (
    echo ❌ Docker Compose 未安装
)

echo.
echo 🔧 本地开发环境检查:

php --version >nul 2>&1
if %errorlevel% equ 0 (
    echo ✅ PHP 已安装
    php --version | findstr "PHP"
) else (
    echo ❌ PHP 未安装
)

composer --version >nul 2>&1
if %errorlevel% equ 0 (
    echo ✅ Composer 已安装
    composer --version
) else (
    echo ❌ Composer 未安装
)

node --version >nul 2>&1
if %errorlevel% equ 0 (
    echo ✅ Node.js 已安装
    node --version
) else (
    echo ❌ Node.js 未安装
)

npm --version >nul 2>&1
if %errorlevel% equ 0 (
    echo ✅ npm 已安装
    npm --version
) else (
    echo ❌ npm 未安装
)

mysql --version >nul 2>&1
if %errorlevel% equ 0 (
    echo ✅ MySQL 已安装
    mysql --version
) else (
    echo ❌ MySQL 未安装
)

echo.
echo 📁 项目文件检查:

if exist "docker-compose.yml" (
    echo ✅ docker-compose.yml 存在
) else (
    echo ❌ docker-compose.yml 不存在
)

if exist "backend\composer.json" (
    echo ✅ Laravel后端配置存在
) else (
    echo ❌ Laravel后端配置不存在
)

if exist "frontend\package.json" (
    echo ✅ React前端配置存在
) else (
    echo ❌ React前端配置不存在
)

echo.
echo 🚀 启动建议:
echo    Docker方式: docker-start.bat
echo    本地开发:   local-start.bat
echo.
echo 📖 详细文档: README.md
pause