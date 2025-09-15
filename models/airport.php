<?php
require_once("db.php");

class Airport extends db {

    // Check if an airport already exists
    function CheckAirport($airportid, $airportname) {
        $sql = "CALL `CheckAirport`({$airportid},'{$airportname}')";
        return $this->getData($sql)->rowCount();
    }

    // Insert a new airport
    function Insert_Airport($airportid, $airportname, $cityid) {
        if ($this->CheckAirport($airportid, $airportname)) {
            return ["status" => "exists", "message" => "Airport already exists"];
        } else {
            $sql = "CALL `Insert_Airport`({$airportid},'{$airportname}',{$cityid})";
            $this->getData($sql);
            return ["status" => "success", "message" => "Airport saved successfully"];
        }
    }

    // Get all airports
    function GetAirports() {
        $sql = "CALL `GetAirports`()";
        return $this->getJSON($sql);
    }

    // Get details of a specific airport
    function GetAirportDetails($airportid) {
        $sql = "CALL `GetAirportDetails`({$airportid})";
        return $this->getJSON($sql);
    }

    // Delete an airport
    function DeleteAirport($airportid) {
        $sql = "CALL `DeleteAirport`({$airportid})";
        $this->getData($sql);
        return ["status" => "success", "message" => "Airport deleted successfully"];
    }
}
?>
