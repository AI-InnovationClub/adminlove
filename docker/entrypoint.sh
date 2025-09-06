#!/bin/sh

# 若存在GZCTF_FLAG变量时
if [ -n "$GZCTF_FLAG" ]; then
    # 创建flag.txt文件并写入GZCTF_FLAG变量的值
    echo "$GZCTF_FLAG" > /var/www/html/flag/flag
    echo "使用GZCTF_FLAG变量作为flag"
else
    # 默认flag
    echo "使用默认flag"
fi


# 初始化 MySQL 数据目录
if [ ! -d "/var/lib/mysql/mysql" ]; then
    echo "初始化 MySQL 数据目录..."
    
    # 创建必要的目录和设置权限
    mkdir -p /var/lib/mysql
    mkdir -p /var/run/mysqld
    chown -R mysql:mysql /var/lib/mysql
    chown -R mysql:mysql /var/run/mysqld
    chmod 777 /var/run/mysqld
    
    # 使用 mysql_install_db 初始化（适用于 Debian 中的 MySQL）
    mysql_install_db --user=mysql --datadir=/var/lib/mysql > /tmp/mysql-init.log 2>&1
    if [ $? -ne 0 ]; then
        echo "MySQL 初始化失败，错误日志:"
        cat /tmp/mysql-init.log
        exit 1
    fi
    
    echo "MySQL 初始化完成"
fi

# 启动 MySQL 服务
echo "启动 MySQL 服务..."
service mysql start > /tmp/mysql-start.log 2>&1

# 等待 MySQL 启动完成
echo "等待 MySQL 启动..."
i=1
while [ $i -le 30 ]; do
    if mysqladmin ping --silent 2>/dev/null; then
        echo "MySQL 已启动"
        break
    fi
    echo "等待中... ($i/30)"
    sleep 1
    i=$((i+1))
done

# 检查 MySQL 是否成功启动
if ! mysqladmin ping --silent 2>/dev/null; then
    echo "MySQL 启动失败"
    echo "MySQL 启动日志:"
    cat /tmp/mysql-start.log
    exit 1
fi

# 初始化数据库和用户
echo "初始化数据库和用户..."
# 设置初始密码并创建数据库用户
mysql -e "CREATE DATABASE IF NOT EXISTS \`prefabricated_love\`;" 2>/dev/null || true
mysql -e "CREATE USER IF NOT EXISTS 'ctf_user'@'%' IDENTIFIED BY 'CTF_P@ssw0rd!';" 2>/dev/null || true
mysql -e "CREATE USER IF NOT EXISTS 'ctf_user'@'localhost' IDENTIFIED BY 'CTF_P@ssw0rd!';" 2>/dev/null || true
mysql -e "GRANT ALL PRIVILEGES ON \`prefabricated_love\`.* TO 'ctf_user'@'%';" 2>/dev/null || true
mysql -e "GRANT ALL PRIVILEGES ON \`prefabricated_love\`.* TO 'ctf_user'@'localhost';" 2>/dev/null || true
mysql -e "FLUSH PRIVILEGES;" 2>/dev/null || true

# 导入初始数据
echo "导入初始数据..."
if mysql < /var/www/html/init.sql 2>/dev/null; then
    echo "数据导入成功"
else
    echo "数据导入失败"
fi

# 验证数据是否正确导入
echo "验证数据库内容..."
mysql -u ctf_user -pCTF_P@ssw0rd! -e "USE prefabricated_love; SELECT COUNT(*) FROM admins;" 2>/dev/null || echo "无法查询admins表"
mysql -u ctf_user -pCTF_P@ssw0rd! -e "USE prefabricated_love; SELECT COUNT(*) FROM id_records;" 2>/dev/null || echo "无法查询id_records表"

# 确保Apache配置正确并启动Apache
# 删除默认的index.html文件，避免覆盖你的index.php
rm -f /var/www/html/index.html

# 创建日志目录和文件（如果不存在）
mkdir -p /var/log/apache2
touch /var/log/apache2/access.log /var/log/apache2/error.log

# 创建 Apache 运行目录并设置权限
mkdir -p /run/apache2
chown -R www-data:www-data /run/apache2
chmod 755 /run/apache2

# 确保网站文件有正确的权限
chown -R www-data:www-data /var/www/html
chmod -R 755 /var/www/html

# 启动 Apache（使用 apache2ctl 而不是 httpd）
apache2ctl -D FOREGROUND &

# 保持容器运行并显示所有日志
echo "所有服务已启动，容器正在运行..."
echo "显示 Apache 日志:"
tail -f /var/log/apache2/access.log /var/log/apache2/error.log 2>/dev/null || tail -f /var/log/apache2/*