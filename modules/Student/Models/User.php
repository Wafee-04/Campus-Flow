<?php
class User extends Model
{
    public function findById($userID)
    {
        return $this->fetchOne(
            "SELECT u.userID, u.userName, u.email, u.accountStatus,
                    r.roleName, d.departmentName
             FROM Users u
             LEFT JOIN Roles r ON u.roleID = r.roleID
             LEFT JOIN Department d ON u.departmentID = d.departmentID
             WHERE u.userID = ?",
            'i',
            [$userID]
        );
    }

    public function updateProfile($userID, $fullName, $email)
    {
        return $this->execute(
            "UPDATE Users SET userName = ?, email = ? WHERE userID = ?",
            'ssi',
            [$fullName, $email, $userID]
        ) !== false;
    }
}
