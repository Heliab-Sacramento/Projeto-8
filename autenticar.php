<?php
require_once "Dao.php";
$dao = new Dao();
$linha = $dao->autenticar($_POST["email"],$_POST["senha"]);

if($linha){
    session_start();
    $_SESSION['logado']=true;
    $_SESSION['email']= $_POST['email'];
 header("Location:menu.php");
} else { 
 header("Location:login.php?erro=1");

}