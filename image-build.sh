#!/bin/bash

docker_version=1.0
docker_name="ctf-web-adminlove"
docker_port="30001"

# 构建镜像
docker build -t $docker_name:$docker_version .

# 停止并删除现有容器（如果存在）
docker stop $docker_name 2>/dev/null || true
docker rm $docker_name 2>/dev/null || true

# 运行新容器
docker run -d \
    -p $docker_port:80 \
    -e MYSQL_ROOT_PASSWORD="CTF_P@ssw0rd!" \
    -e MYSQL_DATABASE="prefabricated_love" \
    -e MYSQL_USER="ctf_user" \
    -e MYSQL_PASSWORD="CTF_P@ssw0rd!" \
    --name $docker_name \
    --restart always \
    $docker_name:$docker_version

echo "容器已启动，正在查看日志..."
# 显示容器日志
docker logs -f $docker_name