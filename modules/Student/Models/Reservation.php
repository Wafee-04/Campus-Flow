<?php
class Reservation extends Model
{
    // Rooms that can be selected in the reservation form.
    public function getAvailableRooms()
    {
        return $this->fetchAll(
            "SELECT r.roomID, r.roomNumber, r.roomType, r.capacity, b.buildingName
             FROM Rooms r
             INNER JOIN Building b ON r.buildingID = b.buildingID
             WHERE r.roomStatus = 'Available'
             ORDER BY b.buildingName, r.roomNumber"
        );
    }

    public function getByStudent($studentID)
    {
        return $this->fetchAll(
            "SELECT rs.reservationID, rs.reservationDate, rs.startTime, rs.endTime,
                    rs.purpose, rs.reservationStatus, rs.requestedAt,
                    r.roomNumber, r.roomType, b.buildingName
             FROM Reservations rs
             INNER JOIN Rooms r ON rs.roomID = r.roomID
             INNER JOIN Building b ON r.buildingID = b.buildingID
             WHERE rs.userID = ?
             ORDER BY rs.requestedAt DESC, rs.reservationID DESC",
            'i',
            [$studentID]
        );
    }

    public function countPending($studentID)
    {
        return $this->fetchCount(
            "SELECT COUNT(*) AS total FROM Reservations
             WHERE userID = ? AND reservationStatus = 'Pending'",
            'i',
            [$studentID]
        );
    }

    public function findRoom($roomID)
    {
        return $this->fetchOne(
            "SELECT roomStatus FROM Rooms WHERE roomID = ?",
            'i',
            [$roomID]
        );
    }

    // True when the room is already booked for an overlapping time.
    public function hasConflict($data)
    {
        return $this->fetchCount(
            "SELECT COUNT(*) AS total FROM Reservations
             WHERE roomID = ? AND reservationDate = ?
             AND reservationStatus IN ('Pending', 'Approved')
             AND startTime < ? AND endTime > ?",
            'isss',
            [$data['roomID'], $data['reservationDate'], $data['endTime'], $data['startTime']]
        ) > 0;
    }

    public function create($studentID, $data)
    {
        return $this->execute(
            "INSERT INTO Reservations
             (roomID, userID, reservationDate, startTime, endTime, purpose)
             VALUES (?, ?, ?, ?, ?, ?)",
            'iissss',
            [
                $data['roomID'], $studentID, $data['reservationDate'],
                $data['startTime'], $data['endTime'], $data['purpose']
            ]
        ) !== false;
    }

    // Only the student's own pending request can be cancelled.
    public function cancel($reservationID, $studentID)
    {
        return $this->execute(
            "UPDATE Reservations
             SET reservationStatus = 'Cancelled'
             WHERE reservationID = ? AND userID = ? AND reservationStatus = 'Pending'",
            'ii',
            [$reservationID, $studentID]
        ) > 0;
    }
}
