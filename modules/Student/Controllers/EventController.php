<?php
class EventController extends Controller
{
    public function index()
    {
        $eventModel = new Event($this->conn);
        $events = $eventModel->getUpcomingForStudent($this->studentID);
        $registeredCount = 0;

        foreach ($events as $key => $event) {
            if ($event['isRegistered']) {
                $registeredCount++;
            }
            $events[$key]['isFull'] = $this->isFull($event);
            $events[$key]['isClosed'] = $this->isDeadlinePassed($event);
        }

        $this->view('events', [
            'pageTitle' => 'Events',
            'styles' => ['css/student.css', 'css/events.css'],
            'scripts' => ['js/events.js'],
            'events' => $events,
            'registeredCount' => $this->twoDigits($registeredCount)
        ]);
    }

    public function register()
    {
        $eventModel = new Event($this->conn);
        $eventID = (int) $this->post('eventID');
        $error = $this->getRegistrationError($eventID);

        if ($error !== '') {
            $this->setMessage($error, 'error');
        } elseif ($eventModel->register($eventID, $this->studentID)) {
            $this->setMessage('You have successfully registered for the event.');
        } else {
            $this->setMessage('Registration could not be completed. Please try again.', 'error');
        }

        $this->redirect('events');
    }

    public function cancel()
    {
        $eventModel = new Event($this->conn);
        $eventID = (int) $this->post('eventID');

        if ($eventModel->cancelRegistration($eventID, $this->studentID)) {
            $this->setMessage('Your event registration has been cancelled.');
        } else {
            $this->setMessage('No active registration was found for this event.', 'error');
        }

        $this->redirect('events');
    }

    // Returns the reason a student cannot register, or an empty string if they can.
    private function getRegistrationError($eventID)
    {
        $eventModel = new Event($this->conn);
        $event = $eventModel->findForRegistration($eventID);

        if (!$event) {
            return 'Event not found.';
        }
        if ($event['eventStatus'] !== 'Scheduled' || $event['eventDate'] < date('Y-m-d')) {
            return 'This event is no longer available for registration.';
        }
        if ($this->isDeadlinePassed($event)) {
            return 'The registration deadline has passed.';
        }
        if ($this->isFull($event)) {
            return 'This event has reached its registration capacity.';
        }
        return '';
    }

    private function isDeadlinePassed($event)
    {
        return $event['registrationDeadline'] !== null
            && strtotime($event['registrationDeadline']) < time();
    }

    private function isFull($event)
    {
        return $event['registrationCapacity'] !== null
            && $event['registeredTotal'] >= $event['registrationCapacity'];
    }
}
