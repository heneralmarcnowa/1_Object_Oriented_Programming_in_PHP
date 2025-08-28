<?php
require_once 'database.php';

class Student extends Database {
    protected $table = 'students';

    // Create a new student
    public function createStudent($name, $email, $course) {
        $data = [
            'name' => $name,
            'email' => $email,
            'course' => $course,
            'date_created' => date('Y-m-d H:i:s')
        ];
        return $this->create($this->table, $data);
    }

    // Get all students
    public function getStudents() {
        return $this->read($this->table);
    }

    // Get student by ID
    public function getStudentById($id) {
        $result = $this->read($this->table, 'id = :id', ['id' => $id]);
        return !empty($result) ? $result[0] : null;
    }

    // Update student
    public function updateStudent($id, $name, $email, $course) {
        $data = [
            'name' => $name,
            'email' => $email,
            'course' => $course,
            'last_updated' => date('Y-m-d H:i:s')
        ];
        return $this->update($this->table, $data, 'id = :id', ['id' => $id]);
    }

    // Delete student
    public function deleteStudent($id) {
        return $this->delete($this->table, 'id = :id', ['id' => $id]);
    }
}
?>
