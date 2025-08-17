<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RCE</title>
</head>
<body>
    <form action="" method="post">
        ping:<input type="text" name="host"><br>
        <input type="submit" value="提交"> <br>
        <hr>
    </form>
</body>
<?php
$host = $_POST['host'];
if(preg_match('/\s/',$host)){
	die("不能有空格哦~");
}
if(preg_match('/cat/',$host)){
	die("有黑客，终止交易！！");
}
system("ping -c 4 $host");

?>
</html>
