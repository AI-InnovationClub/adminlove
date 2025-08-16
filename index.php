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

// 处理身份证匹配逻辑
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_card'])) {
    $id_card = $conn->real_escape_string($_POST['id_card']);
    // 固定匹配池
    $matches = ["Lucy", "Mike", "Alex", "Taylor", "Jordan"];
    $result = $matches[array_rand($matches)];
    
    // 记录到数据库
    $sql = "INSERT INTO id_records (id_card, match_result) VALUES ('$id_card', '$result')";
    $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <title>Prefabricated Love - 速配真爱系统</title>
    <style>
        * { box-sizing: border-box; font-family: 'Microsoft YaHei', sans-serif; }
        body { 
            background: linear-gradient(135deg, #ffafbd, #ffc3a0); 
            min-height: 100vh; 
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 105, 180, 0.3);
            max-width: 800px;
            padding: 30px;
            text-align: center;
        }
        h1 { 
            color: #e84393; 
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 10px;
        }
        .subtitle {
            color: #6c5ce7;
            margin-bottom: 25px;
        }
        .form-group { margin: 20px 0; }
        input[type="text"] {
            width: 80%;
            padding: 15px;
            border: 2px solid #a29bfe;
            border-radius: 50px;
            font-size: 16px;
            text-align: center;
            transition: all 0.3s;
        }
        input[type="text"]:focus {
            border-color: #6c5ce7;
            box-shadow: 0 0 10px rgba(108, 92, 231, 0.5);
            outline: none;
        }
        button {
            background: #e84393;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 35px;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
        }
        button:hover {
            background: #fd79a8;
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(232, 67, 147, 0.4);
        }
        .result {
            margin: 25px auto;
            padding: 20px;
            border: 2px dashed #00cec9;
            border-radius: 15px;
            background: rgba(178, 235, 242, 0.2);
            max-width: 400px;
        }
        .hint {
            margin-top: 30px;
            padding: 10px;
            background: #ffeaa7;
            border-radius: 10px;
            font-size: 14px;
        }
        /* 音频控制面板 */
        .audio-controls {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            padding: 10px;
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .audio-title {
            font-size: 14px;
            margin-bottom: 5px;
            color: #e84393;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>💘 Prefabricated Love</h1>
        <p class="subtitle">输入身份证号，邂逅命中注定的灵魂伴侣</p>
        
        <!-- 背景音乐播放器 -->
        <audio id="bgm" autoplay loop>
            <source src="love.mp3" type="audio/mpeg">
        </audio>
        
        <!-- 音频控制面板 -->
        <div class="audio-controls">
            <button onclick="document.getElementById('bgm').play()">▶</button>
            <button onclick="document.getElementById('bgm').pause()">⏸</button>
            <input type="range" min="0" max="1" step="0.01" value="0.3" 
                onchange="document.getElementById('bgm').volume = this.value">
        </div>
        
        <form method="POST">
            <div class="form-group">
                <input type="text" name="id_card" 
                    placeholder="请输入18位身份证号（示例：11010119900101123X）" 
                    pattern="\d{17}[\dX]"
                    title="格式：18位数字+大写X"
                    required>
            </div>
            <button type="submit">✨ 立即匹配</button>
        </form>
        
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_card'])) : ?>
            <div class='result'>
                <h3>❤️ 灵魂伴侣匹配结果</h3>
                <img src='avatars/<?= $result ?>.jpg' width=100 style="border-radius:50%;margin:10px auto">
                <p>姓名：<strong><?= $result ?></strong></p>
                <p>身份证：<?= $_POST['id_card'] ?></p>
            </div>
        <?php endif; ?>
        
        <div class='hint'>
            <p>💡 系统提示：管理员可在 <a href='adminlove.php' style='color:#ff6b6b;text-decoration:none'>秘密通道</a> 查看完整匹配数据</p>
        </div>
    </div>
    
    <script>
        // 处理浏览器自动播放策略
        document.addEventListener('DOMContentLoaded', function() {
            const audio = document.getElementById('bgm');
            if (audio) {
                // 尝试自动播放
                const playPromise = audio.play();
                
                if (playPromise !== undefined) {
                    playPromise.catch(error => {
                        console.log('自动播放被阻止:', error);
                    });
                }
                
                // 设置初始音量
                audio.volume = 0.3;
            }
            
            // 点击页面开始播放（解决浏览器限制）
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