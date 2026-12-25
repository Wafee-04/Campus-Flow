<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

class Controller
{
    protected $conn;
    protected $studentID;

    public function __construct($conn)
    {
        $this->conn = $conn;

        $this->studentID = (int) $_SESSION['user_id'];
    }

    protected function view($view, $data = [])
    {
        $notificationModel = new Notification($this->conn);
        $data['notifications'] = $notificationModel->getLatest($this->studentID);
        $data['unreadCount'] = $notificationModel->countUnread($this->studentID);

   
        $data['message'] = $_SESSION['studentMessage'] ?? '';
        $data['messageType'] = $_SESSION['studentMessageType'] ?? 'success';
        unset($_SESSION['studentMessage'], $_SESSION['studentMessageType']);

        $data['activePage'] = $view;

        extract($data);
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/' . $view . '.php';
        require __DIR__ . '/../Views/footer.php';
    }


    protected function setMessage($message, $type = 'success')
    {
        $_SESSION['studentMessage'] = $message;
        $_SESSION['studentMessageType'] = $type;
    }

    protected function redirect($page)
    {
        // AJAX request: reply with JSON instead of reloading the page.
        if ($this->post('ajax') === '1') {
            $reply = [
                'success' => ($_SESSION['studentMessageType'] ?? '') === 'success',
                'message' => $_SESSION['studentMessage'] ?? ''
            ];
            unset($_SESSION['studentMessage'], $_SESSION['studentMessageType']);

            header('Content-Type: application/json');
            echo json_encode($reply);
            exit();
        }

        header('Location: index.php?page=' . $page);
        exit();
    }

    protected function post($name)
    {
        $value = $_POST[$name] ?? '';
        if (!is_string($value)) {
            return '';
        }

        return trim(str_replace("\r\n", "\n", $value));
    }

  
    protected function twoDigits($number)
    {
        return str_pad((string) $number, 2, '0', STR_PAD_LEFT);
    }

    protected function isValidDate($value, $format)
    {
        $date = DateTime::createFromFormat($format, $value);
        return $date && $date->format($format) === $value;
    }
}
