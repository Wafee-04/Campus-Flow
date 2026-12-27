<?php
require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/User.php';

class UserController extends Controller
{
    public function index()
    {
        // Only admins can access User Management
        Auth::requireRole(3);

        // Get the logged-in user's information
        $user = Auth::user();

        // Create the User model
        $userModel = new User();

        // Retrieve users and statistics
        $users = $userModel->getAllUsers();
        $statistics = $userModel->getStatistics();

        // Load the User Management view
        $this->view('admin/users', [
            'user' => $user,
            'users' => $users,
            'statistics' => $statistics
        ]);
    }
}