<?php
require_once 'database.php';

class Attendance extends Database {
    protected $table = 'attendance';

    // Create attendance record
    public function createAttendance($student_id, $date, $status) {
        $data = [
            'student_id' => $student_id,
            'date' => $date,
            'status' => $status,
            'time_recorded' => date('Y-m-d H:i:s')
        ];
        return $this->create($this->table, $data);
    }

    // Get all attendance records
    public function getAttendance() {
        $sql = "SELECT a.*, s.name as student_name, s.course 
                FROM attendance a 
                JOIN students s ON a.student_id = s.id 
                ORDER BY a.date DESC, s.name";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Get attendance by student ID
    public function getAttendanceByStudent($student_id) {
        return $this->read($this->table, 'student_id = :student_id', ['student_id' => $student_id]);
    }

    // Get attendance by ID
    public function getAttendanceById($id) {
        $result = $this->read($this->table, 'id = :id', ['id' => $id]);
        return !empty($result) ? $result[0] : null;
    }

    // Update attendance
    public function updateAttendance($id, $student_id, $date, $status) {
        $data = [
            'student_id' => $student_id,
            'date' => $date,
            'status' => $status,
            'last_updated' => date('Y-m-d H:i:s')
        ];
        return $this->update($this->table, $data, 'id = :id', ['id' => $id]);
    }

    // Delete attendance record
    public function deleteAttendance($id) {
        return $this->delete($this->table, 'id = :id', ['id' => $id]);
    }

    // Get attendance statistics for a student
    public function getAttendanceStats($student_id) {
        $sql = "SELECT 
                    COUNT(*) as total_records,
                    SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_count,
                    SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent_count,
                    SUM(CASE WHEN status = 'Late' THEN 1 ELSE 0 END) as late_count
                FROM attendance 
                WHERE student_id = :student_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':student_id', $student_id);
        $stmt->execute();
        return $stmt->fetch();
    }
}
?>
