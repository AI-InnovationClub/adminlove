# 使用基于 Debian 的 PHP 镜像（包含 Apache）
FROM php:7.0-apache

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
    mysql-client \
    mysql-server \
    wget \
    curl \
    supervisor \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# 安装 PHP 扩展
RUN docker-php-ext-install \
    mysqli \
    pdo \
    pdo_mysql

# 启用 Apache 重写模块
RUN a2enmod rewrite

# 复制项目文件
COPY . /var/www/html/

# 将初始化SQL文件复制到合适的位置
COPY init.sql /tmp/init.sql

# 设置权限
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html && \
    chmod 644 /tmp/init.sql

# 创建日志目录
RUN mkdir -p /var/log/supervisor

# 复制 Apache 虚拟主机配置
COPY docker/vhost.conf /etc/apache2/sites-available/000-default.conf

# 复制启动脚本并修改以适应环境
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# 暴露端口 80 (Apache)
EXPOSE 80

# 启动脚本
CMD ["/entrypoint.sh"]