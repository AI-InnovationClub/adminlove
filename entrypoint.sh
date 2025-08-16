#!/bin/bash

# 使用 mysqld --initialize 初始化数据目录
if [ ! -d "/var/lib/mysql/mysql" ]; then
    echo "初始化 MySQL 数据目录..."
    mysqld --initialize --user=mysql --datadir=/var/lib/mysql > /tmp/mysql-init.log 2>&1
    # 获取临时密码
    temp_password=$(grep "A temporary password" /tmp/mysql-init.log | awk '{print $NF}')
    echo "临时密码: $temp_password"
    echo "$temp_password" > /tmp/mysql-root-password
fi

# 创建PHP-FPM套接字目录
mkdir -p /run/php
chown www-data:www-data /run/php

# 启动 MySQL 服务
mysqld --user=mysql &

# 等待 MySQL 启动完成
echo "等待 MySQL 启动..."
for i in {1..30}; do
    if mysqladmin ping --silent 2>/dev/null; then
        echo "MySQL 已启动"
        break
    fi
    echo "等待中... ($i/30)"
    sleep 1
done

# 检查 MySQL 是否成功启动
if ! mysqladmin ping --silent 2>/dev/null; then
    echo "MySQL 启动失败"
    exit 1
fi

# 初始化数据库和用户
echo "初始化数据库和用户..."
# 使用 root 用户和临时密码连接 MySQL
if [ -f /tmp/mysql-root-password ]; then
    TEMP_PASSWORD=$(cat /tmp/mysql-root-password)
    # 更改root密码并创建数据库用户
    mysql -u root -p"$TEMP_PASSWORD" --connect-expired-password -e "ALTER USER 'root'@'localhost' IDENTIFIED BY 'CTF_P@ssw0rd!';" 2>/dev/null || true
    mysql -u root -p"CTF_P@ssw0rd!" -e "CREATE DATABASE IF NOT EXISTS \`prefabricated_love\`;" 2>/dev/null || true
    mysql -u root -p"CTF_P@ssw0rd!" -e "CREATE USER IF NOT EXISTS 'ctf_user'@'%' IDENTIFIED BY 'CTF_P@ssw0rd!';" 2>/dev/null || true
    mysql -u root -p"CTF_P@ssw0rd!" -e "GRANT ALL PRIVILEGES ON \`prefabricated_love\`.* TO 'ctf_user'@'%';" 2>/dev/null || true
    mysql -u root -p"CTF_P@ssw0rd!" -e "FLUSH PRIVILEGES;" 2>/dev/null || true
    
    # 导入初始数据
    echo "导入初始数据..."
    mysql -u root -p"CTF_P@ssw0rd!" prefabricated_love < /var/www/html/init.sql 2>/dev/null || true
fi

# 启动 PHP-FPM (使用正确的PHP 7.0版本)
php-fpm7.0 &

# 启动 Nginx
nginx &

# 创建日志文件（如果不存在）
touch /var/log/nginx/access.log /var/log/nginx/error.log

# 保持容器运行并显示所有日志
echo "所有服务已启动，容器正在运行..."
echo "显示 Nginx 日志:"
tail -f /var/log/nginx/access.log /var/log/nginx/error.log