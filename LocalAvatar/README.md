# LocalAvatar —— Typecho 自托管头像

把头像上传到**你自己的服务器**，页面从**你自己的域名**读取图片，不再请求 gravatar.com / cravatar.cn / 任何第三方头像服务。

- 适用：Typecho 1.2.x / 1.3.x，PHP 7.4 - 8.4（需要 GD 扩展，绝大多数主机自带）
- 主题不用改：插件接管内核生成头像地址的逻辑，评论头像、文章作者头像、后台头像一起生效

---

## 安装

1. 解压，把 `LocalAvatar` 整个文件夹放到 `usr/plugins/` 下（**不要改文件夹名**）：

```
你的博客/
└── usr/
    └── plugins/
        └── LocalAvatar/
            ├── Plugin.php
            ├── Action.php
            ├── avatar.php
            └── README.md
```

2. 后台 → 控制台 → 插件 → 启用「LocalAvatar」
3. 确认 `usr/uploads` 目录可写（755，属主是 PHP 运行用户）

## 使用

后台 → 控制台 → **个人设置** → 鼠标移到头像上 → 点击上传。

- 支持 PNG / JPG / GIF / WEBP
- 自动居中裁成正方形，再缩放到设定尺寸（默认 256×256），统一转成 PNG
- 默认单张上限 2048KB
- 上传或删除后立刻刷新（插件返回带版本号的 URL，不用手动清缓存）

「恢复默认」会删掉已上传的头像，回到本地生成图案。

## 头像存在哪

```
usr/uploads/avatar/{邮箱小写去空格后的md5}.png
usr/uploads/avatar/.config.json      # 运行参数，avatar.php 读取
```

命名规则与 Typecho 内核算 Gravatar 邮箱 hash 的规则一致，所以任何走内核 `Common::gravatarUrl()` 的输出都能直接对应上，不需要额外的数据库表。

## 插件设置

控制台 → 插件 → LocalAvatar → 设置：

| 选项 | 默认 | 说明 |
| --- | --- | --- |
| 单张图片上限（KB） | 2048 | 超过直接拒绝 |
| 保存尺寸（像素） | 256 | 裁方后缩放到这个边长，64 - 1024 |
| 未上传头像时 | 本地生成图案 | 选它会按邮箱生成一张对称图案存本地，**全站零外部请求**；选「跳转到 Gravatar」才会访问外部 |

## 工作原理（为什么主题不用改）

Typecho 生成头像地址走 `Common::gravatarUrl()`，里面第一行判断：

```php
if (defined('__TYPECHO_GRAVATAR_PREFIX__')) {
    $url = __TYPECHO_GRAVATAR_PREFIX__;
}
```

插件在 `Widget_Archive->beforeRender`（主题模板输出之前）把常量定义成：

```
https://你的域名/usr/plugins/LocalAvatar/avatar.php?h=
```

内核随后拼出来的地址就是 `avatar.php?h=<邮箱md5>?s=64&r=X&d=mm`，插件自己的 `avatar.php` 收到 hash，找到本地文件就输出，找不到就生成图案，全程不联网。

## 必须注意的几点

1. **如果 `config.inc.php` 里已经有一行** `define('__TYPECHO_GRAVATAR_PREFIX__', 'https://cravatar.cn/avatar/');`，**要删掉**。常量只能定义一次，留着这行插件就接管不了。
2. 主题如果是**自己拼**的 Gravatar 链接（不调用 `$this->gravatar()` / `Common::gravatarUrl()`），插件管不到，要在主题里改成调用内核方法，或直接用插件给的地址。
3. **改了邮箱，旧头像不会自动跟过来**（文件名是邮箱 md5），重新上传一次即可。
4. 服务器没有 GD 扩展时，上传会失败并提示；页面会退化成占位图。
5. 头像目录要能写；宝塔等面板注意 `open_basedir` 是否包含 `usr/uploads`。
6. 禁用插件即恢复原样（回到 Gravatar），头像文件会留在 `usr/uploads/avatar/`，可自行删除。

## 本地实测记录

环境：Typecho 1.2.1 + PHP 8.4.8（SQLite），默认主题。

| 项目 | 结果 |
| --- | --- |
| 后台个人设置显示上传入口 | 通过 |
| 上传 PNG → 存盘 256×256 | 通过 |
| 页面评论头像指向本站 avatar.php | 通过 |
| 页面外部头像请求数 | 0 |
| 非图片文件上传 | 拒绝：「这不是有效的图片文件」 |
| 路径穿越 `h=../../config.inc.php` | 被 hash 校验挡住，只返回默认图 |
| 删除头像 → 回到本地图案 | 通过 |
| 插件设置保存 → 配置持久化 + 生效 | 通过 |
