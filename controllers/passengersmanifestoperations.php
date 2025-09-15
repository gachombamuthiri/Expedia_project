<?php
include_once '../models/PassengersManifest.php';

class PassengersManifestController {
    private $db;
    private $model;

    public function __construct($db) {
        $this->db = $db;
        $this->model = new PassengersManifest($db);
    }

    // Create Passenger
    public function create($data) {
        $this->model->Bookingid = $data['Bookingid'];
        $this->model->bookingclassid = $data['bookingclassid'];
        $this->model->price = $data['price'];
        $this->model->currencyid = $data['currencyid'];
        $this->model->identificationdoc = $data['identificationdoc'];
        $this->model->Name = $data['Name'];
        $this->model->Dateofbirth = $data['Dateofbirth'];
        $this->model->Gender = $data['Gender'];
        return $this->model->create();
    }

    // Get All Passengers
    public function getAll() {
        return $this->model->read();
    }

    // Get Passenger by ID
    public function getById($id) {
        $this->model->PassengersManifestid = $id;
        return $this->model->readSingle();
    }

    // Update Passenger
    public function update($id, $data) {
        $this->model->PassengersManifestid = $id;
        $this->model->Bookingid = $data['Bookingid'];
        $this->model->bookingclassid = $data['bookingclassid'];
        $this->model->price = $data['price'];
        $this->model->currencyid = $data['currencyid'];
        $this->model->identificationdoc = $data['identificationdoc'];
        $this->model->Name = $data['Name'];
        $this->model->Dateofbirth = $data['Dateofbirth'];
        $this->model->Gender = $data['Gender'];
        return $this->model->update();
    }

    // Delete Passenger
    public function delete($id) {
        $this->model->PassengersManifestid = $id;
        return $this->model->delete();
    }
}
?>
