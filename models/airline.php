<?php
    require_once("db.php");

    class airline extends db{

        function CheckAirline($Airlineid,$Airlinename){
            $sql="CALL `CheckAirline`('{$Airlinename}')";
            return $this->getData($sql)->rowCount();
        }

        function Insert_airline($Airlineid,$Airlinename){
            // check if the airline exists
            if($this->CheckAirline($Airlineid,$Airlinename)){
                return ["status"=>"exists","message"=>"the airline exists"];
            }else{
                $sql="CALL `Insert_airline`({$airlineid},'{$airlinename}')";
                $this->getData($sql);
                return ["status"=>"success","message"=>"the airline was saved successfully"];
            }
        }

        function GetAirlineDetails($Airlineid){
            $sql="CALL `GetAirlineDetails`({$Airlineid})";
            return $this->getJSON($sql);
        }

        function DeleteAirline($Airlineid){
            $sql="CALL `DeleteAirline`({$Airlineid})";
            $this->getData($sql);
            return ["status"=>"success","message"=>"the airline was deleted successfully"];
        }
    }
?>