<?php
    require_once("../models/airline.php");

    $airline=new airline();

    if(isset($_POST['Insert_airline'])){
        $airlineid=$_POST['Airlineid'];
        $airlinename=$_POST['Airlinename'];
        
        $response=$airline->Insert_airline($airlineid,$airlinename);
        echo json_encode($response);

    }

    if(isset($_GET['GetAirlineDetails'])){
        $airlineid=$_GET['Airlineid'];
        echo $airline->GetAirlineDetails($Airlineid);
    }

    if(isset($_POST['DeleteAirline'])){
        $airlineid=$_POST['Airlineid'];
        $response=$airline->DeleteAirline($Airlineid);
        echo json_encode($response);
    }

?>