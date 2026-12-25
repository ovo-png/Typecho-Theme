# Typecho-Theme

[![版本](https://img.shields.io/badge/版本-1.0-007EC6?style=for-the-badge)](https://github.com/ovo-png/Typecho-Theme)
[![许可证](https://img.shields.io/badge/许可证-MIT-blue?style=for-the-badge)](https://opensource.org/licenses/MIT)
[![Typecho](https://img.shields.io/badge/Typecho-1.2.x-2E8B57?style=for-the-badge)](https://typecho.org/)
[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php)](https://www.php.net/)

> 一个简洁、轻量、现代化的 Typecho 主题。

## 目录

- [反馈](#反馈)
- [致谢](#致谢)
- [开源协议](#开源协议)
- [适用场景](#适用场景)
- [目录结构](#目录结构)
- [支持](#支持)
- [效果图](#效果图)
- [如何导入 / 安装？](#如何导入--安装)
- [特点](#特点)
- [简介](#简介)

## 反馈

如果发现问题或有改进建议，欢迎提交 [Issue](https://github.com/ovo-png/Typecho-Theme/issues)。

## 致谢

感谢 Typecho 以及所有为主题开发提供参考的开源项目。

## 开源协议

本项目采用 **MIT License**。你可以自由使用、修改和分发本项目，但必须保留原始版权声明与许可证声明。

```text
https://opensource.org/licenses/MIT
```

## 适用场景

- 个人技术博客
- 学习笔记与知识库
- 开源项目介绍
- 摄影、文字及其他个人作品展示

## 目录结构

```text
Typecho-Theme/
├── index.php
├── post.php
├── page.php
├── archive.php
├── functions.php
├── header.php
├── footer.php
└── README.md
```

实际文件以仓库当前结构为准。

## 支持

| 项目 | 结果 |
| --- | --- |
| 本地头像 | √ |
| gravatar头像| × |
| 点赞功能 | √ |
| 删除评论功能 | √ |
| 分化等级 | x |
| 播放器支持格式 | mp3 / m4a / aac / ogg / wav / flac |

## 效果图

<p align="center">
  <img src="https://github.com/user-attachments/assets/04e04e0d-fd88-4e67-bbc9-8840682f62ac" width="100%" alt="文章效果" />
</p>

<p align="center">
  <img src="https://github.com/user-attachments/assets/8fb806b8-656e-44f3-b4f7-e5bb3a1c8566" width="100%" alt="页面效果" />
</p>

<p align="center">
  <img src="https://github.com/user-attachments/assets/029703f3-a982-4c76-aeb9-a3fe18092d2b" width="100%" alt="首页效果" />
</p>

## 如何导入 / 安装？

1. 进入你的网站文件管理（主机面板 / FTP / 文件管理器）。
2. 找到 Typecho 的网站根目录，内部结构大致如下：

```text
网站
├── admin
├── install
├── usr
├── var
├── config.inc.php
├── index.php
├── install.php
└── LICENSE.txt
```

3. 将下载好的 压缩包 解压到 `usr/themes/` 目录中：

```text
网站
├── admin
├── install
├── usr
│   ├── plugins
│   ├── themes
│   │   └── Typecho-Theme
│   └── uploads
├── var
├── config.inc.php
├── index.php
├── install.php
└── LICENSE.txt
```

> ⚠️ 注意：解压后应直接看到主题的 `index.php`、`functions.php` 等文件，不要再套一层文件夹。

4. 登录 Typecho 管理员后台。
5. 依次进入「外观」→「Typecho-Theme」，点击「启用」。
6. 如果页面显示「启用中」，就说明主题已经成功启用。

<p align="center">
  <img src="https://github.com/user-attachments/assets/6dae7cba-d3f6-4802-9f7f-314f92ce70ac" width="100%" alt="启用截图" />
</p>

也可以通过 Git 安装：

```bash
git clone https://github.com/ovo-png/Typecho-Theme.git
```

然后把主题文件夹上传到 `usr/themes/`。更新主题前建议先备份，避免本地修改被覆盖。

## 特点

- **支持二次开发**：可以根据自己的需求调整页面与样式
- **SEO 友好**：使用规范的语义化 HTML
- **易于定制**：目录结构清楚，方便修改配色、布局和页面模块
- **现代化界面**：清晰的排版、卡片式布局与舒适的阅读体验
- **响应式设计**：适配电脑、平板和手机
- **轻量简洁**：减少不必要的依赖与脚本，页面加载更快

## 简介

**Typecho-Theme** 是为 Typecho 打造的个人博客主题，注重页面性能、阅读体验与移动端适配，适合发布技术笔记、项目文档、生活记录和个人作品。
