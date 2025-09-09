<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>网络连通性测试工具</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            padding: 30px;
            width: 90%;
            max-width: 600px;
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus {
            border-color: #667eea;
            outline: none;
        }
        
        input[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: transform 0.2s;
        }
        
        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #eee;
        }
        
        .result {
            background: #f8f9fa;
            border-radius: 5px;
            padding: 15px;
            margin-top: 20px;
        }
        
        .command {
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            margin-bottom: 15px;
        }
        
        pre {
            background: #2d3748;
            color: #fff;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.4;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🌐 网络连通性测试工具</h1>
        <div class="info">
            说明：输入目标主机地址，测试网络连通性
        </div>
        <form action="" method="post">
            <div class="form-group">
                <label for="host">目标主机:</label>
                <input type="text" id="host" name="host" placeholder="请输入IP地址或域名" value="<?php echo isset($_POST['host']) ? htmlspecialchars($_POST['host']) : ''; ?>">
            </div>
            <input type="submit" value="🚀 开始测试">
        </form>
        <hr>
        <?php
        if (isset($_POST['host']) && !empty($_POST['host'])) {
            $host = $_POST['host'];
            if(preg_match('/\s/',$host)){
                echo '<div class="error">❌ 不能包含空格字符</div>';
                die();
            }
            if(preg_match('/cat/',$host)){
                echo '<div class="error">🚨 检测到非法操作，已阻止！</div>';
                die();
            }
            echo '<div class="result">';
            echo "<div class='command'>执行命令: ping -c 4 " . htmlspecialchars($host) . "</div>";
            
            // 创建一个临时文件来捕获命令输出
            $tmpFile = tempnam(sys_get_temp_dir(), 'upload/ping_output');
            
            // 执行命令并将输出保存到临时文件
            system("ping -c 4 $host > " . escapeshellarg($tmpFile) . " 2>&1");
            
            // 读取并显示输出，同时进行HTML转义
            $output = file_get_contents($tmpFile);
            echo "<pre>" . htmlspecialchars($output) . "</pre>";
            
            // 删除临时文件
            unlink($tmpFile);
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>