<?php
session_start();
// 数据库配置
define('DB_HOST', 'localhost');
define('DB_USER', 'ctf_user');
define('DB_PASS', 'CTF_P@ssw0rd!');
define('DB_NAME', 'prefabricated_love');
$conn = new mysqli(
    '127.0.0.1',       // DB_HOST
    'ctf_user',        // DB_USER
    'CTF_P@ssw0rd!',   // DB_PASS
    'prefabricated_love' // DB_NAME
);

// 注入成功标志
$hacked = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 增强过滤规则
    $admin_user = $_POST['admin_user'];
    $admin_pass = $_POST['admin_pass'];
    
    // 多层过滤策略
    $admin_user = str_replace([' ', 'union', 'select', 'UNION', 'SELECT'], '', $admin_user);
    $admin_user = preg_replace('/\b(or)\b/i', '', $admin_user); // 移除单独的or关键字
    $admin_user = preg_replace('/\b(and)\b/i', '', $admin_user); // 移除单独的and关键字
    $admin_user = str_replace(['\'', '"', '`'], '', $admin_user); // 移除引号

// 然后移除关键字（只移除小写的"or"）
$admin_pass = preg_replace('/\bor\b/', '', $admin_pass); // 只移除小写or
    
    // 存在SQL注入漏洞
    $sql = "SELECT * FROM admins WHERE username='$admin_user' AND password='$admin_pass'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $hacked = true;
        // 播放入侵提示音
        echo '<audio autoplay><source src="love2.mp3" type="audio/mpeg"></audio>';
    }
}
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <title>管理员后台 - Prefabricated Love</title>
    <style>
        * { 
            box-sizing: border-box; 
            font-family: 'Microsoft YaHei', sans-serif; 
        }
        body { 
            background-color: #2c3e50; 
            color: #ecf0f1; 
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container { 
            max-width: 800px; 
            margin: 50px auto; 
            padding: 20px; 
        }
        h1 { 
            color: #e74c3c; 
            text-align: center; 
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .login-form { 
            background: #34495e; 
            padding: 30px; 
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }
        .form-group { 
            margin-bottom: 20px; 
        }
        label { 
            display: block; 
            margin-bottom: 8px; 
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: #2c3e50;
            color: white;
            transition: all 0.3s;
        }
        input[type="text"]:focus, input[type="password"]:focus {
            border: 2px solid #a29bfe;
            box-shadow: 0 0 10px rgba(108, 92, 231, 0.5);
            outline: none;
        }
        button {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            transition: all 0.3s;
        }
        button:hover {
            background: #fd79a8;
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(232, 67, 147, 0.4);
        }
        .records { 
            margin-top: 30px; 
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #34495e;
        }
        th, td { 
            padding: 12px; 
            text-align: left; 
            border-bottom: 1px solid #2c3e50; 
        }
        th { 
            background: #2c3e50; 
        }
        /* 音频控制面板样式 */
        .audio-controls {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(52, 73, 94, 0.8);
            border-radius: 10px;
            padding: 10px;
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .audio-title {
            font-size: 14px;
            margin-bottom: 5px;
            color: #e74c3c;
            text-align: center;
        }
        /* 文件上传区域样式 */
        .upload-section {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px dashed #7f8c8d;
        }
        .upload-section h3 {
            color: #a29bfe;
            text-align: center;
            margin-bottom: 15px;
        }
        .file-upload {
            background: #2c3e50;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <!-- 背景音乐播放器 -->
    <audio id="bgm" autoplay loop>
        <source src="love2.mp3" type="audio/mpeg">
        您的浏览器不支持音频元素。
    </audio>
    
    <!-- 音频控制面板 -->
    <div class="audio-controls">
        <div class="audio-title">背景音乐控制</div>
        <button onclick="document.getElementById('bgm').play()">▶</button>
        <button onclick="document.getElementById('bgm').pause()">⏸⏸⏸</button>
        <input type="range" min="0" max="1" step="0.01" value="0.3" 
            onchange="document.getElementById('bgm').volume = this.value">
    </div>
    
    <div class="container">
        <h1>🔒🔒 真爱数据监控中心</h1>
        
        <?php if (!$hacked) : ?>
            <div class="login-form">
                <form method="POST">
                    <div class="form-group">
                        <label>管理员账号</label>
                        <input type="text" name="admin_user" required>
                    </div>
                    <div class="form-group">
                        <label>管理员密码</label>
                        <input type="password" name="admin_pass" required>
                    </div>
                    <button type="submit">进入数据系统</button>
                </form>
            </div>
        <?php else : ?>
            <div class="records">
                <h2>📊📊 用户匹配记录数据库(仅用于警示)</h2>
                <h2>那些容易得到的早就在暗地里明码标价</h2>
                <h3>你问我为啥没有你输入的，那肯定不是我懒，做题做题</h3>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>身份证号</th>
                        <th>匹配结果</th>
                    </tr>
                    <?php
                    $sql = "SELECT * FROM id_records";
                    $result = $conn->query($sql);
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['id_card']}</td>
                            <td>{$row['match_result']}</td>
                        </tr>";
                    }
                    ?>
                </table>
                
                <!-- 新增的文件上传区域 -->
                <div class="upload-section">
                    <h3>💌💌 上传廉价爱情数据</h3>
                    <div class="file-upload">
                        <form action="upload.php" method="post" enctype="multipart/form-data">
                            <div style="margin-bottom:15px;">
                                <input type="file" name="love_file" required style="width:100%;padding:10px;background:#34495e;border-radius:5px;border:1px solid #7f8c8d;">
                            </div>
                            <button type="submit" name="upload" style="background:#9b59b6;">💾💾 提交廉价爱情数据</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        // 解决浏览器自动播放限制
        document.addEventListener('DOMContentLoaded', function() {
            const audio = document.getElementById('bgm');
            if (audio) {
                // 尝试自动播放
                const playPromise = audio.play();
                
                if (playPromise !== undefined) {
                    playPromise.catch(error => {
                        // 自动播放被阻止，显示提示
                        console.log('自动播放被阻止:', error);
                        alert('音乐自动播放被浏览器阻止，请点击右下角的播放按钮手动启动背景音乐。');
                    });
                }
                
                // 设置初始音量
                audio.volume = 0.3;
            }
            
            // 点击页面任何位置开始播放（解决浏览器限制）
            document.addEventListener('click', function() {
                if (audio) {
                    audio.play().catch(error => {
                        console.log('用户交互后播放失败:', error);
                    });
                }
            }, { once: true });
        });
    </script>
</body>
</html>