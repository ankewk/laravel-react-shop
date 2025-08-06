# Laravel + React 电商系统

一个基于Laravel后端和React前端的现代化电商系统，支持Docker部署和本地开发两种运行方式。

## 🚀 功能特性

### 核心功能
- 🛍️ 商品管理（分类、商品信息、库存管理）
- 🛒 购物车功能（添加、删除、修改数量）
- 📦 订单管理（下单、支付、订单状态追踪）
- 👥 用户系统（注册、登录、个人资料）
- 💳 支付系统（模拟支付网关）
- 📊 管理后台（商品管理、订单管理）

### 技术栈
- **后端**: Laravel 8.x + MySQL + Redis
- **前端**: React 18 + TypeScript + Axios
- **认证**: Laravel Sanctum
- **部署**: Docker + Nginx
- **开发**: 本地开发环境

## 📋 系统要求

### Docker方式
- Docker 20.10+
- Docker Compose 2.0+

### 本地开发方式
- PHP 8.1+
- Composer 2.0+
- Node.js 16+
- MySQL 5.7+ 或 8.0+
- Redis (可选)

## 🎯 快速启动

### 方式一：Docker部署（推荐）

1. **克隆项目**
   ```bash
   git clone <repository-url>
   cd laravel-react-shop
   ```

2. **启动系统**
   
   **Linux/Mac:**
   ```bash
   chmod +x docker-start.sh
   ./docker-start.sh
   ```
   
   **Windows:**
   ```cmd
   docker-start.bat
   ```

3. **访问系统**
   - 前端: http://localhost:3000
   - 后端API: http://localhost:8000
   - 数据库: localhost:3306

### 方式二：本地开发

1. **克隆项目**
   ```bash
   git clone <repository-url>
   cd laravel-react-shop
   ```

2. **配置数据库**
   - 创建MySQL数据库 `laravel_shop`
   - 配置数据库连接信息

3. **启动系统**
   
   **Linux/Mac:**
   ```bash
   chmod +x local-start.sh
   ./local-start.sh
   ```
   
   **Windows:**
   ```cmd
   local-start.bat
   ```

4. **访问系统**
   - 前端: http://localhost:3000
   - 后端API: http://localhost:8000

## 📁 项目结构

```
laravel-react-shop/
├── backend/                 # Laravel后端
│   ├── app/
│   │   ├── Models/         # 数据模型
│   │   ├── Http/
│   │   │   └── Controllers/ # API控制器
│   │   └── ...
│   ├── database/
│   │   ├── migrations/     # 数据库迁移
│   │   └── seeders/        # 数据填充
│   ├── routes/             # API路由
│   ├── Dockerfile          # 后端Docker配置
│   └── ...
├── frontend/               # React前端
│   ├── src/
│   │   ├── components/     # React组件
│   │   ├── pages/          # 页面组件
│   │   ├── services/       # API服务
│   │   └── ...
│   ├── Dockerfile          # 前端Docker配置
│   ├── nginx.conf          # Nginx配置
│   └── ...
├── nginx/                  # Nginx配置文件
├── docker-compose.yml      # Docker编排配置
├── docker-start.sh         # Docker启动脚本
├── docker-start.bat        # Docker启动脚本(Windows)
├── local-start.sh          # 本地开发启动脚本
├── local-start.bat         # 本地开发启动脚本(Windows)
└── README.md
```

## 🗄️ 数据库设计

### 核心表结构
- `users` - 用户表
- `categories` - 商品分类表
- `products` - 商品表
- `orders` - 订单表
- `order_items` - 订单商品表
- `carts` - 购物车表
- `payments` - 支付记录表

## 🔧 开发说明

### API端点
- `GET /api/products` - 获取商品列表
- `GET /api/products/{id}` - 获取商品详情
- `POST /api/cart` - 添加商品到购物车
- `GET /api/cart` - 获取购物车
- `POST /api/orders` - 创建订单
- `GET /api/orders` - 获取订单列表

### 环境配置

#### 后端环境变量 (.env)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_shop
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=localhost:3000
```

#### 前端环境变量 (.env)
```env
REACT_APP_API_URL=http://localhost:8000/api
```

## 🛠️ 管理命令

### Docker方式
```bash
# 查看日志
docker-compose logs -f

# 停止服务
docker-compose down

# 重启服务
docker-compose restart

# 进入容器
docker-compose exec backend bash
docker-compose exec frontend sh

# 运行Laravel命令
docker-compose exec backend php artisan migrate
docker-compose exec backend php artisan db:seed
```

### 本地开发方式
```bash
# 后端
cd backend
php artisan migrate
php artisan db:seed
php artisan serve

# 前端
cd frontend
npm install
npm start
npm run build
```

## 🔍 故障排除

### 常见问题

1. **Docker构建失败**
   - 确保Docker和Docker Compose已正确安装
   - 检查网络连接
   - 清理Docker缓存：`docker system prune -a`

2. **数据库连接失败**
   - 检查数据库配置信息
   - 确保数据库服务已启动
   - 验证用户权限

3. **端口占用**
   - 检查3000、8000、3306端口是否被占用
   - 修改docker-compose.yml中的端口映射

4. **权限问题（Linux/Mac）**
   ```bash
   chmod +x docker-start.sh
   chmod +x local-start.sh
   ```

## 📝 开发计划

- [ ] 完善支付系统集成
- [ ] 添加商品评价功能
- [ ] 实现优惠券系统
- [ ] 添加商品搜索功能
- [ ] 实现订单物流追踪
- [ ] 优化前端UI/UX
- [ ] 添加单元测试
- [ ] 性能优化

## 📄 许可证

MIT License

## 🤝 贡献

欢迎提交Issue和Pull Request来帮助改进项目。

## 📞 支持

如有问题，请创建Issue或联系开发团队。