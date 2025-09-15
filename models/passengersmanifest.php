<?php
class PassengersManifest {
    private $conn;
    private $table = "PassengersManifest";

    public $PassengersManifestid;
    public $Bookingid;
    public $bookingclassid;
    public $price;
    public $currencyid;
    public $identificationdoc;
    public $Name;
    public $Dateofbirth;
    public $Gender;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create Passenger Record
    public function create() {
        $query = "INSERT INTO {$this->table} 
                  (Bookingid, bookingclassid, price, currencyid, identificationdoc, Name, Dateofbirth, Gender) 
                  VALUES (:Bookingid, :bookingclassid, :price, :currencyid, :identificationdoc, :Name, :Dateofbirth, :Gender)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':Bookingid', $this->Bookingid);
        $stmt->bindParam(':bookingclassid', $this->bookingclassid);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':currencyid', $this->currencyid);
        $stmt->bindParam(':identificationdoc', $this->identificationdoc);
        $stmt->bindParam(':Name', $this->Name);
        $stmt->bindParam(':Dateofbirth', $this->Dateofbirth);
        $stmt->bindParam(':Gender', $this->Gender);
        return $stmt->execute();
    }

    // Get All Records
    public function read() {
        $query = "SELECT * FROM {$this->table}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get Single Record by ID
    public function readSingle() {
        $query = "SELECT * FROM {$this->table} WHERE PassengersManifestid = :PassengersManifestid LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':PassengersManifestid', $this->PassengersManifestid);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update Record
    public function update() {
        $query = "UPDATE {$this->table} 
                  SET Bookingid = :Bookingid, bookingclassid = :bookingclassid, price = :price, 
                      currencyid = :currencyid, identificationdoc = :identificationdoc, Name = :Name, 
                      Dateofbirth = :Dateofbirth, Gender = :Gender 
                  WHERE PassengersManifestid = :PassengersManifestid";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':PassengersManifestid', $this->PassengersManifestid);
        $stmt->bindParam(':Bookingid', $this->Bookingid);
        $stmt->bindParam(':bookingclassid', $this->bookingclassid);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':currencyid', $this->currencyid);
        $stmt->bindParam(':identificationdoc', $this->identificationdoc);
        $stmt->bindParam(':Name', $this->Name);
        $stmt->bindParam(':Dateofbirth', $this->Dateofbirth);
        $stmt->bindParam(':Gender', $this->Gender);
        return $stmt->execute();
    }

    // Delete Record
    public function delete() {
        $query = "DELETE FROM {$this->table} WHERE PassengersManifestid = :PassengersManifestid";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':PassengersManifestid', $this->PassengersManifestid);
        return $stmt->execute();
    }
}
?>
