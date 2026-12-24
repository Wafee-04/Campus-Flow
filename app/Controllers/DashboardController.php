<?php

require_once __DIR__ . '/../Core/Auth.php';

class DashboardController extends Controller
{
    public function index()
    { 
        Auth::requireLogin();

        $user = Auth::user();

        $this->view('admin/dashboard', [
            'user' => $user
        ]);
    }
}