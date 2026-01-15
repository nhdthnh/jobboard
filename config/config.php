<?php
    try {
        $host = 'localhost';
        $dname = 'jobboard';
        $user = 'root';
        $pass = '';
        $conn = new PDO("mysql:host=$host;dbname=$dname", $user, $pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        define('APPURL', 'http://localhost/jobboard/');
        // if ($conn== true){
        //     echo "Connected successfully";
        // }
        // else{
        //     echo "Connection failed";
        // }
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
?>