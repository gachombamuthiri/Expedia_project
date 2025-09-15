<?php
require_once("Airport.php");

$airport = new Airport();

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == "add") {
        $airportid = $_POST['airportid'] ?? 'NULL';
        $airportname = $_POST['airportname'];
        $cityid = $_POST['cityid'];
        echo json_encode($airport->Insert_Airport($airportid, $airportname, $cityid));
    }

    if ($action == "getAll") {
        echo $airport->GetAirports();
    }

    if ($action == "getDetail") {
        $airportid = $_POST['airportid'];
        echo $airport->GetAirportDetails($airportid);
    }

    if ($action == "delete") {
        $airportid = $_POST['airportid'];
        echo json_encode($airport->DeleteAirport($airportid));
    }
}
?>
