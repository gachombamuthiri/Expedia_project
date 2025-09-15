<?php
class FlightModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get flight details by ID
    public function getFlight($flightId) {
        $stmt = $this->conn->prepare("CALL GetFlightDetails(?)");
        $stmt->bind_param("i", $flightId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Insert new flight
    public function addFlight($flightId, $airlineId, $departureTime, $departureCity, $arrivalTime, $destinationCity) {
        $stmt = $this->conn->prepare("CALL Insert_Flight(?,?,?,?,?,?)");
        $stmt->bind_param("iissss", $flightId, $airlineId, $departureTime, $departureCity, $arrivalTime, $destinationCity);
        return $stmt->execute();
    }

    // Update existing flight
    public function updateFlight($flightId, $airlineId, $departureTime, $departureCity, $arrivalTime, $destinationCity) {
        $stmt = $this->conn->prepare("CALL Update_Flight(?,?,?,?,?,?)");
        $stmt->bind_param("iissss", $flightId, $airlineId, $departureTime, $departureCity, $arrivalTime, $destinationCity);
        return $stmt->execute();
    }

    // Delete a flight
    public function deleteFlight($flightId) {
        $stmt = $this->conn->prepare("CALL Delete_Flight(?)");
        $stmt->bind_param("i", $flightId);
        return $stmt->execute();
    }
}
?>
