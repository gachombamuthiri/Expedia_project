<?php
class BookingType {
    private $conn;
    private $table = "BookingType";

    public $typeid;
    public $bookingtype;

    // Constructor
    public function __construct($db) {
        $this->conn = $db;
    }

    // Create Booking Type
    public function create() {
        $query = "CALL InsertBookingType(:bookingtype)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":bookingtype", $this->bookingtype);
        return $stmt->execute();
    }

    // Read all Booking Types
    public function read() {
        $query = "CALL GetBookingTypes()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read single Booking Type
    public function readSingle() {
        $query = "CALL GetBookingTypeDetails(:typeid)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":typeid", $this->typeid);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update Booking Type
    public function update() {
        $query = "CALL UpdateBookingType(:typeid, :bookingtype)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":typeid", $this->typeid);
        $stmt->bindParam(":bookingtype", $this->bookingtype);
        return $stmt->execute();
    }

    // Delete Booking Type
    public function delete() {
        $query = "CALL DeleteBookingType(:typeid)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":typeid", $this->typeid);
        return $stmt->execute();
    }
}
?>
