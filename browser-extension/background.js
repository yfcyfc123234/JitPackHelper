// 跨浏览器兼容层
const browserAPI = typeof browser !== 'undefined' ? browser : chrome;

// 当扩展安装或更新时创建右键菜单项
browserAPI.runtime.onInstalled.addListener(() => {
  // 创建右键菜单
browserAPI.contextMenus.create({
    id: 'jitpack-query',
    title: '使用JitPack查询',
    contexts: ['page'],
    documentUrlPatterns: ['*://*/*']
  });
});

// 每次扩展启动时也确保菜单创建
browserAPI.runtime.onStartup.addListener(() => {
  // 先尝试移除旧菜单，避免重复
  try {
    browserAPI.contextMenus.remove('jitpack-query');
  } catch (e) {
    // 忽略菜单不存在的错误
  }
  
  // 重新创建菜单
  browserAPI.contextMenus.create({
    id: 'jitpack-query',
    title: '使用JitPack查询',
    contexts: ['page'],
    documentUrlPatterns: ['*://*/*']
  });
});

// 监听右键菜单点击事件
browserAPI.contextMenus.onClicked.addListener((info, tab) => {
  if (info.menuItemId === 'jitpack-query' && tab) {
    try {
      console.log('[插件调试] 右键菜单被点击，当前标签页:', tab.url);
      
      // 获取当前页面URL
      const url = tab.url;
      let params = {};
      
      // 检测是否为GitHub页面并提取仓库信息
      if (url.includes('github.com')) {
        console.log('[插件调试] 检测到GitHub页面:', url);
        
        // 提取GitHub仓库信息的增强函数
        function extractGitHubInfo(url) {
          // 支持多种GitHub URL格式
          const patterns = [
            // 标准格式: github.com/username/repo
            { regex: /github\.com\/([\w.-]+)\/([\w.-]+)/i, type: 'standard' },
            // SSH克隆格式: git@github.com:username/repo.git
            { regex: /git@github\.com:([\w.-]+)\/([\w.-]+)\.git/i, type: 'ssh' },
            // HTTPS克隆格式: https://github.com/username/repo.git
            { regex: /github\.com\/([\w.-]+)\/([\w.-]+)\.git/i, type: 'https_clone' },
            // 带协议的完整URL
            { regex: /https?:\/\/github\.com\/([\w.-]+)\/([\w.-]+)/i, type: 'full_url' },
            // gist格式
            { regex: /github\.com\/gist\/([\w.-]+)/i, type: 'gist' }
          ];
          
          for (const pattern of patterns) {
            const match = url.match(pattern.regex);
            if (match) {
              return {
                username: match[1],
                repo: match[2] || 'gist-'+match[1].split('/')[0],
                type: pattern.type
              };
            }
          }
          return null;
        }
        
        const githubInfo = extractGitHubInfo(url);
        
        if (githubInfo) {
          const { username, repo: rawRepo } = githubInfo;
          // 清理仓库名
          let repo = rawRepo.replace(/\.git$/, '');
          
          // 提取标签、分支或提交哈希
          let tag = '';
          
          // 从URL路径提取tree或blob引用
          const refPathRegex = /\/(tree|blob)\/([\w.-]+)/;
          const refPathMatch = url.match(refPathRegex);
          if (refPathMatch) {
            tag = refPathMatch[2];
            console.log('[插件调试] 从路径提取标签/分支:', tag);
          }
          
          // 从查询参数提取ref（如果URL中包含?ref=xxx）
          const refQueryRegex = /[?&]ref=([^&]+)/;
          const refQueryMatch = url.match(refQueryRegex);
          if (refQueryMatch) {
            tag = refQueryMatch[1];
            console.log('[插件调试] 从查询参数提取标签/分支:', tag);
          }
          
          // 提取release标签
          const releaseRegex = /\/releases\/tag\/([^/]+)/;
          const releaseMatch = url.match(releaseRegex);
          if (releaseMatch) {
            tag = releaseMatch[1];
            console.log('[插件调试] 从releases路径提取标签:', tag);
          }
          
          params = {
            type: 'github',
            username: username,
            repo: repo,
            groupId: `com.github.${username}`,
            artifactId: repo,
            tag: decodeURIComponent(tag) || ''
          };
          
          console.log('[插件调试] GitHub参数提取成功:', params);
        } else {
          console.log('[插件调试] 无法从GitHub URL提取仓库信息');
        }
      }
      // 检测是否为JitPack页面并提取信息
      else if (url.includes('jitpack.io')) {
        console.log('[插件调试] 检测到JitPack页面:', url);
        
        // 提取JitPack信息的增强函数
        function extractJitPackInfo(url) {
          // 支持多种JitPack URL格式
          const patterns = [
            // 格式1: jitpack.io/#/groupId/artifactId
            { regex: /jitpack\.io\/#\/([^\/]+)\/([^\/]+)/i, type: 'hash_format' },
            // 格式2: jitpack.io/groupId/artifactId
            { regex: /jitpack\.io\/([^\/\?#]+)\/([^\/\?#]+)/i, type: 'direct_format' },
            // 格式3: jitpack.io/p/groupId/artifactId
            { regex: /jitpack\.io\/p\/([^\/]+)\/([^\/]+)/i, type: 'p_format' },
            // 格式4: 带协议的完整URL
            { regex: /https?:\/\/jitpack\.io\/([^\/\?#]+)\/([^\/\?#]+)/i, type: 'full_url' },
            // 格式5: releases页面
            { regex: /jitpack\.io\/([^\/\?#]+)\/([^\/\?#]+)\/(releases|versions)/i, type: 'releases' }
          ];
          
          for (const pattern of patterns) {
            const match = url.match(pattern.regex);
            if (match) {
              return {
                groupId: match[1],
                artifactId: match[2],
                type: pattern.type
              };
            }
          }
          return null;
        }
        
        const jitpackInfo = extractJitPackInfo(url);
        
        if (jitpackInfo) {
          let { groupId, artifactId } = jitpackInfo;
          
          // 全面清理artifactId中的非必要部分
          artifactId = artifactId.split('#')[0];  // 移除URL哈希部分
          artifactId = artifactId.split('?')[0];  // 移除URL查询参数部分
          artifactId = artifactId.split('@')[0];  // 移除可能的版本标记
          artifactId = artifactId.trim();
          
          // 提取可能的版本信息
          let version = '';
          
          // 尝试多种版本格式匹配
          const versionPatterns = [
            // 直接的版本号或标签
            { regex: /\/(latest|master|main|\d+\.\d+\.\d+(?:-[\w.-]+)?)/i, type: 'direct' },
            // 从URL哈希中提取
            { regex: /#(latest|master|main|\d+\.\d+\.\d+(?:-[\w.-]+)?)/i, type: 'hash' },
            // 从查询参数中提取
            { regex: /[?&]v=([^&]+)/i, type: 'query' },
            // 从URL路径中提取完整版本
            { regex: /\/([^\/]+\/[^\/]+)/i, type: 'full_version' }
          ];
          
          for (const pattern of versionPatterns) {
            const match = url.match(pattern.regex);
            if (match) {
              version = match[1];
              console.log(`[插件调试] 提取到版本信息 (${pattern.type}):`, version);
              break;
            }
          }
          
          params = {
            type: 'jitpack',
            groupId: groupId,
            artifactId: artifactId,
            version: version || ''
          };
          
          // 如果是GitHub格式的groupId，提取username和repo
          if (groupId.startsWith('com.github.')) {
            const username = groupId.replace('com.github.', '');
            params.username = username;
            params.repo = artifactId;
            console.log('[插件调试] 从JitPack URL提取GitHub信息:', { username, repo: artifactId });
          }
          
          console.log('[插件调试] JitPack参数提取成功:', params);
        } else {
          console.log('[插件调试] 无法从JitPack URL提取信息');
        }
      } else {
        console.log('[插件调试] 非GitHub或JitPack页面，无参数传递');
      }
      
      // 构建目标URL（指向远程服务器上的PHP页面）
      const baseUrl = 'https://yfcserver.top/test/jitpack-query.php';
      let targetUrl = baseUrl;
      
      // 如果有参数，将其转换为URL查询字符串
      if (Object.keys(params).length > 0) {
        try {
          // 确保参数正确编码，特别是对于包含特殊字符的仓库名
          const queryString = Object.entries(params)
            .map(([key, value]) => {
              const encodedKey = encodeURIComponent(key);
              const encodedValue = encodeURIComponent(value);
              return `${encodedKey}=${encodedValue}`;
            })
            .join('&');
          
          targetUrl += `?${queryString}`;
          console.log('[插件调试] 构建完整目标URL:', targetUrl);
        } catch (error) {
          console.error('[插件调试] 参数序列化失败:', error);
          // 出错时使用不带参数的URL，确保功能不会完全中断
        }
      } else {
        console.log('[插件调试] 打开无参数查询页面:', targetUrl);
      }
      
      // 打开新标签页
      try {
        browserAPI.tabs.create({
          url: targetUrl,
          active: true
        }, function(newTab) {
          console.log('[插件调试] 已打开新标签页:', newTab ? newTab.id : '未知ID');
        });
      } catch (error) {
        console.error('[插件调试] 无法打开新标签页:', error);
      }
    } catch (error) {
      console.error('[插件调试] JitPack查询错误:', error);
    }
  }
});

// 支持点击扩展图标也能打开查询页面
// 处理扩展图标点击事件 - 兼容不同浏览器API版本
const handleActionClick = (tab) => {
  if (tab) {
    // 创建一个模拟的点击事件对象
    const mockClickInfo = { menuItemId: 'jitpack-query' };
    
    // 直接调用处理右键点击的函数逻辑
    // 由于无法直接触发contextMenus.onClicked事件，这里复制核心逻辑
    try {
      // 获取当前页面URL
      const url = tab.url;
      let params = {};
      
      // 检测是否为GitHub页面并提取仓库信息
      if (url.includes('github.com')) {
        console.log('[插件调试] 图标点击 - 检测到GitHub页面');
        
        // 提取GitHub仓库信息的增强函数
        function extractGitHubInfo(url) {
          // 支持多种GitHub URL格式
          const patterns = [
            // 标准格式: github.com/username/repo
            { regex: /github\.com\/([\w.-]+)\/([\w.-]+)(?:\.git)?/i, type: 'standard' },
            // SSH克隆格式: git@github.com:username/repo.git
            { regex: /git@github\.com:([\w.-]+)\/([\w.-]+)\.git/i, type: 'ssh' },
            // HTTPS克隆格式: https://github.com/username/repo.git
            { regex: /github\.com\/([\w.-]+)\/([\w.-]+)\.git/i, type: 'https_clone' },
            // 带协议的完整URL
            { regex: /https?:\/\/github\.com\/([\w.-]+)\/([\w.-]+)/i, type: 'full_url' },
            // gist格式
            { regex: /github\.com\/gist\/([\w.-]+)/i, type: 'gist' }
          ];
          
          for (const pattern of patterns) {
            const match = url.match(pattern.regex);
            if (match) {
              return {
                username: match[1],
                repo: match[2] || 'gist-'+match[1].split('/')[0],
                type: pattern.type
              };
            }
          }
          return null;
        }
        
        const githubInfo = extractGitHubInfo(url);
        
        if (githubInfo) {
          const { username, repo: rawRepo } = githubInfo;
          let repo = rawRepo.replace(/\.git$/, '');
          
          // 提取标签、分支或提交哈希
          let tagOrBranch = '';
          
          // 从URL路径提取tree或blob引用
          const refPathRegex = /\/(tree|blob)\/([\w.-]+)/;
          const refPathMatch = url.match(refPathRegex);
          if (refPathMatch) {
            tagOrBranch = refPathMatch[2];
            console.log('[插件调试] 图标点击 - 从路径提取标签/分支:', tagOrBranch);
          }
          
          // 从查询参数提取ref
          const refQueryRegex = /[?&]ref=([^&]+)/;
          const refQueryMatch = url.match(refQueryRegex);
          if (refQueryMatch) {
            tagOrBranch = refQueryMatch[1];
            console.log('[插件调试] 图标点击 - 从查询参数提取标签/分支:', tagOrBranch);
          }
          
          // 提取release标签
          const releaseRegex = /\/releases\/tag\/([^/]+)/;
          const releaseMatch = url.match(releaseRegex);
          if (releaseMatch) {
            tagOrBranch = releaseMatch[1];
            console.log('[插件调试] 图标点击 - 从releases路径提取标签:', tagOrBranch);
          }
          
          params = {
            type: 'github',
            username: username,
            repo: repo,
            tag: tagOrBranch || ''
          };
          
          console.log('[插件调试] 图标点击 - GitHub参数提取成功:', params);
        }
      }
      // 检测是否为JitPack页面并提取信息
      else if (url.includes('jitpack.io')) {
        console.log('[插件调试] 图标点击 - 检测到JitPack页面');
        
        // 提取JitPack信息的增强函数
        function extractJitPackInfo(url) {
          // 支持多种JitPack URL格式
          const patterns = [
            // 格式1: jitpack.io/#/groupId/artifactId
            { regex: /jitpack\.io\/#\/([^\/]+)\/([^\/]+)/i, type: 'hash_format' },
            // 格式2: jitpack.io/groupId/artifactId
            { regex: /jitpack\.io\/([^\/\?#]+)\/([^\/\?#]+)/i, type: 'direct_format' },
            // 格式3: jitpack.io/p/groupId/artifactId
            { regex: /jitpack\.io\/p\/([^\/]+)\/([^\/]+)/i, type: 'p_format' },
            // 格式4: 带协议的完整URL
            { regex: /https?:\/\/jitpack\.io\/([^\/\?#]+)\/([^\/\?#]+)/i, type: 'full_url' },
            // 格式5: releases页面
            { regex: /jitpack\.io\/([^\/\?#]+)\/([^\/\?#]+)\/(releases|versions)/i, type: 'releases' }
          ];
          
          for (const pattern of patterns) {
            const match = url.match(pattern.regex);
            if (match) {
              return {
                groupId: match[1],
                artifactId: match[2],
                type: pattern.type
              };
            }
          }
          return null;
        }
        
        const jitpackInfo = extractJitPackInfo(url);
        
        if (jitpackInfo) {
          let { groupId, artifactId } = jitpackInfo;
          
          // 清理artifactId中的非必要部分
          artifactId = artifactId.split('#')[0];  // 移除URL哈希部分
          artifactId = artifactId.split('?')[0];  // 移除URL查询参数部分
          artifactId = artifactId.split('@')[0];  // 移除可能的版本标记
          artifactId = artifactId.trim();
          
          // 提取可能的版本信息
          let version = '';
          
          // 尝试多种版本格式匹配
          const versionPatterns = [
            // 直接的版本号或标签
            { regex: /\/(latest|master|main|\d+\.\d+\.\d+(?:-[\w.-]+)?)/i, type: 'direct' },
            // 从URL哈希中提取
            { regex: /#(latest|master|main|\d+\.\d+\.\d+(?:-[\w.-]+)?)/i, type: 'hash' },
            // 从查询参数中提取
            { regex: /[?&]v=([^&]+)/i, type: 'query' }
          ];
          
          for (const pattern of versionPatterns) {
            const match = url.match(pattern.regex);
            if (match) {
              version = match[1];
              console.log(`[插件调试] 图标点击 - 提取到版本信息 (${pattern.type}):`, version);
              break;
            }
          }
          
          params = {
            type: 'jitpack',
            groupId: groupId,
            artifactId: artifactId,
            version: version || ''
          };
          
          // 如果是GitHub格式的groupId，提取username和repo
          if (groupId.startsWith('com.github.')) {
            const username = groupId.replace('com.github.', '');
            params.username = username;
            params.repo = artifactId;
            console.log('[插件调试] 图标点击 - 从JitPack URL提取GitHub信息:', { username, repo: artifactId });
          }
          
          console.log('[插件调试] 图标点击 - JitPack参数提取成功:', params);
        }
      }
      
      // 构建目标URL（指向远程服务器上的PHP页面）
      const baseUrl = 'https://yfcserver.top/test/jitpack-query.php';
      let targetUrl = baseUrl;
      
      // 如果有参数，将其转换为URL查询字符串
      if (Object.keys(params).length > 0) {
        const queryString = Object.entries(params)
          .map(([key, value]) => `${encodeURIComponent(key)}=${encodeURIComponent(value)}`)
          .join('&');
        
        targetUrl += `?${queryString}`;
      }
      
      // 打开新标签页
      browserAPI.tabs.create({
        url: targetUrl,
        active: true
      });
    } catch (error) {
      console.error('[插件调试] 图标点击处理错误:', error);
    }
  }
};

// 注册图标点击事件 - 兼容不同浏览器
if (browserAPI.browserAction) {
  // 旧版API
  browserAPI.browserAction.onClicked.addListener(handleActionClick);
} else if (browserAPI.action) {
  // Chrome 90+ / 新版Firefox使用action API
  browserAPI.action.onClicked.addListener(handleActionClick);
}