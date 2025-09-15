<?php
header("Content-Type: application/json");

// connect to DB (adjust DB name, username, and password as needed)
$conn = new mysqli("localhost", "root", "watetugachomba6?", "expediaflightbooking");

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => $conn->connect_error]));
}

// save country
if (isset($_POST['savecountry'])) {
    $countryid   = intval($_POST['countryid']);
    $countryname = $conn->real_escape_string($_POST['countryname']);

    // check if country already exists
    $check = $conn->query("SELECT * FROM countries WHERE countryname='$countryname'");
    if ($check->num_rows > 0) {
        echo json_encode(["status" => "exists"]);
    } else {
        if ($countryid == 0) {
            // insert new
            $insert = $conn->query("INSERT INTO countries (countryname) VALUES ('$countryname')");
            if ($insert) {
                echo json_encode(["status" => "success"]);
            } else {
                echo json_encode(["status" => "error", "message" => $conn->error]);
            }
        } else {
            // update existing
            $update = $conn->query("UPDATE countries SET countryname='$countryname' WHERE id=$countryid");
            if ($update) {
                echo json_encode(["status" => "success"]);
            } else {
                echo json_encode(["status" => "error", "message" => $conn->error]);
            }
        }
    }
    exit;
}

// get countries
if (isset($_GET['getcountries'])) {
    $result = $conn->query("SELECT countryid, countryname, 0 as cities, 0 as airports, 0 as airlines FROM country");
    $countries = [];
    while ($row = $result->fetch_assoc()) {
        $countries[] = $row;
    }
    echo json_encode($countries);
    exit;
}
?>
