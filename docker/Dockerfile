FROM php:5.6-apache

# 更新源列表，使用归档站点
RUN sed -i s/deb.debian.org/archive.debian.org/g /etc/apt/sources.list \
    && sed -i 's/security.debian.org/archive.debian.org/g' /etc/apt/sources.list \
    && sed -i '/stretch-updates/d' /etc/apt/sources.list

# 复制项目文件到web目录
COPY index.php /var/www/html/

# 复制flag到/目录
COPY flag/ /flag

# 复制入口点脚本
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# 设置工作目录
WORKDIR /var/www/html

# 安装ping工具
RUN apt-get update && apt-get install -y --allow-unauthenticated \
    iputils-ping \
    && rm -rf /var/lib/apt/lists/*

# 设置文件权限
RUN chown -R www-data:www-data /var/www/html

# 暴露端口
EXPOSE 80

# 使用自定义入口点
ENTRYPOINT ["/entrypoint.sh"]