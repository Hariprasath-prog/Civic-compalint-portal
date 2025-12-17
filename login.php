<?php
$conn = mysqli_connect("localhost", "root", "", "civic_complaints");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$name = $_POST['name'];
$email = $_POST['email'];
$complaint_type = $_POST['complaint_type'];
$description = $_POST['description'];
$photo_name = "";
if (!empty($_FILES['photo']['name'])) {
    $photo_name = time() . "_" . $_FILES['photo']['name'];
    move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photo_name);
}
$sql = "INSERT INTO complaints (name, email, complaint_type, description, photo)
        VALUES ('$name', '$email', '$complaint_type', '$description', '$photo_name')";
if (mysqli_query($conn, $sql)) {
    echo "<h3>Complaint submitted successfully!</h3>";
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);
?>
