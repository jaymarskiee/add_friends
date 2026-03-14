<?php
// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "friends_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Escape all input data to prevent SQL errors and SQL injection
$fullname = isset($_POST['fullname']) ? $conn->real_escape_string($_POST['fullname']) : '';
$birthday = isset($_POST['birthday']) ? $conn->real_escape_string($_POST['birthday']) : '';
$age = isset($_POST['age']) ? intval($_POST['age']) : 0;

$gender = isset($_POST['gender']) ? $conn->real_escape_string($_POST['gender']) : '';
$genderSpecify = isset($_POST['genderSpecify']) ? $conn->real_escape_string($_POST['genderSpecify']) : '';

$contact = isset($_POST['contact']) ? $conn->real_escape_string($_POST['contact']) : '';
$birthplace = isset($_POST['birthplace']) ? $conn->real_escape_string($_POST['birthplace']) : '';
$favorite_food = isset($_POST['favorite_food']) ? $conn->real_escape_string($_POST['favorite_food']) : '';
$message = isset($_POST['message']) ? $conn->real_escape_string($_POST['message']) : '';

// Handle colors (array to string)
$color = '';
if(isset($_POST['color']) && is_array($_POST['color'])){
    $color = implode(",", $_POST['color']);
}
if(isset($_POST['colorSpecify']) && $_POST['colorSpecify'] != ''){
    $color .= ($color ? ',' : '') . $conn->real_escape_string($_POST['colorSpecify']);
}

// Handle photo upload
$photo = "";
if(isset($_FILES['photo']) && $_FILES['photo']['name'] != "") {
    if(!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    $photo = time() . "_" . $_FILES['photo']['name'];
    move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/".$photo);
}

// Use escaped values in SQL
$sql = "INSERT INTO friends 
(fullname, birthday, age, gender, genderSpecify, color, contact, birthplace, favorite_food, message, photo)
VALUES 
('$fullname','$birthday','$age','$gender','$genderSpecify','$color','$contact','$birthplace','$favorite_food','$message','$photo')";

if ($conn->query($sql) === TRUE) {
    echo "Friend saved successfully!";
    echo "<br><a href='add_friend.html'>Add another friend</a>";
    echo "<br><a href='friends_list.php'>View all friends</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>