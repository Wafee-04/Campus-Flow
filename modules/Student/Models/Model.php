<?php
class Model
{
    protected $conn;
    protected $errorCode = 0;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    protected function fetchAll($sql, $types = '', $values = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== '') {
            $stmt->bind_param($types, ...$values);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $rows;
    }

    protected function fetchOne($sql, $types = '', $values = [])
    {
        $rows = $this->fetchAll($sql, $types, $values);
        return $rows[0] ?? null;
    }

    protected function fetchCount($sql, $types = '', $values = [])
    {
        $row = $this->fetchOne($sql, $types, $values);
        return (int) $row['total'];
    }

    protected function execute($sql, $types, $values)
    {
        $this->errorCode = 0;

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param($types, ...$values);
            $stmt->execute();
            $affectedRows = $stmt->affected_rows;
            $stmt->close();

            return $affectedRows;
        } catch (mysqli_sql_exception $error) {
            $this->errorCode = $error->getCode();
            return false;
        }
    }

    public function isDuplicateError()
    {
        return $this->errorCode === 1062;
    }
}
