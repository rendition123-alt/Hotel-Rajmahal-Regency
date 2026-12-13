<?php
require 'config/db.php';
require 'config/mail_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['enquiry_type'] ?? 'general';
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $event_date = !empty($_POST['event_date']) ? $_POST['event_date'] : null;
    $venue = trim($_POST['venue_or_room'] ?? '');
    $pax = trim($_POST['pax_or_rooms'] ?? '');
    $subject = trim($_POST['subject'] ?? 'Website Enquiry');
    $message = trim($_POST['message'] ?? '');

    $stmt = $pdo->prepare("INSERT INTO enquiries (enquiry_type, name, phone, email, event_date, venue_or_room, pax_or_rooms, subject, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$type, $name, $phone, $email, $event_date, $venue, $pax, $subject, $message]);

    $to = HOTEL_NOTIFY_EMAIL;
    $mailSubject = "[Hotel Website] " . strtoupper($type) . " Enquiry from $name";
    $body = "Name: $name
Phone: $phone
Email: $email
Date: $event_date
Venue/Room: $venue
Pax/Rooms: $pax
Message:
$message";
    $headers = "From: noreply@hotelrajmahalregency.in
Reply-To: $email";
    @mail($to, $mailSubject, $body, $headers);

    echo "<script>alert('Thank you! Your enquiry has been received and logged.'); window.location='contact.php';</script>";
}
?>
