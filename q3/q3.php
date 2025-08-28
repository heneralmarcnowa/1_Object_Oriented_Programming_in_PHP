<?php
class Student {
    private $name;
    private $courses = [];
    private $courseFee = 1450;

    public function __construct($name) {
        $this->name = $name;
    }

    public function addCourse($courseName) {
        $this->courses[] = $courseName;
        echo $this->name . " has been enrolled in " . $courseName . "\n";
    }

    public function deleteCourse($courseName) {
        $index = array_search($courseName, $this->courses);
        if ($index !== false) {
            unset($this->courses[$index]);
            $this->courses = array_values($this->courses); // reindex
            echo $courseName . " has been removed from " . $this->name . "'s enrollment\n";
        } else {
            echo $this->name . " is not enrolled in " . $courseName . "\n";
        }
    }

    public function getCourses() {
        return $this->courses;
    }

    public function getTotalFee() {
        return count($this->courses) * $this->courseFee;
    }

    public function displayInfo() {
        echo "Student Name: " . $this->name . "\n";
        echo "Enrolled Courses: " . (empty($this->courses) ? "None" : implode(", ", $this->courses)) . "\n";
        echo "Total Enrollment Fee: " . $this->getTotalFee() . " PHP\n";
        echo "Number of Courses: " . count($this->courses) . "\n";
    }
}

// Test the class

// Create a student object
$student = new Student("Maria Santos");

// Enroll the student in courses/subjects
$student->addCourse("CS Thesis Writing");
$student->addCourse("Software Engineer 2");
$student->addCourse("Professional Elective");

echo "\n";
$student->displayInfo();

// Delete a course
echo "\n--- Removing a course ---\n";
$student->deleteCourse("Professional Elective");

echo "\n";
$student->displayInfo();
?>

