<?php
require_once("db.php");

class BookingClass extends db {

    // Check if booking class exists
    function CheckBookingClass($classid, $classtype){
        $sql = "CALL `CheckBookingClass`({$classid},'{$classtype}')";
        return $this->getData($sql)->rowCount();
    }

    // Insert new booking class
    function Insert_BookingClass($classid, $classtype){
        if($this->CheckBookingClass($classid, $classtype)){
            return ["status" => "exists", "message" => "Booking class already exists"];
        } else {
            $sql = "CALL `Insert_BookingClass`({$classid},'{$classtype}')";
            $this->getData($sql);
            return ["status" => "success", "message" => "Booking class saved successfully"];
        }
    }

    // Get details of a specific booking class
    function GetBookingClassDetails($classid){
        $sql = "CALL `GetBookingClassDetails`({$classid})";
        return $this->getJSON($sql);
    }

    // Delete booking class
    function DeleteBookingClass($classid){
        $sql = "CALL `DeleteBookingClass`({$classid})";
        $this->getData($sql);
        return ["status" => "success", "message" => "The booking class was deleted successfully"];
    }
}
?>
