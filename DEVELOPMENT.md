# 开发文档

## 🔧 环境设置

### 本地开发环境

#### 1. 后端设置 (Laravel)

```bash
# 进入后端目录
cd backend

# 安装依赖
composer install

# 复制环境配置
cp .env.example .env

# 生成应用密钥
php artisan key:generate

# 配置数据库连接 (.env文件)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_shop
DB_USERNAME=root
DB_PASSWORD=your_password

# 运行数据库迁移
php artisan migrate

# 填充测试数据
php artisan db:seed

# 启动开发服务器
php artisan serve
```

#### 2. 前端设置 (React)

```bash
# 进入前端目录
cd frontend

# 安装依赖
npm install

# 创建环境配置
echo "REACT_APP_API_URL=http://localhost:8000/api" > .env

# 启动开发服务器
npm start
```

### Docker开发环境

```bash
# 构建和启动所有服务
docker-compose up -d --build

# 查看日志
docker-compose logs -f

# 停止服务
docker-compose down
```

## 📊 数据库结构

### 数据模型关系

```
User (用户)
├── hasMany: Orders (订单)
├── hasMany: Carts (购物车项)
└── role: customer|admin

Category (分类)
└── hasMany: Products (商品)

Product (商品)
├── belongsTo: Category (分类)
├── hasMany: OrderItems (订单项)
└── hasMany: Carts (购物车项)

Order (订单)
├── belongsTo: User (用户)
├── hasMany: OrderItems (订单项)
└── hasOne: Payment (支付记录)

OrderItem (订单项)
├── belongsTo: Order (订单)
└── belongsTo: Product (商品)

Cart (购物车)
├── belongsTo: User (用户)
└── belongsTo: Product (商品)

Payment (支付记录)
└── belongsTo: Order (订单)
```

### 表结构详情

#### users 表
```sql
id (bigint, primary key)
name (varchar)
email (varchar, unique)
email_verified_at (timestamp, nullable)
password (varchar)
phone (varchar, nullable)
birth_date (date, nullable)
gender (enum: male, female, other, nullable)
addresses (json, nullable)
role (enum: customer, admin, default: customer)
is_active (boolean, default: true)
last_login_at (timestamp, nullable)
remember_token (varchar, nullable)
created_at (timestamp)
updated_at (timestamp)
```

#### categories 表
```sql
id (bigint, primary key)
name (varchar)
slug (varchar, unique)
description (text, nullable)
image (varchar, nullable)
is_active (boolean, default: true)
created_at (timestamp)
updated_at (timestamp)
```

#### products 表
```sql
id (bigint, primary key)
name (varchar)
slug (varchar, unique)
description (text)
short_description (text, nullable)
price (decimal(8,2))
sale_price (decimal(8,2), nullable)
sku (varchar, unique)
stock_quantity (integer, default: 0)
images (json, nullable)
manage_stock (boolean, default: true)
in_stock (boolean, default: true)
is_active (boolean, default: true)
weight (decimal(8,2), nullable)
dimensions (varchar, nullable)
category_id (bigint, foreign key)
created_at (timestamp)
updated_at (timestamp)
```

## 🔌 API 接口文档

### 认证相关

#### 用户注册
```http
POST /api/register
Content-Type: application/json

{
    "name": "张三",
    "email": "zhangsan@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

#### 用户登录
```http
POST /api/login
Content-Type: application/json

{
    "email": "zhangsan@example.com",
    "password": "password123"
}
```

#### 用户登出
```http
POST /api/logout
Authorization: Bearer {token}
```

### 商品相关

#### 获取商品列表
```http
GET /api/products?page=1&per_page=20&category_id=1
```

#### 获取商品详情
```http
GET /api/products/{id}
```

#### 搜索商品
```http
GET /api/products/search?q=keyword&category_id=1
```

### 分类相关

#### 获取分类列表
```http
GET /api/categories
```

#### 获取分类详情
```http
GET /api/categories/{id}
```

### 购物车相关

#### 获取购物车
```http
GET /api/cart
Authorization: Bearer {token}
```

#### 添加商品到购物车
```http
POST /api/cart
Authorization: Bearer {token}
Content-Type: application/json

{
    "product_id": 1,
    "quantity": 2
}
```

#### 更新购物车商品数量
```http
PUT /api/cart/{cart_id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "quantity": 3
}
```

#### 删除购物车商品
```http
DELETE /api/cart/{cart_id}
Authorization: Bearer {token}
```

### 订单相关

#### 获取订单列表
```http
GET /api/orders
Authorization: Bearer {token}
```

#### 获取订单详情
```http
GET /api/orders/{id}
Authorization: Bearer {token}
```

#### 创建订单
```http
POST /api/orders
Authorization: Bearer {token}
Content-Type: application/json

{
    "billing_address": {
        "name": "张三",
        "phone": "13800138000",
        "address": "北京市朝阳区xxx街道",
        "city": "北京",
        "postal_code": "100000"
    },
    "shipping_address": {
        "name": "张三",
        "phone": "13800138000",
        "address": "北京市朝阳区xxx街道",
        "city": "北京",
        "postal_code": "100000"
    },
    "payment_method": "alipay"
}
```

### 支付相关

#### 创建支付
```http
POST /api/payments
Authorization: Bearer {token}
Content-Type: application/json

{
    "order_id": 1,
    "payment_method": "alipay",
    "amount": 299.00
}
```

#### 支付回调
```http
POST /api/payments/callback
Content-Type: application/json

{
    "payment_id": "pay_123456789",
    "order_id": 1,
    "status": "success",
    "transaction_id": "txn_987654321"
}
```

## 🧪 测试

### 后端测试

```bash
# 运行所有测试
php artisan test

# 运行特定测试
php artisan test tests/Feature/ProductTest.php

# 生成测试覆盖率报告
php artisan test --coverage
```

### 前端测试

```bash
# 运行测试
npm test

# 运行测试覆盖率
npm run test:coverage

# 构建生产版本
npm run build
```

## 🔧 开发工具配置

### VS Code 推荐扩展

```json
{
    "recommendations": [
        "bmewburn.vscode-intelephense-client",
        "bradlc.vscode-tailwindcss",
        "ms-vscode.vscode-typescript-next",
        "esbenp.prettier-vscode",
        "ms-vscode.vscode-json"
    ]
}
```

### 代码格式化配置

#### .prettierrc (前端)
```json
{
    "semi": true,
    "trailingComma": "es5",
    "singleQuote": true,
    "printWidth": 80,
    "tabWidth": 2
}
```

#### .php-cs-fixer.php (后端)
```php
<?php

$finder = PhpCsFixer\Finder::create()
    ->in(__DIR__)
    ->exclude(['bootstrap', 'storage', 'vendor'])
    ->name('*.php')
    ->notName('*.blade.php')
    ->ignoreDotFiles(true)
    ->ignoreVCS(true);

return (new PhpCsFixer\Config())
    ->setRules([
        '@PSR12' => true,
        'array_syntax' => ['syntax' => 'short'],
        'ordered_imports' => true,
        'no_unused_imports' => true,
    ])
    ->setFinder($finder);
```

## 🚀 部署

### 生产环境部署

1. **构建生产镜像**
```bash
docker-compose -f docker-compose.prod.yml build
```

2. **启动生产服务**
```bash
docker-compose -f docker-compose.prod.yml up -d
```

3. **配置域名和SSL**
- 配置Nginx反向代理
- 申请SSL证书
- 配置HTTPS重定向

### 性能优化

1. **Laravel优化**
```bash
# 缓存配置
php artisan config:cache

# 缓存路由
php artisan route:cache

# 缓存视图
php artisan view:cache

# 优化自动加载
composer install --optimize-autoloader --no-dev
```

2. **前端优化**
```bash
# 构建优化版本
npm run build

# 分析包大小
npm run analyze
```

## 📝 贡献指南

1. Fork 项目
2. 创建功能分支 (`git checkout -b feature/AmazingFeature`)
3. 提交更改 (`git commit -m 'Add some AmazingFeature'`)
4. 推送到分支 (`git push origin feature/AmazingFeature`)
5. 创建 Pull Request

### 代码规范

- 遵循 PSR-12 PHP 编码标准
- 使用 Prettier 格式化前端代码
- 编写单元测试覆盖新功能
- 更新相关文档