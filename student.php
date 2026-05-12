<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
</head>
<body>

<?php
    class Student {
        public $id_number;
        public $name;
        public $year_level;
        public $course;

        public function __construct($id_number, $name, $year_level, $course) {
            $this->id_number = $id_number;
            $this->name = $name;
            $this->year_level = $year_level;
            $this->course = $course;
        }
    }

    $student1 = new Student("514023", "Rio Ablas", "3rd Year", "Computer Science");
    $student2 = new Student("514024", "Jane Doe", "2nd Year", "Information Technology");
    $student3 = new Student("514025", "John Smith", "1st Year", "Software Engineering");
?>

<h2>Student Information</h2>

<table>
    <tr>
        <th>ID Number</th>
        <th>Name</th>
        <th>Year Level</th>
        <th>Course</th>
    </tr>
    <tr>
        <td><?php echo $student1->id_number; ?></td>
        <td><?php echo $student1->name; ?></td>
        <td><?php echo $student1->year_level; ?></td>
        <td><?php echo $student1->course; ?></td>
    </tr>
    <tr>
        <td><?php echo $student2->id_number; ?></td>
        <td><?php echo $student2->name; ?></td>
        <td><?php echo $student2->year_level; ?></td>
        <td><?php echo $student2->course; ?></td>
    </tr>
    <tr>
        <td><?php echo $student3->id_number; ?></td>
        <td><?php echo $student3->name; ?></td>
        <td><?php echo $student3->year_level; ?></td>
        <td><?php echo $student3->course; ?></td>
    </tr>
    
</body>
</html>