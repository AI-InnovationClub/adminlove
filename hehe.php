<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <title>无药可救的爱</title>
    <style>
        * { box-sizing: border-box; font-family: 'Microsoft YaHei', sans-serif; }
        body { 
            background: #1a1a2e; 
            color: #e94560; 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            text-align: center;
        }
        .container {
            padding: 30px;
            border: 3px solid #e94560;
            border-radius: 15px;
            background: rgba(26, 26, 46, 0.8);
            box-shadow: 0 0 30px rgba(233, 69, 96, 0.5);
            max-width: 600px;
        }
        h1 { 
            font-size: 2.5em; 
            text-shadow: 0 0 10px rgba(233, 69, 96, 0.7);
            animation: pulse 2s infinite;
        }
        p { font-size: 1.2em; margin: 20px 0; }
        a { 
            color: #0f3460; 
            background: #e94560;
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            transition: all 0.3s ease;
        }
        a:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px rgba(233, 69, 96, 0.8);
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .audio-control {
            margin-top: 20px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(233, 69, 96, 0.2);
            padding: 8px 15px;
            border-radius: 30px;
        }
        .audio-control label {
            cursor: pointer;
        }
        .audio-control input {
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>⚠️ 你也要相信那些无药可救的爱？</h1>
        <p>系统检测到非法操作行为</p>
        <p>你那廉价的爱不值得付出真心，就像你那简单的Webshell逃不过检测</p>
        <p>试试更高级的表达方式？</p>
        
        <div class="audio-control">
            <label for="audioToggle">音效：</label>
            <input type="checkbox" id="audioToggle" checked>
        </div>
        
        <br>
        <a href="index.php">返回安全区</a>
    </div>

    <!-- 音频元素 -->
    <audio id="hahaAudio" loop>
        <!-- 替换为您实际的音频文件路径 -->
        <source src="haha.mp3" type="audio/mp3">
        您的浏览器不支持音频元素。
    </audio>

    <script>
        // 页面加载完成后自动播放音频
        document.addEventListener('DOMContentLoaded', function() {
            const audio = document.getElementById('hahaAudio');
            const audioToggle = document.getElementById('audioToggle');
            
            // 尝试自动播放
            const playPromise = audio.play();
            
            // 处理自动播放可能被阻止的情况
            if (playPromise !== undefined) {
                playPromise.catch(error => {
                    console.log('自动播放被阻止，显示控制界面:', error);
                    audioToggle.checked = false;
                    // 可以在UI中添加提示让用户点击交互后播放
                });
            }
            
            // 绑定音频开关控制
            audioToggle.addEventListener('change', function() {
                if (this.checked) {
                    audio.play().catch(e => {
                        console.log('无法播放音频:', e);
                        this.checked = false;
                    });
                } else {
                    audio.pause();
                }
            });
        });
    </script>
</body>
</html>