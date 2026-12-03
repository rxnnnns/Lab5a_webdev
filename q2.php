<!DOCTYPE html>
<html> <body>
    <?php
    $students = [
        ['name' => 'Aleya', 'program'=>'BIT', 'age'=>21],
        ['name' => 'Afiqah', 'program'=>'BIS', 'age'=>20],
        ['name' => 'Faqihah', 'program'=>'BIM', 'age'=>19],
        ['name' => 'Maisara', 'program'=>'BIK', 'age'=>22],

    ];
    ?>
    <table border="1">
        <tr><th>Name</th><th>Program</th><th>Age</th></tr>
        <?php foreach ($students as $student) { ?>
    <tr>
        <td><?= $student['name'] ?></td>
        <td><?= $student['program'] ?></td>
        <td><?= $student['age'] ?></td>

</tr>
<?php 
    } ?>
</table>