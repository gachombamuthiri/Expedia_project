<?php
require_once("db.php");

class Booking extends db {

    // Check if a booking exists
    function CheckBooking($bookingid) {
        $sql = "CALL `CheckBooking`({$bookingid})";
        return $this->getData($sql)->rowCount();
    }

    // Insert a new booking
    function InsertBooking($flightid, $bookingdate, $paymentmethodid, $bookingtypeid) {
        $sql = "CALL `InsertBooking`({$flightid}, '{$bookingdate}', {$paymentmethodid}, {$bookingtypeid})";
        $this->getData($sql);
        return ["status" => "success", "message" => "Booking inserted successfully"];
    }

    // Get a specific booking by ID
    function GetBookingDetails($bookingid) {
        $sql = "CALL `GetBookingDetails`({$bookingid})";
        return $this->getJSON($sql);
    }

    // Delete a booking
    function DeleteBooking($bookingid) {
        $sql = "CALL `DeleteBooking`({$bookingid})";
        $this->getData($sql);
        return ["status" => "success", "message" => "Booking deleted successfully"];
    }

    // Get all bookings
    function GetBookings() {
        $sql = "CALL `GetBookings`()";
        return $this->getJSON($sql);
    }
}
?>
