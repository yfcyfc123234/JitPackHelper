<?php
/**
 * JitPack API 代理脚本
 * 用于解决浏览器跨域问题，提供对JitPack API的访问
 */

// 设置允许的来源（在生产环境中应该设置具体的域名）
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// 错误处理函数 - 确保返回纯JSON
function handleError($message, $code = 400) {
    // 启用输出缓冲，确保只返回JSON内容
    ob_start();
    
    // 设置HTTP状态码
    http_response_code($code);
    
    // 输出JSON响应
    echo json_encode([
        'error' => $message,
        'code' => $code
    ]);
    
    // 确保输出缓冲区内容被发送
    ob_end_flush();
    
    // 终止脚本执行
    exit;
}

// 验证输入参数
if (!isset($_GET['username']) || !isset($_GET['repo'])) {
    handleError('缺少必要参数: username 和 repo');
}

$username = trim($_GET['username']);
$repo = trim($_GET['repo']);

if (empty($username) || empty($repo)) {
    handleError('参数不能为空');
}

// 构建JitPack API URL
// API文档: https://jitpack.io/docs/API/
$apiUrl = "https://jitpack.io/api/builds/com.github.{$username}/{$repo}";

// 设置cURL选项
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, false);

// 设置超时时间
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);

// 设置User-Agent，模拟浏览器请求
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');

// 添加认证支持，处理401错误
// 支持通过GET参数传递GitHub Token
$token = isset($_GET['token']) ? trim($_GET['token']) : '';
if (!empty($token)) {
    // 使用GitHub Token进行认证
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: token ' . $token
    ]);
}

// 执行请求
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);

// 关闭cURL资源
curl_close($ch);

// 处理cURL错误
if ($error) {
    handleError('请求JitPack API失败: ' . $error, 500);
}

// 检查HTTP状态码
if ($httpCode != 200) {
    // 处理特定的HTTP错误码
    switch ($httpCode) {
        case 404:
            handleError('未找到该仓库的构建信息，请确保仓库存在且已在JitPack上构建', 404);
        case 429:
            handleError('请求过于频繁，请稍后再试', 429);
        default:
            handleError("JitPack API返回错误状态码: {$httpCode}", $httpCode);
    }
}

// 尝试解析JSON响应
try {
    $data = json_decode($response, true);
    
    // 验证JSON解析是否成功
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('解析JitPack API响应失败: ' . json_last_error_msg());
    }
    
    // 增强返回的数据
    $enhancedData = [
        'username' => $username,
        'repo' => $repo,
        'groupId' => "com.github.{$username}",
        'artifactId' => $repo,
        'builds' => is_array($data) ? $data : [],
        'apiUrl' => $apiUrl,
        'timestamp' => date('c'),
        'version' => '1.0.0'
    ];
    
    // 添加一些统计信息
    if (!empty($enhancedData['builds'])) {
        $enhancedData['stats'] = [
            'totalBuilds' => count($enhancedData['builds']),
            'successfulBuilds' => count(array_filter($enhancedData['builds'], function($build) {
                return isset($build['status']) && $build['status'] === 'success';
            })),
            'latestBuild' => $enhancedData['builds'][0] ?? null
        ];
    }
    
    // 返回增强后的JSON数据 - 确保返回纯JSON
    ob_start();
    echo json_encode($enhancedData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    ob_end_flush();
    
} catch (Exception $e) {
    handleError($e->getMessage(), 500);
}

// 记录访问日志（可选） - 修复版本，避免open_basedir限制错误
function logAccess($username, $repo, $success, $error = '') {
    // 方案1：使用系统临时目录（如果允许）
    $logFile = sys_get_temp_dir() . '/jitpack-proxy.log';
    
    // 方案2：禁用文件日志，使用error_log（系统日志）
    $logEntry = [
        'timestamp' => date('c'),
        'username' => $username,
        'repo' => $repo,
        'success' => $success,
        'error' => $error,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
    ];
    
    // 尝试使用error_log而不是file_put_contents，避免路径限制问题
    error_log(json_encode($logEntry));
    
    // 仅在有写入权限的情况下尝试写入文件
    if (is_writable(dirname($logFile))) {
        @file_put_contents(
            $logFile, 
            json_encode($logEntry) . "\n", 
            FILE_APPEND
        );
    }
}

// 调用日志记录函数（在请求结束前）
register_shutdown_function(function() use ($username, $repo) {
    // 检查是否发生了错误
    $error = error_get_last();
    // 禁止输出错误信息，确保只返回纯JSON
    ob_start(); // 启动输出缓冲
    logAccess($username, $repo, !$error, $error ? $error['message'] : '');
    ob_end_clean(); // 清除并丢弃缓冲区内容
});
?>