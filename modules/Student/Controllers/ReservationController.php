<?php
class ReservationController extends Controller
{
    public function index()
    {
        $reservationModel = new Reservation($this->conn);
        $reservations = $reservationModel->getByStudent($this->studentID);

        $counts = ['Pending' => 0, 'Approved' => 0, 'Rejected' => 0, 'Cancelled' => 0];
        foreach ($reservations as $reservation) {
            $counts[$reservation['reservationStatus']]++;
        }

        $this->view('reservations', [
            'pageTitle' => 'Reservations',
            'styles' => ['css/student.css', 'css/reservations.css'],
            'scripts' => ['js/reservations.js'],
            'rooms' => $reservationModel->getAvailableRooms(),
            'reservations' => $reservations,
            'totalCount' => $this->twoDigits(count($reservations)),
            'pendingCount' => $this->twoDigits($counts['Pending']),
            'approvedCount' => $this->twoDigits($counts['Approved']),
            'rejectedCount' => $this->twoDigits($counts['Rejected'])
        ]);
    }

    public function create()
    {
        $reservationModel = new Reservation($this->conn);
        $data = [
            'roomID' => (int) $this->post('roomID'),
            'reservationDate' => $this->post('reservationDate'),
            'startTime' => $this->post('startTime'),
            'endTime' => $this->post('endTime'),
            'purpose' => $this->post('purpose')
        ];
        $error = $this->validate($data);

        if ($error !== '') {
            $this->setMessage($error, 'error');
        } elseif ($reservationModel->create($this->studentID, $data)) {
            $this->setMessage('Your reservation request was submitted successfully.');
        } else {
            $this->setMessage('The reservation request could not be submitted. Please try again.', 'error');
        }

        $this->redirect('reservations');
    }

    public function cancel()
    {
        $reservationModel = new Reservation($this->conn);
        $reservationID = (int) $this->post('reservationID');

        if ($reservationModel->cancel($reservationID, $this->studentID)) {
            $this->setMessage('Your pending reservation request has been cancelled.');
        } else {
            $this->setMessage('Only your pending reservation requests can be cancelled.', 'error');
        }

        $this->redirect('reservations');
    }

    // Returns an error message, or an empty string when the request is valid.
    private function validate($data)
    {
        if ($data['roomID'] <= 0 || $data['reservationDate'] === '' || $data['startTime'] === ''
            || $data['endTime'] === '' || $data['purpose'] === '') {
            return 'Please complete all reservation fields.';
        }
        if (mb_strlen($data['purpose']) > 500) {
            return 'Purpose must be 500 characters or fewer.';
        }
        if (!$this->isValidDate($data['reservationDate'], 'Y-m-d')
            || !$this->isValidDate($data['startTime'], 'H:i')
            || !$this->isValidDate($data['endTime'], 'H:i')) {
            return 'Please enter a valid date and time.';
        }
        if ($data['reservationDate'] < date('Y-m-d')) {
            return 'Please select today or a future date.';
        }
        if ($data['startTime'] >= $data['endTime']) {
            return 'The end time must be later than the start time.';
        }
        if ($data['reservationDate'] === date('Y-m-d') && $data['startTime'] < date('H:i')) {
            return 'The start time has already passed. Please select a later time.';
        }

        $reservationModel = new Reservation($this->conn);
        $room = $reservationModel->findRoom($data['roomID']);
        if (!$room) {
            return 'The selected room could not be found.';
        }
        if ($room['roomStatus'] !== 'Available') {
            return 'This room is not currently available.';
        }
        if ($reservationModel->hasConflict($data)) {
            return 'This room already has a pending or approved reservation during that time.';
        }
        return '';
    }
}
