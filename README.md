# 预制の爱情

<img src="assets/site-logo.svg" alt="预制の爱情标志" width="112" height="112">

## 题目描述

**好汉哥**正在调查一个名为"速配真爱系统"的可疑网站，该网站声称可以通过身份证号匹配"真爱"。情报显示，该网站包含多个安全漏洞，攻击者可能利用这些漏洞获取敏感信息。快来帮帮好汉哥找出其中的漏洞吧！

## Docker 与 CI/CD

在项目根目录构建并启动：

```sh
docker build -f docker/Dockerfile -t adminlove:local .
docker run --rm -p 127.0.0.1:30000:80 -e 'GZCTF_FLAG=flag{local_test}' adminlove:local
```

访问 <http://localhost:30000/>。

向 `main` 推送时，GitHub Actions 发布 `ghcr.io/<owner>/<repo>:latest`，GitLab CI 发布 `$CI_REGISTRY_IMAGE:latest`。
GitHub 使用内置 `GITHUB_TOKEN`，需允许 Actions 写入对应的 GHCR 包；GitLab 需启用 Container Registry，并配置支持 TLS DinD 的特权 Docker Runner（共享 `/certs/client`）。
