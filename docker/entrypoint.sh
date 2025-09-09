#!/bin/bash

# 若存在GZCTF_FLAG变量时
if [ -n "$GZCTF_FLAG" ]; then
    # 创建flag.txt文件并写入GZCTF_FLAG变量的值
    echo "$GZCTF_FLAG" > /flag/flag
    echo "使用GZCTF_FLAG变量作为flag"
else
    # 默认flag
    echo "使用默认flag"
fi

# 启动Apache服务
apache2ctl -D FOREGROUND