<?php
require_once __DIR__ . "/../models/studentModel.php";

$action = $_GET['action'] ?? 'index';

if ($action === 'create') {

    require __DIR__ . "/../views/students/create.php";

} elseif ($action === 'store') {

    insertStudent($_POST['name'], $_POST['email'], $_POST['course']);
    header("Location: index.php");
    exit;

} elseif ($action === 'edit') {

    $student = getStudentById($_GET['id']);
    require __DIR__ . "/../views/students/edit.php";

} elseif ($action === 'update') {

    updateStudent(
        $_POST['id'],
        $_POST['name'],
        $_POST['email'],
        $_POST['course']
    );
    header("Location: index.php");
    exit;

} elseif ($action === 'delete') {

    deleteStudent($_GET['id']);
    header("Location: index.php");
    exit;

} else {

    $students = getAllStudents();
    require __DIR__ . "/../views/students/index.php";
}
