<?php
require_once __DIR__ . '/../Core/Model.php';

class Dashboard extends Model
{
    public function getStatistics()
    {
        $statistics = [];

        $result = $this->db->query(
            "SELECT COUNT(*) AS total FROM users"
        );
        $statistics['totalUsers'] = $result->fetch_assoc()['total'];

        $result = $this->db->query(
            "SELECT COUNT(*) AS total FROM events
             WHERE eventStatus = 'Active'"
        );
        $statistics['activeEvents'] = $result->fetch_assoc()['total'];

        $result = $this->db->query(
            "SELECT COUNT(*) AS total FROM announcements"
        );
        $statistics['announcements'] = $result->fetch_assoc()['total'];

        $result = $this->db->query(
            "SELECT COUNT(*) AS total FROM complaints
             WHERE complaintStatus = 'Pending'"
        );
        $statistics['pendingComplaints'] = $result->fetch_assoc()['total'];

        return $statistics;
    }
}