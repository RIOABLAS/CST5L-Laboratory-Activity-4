<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Information</title>
</head>
<body>

<?php
    class Course {
        public $course_id;
        public $course_name;
        public $course_instructor;

        public function __construct($course_id, $course_name, $course_instructor) {
            $this->course_id = $course_id;
            $this->course_name = $course_name;
            $this->course_instructor = $course_instructor;
        }
    }

    $course1 = new Course("CST5L", "Web Development", "Kyle Gian Latina");
    $course2 = new Course("CS11", "Computer Architecture", "Modesto Tarrazona");
    $course3 = new Course("S12", "Software Engineering", "Randy Ardena");
?>

<h2>Course Information</h2>

<table>
    <tr>
        <th>ID Number</th>
        <th>Name</th>
        <th>Instructor</th>
    </tr>
    <tr>
        <td><?php echo $course1->course_id; ?></td>
        <td><?php echo $course1->course_name; ?></td>
        <td><?php echo $course1->course_instructor; ?></td>
    </tr>
    <tr>
        <td><?php echo $course2->course_id; ?></td>
        <td><?php echo $course2->course_name; ?></td>
        <td><?php echo $course2->course_instructor; ?></td>
    </tr>
    <tr>
        <td><?php echo $course3->course_id; ?></td>
        <td><?php echo $course3->course_name; ?></td>
        <td><?php echo $course3->course_instructor; ?></td>
    </tr>
    
</body>
</html>