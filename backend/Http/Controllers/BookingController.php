<?php
class BookingController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    // Add a booking
    public function addBooking($data) {
        $bookingsRef = $this->db->getReference('bookings');
        $newBooking = $bookingsRef->push([
            'movieId' => $data['movieId'],
            'userId' => $data['userId'],
            'seats' => $data['seats'],
            'time' => $data['time']
        ]);
        echo json_encode(['status' => 'success', 'key' => $newBooking->getKey()]);
    }

    // List bookings (for admin or user)
    public function listBookings() {
        $bookingsRef = $this->db->getReference('bookings');
        $bookings = $bookingsRef->getValue();
        echo json_encode($bookings);
    }
}
