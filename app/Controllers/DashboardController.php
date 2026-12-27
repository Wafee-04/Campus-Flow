<?php
require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/Dashboard.php';

class DashboardController extends Controller
{
    public function index()
    {
        Auth::requireRole(3);

        $user = Auth::user();

        $dashboard = new Dashboard();
        $statistics = $dashboard->getStatistics();

        $this->view('admin/dashboard', [
            'user' => $user,
            'statistics' => $statistics
        ]);
    }
}