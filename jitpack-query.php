<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JitPack 查询工具 | 浏览器插件</title>
    <style>
        /* 全局样式重置 */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* 基础样式 */
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Microsoft YaHei', sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* 主容器 */
        .container {
            max-width: 900px;
            width: 100%;
            background: white;
            border-radius: 16px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            overflow: hidden;
            animation: fadeIn 0.5s ease-out;
        }
        
        /* 头部样式 */
        .header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }
        
        .header h1 {
            font-size: 32px;
            margin-bottom: 12px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }
        
        .header p {
            font-size: 16px;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }
        
        /* 内容区域 */
        .content {
            padding: 30px;
        }
        
        /* 表单区域 */
        .form-section {
            margin-bottom: 30px;
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            border-left: 5px solid #4facfe;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .form-section:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #4facfe;
            box-shadow: 0 0 0 4px rgba(79, 172, 254, 0.1);
            transform: translateY(-1px);
        }
        
        /* 参数信息显示 */
        .params-info {
            background: #e6f7ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #1890ff;
            display: none;
        }
        
        .params-info.active {
            display: block;
            animation: slideIn 0.3s ease-out;
        }
        
        .params-info h4 {
            color: #0050b3;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .param-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            font-size: 14px;
            border-bottom: 1px solid rgba(24, 144, 255, 0.1);
        }
        
        .param-item:last-child {
            border-bottom: none;
        }
        
        .param-label {
            font-weight: 500;
            color: #003a8c;
        }
        
        .param-value {
            color: #0050b3;
            word-break: break-all;
            text-align: right;
            flex: 1;
            margin-left: 10px;
        }
        
        /* 按钮组 */
        .button-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 25px;
        }
        
        .btn {
            padding: 14px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            flex: 1;
            min-width: 130px;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.2) 0%, transparent 100%);
            transform: translateX(-100%);
            transition: transform 0.5s ease;
            z-index: -1;
        }
        
        .btn:hover::before {
            transform: translateX(100%);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79, 172, 254, 0.4);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
            box-shadow: 0 4px 10px rgba(108, 117, 125, 0.2);
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.3);
        }
        
        /* 结果区域 */
        .result-section {
            margin-top: 30px;
            border-radius: 12px;
            overflow: hidden;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        /* 标签页 */
        .result-tabs {
            display: flex;
            border-bottom: 2px solid #e9ecef;
            background: #f8f9fa;
        }
        
        .result-tab {
            padding: 14px 24px;
            background: none;
            border: none;
            font-size: 16px;
            font-weight: 600;
            color: #6c757d;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            flex: 1;
            text-align: center;
        }
        
        .result-tab:hover {
            color: #4facfe;
            background: rgba(79, 172, 254, 0.05);
        }
        
        .result-tab.active {
            color: #4facfe;
            background: white;
            box-shadow: 0 -2px 0 0 #4facfe inset;
        }
        
        /* 标签内容 */
        .result-content {
            display: none;
            padding: 25px;
            min-height: 250px;
        }
        
        .result-content.active {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }
        
        /* 加载状态 */
        .loading {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #4facfe;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 15px;
        }
        
        /* 消息样式 */
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        
        .message.info {
            background: #d1ecf1;
            color: #0c5460;
            border-color: #bee5eb;
        }
        
        /* 代码块 */
        pre {
            background: #2d3748;
            color: #e2e8f0;
            padding: 20px;
            border-radius: 8px;
            overflow-x: auto;
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            line-height: 1.5;
            margin: 15px 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        /* 依赖信息块 */
        .dependency-block {
            background: #e6f7ff;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #1890ff;
            margin-bottom: 15px;
            transition: transform 0.2s ease;
        }
        
        .dependency-block:hover {
            transform: translateX(5px);
        }
        
        .dependency-block h4 {
            color: #0050b3;
            margin-bottom: 12px;
            font-size: 16px;
            font-weight: 600;
        }
        
        /* 构建信息卡片 */
        .build-card {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid transparent;
        }
        
        .build-card.success {
            background: #d4edda;
            border-color: #c3e6cb;
        }
        
        .build-card.error {
            background: #f8d7da;
            border-color: #f5c6cb;
        }
        
        .build-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .build-card h4 {
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .build-card p {
            margin: 5px 0;
            font-size: 14px;
            opacity: 0.9;
        }
        
        /* 页脚 */
        .footer {
            text-align: center;
            padding: 20px 30px;
            color: #6c757d;
            font-size: 14px;
            border-top: 1px solid #e9ecef;
            background: #f8f9fa;
        }
        
        /* 动画 */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        /* 返回顶部按钮 */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(79, 172, 254, 0.4);
        }
        
        /* 进度条 */
        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, #4facfe, #00f2fe);
            width: 0%;
            z-index: 1001;
            transition: width 0.1s ease;
        }
        
        /* 响应式设计 - 增强版 */
        @media (max-width: 768px) {
            body {
                padding: 15px;
                align-items: flex-start;
            }
            
            .container {
                border-radius: 12px;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .content {
                padding: 20px;
            }
            
            .form-section, .result-content {
                padding: 20px;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .btn:last-child {
                margin-bottom: 0;
            }
            
            .result-tabs {
                flex-direction: column;
            }
            
            .result-tab {
                text-align: left;
                padding: 12px 20px;
                font-size: 14px;
            }
            
            .param-item {
                flex-direction: column;
            }
            
            .param-value {
                text-align: left;
                margin-left: 0;
                margin-top: 3px;
            }
            
            /* 移动设备上的加载动画优化 */
            .loading-spinner {
                width: 30px;
                height: 30px;
            }
            
            /* 移动设备上的返回顶部按钮 */
            .back-to-top {
                bottom: 20px;
                right: 20px;
                width: 45px;
                height: 45px;
                font-size: 20px;
            }
        }
        
        @media (max-width: 480px) {
            .header h1 {
                font-size: 20px;
            }
            
            .form-group input {
                font-size: 16px; /* 防止iOS缩放 */
            }
            
            .result-content {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>JitPack 查询工具</h1>
            <p>快速查询 GitHub 仓库在 JitPack 上的构建信息和依赖配置</p>
        </div>
        
        <div class="content">
            <div class="form-section">
                <!-- 参数信息显示区域 -->
                <div id="params-info" class="params-info">
                    <h4>从浏览器插件获取的参数信息</h4>
                    <div id="params-list"></div>
                </div>
                
                <div class="form-group">
                    <label for="github-url">GitHub 仓库 URL 或路径</label>
                    <input type="text" id="github-url" placeholder="例如: https://github.com/user/repo 或 user/repo" autofocus>
                </div>
                
                <div class="form-group">
                    <label for="version">版本/标签（可选）</label>
                    <input type="text" id="version" placeholder="例如: master, v1.0.0 或 具体提交哈希" disabled>
                </div>
                
                <div class="form-group">
                    <label for="github-token">GitHub Token（可选，用于私有仓库或访问限制）</label>
                    <input type="text" id="github-token" placeholder="输入您的 GitHub Token 以访问私有仓库或有访问限制的仓库">
                    <small style="color: #6c757d; font-size: 12px; margin-top: 5px; display: block;">
                        如何获取 GitHub Token？<a href="https://github.com/settings/tokens" target="_blank">点击此处</a>（需要 repo 权限）
                    </small>
                </div>
                
                <div class="button-group">
                    <button class="btn btn-primary" id="query-btn">查询信息</button>
                    <button class="btn btn-secondary" id="clear-btn">清除</button>
                </div>
            </div>
            
            <div class="result-section">
                <div class="result-tabs">
                    <button class="result-tab active" data-tab="build-info">构建信息</button>
                    <button class="result-tab" data-tab="dependency">依赖配置</button>
                    <button class="result-tab" data-tab="usage">使用指南</button>
                    <button class="result-tab" data-tab="json">原始数据</button>
                </div>
                
                <div id="build-info" class="result-content active">
                    <div class="loading">
                        <div class="loading-spinner"></div>
                        <p>正在加载构建信息...</p>
                    </div>
                </div>
                
                <div id="dependency" class="result-content">
                    <div class="loading">
                        <div class="loading-spinner"></div>
                        <p>正在准备依赖配置...</p>
                    </div>
                </div>
                
                <div id="usage" class="result-content">
                    <h3>使用指南</h3>
                    <div class="message info">
                        <p>您可以通过以下方式使用此依赖：</p>
                    </div>
                    <div class="dependency-block">
                        <h4>Maven 项目</h4>
                        <p>1. 将依赖添加到 pom.xml 文件中</p>
                        <p>2. 确保已添加 JitPack 仓库配置</p>
                    </div>
                    <div class="dependency-block">
                        <h4>Gradle 项目</h4>
                        <p>1. 将依赖添加到 build.gradle 文件中</p>
                        <p>2. 在 repositories 部分添加 maven { url 'https://jitpack.io' }</p>
                    </div>
                </div>
                
                <div id="json" class="result-content">
                    <div class="loading">
                        <div class="loading-spinner"></div>
                        <p>正在加载原始数据...</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer">
        <p>© 2024 JitPack 查询工具 | 由浏览器插件提供支持</p>
    </div>
    </div>
    
    <!-- 返回顶部按钮 -->
    <button id="back-to-top" class="back-to-top" title="返回顶部">↑</button>
    
    <!-- 进度条 -->
    <div id="progress-bar" class="progress-bar"></div>
    
    <script>
        // 解析URL参数 - 增强跨浏览器兼容版本
        function getUrlParams() {
            const params = {};
            const queryString = window.location.search.substring(1);
            
            try {
                // 现代浏览器支持
                if (window.URLSearchParams) {
                    const searchParams = new URLSearchParams(queryString);
                    searchParams.forEach((value, key) => {
                        params[key] = value;
                    });
                } else {
                    // 兼容旧浏览器
                    const pairs = queryString.split('&');
                    for (let i = 0; i < pairs.length; i++) {
                        const pair = pairs[i].split('=');
                        if (pair.length === 2) {
                            params[decodeURIComponent(pair[0])] = decodeURIComponent(pair[1]);
                        }
                    }
                }
            } catch (error) {
                console.error('解析URL参数失败:', error);
            }
            
            return params;
        }
        
        // 显示URL参数信息
        function displayParams(params) {
            const paramsInfo = document.getElementById('params-info');
            const paramsList = document.getElementById('params-list');
            
            // 清除现有内容
            paramsList.innerHTML = '';
            
            // 如果有参数，显示参数信息
            if (Object.keys(params).length > 0) {
                paramsInfo.classList.add('active');
                
                // 按重要性排序显示参数
                const importantKeys = ['type', 'username', 'repo', 'groupId', 'artifactId', 'tag', 'version'];
                
                // 先显示重要参数
                importantKeys.forEach(key => {
                    if (params[key]) {
                        addParamItem(paramsList, key, params[key]);
                    }
                });
                
                // 再显示其他参数
                Object.keys(params).forEach(key => {
                    if (!importantKeys.includes(key) && params[key]) {
                        addParamItem(paramsList, key, params[key]);
                    }
                });
            }
        }
        
        // 添加参数项到DOM
        function addParamItem(container, key, value) {
            const paramItem = document.createElement('div');
            paramItem.className = 'param-item';
            
            const paramLabel = document.createElement('span');
            paramLabel.className = 'param-label';
            paramLabel.textContent = formatParamName(key) + ':';
            
            const paramValue = document.createElement('span');
            paramValue.className = 'param-value';
            paramValue.textContent = value;
            
            paramItem.appendChild(paramLabel);
            paramItem.appendChild(paramValue);
            container.appendChild(paramItem);
        }
        
        // 格式化参数名称
        function formatParamName(key) {
            const nameMap = {
                'type': '类型',
                'username': '用户名',
                'repo': '仓库名',
                'groupId': '组ID',
                'artifactId': '构件ID',
                'tag': '标签/分支',
                'version': '版本'
            };
            
            return nameMap[key] || key;
        }
        
        // 初始化页面，填充URL参数
        function initPage() {
            const params = getUrlParams();
            
            // 显示参数信息
            displayParams(params);
            
            // 获取表单元素
            const githubUrlInput = document.getElementById('github-url');
            const versionInput = document.getElementById('version');
            
            // 启用版本输入框
            versionInput.disabled = false;
            
            // 如果有GitHub参数，自动填充表单
            if (params.username && params.repo) {
                const githubUrl = `https://github.com/${params.username}/${params.repo}`;
                githubUrlInput.value = githubUrl;
                
                // 如果有标签或版本信息，也填充
                if (params.tag) {
                    versionInput.value = params.tag;
                } else if (params.version) {
                    versionInput.value = params.version;
                }
                
                // 自动查询
                setTimeout(queryInfo, 500); // 延迟执行，让用户有时间看到填充的内容
            }
            // 如果是JitPack参数，尝试转换为GitHub URL
            else if (params.type === 'jitpack' && params.groupId && params.artifactId) {
                if (params.groupId.startsWith('com.github.')) {
                    const username = params.groupId.replace('com.github.', '');
                    const githubUrl = `https://github.com/${username}/${params.artifactId}`;
                    githubUrlInput.value = githubUrl;
                    
                    // 如果有版本信息，也填充
                    if (params.version) {
                        versionInput.value = params.version;
                    }
                    
                    // 自动查询
                    setTimeout(queryInfo, 500);
                }
            }
        }
        
        // 解析GitHub URL获取用户名和仓库名 - 增强版
        function parseGitHubUrl(url) {
            // 支持多种格式：
            // 1. https://github.com/user/repo
            // 2. user/repo
            // 3. git@github.com:user/repo.git
            // 4. https://github.com/user/repo.git
            // 5. https://github.com/user/repo/tree/branch
            const patterns = [
                /github\.com\/([\w.-]+)\/([\w.-]+?)(?:\.git|\/|$)/i,
                /^([\w.-]+)\/([\w.-]+?)(?:\.git|$)/,
                /git@github\.com:([\w.-]+)\/([\w.-]+)\.git/i,
                /github\.com\/([\w.-]+)\/([\w.-]+)\.git/i
            ];
            
            for (const pattern of patterns) {
                const match = url.match(pattern);
                if (match) {
                    return {
                        username: match[1],
                        repo: match[2].replace(/\.git$/, '')
                    };
                }
            }
            
            return null;
        }
        
        // 显示加载状态 - 增强版
        function showLoading() {
            const contentElements = document.querySelectorAll('.result-content');
            contentElements.forEach(el => {
                if (el.id !== 'usage') { // 使用指南标签页不需要加载状态
                    el.innerHTML = `
                        <div class="loading">
                            <div class="loading-spinner"></div>
                            <p>正在连接 JitPack API...</p>
                            <p style="font-size: 12px; margin-top: 10px; opacity: 0.8;">如果是第一次查询该仓库，可能需要较长时间</p>
                        </div>
                    `;
                }
            });
        }
        
        // 更新加载进度
        function updateProgress(progress) {
            const progressBar = document.getElementById('progress-bar');
            progressBar.style.width = `${progress}%`;
        }
        
        // 重置进度条
        function resetProgress() {
            updateProgress(0);
        }
        
        // 显示错误信息 - 增强版
        function showError(message, details = '') {
            const elements = document.querySelectorAll('.result-content:not(#usage)');
            
            elements.forEach(el => {
                let detailsHtml = '';
                if (details) {
                    detailsHtml = `<div style="margin-top: 10px; font-size: 14px; opacity: 0.9; padding-left: 20px;">${details}</div>`;
                }
                
                el.innerHTML = `<div class="message error">
                    <strong>错误：</strong>${message}
                    ${detailsHtml}
                </div>`;
            });
        }
        
        // 显示成功信息
        function showSuccess(message, tabId = null) {
            const elements = tabId 
                ? [document.getElementById(tabId)] 
                : document.querySelectorAll('.result-content:not(#usage)');
            
            elements.forEach(el => {
                el.innerHTML = `<div class="message success">
                    <strong>成功：</strong>${message}
                </div>`;
            });
        }
        
        // 查询信息 - 增强跨浏览器兼容版本
        async function queryInfo() {
            const githubUrl = document.getElementById('github-url').value.trim();
            const version = document.getElementById('version').value.trim();
            
            if (!githubUrl) {
                showError('请输入GitHub仓库URL或路径');
                return;
            }
            
            const parsed = parseGitHubUrl(githubUrl);
            if (!parsed) {
                showError('无效的GitHub URL或路径格式');
                return;
            }
            
            showLoading();
            
            try {
                // 调用远程服务器上的PHP代理脚本获取JitPack API数据
                const proxyUrl = 'https://yfcserver.top/test/jitpack-proxy.php';
                let fullUrl = `${proxyUrl}?username=${encodeURIComponent(parsed.username)}&repo=${encodeURIComponent(parsed.repo)}`;
                
                // 如果指定了版本，也传递版本参数
                if (version) {
                    fullUrl += `&version=${encodeURIComponent(version)}`;
                }
                
                // 获取用户输入的GitHub Token（如果有）
                const token = document.getElementById('github-token')?.value?.trim() || '';
                if (token) {
                    fullUrl += `&token=${encodeURIComponent(token)}`;
                }
                
                // 增强的跨浏览器兼容fetch实现
                let data;
                
                // 开始时显示20%进度
                updateProgress(20);
                
                if (window.fetch) {
                    // 现代浏览器
                    updateProgress(30);
                    
                    const response = await fetch(fullUrl, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin' // 确保包含cookie
                    });
                    
                    updateProgress(60);
                    
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    updateProgress(80);
                    data = await response.json();
                    updateProgress(90);
                } else {
                    // 兼容IE等旧浏览器
                    data = await new Promise((resolve, reject) => {
                        const xhr = new XMLHttpRequest();
                        xhr.open('GET', fullUrl, true);
                        xhr.setRequestHeader('Accept', 'application/json');
                        xhr.withCredentials = true; // 包含cookie
                        
                        xhr.onprogress = function(event) {
                            if (event.lengthComputable) {
                                const progress = 30 + (event.loaded / event.total) * 50; // 30-80% 范围
                                updateProgress(Math.min(progress, 80));
                            }
                        };
                        
                        xhr.onload = function() {
                            updateProgress(80);
                            if (xhr.status >= 200 && xhr.status < 300) {
                                try {
                                    const parsedData = JSON.parse(xhr.responseText);
                                    updateProgress(90);
                                    resolve(parsedData);
                                } catch (e) {
                                    reject(new Error('解析JSON失败'));
                                }
                            } else {
                                reject(new Error(`HTTP error! status: ${xhr.status}`));
                            }
                        };
                        
                        xhr.onerror = function() {
                            reject(new Error('网络请求失败'));
                        };
                        
                        xhr.send();
                    });
                }
                
                // 更新各个标签页内容
                updateProgress(95);
                updateBuildInfo(data);
                updateDependencyInfo(parsed.username, parsed.repo, version);
                updateJsonData(data);
                updateUsageGuide(parsed.username, parsed.repo, version);
                updateProgress(100);
                
                // 完成后延迟重置进度条
                setTimeout(resetProgress, 500);
                
            } catch (error) {
                console.error('查询错误:', error);
                resetProgress();
                
                // 根据不同错误类型提供更友好的错误信息和解决建议
                let errorMessage;
                let details;
                
                if (error.message.includes('HTTP error')) {
                    if (error.message.includes('404')) {
                        errorMessage = '未找到该仓库的构建信息';
                        details = '该仓库可能尚未在JitPack上构建，或者仓库路径不正确。您可以访问JitPack官网手动触发构建。';
                    } else if (error.message.includes('429')) {
                        errorMessage = '请求过于频繁';
                        details = '请稍后再试，或者检查您的代码是否存在无限循环请求。';
                    } else {
                        errorMessage = '服务器连接失败';
                        details = '请检查网络连接，确认JitPack服务是否正常，或稍后重试。';
                    }
                } else if (error.message.includes('解析JSON')) {
                    errorMessage = '数据解析错误';
                    details = '服务器返回的格式可能有误，请稍后重试或联系管理员。';
                } else if (error.message.includes('网络请求')) {
                    errorMessage = '网络请求失败';
                    details = '请检查您的网络连接是否正常，以及防火墙设置。';
                } else {
                    errorMessage = '查询失败';
                    details = error.message;
                }
                
                showError(`${errorMessage}`, details);
            }
        }
        
        // 更新构建信息标签页
        function updateBuildInfo(data) {
            const buildInfoEl = document.getElementById('build-info');
            
            if (!data) {
                showError('未获取到数据', 'build-info');
                return;
            }
            
            if (!data.builds || (typeof data.builds !== 'object' && !Array.isArray(data.builds))) {
                buildInfoEl.innerHTML = `
                    <h3>构建信息</h3>
                    <div class="message info">
                        <p>未找到构建信息。这可能是因为：</p>
                        <ul style="margin-top: 10px; padding-left: 20px;">
                            <li>该仓库尚未在JitPack上构建</li>
                            <li>仓库路径不正确</li>
                            <li>JitPack API暂时不可用</li>
                        </ul>
                    </div>
                `;
                return;
            }
            
            let html = '<h3>构建信息</h3>';
            let builds = [];
            
            // 处理不同格式的builds数据
            if (Array.isArray(data.builds)) {
                // 数组格式（原代码期望的格式）
                builds = data.builds;
            } else if (typeof data.builds === 'object') {
                // 对象格式（API返回的实际格式）
                // 遍历嵌套对象结构提取构建信息
                try {
                    // 假设格式为: { groupId: { repo: { version: status } } }
                    for (const groupId in data.builds) {
                        if (data.builds.hasOwnProperty(groupId)) {
                            const repoObj = data.builds[groupId];
                            for (const repo in repoObj) {
                                if (repoObj.hasOwnProperty(repo)) {
                                    const versionObj = repoObj[repo];
                                    for (const version in versionObj) {
                                        if (versionObj.hasOwnProperty(version)) {
                                            builds.push({
                                                version: version,
                                                status: versionObj[version] === 'ok' ? 'success' : 'error',
                                                createdAt: '未知',
                                                build: '-'
                                            });
                                        }
                                    }
                                }
                            }
                        }
                    }
                } catch (e) {
                    console.error('处理builds对象时出错:', e);
                }
            }
            
            // 如果没有构建信息
            if (builds.length === 0) {
                buildInfoEl.innerHTML = `
                    <h3>构建信息</h3>
                    <div class="message info">
                        <p>未找到可用的构建信息。</p>
                    </div>
                `;
                return;
            }
            
            // 显示最新的几个构建
            const latestBuilds = builds.slice(0, 5);
            
            latestBuilds.forEach(build => {
                const statusClass = build.status === 'success' ? 'success' : 'error';
                const statusText = build.status === 'success' ? '成功' : '失败';
                const version = build.version || 'master-SNAPSHOT';
                const createdAt = build.created ? new Date(build.created).toLocaleString() : '未知';
                const buildId = build.build || '-';
                
                html += `
                    <div class="build-card ${statusClass}">
                        <h4>版本: ${version}</h4>
                        <p><strong>状态:</strong> ${statusText}</p>
                        <p><strong>构建时间:</strong> ${createdAt}</p>
                        <p><strong>构建ID:</strong> ${buildId}</p>
                    </div>
                `;
            });
            
            // 如果构建记录超过5条，显示查看更多提示
            if (builds.length > 5) {
                html += `
                    <div class="message info">
                        <p>显示最新的 ${latestBuilds.length} 条构建记录，共 ${builds.length} 条。</p>
                    </div>
                `;
            }
            
            buildInfoEl.innerHTML = html;
        }
        
        // 更新依赖配置标签页
        function updateDependencyInfo(username, repo, version = '') {
            const dependencyEl = document.getElementById('dependency');
            
            const groupId = `com.github.${username}`;
            const artifactId = repo;
            // 如果没有指定版本，默认使用master-SNAPSHOT
            const dependencyVersion = version || 'master-SNAPSHOT';
            
            // Maven配置
            const mavenXml = `<dependency>
    <groupId>${groupId}</groupId>
    <artifactId>${artifactId}</artifactId>
    <version>${dependencyVersion}</version>
</dependency>`;
            
            // Maven仓库配置
            const mavenRepoXml = `<repositories>
    <repository>
        <id>jitpack.io</id>
        <url>https://jitpack.io</url>
    </repository>
</repositories>`;
            
            // Gradle Groovy配置
            const gradleGroovy = `implementation '${groupId}:${artifactId}:${dependencyVersion}'`;
            const gradleGroovyRepo = `repositories {
    maven { url 'https://jitpack.io' }
}`;
            
            // Gradle Kotlin配置
            const gradleKotlin = `implementation("${groupId}:${artifactId}:${dependencyVersion}")`;
            const gradleKotlinRepo = `repositories {
    maven(url = "https://jitpack.io")
}`;
            
            dependencyEl.innerHTML = `
                <h3>依赖配置</h3>
                
                <div class="dependency-block">
                    <h4>Maven 依赖</h4>
                    <pre>${mavenXml}</pre>
                </div>
                
                <div class="dependency-block">
                    <h4>Maven 仓库配置</h4>
                    <pre>${mavenRepoXml}</pre>
                </div>
                
                <div class="dependency-block">
                    <h4>Gradle (Groovy DSL) 依赖</h4>
                    <pre>${gradleGroovy}</pre>
                </div>
                
                <div class="dependency-block">
                    <h4>Gradle (Groovy DSL) 仓库配置</h4>
                    <pre>${gradleGroovyRepo}</pre>
                </div>
                
                <div class="dependency-block">
                    <h4>Gradle (Kotlin DSL) 依赖</h4>
                    <pre>${gradleKotlin}</pre>
                </div>
                
                <div class="dependency-block">
                    <h4>Gradle (Kotlin DSL) 仓库配置</h4>
                    <pre>${gradleKotlinRepo}</pre>
                </div>
                
                <div class="message info">
                    <p><strong>提示：</strong>请确保在您的项目中添加了JitPack仓库配置，否则可能无法下载依赖。</p>
                </div>
            `;
        }
        
        // 更新使用指南标签页
        function updateUsageGuide(username, repo, version = '') {
            const usageEl = document.getElementById('usage');
            
            const groupId = `com.github.${username}`;
            const artifactId = repo;
            const dependencyVersion = version || 'master-SNAPSHOT';
            
            usageEl.innerHTML = `
                <h3>使用指南</h3>
                
                <div class="message info">
                    <p>以下是如何在您的项目中使用 <strong>${groupId}:${artifactId}:${dependencyVersion}</strong> 的步骤：</p>
                </div>
                
                <div class="dependency-block">
                    <h4>Maven 项目</h4>
                    <ol style="margin-top: 10px; padding-left: 25px;">
                        <li>将依赖添加到您的 pom.xml 文件中</li>
                        <li>确保在 repositories 部分添加了 JitPack 仓库配置</li>
                        <li>运行 <code>mvn clean install</code> 下载依赖</li>
                    </ol>
                </div>
                
                <div class="dependency-block">
                    <h4>Gradle 项目</h4>
                    <ol style="margin-top: 10px; padding-left: 25px;">
                        <li>将依赖添加到您的 build.gradle 或 build.gradle.kts 文件中</li>
                        <li>在 repositories 部分添加 <code>maven { url 'https://jitpack.io' }</code></li>
                        <li>运行 <code>./gradlew build</code> 下载依赖</li>
                    </ol>
                </div>
                
                <div class="message success">
                    <p><strong>注意：</strong>如果是第一次使用此依赖，JitPack 会自动构建项目，这可能需要一些时间。</p>
                </div>
            `;
        }
        
        // 更新原始JSON数据标签页
        function updateJsonData(data) {
            const jsonEl = document.getElementById('json');
            
            if (!data) {
                showError('未获取到数据', 'json');
                return;
            }
            
            jsonEl.innerHTML = `
                <h3>原始数据</h3>
                <pre>${JSON.stringify(data, null, 2)}</pre>
                <div class="message info">
                    <p>这是从 JitPack API 获取的原始数据。</p>
                </div>
            `;
        }
        
        // 标签切换功能
        function setupTabSwitching() {
            const tabs = document.querySelectorAll('.result-tab');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    // 移除所有活动状态
                    tabs.forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.result-content').forEach(c => c.classList.remove('active'));
                    
                    // 添加当前活动状态
                    tab.classList.add('active');
                    const tabId = tab.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });
        }
        
        // 复制到剪贴板功能 - 跨浏览器兼容
        function copyToClipboard(text) {
            if (navigator.clipboard && window.isSecureContext) {
                // 现代浏览器支持
                return navigator.clipboard.writeText(text);
            } else {
                // 兼容旧浏览器
                const textArea = document.createElement('textarea');
                textArea.value = text;
                textArea.style.position = 'fixed';
                textArea.style.left = '-999999px';
                textArea.style.top = '-999999px';
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                
                return new Promise((resolve, reject) => {
                    try {
                        const successful = document.execCommand('copy');
                        successful ? resolve() : reject(new Error('复制失败'));
                    } catch (error) {
                        reject(error);
                    } finally {
                        document.body.removeChild(textArea);
                    }
                });
            }
        }
        
        // 为代码块添加复制按钮
        function addCopyButtons() {
            const preElements = document.querySelectorAll('pre');
            
            preElements.forEach(pre => {
                // 如果已经有复制按钮，不再添加
                if (pre.parentNode.querySelector('.copy-btn')) return;
                
                const copyBtn = document.createElement('button');
                copyBtn.className = 'btn btn-secondary';
                copyBtn.style.position = 'absolute';
                top = '10px';
                right = '10px';
                padding = '5px 10px';
                fontSize = '12px';
                minWidth = 'auto';
                copyBtn.textContent = '复制';
                
                // 创建包装div
                const wrapper = document.createElement('div');
                wrapper.style.position = 'relative';
                
                // 重新排列元素
                pre.parentNode.insertBefore(wrapper, pre);
                wrapper.appendChild(pre);
                wrapper.appendChild(copyBtn);
                
                // 添加点击事件
                copyBtn.addEventListener('click', async () => {
                    try {
                        await copyToClipboard(pre.textContent);
                        const originalText = copyBtn.textContent;
                        copyBtn.textContent = '已复制!';
                        copyBtn.classList.add('btn-primary');
                        copyBtn.classList.remove('btn-secondary');
                        
                        setTimeout(() => {
                            copyBtn.textContent = originalText;
                            copyBtn.classList.add('btn-secondary');
                            copyBtn.classList.remove('btn-primary');
                        }, 2000);
                    } catch (error) {
                        console.error('复制失败:', error);
                        copyBtn.textContent = '复制失败';
                    }
                });
            });
        }
        
        // 绑定事件
        function bindEvents() {
            document.getElementById('query-btn').addEventListener('click', queryInfo);
            document.getElementById('clear-btn').addEventListener('click', () => {
                document.getElementById('github-url').value = '';
                document.getElementById('version').value = '';
                
                // 重置结果区域
                document.querySelectorAll('.result-content').forEach(el => {
                    if (el.id === 'usage') {
                        // 使用指南区域保持不变
                        return;
                    }
                    el.innerHTML = `
                        <div class="loading">
                            <div class="loading-spinner"></div>
                            <p>请输入GitHub仓库信息并点击查询...</p>
                        </div>
                    `;
                });
                
                // 隐藏参数信息
                document.getElementById('params-info').classList.remove('active');
            });
            
            // 按Enter键触发查询
            document.getElementById('github-url').addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    queryInfo();
                }
            });
            
            document.getElementById('version').addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    queryInfo();
                }
            });
            
            // 监听标签页切换，添加复制按钮
            document.querySelectorAll('.result-tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    setTimeout(addCopyButtons, 100); // 延迟执行，确保内容已更新
                });
            });
        }
        
        // 返回顶部功能
        function setupBackToTop() {
            const backToTopBtn = document.getElementById('back-to-top');
            
            // 监听滚动事件
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    backToTopBtn.classList.add('visible');
                } else {
                    backToTopBtn.classList.remove('visible');
                }
            });
            
            // 点击返回顶部
            backToTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
        
        // 表单验证增强
        function enhanceFormValidation() {
            const githubUrlInput = document.getElementById('github-url');
            
            githubUrlInput.addEventListener('input', () => {
                const value = githubUrlInput.value.trim();
                
                // 如果输入了内容，尝试预验证格式
                if (value && !parseGitHubUrl(value)) {
                    githubUrlInput.style.borderColor = '#dc3545';
                } else {
                    githubUrlInput.style.borderColor = '';
                }
            });
        }
        
        // 初始化
        function init() {
            initPage();
            setupTabSwitching();
            bindEvents();
            setupBackToTop();
            enhanceFormValidation();
            
            // 为使用指南添加复制按钮
            setTimeout(addCopyButtons, 300);
        }
        
        // 页面加载完成后初始化 - 确保跨浏览器兼容
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            // 页面已经加载完成
            init();
        }
        
        // 窗口聚焦时重新检查URL参数（适用于浏览器插件跳转）
        window.addEventListener('focus', () => {
            // 检查URL是否有变化
            const currentParams = getUrlParams();
            if (Object.keys(currentParams).length > 0) {
                // 可以在这里添加逻辑来检测参数变化
            }
        });
    </script>
</body>
</html>