<?php
    require_once("db.php");

    class city extends db{

        function CheckCity($cityname){
            $sql="CALL `CheckCity`({'{$cityname}')";
            return $this->getData($sql)->rowCount();
        }

        function Insert_city($cityid,$cityname,$countryid){
            if($this->CheckCity($cityid,$cityname)){
                return ["status"=>"exists","message"=>"The city name already exists"];
            }else{
                $sql="CALL `Insert_city`({$cityid},'{$cityname}',{$countryid})";
                $this->getData($sql);
                return ["status"=>"success","message"=>"the city was saved successfully"];
            }
        }

        function GetCities($countryid){
            $sql="CALL `Getcities`({$countryid})";
            return $this->getJSON($sql);       
        }

        function GetCityDetails($cityid){
            $sql="CALL `GetCityDetails`({$cityid})";
            return $this->getJSON($sql);
        }

        function DeleteCity($cityid){
            $sql="CALL `DeleteCity`({$cityid})";
            $this->getData($sql);
            return ["status"=>"success","message"=>"city was deleted successfully"];
        }
    }

?>