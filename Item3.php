<?php
class Student {
    private $name;
    private $courses = [];
    const COURSE_FEE = 1450;

    public function __construct($name) {
        $this->name = $name;
    }

    public function addCourse($course) {
        $this->courses[] = $course;
    }

    public function removeCourse($course) {
        $index = array_search($course, $this->courses);
        if ($index !== false) {
            unset($this->courses[$index]);
            // reindex array to avoid gaps
            $this->courses = array_values($this->courses);
        }
    }

    public function getTotalFee() {
        return count($this->courses) * self::COURSE_FEE;
    }

    public function showEnrollment() {
        echo "Student: {$this->name}" . PHP_EOL;
        echo "Enrolled Courses: " . implode(", ", $this->courses) . PHP_EOL;
        echo "Total Fee: PHP " . $this->getTotalFee() . PHP_EOL;
    }
}

// ✅ Example usage
$student = new Student("John Mark Solis");
$student->addCourse("Math");
$student->addCourse("Science");
$student->addCourse("Programming");
$student->removeCourse("Science");

$student->showEnrollment();
?>
