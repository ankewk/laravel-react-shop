.PHONY: help install start stop restart clean logs test docker-* backend-* frontend-*

# 默认目标
help: ## 显示帮助信息
	@echo "Laravel React 电商系统 - 可用命令:"
	@echo ""
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

# 环境检查
check: ## 检查环境依赖
	@chmod +x check-environment.sh
	@./check-environment.sh

# 安装依赖
install: ## 安装所有依赖
	@echo "📦 安装项目依赖..."
	@cd backend && composer install
	@cd frontend && npm install
	@echo "✅ 依赖安装完成"

# Docker 命令
docker-start: ## 启动Docker服务
	@echo "🚀 启动Docker服务..."
	@docker-compose up -d --build

docker-stop: ## 停止Docker服务
	@echo "🛑 停止Docker服务..."
	@docker-compose down

docker-restart: ## 重启Docker服务
	@echo "🔄 重启Docker服务..."
	@docker-compose restart

docker-logs: ## 查看Docker日志
	@docker-compose logs -f

docker-clean: ## 清理Docker资源
	@echo "🧹 清理Docker资源..."
	@docker-compose down -v
	@docker system prune -f

# 本地开发命令
start: ## 启动本地开发服务
	@echo "🚀 启动本地开发服务..."
	@chmod +x local-start.sh
	@./local-start.sh

# 后端命令
backend-install: ## 安装后端依赖
	@cd backend && composer install

backend-migrate: ## 运行数据库迁移
	@cd backend && php artisan migrate

backend-seed: ## 填充测试数据
	@cd backend && php artisan db:seed

backend-fresh: ## 重置数据库并填充数据
	@cd backend && php artisan migrate:fresh --seed

backend-serve: ## 启动Laravel开发服务器
	@cd backend && php artisan serve

backend-test: ## 运行后端测试
	@cd backend && php artisan test

# 前端命令
frontend-install: ## 安装前端依赖
	@cd frontend && npm install

frontend-start: ## 启动React开发服务器
	@cd frontend && npm start

frontend-build: ## 构建前端生产版本
	@cd frontend && npm run build

frontend-test: ## 运行前端测试
	@cd frontend && npm test

# 测试命令
test: ## 运行所有测试
	@echo "🧪 运行所有测试..."
	@make backend-test
	@make frontend-test

# 清理命令
clean: ## 清理项目
	@echo "🧹 清理项目文件..."
	@rm -rf backend/vendor
	@rm -rf frontend/node_modules
	@rm -rf frontend/build

# 生产部署
deploy: ## 部署到生产环境
	@echo "🚀 部署到生产环境..."
	@docker-compose -f docker-compose.prod.yml up -d --build

# 开发工具
format: ## 格式化代码
	@echo "💅 格式化代码..."
	@cd backend && ./vendor/bin/php-cs-fixer fix
	@cd frontend && npm run format

lint: ## 代码检查
	@echo "🔍 代码检查..."
	@cd backend && ./vendor/bin/phpstan analyse
	@cd frontend && npm run lint