<?php
class Complaint extends Model
{
    public function getByStudent($studentID)
    {
        return $this->fetchAll(
            "SELECT complaintID, complaintDescription, category, complaintStatus,
                    submissionDate, resolutionNotes, resolvedAt
             FROM Complaints
             WHERE submittedBy = ?
             ORDER BY submissionDate DESC, complaintID DESC",
            'i',
            [$studentID]
        );
    }

    public function countActive($studentID)
    {
        return $this->fetchCount(
            "SELECT COUNT(*) AS total FROM Complaints
             WHERE submittedBy = ?
             AND complaintStatus IN ('Submitted', 'Assigned', 'In Progress')",
            'i',
            [$studentID]
        );
    }

    public function create($studentID, $description, $category)
    {
        return $this->execute(
            "INSERT INTO Complaints (submittedBy, complaintDescription, category)
             VALUES (?, ?, ?)",
            'iss',
            [$studentID, $description, $category]
        ) !== false;
    }
}
