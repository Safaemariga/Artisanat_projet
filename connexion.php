<?php


    $host="localhost";
    $dbname="projets";
    $user="root";
    $pass="";
    try{
        $pdo=new PDO("mysql:host=$host;dbname=$dbname",$user,$pass);
        
    }

catch(PDOException $e){
    echo "Connection failed: " . $e->getMessage();
}

?>