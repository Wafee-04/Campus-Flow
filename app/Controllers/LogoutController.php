<?php

class LogoutController extends Controller
{
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        session_destroy();

        $this->redirect('/CampusFlow/public/index.php?url=login');
    }
}