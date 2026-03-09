<?php
    include 'connections.php';
    $bookId = $_GET['id'];


    $sql = "DELETE FROM BOOKS WHERE BookId=$bookId";


    if(mysqli_query($db_connection, $sql)) {
       header("Location: index.php?delete=success");
    } else {
       header("Location: index.php?delete=error");
    }

?>