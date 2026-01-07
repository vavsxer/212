<?php
session_start();
if(!isset($_SESSION["admin"])) die("Brak dostępu");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Panel Admina</title>
<style>
body{background:black;color:white;font-family:Arial;text-align:center;padding-top:50px;}
button{padding:12px 20px;border:none;border-radius:10px;background:#222;color:white;font-weight:bold;}
</style>
</head>
<body>
<h1>Panel Admina</h1>
<form action="generate.php" method="post">
    <button>Generuj kod jednorazowy</button>
</form>
</body>
</html>
