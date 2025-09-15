<?php
class BookingSupply {
    private $conn;
    private $table = "BookingSupply";

    public $bookingsupplyid;
    public $bookingclassid;
    public $flightid;
    public $NoOfSeats;
    public $Price;
    public $currency;
    public $ID;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all booking supplies
    public function getAll() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get single booking supply by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE bookingsupplyid = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt;
    }

    // Create new booking supply
    public function create() {
        $query = "INSERT INTO " . $this->table . " (bookingclassid, flightid, NoOfSeats, Price, currency, ID) 
                  VALUES (:bookingclassid, :flightid, :NoOfSeats, :Price, :currency, :ID)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':bookingclassid', $this->bookingclassid);
        $stmt->bindParam(':flightid', $this->flightid);
        $stmt->bindParam(':NoOfSeats', $this->NoOfSeats);
        $stmt->bindParam(':Price', $this->Price);
        $stmt->bindParam(':currency', $this->currency);
        $stmt->bindParam(':ID', $this->ID);

        return $stmt->execute();
    }

    // Update booking supply
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET bookingclassid = :bookingclassid, flightid = :flightid, NoOfSeats = :NoOfSeats, 
                      Price = :Price, currency = :currency, ID = :ID 
                  WHERE bookingsupplyid = :bookingsupplyid";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':bookingclassid', $this->bookingclassid);
        $stmt->bindParam(':flightid', $this->flightid);
        $stmt->bindParam(':NoOfSeats', $this->NoOfSeats);
        $stmt->bindParam(':Price', $this->Price);
        $stmt->bindParam(':currency', $this->currency);
        $stmt->bindParam(':ID', $this->ID);
        $stmt->bindParam(':bookingsupplyid', $this->bookingsupplyid);

        return $stmt->execute();
    }

    // Delete booking supply
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE bookingsupplyid = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        return $stmt->execute();
    }
}
?>
