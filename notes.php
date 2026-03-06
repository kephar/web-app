<?php
include 'db_connection.php'; // Connect to MariaDB
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Notes</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Available Study Notes</h2>

<div class="notes-grid">

<?php
// Fetch all notes from MariaDB
$sql = "SELECT * FROM notes ORDER BY upload_date DESC";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo '<div class="card">';
        echo '<h3>'.$row['title'].'</h3>';
        echo '<p><b>Course:</b> '.$row['course_code'].'</p>';
        echo '<p><b>Lecturer:</b> '.$row['lecturer'].'</p>';
        echo '<p><b>Uploaded By:</b> '.$row['uploaded_by'].'</p>';
        echo '<p><b>Description:</b> '.$row['description'].'</p>';
        echo '<p><b>Uploaded On:</b> '.$row['upload_date'].'</p>';
        echo '<a href="uploads/'.$row['file_name'].'" class="download-btn" download>Download</a>';
        echo '</div>';
    }
} else {
    echo '<p class="no-notes">No notes uploaded yet. Be the first to upload!</p>';
}
?>

</div>
</div>

<footer>
&copy; 2026 Student Notes App. All Rights Reserved.
</footer>

</body>
</html>