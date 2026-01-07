<?php
session_start();
$ADMIN_PASS="Si@teczko69";
if(isset($_POST["pass"]) && $_POST["pass"]===$ADMIN_PASS){
    $_SESSION["admin"]=true;
    echo "OK";
}else{
    echo "NO";
}
?>
