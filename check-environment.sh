#!/bin/bash

echo "🔍 检查Laravel React电商系统环境依赖"
echo "========================================="

# 检查函数
check_command() {
    if command -v $1 &> /dev/null; then
        echo "✅ $1 已安装: $($1 --version | head -n 1)"
    else
        echo "❌ $1 未安装"
        return 1
    fi
}

check_version() {
    local cmd=$1
    local required=$2
    local current=$(eval "$cmd")
    echo "📋 $cmd: $current (要求: $required)"
}

echo ""
echo "🐳 Docker环境检查:"
check_command docker
check_command docker-compose

echo ""
echo "🔧 本地开发环境检查:"
check_command php
check_command composer
check_command node
check_command npm
check_command mysql

echo ""
echo "📊 版本详情:"
if command -v php &> /dev/null; then
    check_version "php -v | head -n 1" "PHP 8.1+"
fi

if command -v node &> /dev/null; then
    check_version "node --version" "Node.js 16+"
fi

if command -v npm &> /dev/null; then
    check_version "npm --version" "npm 8+"
fi

if command -v composer &> /dev/null; then
    check_version "composer --version" "Composer 2.0+"
fi

echo ""
echo "📁 项目文件检查:"
if [ -f "docker-compose.yml" ]; then
    echo "✅ docker-compose.yml 存在"
else
    echo "❌ docker-compose.yml 不存在"
fi

if [ -f "backend/composer.json" ]; then
    echo "✅ Laravel后端配置存在"
else
    echo "❌ Laravel后端配置不存在"
fi

if [ -f "frontend/package.json" ]; then
    echo "✅ React前端配置存在"
else
    echo "❌ React前端配置不存在"
fi

echo ""
echo "🚀 启动建议:"
echo "   Docker方式: ./docker-start.sh"
echo "   本地开发:   ./local-start.sh"
echo ""
echo "📖 详细文档: README.md"