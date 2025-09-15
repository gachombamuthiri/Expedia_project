<?php
require_once("booking.php");

$booking = new Booking();

// Insert a new booking
if (isset($_POST['addBooking'])) {
    $result = $booking->InsertBooking(
        $_POST['FlightID'],
        $_POST['BookingDate'],
        $_POST['PaymentMethodID'],
        $_POST['BookingTypeID']
    );
    echo json_encode($result);
}

// Fetch booking details
if (isset($_GET['bookingid'])) {
    echo $booking->GetBookingDetails($_GET['bookingid']);
}

// Delete booking
if (isset($_POST['deleteBooking'])) {
    $result = $booking->DeleteBooking($_POST['BookingID']);
    echo json_encode($result);
}

// Get all bookings
if (isset($_GET['getBookings'])) {
    echo $booking->GetBookings();
}
?>
