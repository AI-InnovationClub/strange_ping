# 奇怪的 ping

<img src="assets/site-logo.svg" alt="奇怪的 ping标志" width="112" height="112">

## 题目描述

村里新来的大学生铁柱最近在学习网络安全知识，他在村里的网吧搭建了一个简单的网络测试工具。这个工具可以用来测试与其他服务器的连通性，类似于系统中的 ping 命令。

## Docker 与 CI/CD

在项目根目录构建并启动：

```sh
docker build -f docker/Dockerfile -t strange-ping:local .
docker run --rm -p 127.0.0.1:30000:80 -e 'GZCTF_FLAG=flag{local_test}' strange-ping:local
```

访问 <http://localhost:30000/>。

向 `main` 推送时，GitHub Actions 发布 `ghcr.io/<owner>/<repo>:latest`，GitLab CI 发布 `$CI_REGISTRY_IMAGE:latest`。
GitHub 使用内置 `GITHUB_TOKEN`，需允许 Actions 写入对应的 GHCR 包；GitLab 需启用 Container Registry，并配置支持 TLS DinD 的特权 Docker Runner（共享 `/certs/client`）。
