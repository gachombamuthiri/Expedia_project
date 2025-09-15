<?php
require_once 'FlightModel.php';

class FlightController {
    private $model;

    public function __construct($db) {
        $this->model = new FlightModel($db);
    }

    // View flight by ID
    public function viewFlight($flightId) {
        $data = $this->model->getFlight($flightId);
        if ($data) {
            return json_encode($data);
        } else {
            return json_encode(["message" => "Flight not found."]);
        }
    }

    // Add new flight
    public function createFlight($flightId, $airlineId, $departureTime, $departureCity, $arrivalTime, $destinationCity) {
        if ($this->model->addFlight($flightId, $airlineId, $departureTime, $departureCity, $arrivalTime, $destinationCity)) {
            return json_encode(["message" => "Flight added successfully."]);
        } else {
            return json_encode(["message" => "Failed to add flight."]);
        }
    }

    // Update flight
    public function editFlight($flightId, $airlineId, $departureTime, $departureCity, $arrivalTime, $destinationCity) {
        if ($this->model->updateFlight($flightId, $airlineId, $departureTime, $departureCity, $arrivalTime, $destinationCity)) {
            return json_encode(["message" => "Flight updated successfully."]);
        } else {
            return json_encode(["message" => "Failed to update flight."]);
        }
    }

    // Delete flight
    public function removeFlight($flightId) {
        if ($this->model->deleteFlight($flightId)) {
            return json_encode(["message" => "Flight deleted successfully."]);
        } else {
            return json_encode(["message" => "Failed to delete flight."]);
        }
    }
}
?>
