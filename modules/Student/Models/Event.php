<?php
class Event extends Model
{
    // Upcoming events with the number of registrations and this student's own status.
    public function getUpcomingForStudent($studentID)
    {
        return $this->fetchAll(
            "SELECT e.eventID, e.eventTitle, e.eventDetails, e.eventDate, e.eventStart,
                    e.eventEnd, e.eventLocation, e.registrationDeadline, e.registrationCapacity,
                    (SELECT COUNT(*) FROM EventRegistration er
                     WHERE er.eventID = e.eventID
                     AND er.registrationStatus = 'Registered') AS registeredTotal,
                    (SELECT COUNT(*) FROM EventRegistration mine
                     WHERE mine.eventID = e.eventID AND mine.userID = ?
                     AND mine.registrationStatus = 'Registered') AS isRegistered
             FROM Events e
             WHERE e.eventStatus = 'Scheduled' AND e.eventDate >= ?
             ORDER BY e.eventDate ASC, e.eventStart ASC",
            'is',
            [$studentID, date('Y-m-d')]
        );
    }

    // The next few events for the dashboard.
    public function getUpcoming($limit = 5)
    {
        return $this->fetchAll(
            "SELECT eventTitle, eventDate, eventStart, eventLocation
             FROM Events
             WHERE eventStatus = 'Scheduled' AND eventDate >= ?
             ORDER BY eventDate ASC, eventStart ASC
             LIMIT ?",
            'si',
            [date('Y-m-d'), $limit]
        );
    }

    public function countRegistrations($studentID)
    {
        return $this->fetchCount(
            "SELECT COUNT(*) AS total FROM EventRegistration
             WHERE userID = ? AND registrationStatus = 'Registered'",
            'i',
            [$studentID]
        );
    }

    // One event with the details needed to check whether registration is allowed.
    public function findForRegistration($eventID)
    {
        return $this->fetchOne(
            "SELECT e.eventStatus, e.eventDate, e.registrationDeadline, e.registrationCapacity,
                    (SELECT COUNT(*) FROM EventRegistration er
                     WHERE er.eventID = e.eventID
                     AND er.registrationStatus = 'Registered') AS registeredTotal
             FROM Events e
             WHERE e.eventID = ?",
            'i',
            [$eventID]
        );
    }

    // Registers the student, or activates a registration that was cancelled before.
    public function register($eventID, $studentID)
    {
        return $this->execute(
            "INSERT INTO EventRegistration (eventID, userID, registrationStatus)
             VALUES (?, ?, 'Registered')
             ON DUPLICATE KEY UPDATE registrationStatus = 'Registered',
                                     registrationDate = CURRENT_TIMESTAMP",
            'ii',
            [$eventID, $studentID]
        ) !== false;
    }

    public function cancelRegistration($eventID, $studentID)
    {
        return $this->execute(
            "UPDATE EventRegistration
             SET registrationStatus = 'Cancelled'
             WHERE eventID = ? AND userID = ? AND registrationStatus = 'Registered'",
            'ii',
            [$eventID, $studentID]
        ) > 0;
    }
}
