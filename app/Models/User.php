
<?php
require_once __DIR__ . '/../Core/Model.php';

class User extends Model
{
    // Get all users with their role and department names
    public function getAllUsers()
    {
        $sql = "SELECT
                    u.userID,
                    u.userName,
                    u.email,
                    u.roleID,
                    r.roleName,
                    u.departmentID,
                    d.departmentName,
                    u.accountStatus
                FROM users u
                INNER JOIN roles r
                    ON u.roleID = r.roleID
                LEFT JOIN department d
                    ON u.departmentID = d.departmentID
                ORDER BY u.userID DESC";

        $result = $this->db->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get user statistics
    public function getStatistics()
    {
        $statistics = [];

        $sql = "SELECT
                    COUNT(*) AS totalUsers,
                    SUM(roleID = 1) AS students,
                    SUM(roleID = 2) AS faculty,
                    SUM(roleID = 4) AS staff
                FROM users";

        $result = $this->db->query($sql);

        $statistics = $result->fetch_assoc();

        return $statistics;
    }
}
