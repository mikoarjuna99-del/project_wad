<?php
include 'db.php';
if(!isset($_GET['id'])) die("ID tidak ditemukan");
$id=intval($_GET['id']);
$sql="DELETE FROM members WHERE id=$id";
if($conn->query($sql)===TRUE){
    header("Location:index.php");exit;
}else{echo "Error: ".$conn->error;}
?>