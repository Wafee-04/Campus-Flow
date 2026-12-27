<?php

require_once __DIR__ . '/../Core/Database.php';

class AuthController extends Controller
{
    
    public function login()
    {
        $this->view('auth/login', [
            'error' => ''
        ]);
    }

    
    public function authenticate()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        
        if ($email === '' || $password === '') {
            $this->view('auth/login', [
                'error' => 'Please fill in all fields.'
            ]);
            return;
        }

       
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->view('auth/login', [
                'error' => 'Please enter a valid email address.'
            ]);
            return;
        }

        
        if (!preg_match('/@(student\.aiub\.edu|aiub\.edu)$/i', $email)) {
            $this->view('auth/login', [
                'error' => 'Please use your official AIUB email address.'
            ]);
            return;
        }

        
        $conn = Database::connect();

        $stmt = $conn->prepare(
            "SELECT userID, userName, email, passwordHash,
                    roleID, accountStatus
             FROM users
             WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        
        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (
                password_verify($password, $user['passwordHash']) &&
                $user['accountStatus'] === 'Active'
            ) {
                if (isset($_POST['remember'])) {
                    setcookie(
                        "remembered_email",
                        $email,
                        time() + (30 * 24 * 60 * 60),
                        "/CampusFlow/",
                        "",
                        false,
                        true
                    );
                } else {
                    setcookie(
                        "remembered_email",
                        "",
                        time() - 3600,
                        "/CampusFlow/"
                    );
                }

                
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['userID'];
                $_SESSION['user_name'] = $user['userName'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role_id'] = $user['roleID'];

                $stmt->close();

                
                switch ((int)$user['roleID']) {

                    case 1:
                        $this->redirect(
                            '/CampusFlow/public/index.php?url=student/dashboard'
                        );
                        break;

                    case 2:
                        $this->redirect(
                            '/CampusFlow/public/index.php?url=faculty/dashboard'
                        );
                        break;

                    case 3:
                        $this->redirect(
                            '/CampusFlow/public/index.php?url=admin/dashboard'
                        );
                        break;

                    case 4:
                        $this->redirect(
                            '/CampusFlow/public/index.php?url=maintenance/dashboard'
                        );
                        break;

                    default:
                        session_destroy();

                        $this->view('auth/login', [
                            'error' => 'Invalid user role.'
                        ]);
                        return;
                }
            }
        }

        $stmt->close();

        
        $this->view('auth/login', [
            'error' => 'Invalid email, password or inactive account.'
        ]);
    }
}