<?php
include_once '../config/Database.php';
include_once '../models/BookingType.php';

class BookingTypeController {

    private $db;
    private $bookingType;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->bookingType = new BookingType($this->db);
    }

    // Create new Booking Type
    public function create($bookingtype) {
        $this->bookingType->bookingtype = $bookingtype;
        if ($this->bookingType->create()) {
            return json_encode(["message" => "Booking Type created successfully."]);
        } else {
            return json_encode(["message" => "Failed to create Booking Type."]);
        }
    }

    // Get all Booking Types
    public function read() {
        $stmt = $this->bookingType->read();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return json_encode($result);
    }

    // Get one Booking Type by ID
    public function readSingle($id) {
        $this->bookingType->typeid = $id;
        $result = $this->bookingType->readSingle();
        return json_encode($result);
    }

    // Update Booking Type
    public function update($id, $bookingtype) {
        $this->bookingType->typeid = $id;
        $this->bookingType->bookingtype = $bookingtype;
        if ($this->bookingType->update()) {
            return json_encode(["message" => "Booking Type updated successfully."]);
        } else {
            return json_encode(["message" => "Failed to update Booking Type."]);
        }
    }

    // Delete Booking Type
    public function delete($id) {
        $this->bookingType->typeid = $id;
        if ($this->bookingType->delete()) {
            return json_encode(["message" => "Booking Type deleted successfully."]);
        } else {
            return json_encode(["message" => "Failed to delete Booking Type."]);
        }
    }
}
?>
