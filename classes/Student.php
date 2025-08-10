<?php
class Student {
    private $studentsFile;

    public function __construct($studentsFile = 'data/students.json') {
        $this->studentsFile = $studentsFile;
        if (!file_exists($this->studentsFile)) {
            file_put_contents($this->studentsFile, json_encode([]));
        }
    }

    public function getAllStudents() {
        $json = file_get_contents($this->studentsFile);
        return json_decode($json, true);
    }

    public function getStudentById($id) {
        $students = $this->getAllStudents();
        foreach ($students as $student) {
            if ($student['id'] == $id) {
                return $student;
            }
        }
        return null;
    }

    public function addStudent($name, $age, $email, $course) {
        $students = $this->getAllStudents();

        // Create a unique ID (max existing ID + 1)
        $maxId = 0;
        foreach ($students as $s) {
            if ($s['id'] > $maxId) $maxId = $s['id'];
        }
        $newId = $maxId + 1;

        $students[] = [
            'id' => $newId,
            'name' => $name,
            'age' => $age,
            'email' => $email,
            'course' => $course
        ];

        file_put_contents($this->studentsFile, json_encode($students, JSON_PRETTY_PRINT));
    }

    public function updateStudent($id, $name, $age, $email, $course) {
        $students = $this->getAllStudents();
        foreach ($students as &$student) {
            if ($student['id'] == $id) {
                $student['name'] = $name;
                $student['age'] = $age;
                $student['email'] = $email;
                $student['course'] = $course;
                break;
            }
        }
        file_put_contents($this->studentsFile, json_encode($students, JSON_PRETTY_PRINT));
    }

    public function deleteStudent($id) {
        $students = $this->getAllStudents();
        $students = array_filter($students, function($student) use ($id) {
            return $student['id'] != $id;
        });
        // Reindex array
        $students = array_values($students);
        file_put_contents($this->studentsFile, json_encode($students, JSON_PRETTY_PRINT));
    }
}
?>
