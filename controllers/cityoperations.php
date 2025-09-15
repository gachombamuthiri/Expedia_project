<?php
    require_once("../models/city.php");

    $city=new city();

    if(isset($_POST['Insert_city'])){
        $cityid=$_POST['cityid'];
        $cityname=$_POST['cityname'];
        $countryid=$_POST['countryid'];

        $response=$city->Insert_city($cityid,$cityname,$countryid);
        echo json_encode($response);
    }

    

        // if(isset($_GET['countryid'])){
        //     $countryid=$_GET['countryid'];
        // }else{
        //     $countryid=0;
        // }

       // echo $city->GetCities($countryid);
    

    if(isset($_GET['GetCityDetails'])){
        $cityid=$_GET['cityid'];
        echo $city->GetCityDetails($cityid);
    }

    if(isset($_POST['DeleteCity'])){
        $cityid=$_POST['cityid'];
        $response=$city->DeleteCity($cityid);
        echo json_encode($response);
    }


?>