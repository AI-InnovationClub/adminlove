# 使用 MySQL 5.7.26 作为基础镜像
FROM mysql:5.7.26

# 设置非交互式安装
ENV DEBIAN_FRONTEND=noninteractive

# 备份原始源列表并更新为可用的源
RUN cp /etc/apt/sources.list /etc/apt/sources.list.bak && \
    echo "deb http://archive.debian.org/debian/ stretch main" > /etc/apt/sources.list && \
    echo "deb http://archive.debian.org/debian-security/ stretch/updates main" >> /etc/apt/sources.list && \
    echo "Acquire::Check-Valid-Until false;" > /etc/apt/apt.conf.d/99no-check-valid-until && \
    echo "Acquire::AllowDowngradeToInsecureRepositories \"true\";" >> /etc/apt/apt.conf.d/99no-check-valid-until && \
    echo "Acquire::AllowInsecureRepositories \"true\";" >> /etc/apt/apt.conf.d/99allow-insecure

# 更新包列表并安装必要工具
RUN apt-get update && apt-get install -y --no-install-recommends --allow-unauthenticated \
    wget \
    curl \
    gnupg \
    lsb-release \
    apt-transport-https \
    ca-certificates \
    supervisor \
    ca-certificates \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# 不再添加外部PHP仓库，直接使用Debian官方仓库中的PHP包
# 安装 PHP 7.0 和 Nginx (Debian stretch 官方仓库中的PHP版本)
RUN apt-get update && apt-get install -y --no-install-recommends --allow-unauthenticated \
    php7.0 \
    php7.0-cli \
    php7.0-fpm \
    php7.0-mysql \
    php7.0-curl \
    php7.0-json \
    php7.0-mbstring \
    php7.0-xml \
    php7.0-zip \
    php7.0-gd \
    nginx \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# 复制项目文件
COPY . /var/www/html/

# 设置权限
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# 配置 Nginx
RUN echo 'server { \
    listen 80; \
    root /var/www/html; \
    index index.php index.html; \
    location / { \
    try_files $uri $uri/ /index.php?$query_string; \
    } \
    location ~ \.php$ { \
    include snippets/fastcgi-php.conf; \
    fastcgi_pass unix:/run/php/php7.0-fpm.sock; \
    } \
    }' > /etc/nginx/sites-available/default

# 创建日志目录
RUN mkdir -p /var/log/supervisor

# 复制 Supervisor 配置
# COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# 复制启动脚本
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# 暴露端口 80 (Nginx)
EXPOSE 80

# 设置 MySQL 数据目录权限
RUN chown -R mysql:mysql /var/lib/mysql

# 启动脚本
CMD ["/entrypoint.sh"]