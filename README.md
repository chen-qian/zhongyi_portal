 # 中轶国际贸易（淄博）有限公司 - 企业官网

 Zhongyi International Trade (Zibo) Co., Ltd. — Corporate Website

 ## 技术架构

 - **后端**: WordPress (Docker)
 - **前端**: 自定义 WordPress 主题 (Vite + Tailwind CSS 构建)
 - **数据库**: MySQL 8.0

 ## 本地开发

 ### 1. 启动 WordPress 环境

 ```bash
 cd backend
 docker-compose up -d
 ```

 WordPress 访问地址: http://localhost:8000
 phpMyAdmin: http://localhost:8080

 ### 2. 构建前端资源

 ```bash
 cd front
 npm install
 npm run build
 ```

 开发模式下可运行 `npm run dev` 启动 Vite 开发服务器。

 ### 3. 初始化 WordPress

 1. 访问 http://localhost:8000 完成 WordPress 安装
 2. 在后台安装并激活 ACF Pro 等必要插件
 3. 安装并激活 `zhongyi-theme` 主题

 ## 目录结构

 ```
 中轶/
 ├── backend/
 │   ├── docker-compose.yml    # Docker 编排
 │   ├── Dockerfile            # WordPress 自定义镜像
 │   ├── php.ini               # PHP 配置
 │   └── wp-content/           # 主题和插件
 ├── front/
 │   ├── package.json
 │   ├── vite.config.js
 │   └── src/
 │       ├── css/main.css      # Tailwind + 自定义样式
 │       ├── js/main.js        # 前端脚本
 │       └── html/index.html   # 开发入口
 └── README.md
 ```

 ## 部署

 1. 构建前端: `cd front && npm install && npm run build`
 2. 将 `backend/wp-content/themes/zhongyi-theme` 中的主题上传至服务器
 3. 在服务器上安装 WordPress 并导入数据库
 4. 激活主题并配置菜单、插件
