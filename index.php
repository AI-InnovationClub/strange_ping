<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RCE</title>
</head>
<body>
    <form action="" method="post">
        ping:<input type="text" name="host" value="<?php echo isset($_POST['host']) ? htmlspecialchars($_POST['host']) : ''; ?>"><br>
        <input type="submit" value="提交"> <br>
        <hr>
    </form>
</body>
<?php
if (isset($_POST['host']) && !empty($_POST['host'])) {
    $host = $_POST['host'];
    if(preg_match('/\s/',$host)){
        die("不能有空格哦~");
    }
    if(preg_match('/cat/',$host)){
        die("有黑客，终止交易！！");
    }
    echo "<h3>执行命令: ping -c 4 " . htmlspecialchars($host) . "</h3>";
    
    // 创建一个临时文件来捕获命令输出
    $tmpFile = tempnam(sys_get_temp_dir(), 'upload/ping_output');
    
    // 执行命令并将输出保存到临时文件
    system("ping -c 4 $host > " . escapeshellarg($tmpFile) . " 2>&1");
    
    // 读取并显示输出，同时进行HTML转义
    $output = file_get_contents($tmpFile);
    echo "<pre>" . htmlspecialchars($output) . "</pre>";
    
    // 删除临时文件
    unlink($tmpFile);
}
?>
</html>