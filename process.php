<?php 

include("connections.php");


if(isset($_POST["createBook"])) {
    
    $title = isset($_POST["BookTitle"]) ? trim($_POST["BookTitle"]) : '';
    $author = isset($_POST["BookAuthor"]) ? trim($_POST["BookAuthor"]) : '';
    $type = isset($_POST["BookType"]) ? trim($_POST["BookType"]) : '';
    $description = isset($_POST["BookDescription"]) ? trim($_POST["BookDescription"]) : '';
    
    
    $title = filter_var($title, FILTER_SANITIZE_STRING);
    $author = filter_var($author, FILTER_SANITIZE_STRING);
    $type = filter_var($type, FILTER_SANITIZE_STRING);
    $description = filter_var($description, FILTER_SANITIZE_STRING);


    $sql = "INSERT INTO BOOKS 
        (BookTitle, BookAuthor, BookType, BookDescription)
        VALUES ('$title', '$author', '$type', '$description')";

    if(mysqli_query($db_connection, $sql)) {
        header("Location: index.php?success=Book Added Successfully");
        exit();
    } else {
        header("Location: index.php?error=" . urlencode("Error adding book: " . mysqli_error($db_connection)));
        exit();
    }
}

if(isset($_POST["editBook"])) {
    
    $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

    $title = isset($_POST["BookTitle"]) ? trim($_POST["BookTitle"]) : '';
    $author = isset($_POST["BookAuthor"]) ? trim($_POST["BookAuthor"]) : '';
    $type = isset($_POST["BookType"]) ? trim($_POST["BookType"]) : '';
    $description = isset($_POST["BookDescription"]) ? trim($_POST["BookDescription"]) : '';
    
    
    $title = filter_var($title, FILTER_SANITIZE_STRING);
    $author = filter_var($author, FILTER_SANITIZE_STRING);
    $type = filter_var($type, FILTER_SANITIZE_STRING);
    $description = filter_var($description, FILTER_SANITIZE_STRING);

    if($id > 0) {
        $sql = "UPDATE BOOKS SET 
            BookTitle = '$title',
            BookAuthor = '$author',
            BookType = '$type',
            BookDescription = '$description'
            WHERE BookId = $id";

        if(mysqli_query($db_connection, $sql)) {
            header("Location: index.php?success=Book Updated Successfully");
            exit();
        } else {
            header("Location: index.php?error=" . urlencode("Error updating book: " . mysqli_error($db_connection)));
            exit();
        }
    } else {
        header("Location: index.php?error=Invalid Book ID");
        exit();
    }
}



?>