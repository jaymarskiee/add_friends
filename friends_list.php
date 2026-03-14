<?php
// friends_list.php

$conn = new mysqli("localhost", "root", "", "friends_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM friends ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Friends List</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Roboto', sans-serif;
    background: #f5f7fa;
    color: #333;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 20px;
}
h1 {
    text-align: center;
    color: #1f3c88;
    margin-bottom: 40px;
}
.friend-card {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    display: flex;
    align-items: center;
    margin-bottom: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    position: relative;
}
.friend-photo {
    width: 120px;
    height: 120px;
    border-radius: 10px;
    object-fit: cover;
    margin-right: 20px;
    border: 2px solid #ccc;
}
.friend-info {
    flex: 1;
}
.friend-info p {
    margin: 5px 0;
    font-size: 14px;
    color: #555;
}
.button {
    display: inline-block;
    margin-top: 10px;
    background: #e74c3c;
    color: #fff;
    padding: 8px 15px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}
.button:hover {
    background: #c0392b;
}
.add-button {
    display: inline-block;
    margin-bottom: 30px;
    background: #1f3c88;
    color: #fff;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}
.add-button:hover {
    background: #16326b;
}
@media (max-width: 600px) {
    .friend-card {
        flex-direction: column;
        align-items: flex-start;
    }
    .friend-photo {
        margin-bottom: 15px;
    }
}
</style>
</head>
<body>

<div class="container">
    <h1>Friends List</h1>
    <a class="add-button" href="add_friend.html">Add New Friend</a>

    <?php
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo '<div class="friend-card">';
            $photoPath = $row['photo'] ? 'uploads/'.$row['photo'] : 'https://via.placeholder.com/120';
            echo '<img class="friend-photo" src="'.$photoPath.'" alt="Friend Photo">';
            echo '<div class="friend-info">';
            echo '<p><strong>Name:</strong> '.$row['fullname'].'</p>';
            echo '<p><strong>Birthday:</strong> '.$row['birthday'].'</p>';
            echo '<p><strong>Age:</strong> '.$row['age'].'</p>';
            echo '<p><strong>Gender:</strong> '.$row['gender'].' '.$row['genderSpecify'].'</p>';
            echo '<p><strong>Colors:</strong> '.$row['color'].'</p>';
            echo '<p><strong>Contact:</strong> '.$row['contact'].'</p>';
            echo '<p><strong>Birthplace:</strong> '.$row['birthplace'].'</p>';
            echo '<p><strong>Favorite Food:</strong> '.$row['favorite_food'].'</p>';
            echo '<p><strong>Message:</strong> '.$row['message'].'</p>';

            // Remove button
            echo '<a href="delete_friend.php?id='.$row['id'].'" onclick="return confirm(\'Are you sure you want to remove this friend?\')" class="button">Remove</a>';

            echo '</div></div>';
        }
    } else {
        echo '<p style="text-align:center; margin-top:30px;">No friends found. Add some!</p>';
    }

    $conn->close();
    ?>
</div>

</body>
</html>