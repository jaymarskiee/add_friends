<?php
// delete_friend.php

$conn = new mysqli("localhost", "root", "", "friends_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get friend ID from GET request
if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // Get the photo filename to delete it
    $result = $conn->query("SELECT photo FROM friends WHERE id=$id");
    if($result && $row = $result->fetch_assoc()){
        if(!empty($row['photo'])){
            $photoPath = "uploads/".$row['photo'];
            if(file_exists($photoPath)){
                unlink($photoPath); // delete the photo
            }
        }
    }

    // Delete the friend from database
    $conn->query("DELETE FROM friends WHERE id=$id");
}

// Redirect back to friends list
header("Location: friends_list.php");
exit;
?>