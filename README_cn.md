[中文](README_cn.md) | [English](README.md)

# Simple GA4 — Google Analytics 4 Plugin for Joomla 6

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![Joomla Versions](https://img.shields.io/badge/Joomla-6.x-orange)](https://www.joomla.org/)

一个极简的 Joomla 6 系统插件：把官方 GA4 `gtag.js` 注入前台 HTML 页面的 `<head>`。只有 3 个文件，没有第三方依赖。Joomla 核心或模板升级不会覆盖它，多个站点可以装同一份插件，各自在后台填写自己的衡量 ID。

针对 Joomla 6 编写（在 6.2.1 上开发），使用 `services/provider.php`、PSR-4 命名空间和 `SubscriberInterface`，不依赖旧版兼容插件。

## 功能

* **只注入官方代码：** 通过 Joomla 的 `onBeforeCompileHead` 事件，把 `https://www.googletagmanager.com/gtag/js` 写进 `<head>`。
* **只作用于前台 HTML：** 自动跳过后台，以及 RSS、JSON、AJAX 等非 HTML 请求。
* **一个设置项：** GA4 衡量 ID（`G-XXXXXXXXXX`）。保存时会去掉首尾空格并转成大写。
* **留空即关闭：** ID 为空或格式不是 `G-` 加字母数字时，页面上不输出任何统计代码。测试站装上后留空即可。
* **升级不受影响：** 代码在插件里，不改模板的 `index.php`，核心或模板更新不会把它冲掉。

## 环境要求

* Joomla 6（开发时使用 6.2.1）
* PHP 8（开发测试使用 PHP 8.6）

## 安装

把插件目录打成 zip，根目录要直接包含 `simplega4.xml`（不要多包一层文件夹）：

```text
plg_system_simplega4.zip
├── simplega4.xml
├── services/
│   └── provider.php
└── src/
    └── Extension/
        └── SimpleGa4.php
```

在仓库根目录可以这样打包（不要把 `.git` 打进去）：

```bash
zip -r plg_system_simplega4.zip simplega4.xml services src
```

Windows PowerShell：

```powershell
Compress-Archive -Path simplega4.xml, services, src -DestinationPath plg_system_simplega4.zip
```

然后在 Joomla 后台安装：

1. 登录后台，进入 **系统 → 安装 → 扩展**，上传 `plg_system_simplega4.zip`。
2. 进入 **系统 → 管理 → 插件**，搜索 `simplega4`。
3. 打开 **plg_system_simplega4**，填入衡量 ID（例如 `G-XXXXXXXXXX`），状态改为 **已启用**，保存。
4. 如果以前把 GA4 代码写死在模板或其它 PHP 文件里，请删掉，否则同一页面会统计两次。
5. 有缓存时清一次缓存。前台打开页面，查看源代码，确认 `<head>` 里有 `googletagmanager.com/gtag/js?id=G-...`。

## 配置

| 字段 | 说明 |
| :--- | :--- |
| **GA4 Measurement ID** | 填 `G-XXXXXXXXXX`。留空或格式不对时不输出跟踪代码。 |

## 许可证

本项目以 **MIT License** 发布。详见 [LICENSE](LICENSE)。

## 链接

* **SkyTrack Software Studio：** [skytracksoft.com](https://skytracksoft.com) — 本插件作者的站点。SkyTrack 从事超宽带（UWB）定位相关领域，网站介绍 TDoA、TWR（ToF）、PDoA 等方案的原理、系统结构和研发过程。
* **Google Analytics：** [analytics.google.com](https://analytics.google.com/)
