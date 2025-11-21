# JitPack 仓库查询工具

## 项目概述

这是一个结合浏览器插件和PHP查询页面的工具，用于快速获取GitHub仓库在JitPack上的构建信息和依赖配置。通过简单的右键点击操作，开发者可以立即获取所需的依赖代码，无需手动访问JitPack官网。

## 功能特性

### 浏览器插件功能
- 在GitHub仓库页面添加右键菜单选项
- 识别GitHub和JitPack URL格式
- 自动提取仓库用户名、仓库名和版本信息
- 将解析后的参数发送到PHP查询页面

### PHP查询页面功能
- 接收浏览器插件传递的参数
- 查询JitPack API获取构建信息
- 显示详细的构建状态和历史记录
- 生成Maven、Gradle等依赖配置代码
- 提供复制到剪贴板功能
- 支持直接输入URL进行查询

### 用户体验优化
- 实时进度条显示查询进度
- 详细的错误信息和解决建议
- 响应式设计，支持移动设备
- 返回顶部按钮，方便长页面浏览
- 表单实时验证功能

## 项目结构

```
/test
  /browser-extension       # 浏览器插件目录
    /icons                 # 插件图标
      - icon128.svg        # 128x128图标
    - manifest.json        # 插件配置文件
    - background.js        # 背景脚本（右键菜单和URL处理）
  - jitpack-query.php      # PHP查询页面
  - jitpack-proxy.php      # JitPack API代理脚本
  - test-plugin.html       # 测试页面
  - README.md              # 本文档
```

## 安装说明

### 浏览器插件安装

#### Chrome/Edge浏览器
1. 在浏览器地址栏输入 `chrome://extensions/` 或 `edge://extensions/`
2. 开启右上角的「开发者模式」
3. 点击「加载已解压的扩展程序」
4. 选择包含 `manifest.json` 文件的插件目录
5. 插件安装完成后，在GitHub仓库页面右键点击即可看到查询选项

### PHP环境配置

1. 确保您的服务器已安装PHP 7.0或更高版本
2. 启用cURL扩展（`extension=php_curl.dll`）
3. 将 `jitpack-query.php` 和 `jitpack-proxy.php` 上传到您的Web服务器
4. 确保PHP文件具有正确的文件权限

## 使用方法

### 方法一：通过浏览器插件查询（推荐）

1. 访问GitHub上的任何仓库页面（如 `https://github.com/username/repository`）
2. 在页面空白处点击右键
3. 选择「查询JitPack依赖信息」
4. 系统将自动打开PHP查询页面并显示该仓库的依赖信息

### 方法二：直接在查询页面输入URL

1. 访问PHP查询页面（`jitpack-query.php`）
2. 在输入框中粘贴GitHub仓库URL或JitPack包URL
3. 点击「查询」按钮
4. 查看查询结果，包括构建信息和依赖配置

### 方法三：通过URL参数直接查询

您可以在PHP查询页面URL中直接添加参数：

```
http://your-server.com/jitpack-query.php?username=USERNAME&repo=REPOSITORY&version=VERSION
```

参数说明：
- `username`: GitHub用户名
- `repo`: 仓库名称
- `version`: 可选，指定版本号

## 界面介绍

### 表单区域
- **GitHub仓库URL输入框**: 用于输入需要查询的仓库地址
- **查询按钮**: 触发API查询
- **清除按钮**: 清空输入框内容

### 结果区域

#### 1. 构建信息标签页
- 显示最新5条构建记录
- 每条记录包含构建时间、状态、构建号等信息
- 成功构建用绿色标识，失败构建用红色标识

#### 2. 依赖配置标签页
- 提供Maven依赖配置
- 提供Gradle依赖配置
- 每个配置块都有复制按钮，方便复制到项目中

#### 3. 原始数据标签页
- 显示从JitPack API获取的完整JSON数据
- 方便开发者查看更多详细信息

#### 4. 使用指南标签页
- 提供如何在不同构建系统中使用该依赖的详细说明
- 包含常见问题和注意事项

## 常见问题

### 1. 查询结果显示「未找到该仓库的构建信息」

**可能原因**：
- 该仓库尚未在JitPack上构建
- 仓库路径不正确
- JitPack服务器暂时不可用

**解决方案**：
- 访问JitPack官网手动触发构建
- 检查输入的URL是否正确
- 稍后再试

### 2. 跨域错误

**解决方案**：
确保 `jitpack-proxy.php` 脚本正确配置并可访问，该脚本负责处理跨域请求。

### 3. 构建失败

**可能原因**：
- 仓库中缺少必要的构建文件（如 `build.gradle` 或 `pom.xml`）
- 构建过程中出现编译错误
- JitPack服务器资源不足

**解决方案**：
- 检查仓库是否包含正确的构建配置文件
- 确保仓库代码能够正常编译
- 查看JitPack官网的构建日志了解详细错误

## 技术细节

### 浏览器插件结构
- `manifest.json`: 插件配置文件
- 主脚本文件：实现右键菜单和URL解析功能

### PHP页面实现
- 使用JavaScript处理表单提交和API调用
- PHP代理脚本处理跨域请求
- 使用Tailwind CSS风格的自定义样式

### API调用流程
1. 前端收集仓库信息
2. 通过PHP代理脚本发送请求到JitPack API
3. 代理脚本增强数据并返回给前端
4. 前端展示格式化的结果

## 支持的URL格式

### GitHub URL格式

- 标准格式：`https://github.com/username/repository`
- 带标签/分支：`https://github.com/username/repository/tree/v1.0.0`
- 带.git后缀：`https://github.com/username/repository.git`
- 指向具体文件：`https://github.com/username/repository/blob/master/file.js`
- 带查询参数：`https://github.com/username/repository?tab=readme`

### JitPack URL格式

- 标准格式：`https://jitpack.io/#/username/repository`
- 构建页面：`https://jitpack.io/com/github/username/repository`
- Package页面：`https://jitpack.io/p/username/repository`

## 注意事项

1. 首次查询新仓库时，JitPack可能需要较长时间进行构建
2. 过于频繁的查询可能会触发JitPack的速率限制
3. 确保PHP服务器具有稳定的网络连接，能够访问JitPack API
4. 对于私有仓库，可能需要额外的认证配置

## 调试指南

### 查看插件日志

1. 在Chrome/Edge中，右键点击插件图标，选择"管理扩展程序"
2. 找到您的插件，点击"背景页"或"Inspect views background page"
3. 在打开的开发者工具中查看Console面板的日志输出

### 常见问题排查

1. **右键菜单未显示**
   - 确保已正确加载扩展程序
   - 尝试刷新页面或重新启动浏览器

2. **参数未正确传递**
   - 检查控制台日志，查看URL解析是否成功
   - 确认URL格式是否被支持

3. **PHP页面无法打开**
   - 检查PHP服务器是否正在运行
   - 确认 `jitpack-query.php` 文件路径正确

## 许可证

本项目采用MIT许可证 - 详情请查看LICENSE文件

## 联系方式

如有问题或建议，请联系项目维护者。

---

© 2024 JitPack查询工具 | 由浏览器插件提供支持