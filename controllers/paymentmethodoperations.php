<?php
include_once '../config/Database.php';
include_once '../models/PaymentMethod.php';

$database = new Database();
$db = $database->connect();

$paymentMethod = new PaymentMethod($db);

$action = $_GET['action'] ?? '';

switch($action) {
    case 'create':
        $data = json_decode(file_get_contents("php://input"));
        $paymentMethod->methodname = $data->methodname;
        echo $paymentMethod->create() ? json_encode(['message' => 'Payment Method created successfully']) : json_encode(['message' => 'Creation failed']);
        break;

    case 'read':
        $result = $paymentMethod->read();
        $methods = [];
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $methods[] = $row;
        }
        echo json_encode($methods);
        break;

    case 'readOne':
        $paymentMethod->methodid = $_GET['methodid'];
        $result = $paymentMethod->readOne();
        echo json_encode($result);
        break;

    case 'update':
        $data = json_decode(file_get_contents("php://input"));
        $paymentMethod->methodid = $data->methodid;
        $paymentMethod->methodname = $data->methodname;
        echo $paymentMethod->update() ? json_encode(['message' => 'Payment Method updated successfully']) : json_encode(['message' => 'Update failed']);
        break;

    case 'delete':
        $paymentMethod->methodid = $_GET['methodid'];
        echo $paymentMethod->delete() ? json_encode(['message' => 'Payment Method deleted successfully']) : json_encode(['message' => 'Deletion failed']);
        break;

    default:
        echo json_encode(['message' => 'No valid action specified']);
}
?>
