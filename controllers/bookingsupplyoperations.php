<?php
require_once '../config/database.php';
require_once '../models/BookingSupply.php';

class BookingSupplyController {
    private $db;
    private $model;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->model = new BookingSupply($this->db);
    }

    // Get all booking supplies
    public function getAll() {
        return $this->model->getAll();
    }

    // Get booking supply by ID
    public function getById($id) {
        return $this->model->getById($id);
    }

    // Create new booking supply
    public function create($data) {
        $this->model->bookingclassid = $data['bookingclassid'];
        $this->model->flightid = $data['flightid'];
        $this->model->NoOfSeats = $data['NoOfSeats'];
        $this->model->Price = $data['Price'];
        $this->model->currency = $data['currency'];
        $this->model->ID = $data['ID'];
        return $this->model->create();
    }

    // Update booking supply
    public function update($data) {
        $this->model->bookingsupplyid = $data['bookingsupplyid'];
        $this->model->bookingclassid = $data['bookingclassid'];
        $this->model->flightid = $data['flightid'];
        $this->model->NoOfSeats = $data['NoOfSeats'];
        $this->model->Price = $data['Price'];
        $this->model->currency = $data['currency'];
        $this->model->ID = $data['ID'];
        return $this->model->update();
    }

    // Delete booking supply
    public function delete($id) {
        return $this->model->delete($id);
    }
}
?>
