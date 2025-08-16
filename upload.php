<?php
session_start();

// 强化Webshell检测正则（覆盖常见非混淆攻击）
$webshell_patterns = [
    // 基础PHP标签检测（含短标签和ASP风格）
    '/<(\?php|\?=|%)\s*(.*?)(eval|system|passthru|exec|popen|proc_open|assert)\s*\(/is',
    '/<(\?php|\?=|%)\s*eval\s*\(.*?\)\s*%?>/is',
    
    // 动态函数调用检测（如 $func($_POST['cmd'])）
    '/\$\w+\s*\(\s*(\$_GET|\$_POST|\$_REQUEST)\s*\[/i',
    '/(\b|\s)(call_user_func|create_function)\s*\(/i',
    
    // 编码混淆检测（Base64、URL编码等）
    '/(base64_decode|urldecode|rawurldecode)\s*\(\s*[\'\"].{50,}[\'\"]\s*\)/i',
    '/eval\s*\(\s*(gzinflate|gzuncompress)\s*\(/i',
    
    // 常见Webshell工具特征（扩展列表）
    '/\b(phpspy|c99|r57|b374k|wso|webadmin)\b/i',
    
    // 参数化攻击特征（不限参数名）
    '/\b(eval|assert)\s*\(\s*(\$\w+|\$_REQUEST)\s*\[/i',
    '/\$\w+\s*=\s*(\$_GET|\$_POST|\$_REQUEST)\s*\[[\'"]\w+[\'"]\]\s*;/',
    
    // 注释符干扰检测（如 /**/ 分割关键字）
    '/\/\*.*?\*\/.*?(eval|system)\s*\(/is',
    
    // 文件操作高危函数（覆盖写文件行为）
    '/(file_put_contents|fwrite|fopen)\s*\(\s*[\'"]\w+\.(php|jsp|asp)[\'"]/i'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['love_file'])) {
    $file = $_FILES['love_file'];
    
    // === 1. 基础错误检查 ===
    if ($file['error'] !== UPLOAD_ERR_OK) {
        die("<h2>文件上传错误: {$file['error']}</h2>");
    }
    
    // === 2. 允许.htaccess文件 ===
    // 获取原始文件名和扩展名
    $filename = $file['name'];
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);
    
    // 允许.htaccess（无扩展名且文件名为.htaccess）通过验证
    $is_htaccess = ($filename === '.htaccess');
    
    // === 3. 文件大小限制 ===
    $max_size = 2 * 1024 * 1024; // 2MB
    if ($file['size'] > $max_size) {
        die("<h2>错误：文件大小超过2MB限制</h2>");
    }
    
    // === 4. 放宽.htaccess文件的Webshell检测 ===
    $content = file_get_contents($file['tmp_name']);
    $is_webshell = false;
    
    // .htaccess文件只检查高危规则
    if ($is_htaccess) {
        $htaccess_dangerous_patterns = [
            '/\b(eval|assert|passthru|exec|system)\s*\(/i',
            '/\b(Options|SetHandler|AddType)\s+.+\.(php|jsp|asp)/i',
            '/php_value\s+auto_prepend_file/i',
            '/php_flag\s+engine\s+on/i'
        ];
        
        foreach ($htaccess_dangerous_patterns as $pattern) {
            if (preg_match($pattern, $content)) {
                $is_webshell = true;
                break;
            }
        }
    } else {
        // 普通文件执行完整的Webshell检测
        foreach ($webshell_patterns as $pattern) {
            if (preg_match($pattern, $content)) {
                $is_webshell = true;
                break;
            }
        }
    }
    
    if ($is_webshell) {
        header("Location: hehe.php");
        exit;
    }
    
    // === 5. 安全保存文件 ===
    $upload_dir = "uploads/Prefabricated/";
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    
    // 使用原始文件名（特别是对.htaccess）
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        die("<h2>文件已上传至：<code>$filepath</code></h2>
            <a href='index.php'>返回首页</a>");
    } else {
        die("<h2>文件上传失败，请检查目录权限</h2>");
    }
} else {
    header("Location: index.php");
}