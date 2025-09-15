<?php
     session_start{};
     $sql="";

     class db{
        //servername,databasename, username, password, characterset
        private $servername;
        private $databasename;
        private $username;
        private $pasword;
        private $charset;
        //PDO - PHP Databse Object

        //connect to the database
        function connect(){
            $this->servername="localhost";
            $this->databasename="expediaflightbooking";
            $this->username="root";
            $this->password="watetugachomba6?";
            $this->charset="utf8mb4";
            try{
                $dsn="mysql:host=".$this->servername.";dbname=".$this->databasename.";charset=".$this->charset;
                $pdo=new PDO($dsn,$this->username,$this->password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                return $pdo;
            }catch(PDOException $e){
                echo "Connection failed ".$e->getMessage();
        }
     }

     function getData($sql){
        return $this->connect()->query($sql);
    }

    function getJSON($sql){
        $rst=$this->getData($sql);
        return json_encode($rst->fetchAll(PDO::FETCH_ASSOC));
    }
}

?>
