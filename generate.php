<?php
session_start();
if(!isset($_SESSION["admin"])) die("Brak dostępu");

function gen(){ 
    return strtoupper(substr(bin2hex(random_bytes(4)),0,4)."-".substr(bin2hex(random_bytes(4)),0,5)); 
}

$code=null;
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $codes=file_exists("codes.json") ? json_decode(file_get_contents("codes.json"),true) : [];
    $code=["code"=>gen(),"device_id"=>null,"used_at"=>null];
    $codes[]=$code;
    file_put_contents("codes.json", json_encode($codes, JSON_PRETTY_PRINT));
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Generowanie kodu</title>
<style>
body{
    background:#000;
    color:#fff;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}
.container{
    text-align:center;
}
.container img{
    width:120px;
    height:120px;
    margin-bottom:15px;
    border-radius:16px;
}
button{
    padding:12px 26px;
    border-radius:12px;
    border:none;
    background:#222;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}
button:hover{
    background:#444;
}
.code{
    margin-top:20px;
    font-size:22px;
    font-weight:bold;
    letter-spacing:2px;
    color:#00ff88;
}
</style>
</head>
<body>
<div class="container">
    <!-- Orzeł na środku -->
    <img src="https://i.imgur.com/SzHw0uP.png" alt="Orzeł">
    <h1>PANEL ADMINA</h1>
    <form method="post"><button type="submit">Generuj kod</button></form>
    <?php if($code): ?>
        <div class="code"><?=htmlspecialchars($code["code"])?></div>
    <?php endif; ?>
</div>
</body>
</html>
