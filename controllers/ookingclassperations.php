<?php
require_once("../models/BookingClass.php");

header("Content-Type: application/json");

$bookingClass = new BookingClass();

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST': // Insert a new booking class
        $data = json_decode(file_get_contents("php://input"), true);
        if (!empty($data['classid']) && !empty($data['classtype'])) {
            $response = $bookingClass->Insert_BookingClass($data['classid'], $data['classtype']);
            echo json_encode($response);
        } else {
            echo json_encode(["status" => "error", "message" => "Missing classid or classtype"]);
        }
        break;

    case 'GET': // Fetch booking class details
        if (isset($_GET['classid'])) {
            $classid = intval($_GET['classid']);
            $response = $bookingClass->GetBookingClassDetails($classid);
            echo $response;
        } else {
            echo json_encode(["status" => "error", "message" => "classid parameter is required"]);
        }
        break;

    case 'DELETE': // Delete booking class
        if (isset($_GET['classid'])) {
            $classid = intval($_GET['classid']);
            $response = $bookingClass->DeleteBookingClass($classid);
            echo json_encode($response);
        } else {
            echo json_encode(["status" => "error", "message" => "classid parameter is required"]);
        }
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Invalid request method"]);
        break;
}
?>
