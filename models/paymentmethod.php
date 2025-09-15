<?php
class PaymentMethod {
    private $conn;
    private $table = "paymentmethod";

    public $methodid;
    public $methodname;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create Payment Method
    public function create() {
        $query = "INSERT INTO " . $this->table . " (methodname) VALUES (:methodname)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':methodname', $this->methodname);
        return $stmt->execute();
    }

    // Read all Payment Methods
    public function read() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read single Payment Method by ID
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE methodid = :methodid";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':methodid', $this->methodid);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update Payment Method
    public function update() {
        $query = "UPDATE " . $this->table . " SET methodname = :methodname WHERE methodid = :methodid";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':methodname', $this->methodname);
        $stmt->bindParam(':methodid', $this->methodid);
        return $stmt->execute();
    }

    // Delete Payment Method
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE methodid = :methodid";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':methodid', $this->methodid);
        return $stmt->execute();
    }
}
?>
