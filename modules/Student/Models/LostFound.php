<?php
class LostFound extends Model
{
    public function getOpenReports()
    {
        return $this->fetchAll(
            "SELECT lfID, reportType, itemName, itemDescription, location, lfDate, itemStatus
             FROM LostFound
             WHERE itemStatus = 'Open'
             ORDER BY lfDate DESC, lfID DESC"
        );
    }

    public function create($studentID, $data)
    {
        return $this->execute(
            "INSERT INTO LostFound
             (reportType, reportedBy, itemName, itemDescription, location, lfDate)
             VALUES (?, ?, ?, ?, ?, ?)",
            'sissss',
            [
                $data['reportType'], $studentID, $data['itemName'],
                $data['itemDescription'], $data['location'], $data['lfDate']
            ]
        ) !== false;
    }
}
