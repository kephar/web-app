<?php
include 'db_connection.php';

if(isset($_POST['title']) && isset($_FILES['file'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $course = mysqli_real_escape_string($conn,$_POST['course_code']);
    $lecturer = mysqli_real_escape_string($conn,$_POST['lecturer']);
    $uploaded_by = mysqli_real_escape_string($conn,$_POST['uploaded_by']);

    $fileName = $_FILES['file']['name'];
    $fileTmp = $_FILES['file']['tmp_name'];

    $uploadDir = "uploads/";

    // Optional: Rename file to prevent duplicates
    $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
    $fileNameNew = time() . '_' . preg_replace("/[^a-zA-Z0-9_-]/", "", pathinfo($fileName, PATHINFO_FILENAME)) . '.' . $fileExt;

    if(move_uploaded_file($fileTmp, $uploadDir.$fileNameNew)){
        $sql = "INSERT INTO notes (title, course_code, description, lecturer, uploaded_by, file_name, upload_date)
                VALUES ('$title', '$course', '$description', '$lecturer', '$uploaded_by', '$fileNameNew', NOW())";

        if(mysqli_query($conn,$sql)){
            echo "Upload successful!";
        } else {
            echo "Database error: ".mysqli_error($conn);
        }
    } else {
        echo "Failed to upload file!";
    }

} else {
    echo "No file selected!";
}
?>