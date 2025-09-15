<?php
    require_once("db.php");

    class country extends db{

        function CheckCountry($countryid,$countryname){
            $sql="CALL `CheckCountry`({$countryid},'{$countryname}')";
            return $this->getData($sql)->rowCount();
        }

        function Insert_country($countryid,$countryname){
            if($this->CheckCountry($countryid,$countryname)){
                return ["status"=>"exists","message"=>"country name alraedy exists"];
            }else{
                $sql="CALL `Insert_country`({$countryid},'{$countryname}')";
                $this->getData($sql);
                return ["status"=>"success","message"=>"country save successfully"];
            }
        }

        function GetCountryDetails($countryid){
            $sql="CALL `GetCountryDetails`({$countryid})";
            return $this->getJSON($sql);
        }

        function DeleteCountry($countryid){
            $sql="CALL `DeleteCountry`({$countryid})";
            $this->getData($sql);
            return ["status"=>"success","message"=>"the country was deleted successfully"];
        }
    }

?>