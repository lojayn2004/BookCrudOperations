<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Book Details</title>
</head>
<body>

<div class="book-details">
    

    <?php
      include 'connections.php';
      $bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
      $sql = "SELECT * FROM books WHERE BookId = $bookId";
      $result = mysqli_query($db_connection, $sql);
      $row = mysqli_fetch_array($result);
    ?>


    <div class="max-w-2xl mx-auto">
        <a href="index.php" class="inline-block mb-4 text-blue-600 hover:text-blue-800">
            ← Back to Books
        </a>
        
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-600 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">Book Details</h2>
            </div>
            
            <div class="p-6">
                <table class="w-full">
                    <tr class="border-b">
                        <td class="py-3 font-semibold text-gray-600 w-32">Book ID:</td>
                        <td class="py-3">#<?php echo $row['BookId']; ?></td>
                    </tr>
                    <tr class="border-b">
                        <td class="py-3 font-semibold text-gray-600">Title:</td>
                        <td class="py-3 font-medium"><?php echo $row['BookTitle']; ?></td>
                    </tr>
                    <tr class="border-b">
                        <td class="py-3 font-semibold text-gray-600">Author:</td>
                        <td class="py-3"><?php echo $row['BookAuthor']; ?></td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold text-gray-600">Description:</td>
                        <td class="py-3"><?php echo $row['BookDescription']; ?></td>
                    </tr>
                    
                    <tr class="border-b">
                        <td class="py-3 font-semibold text-gray-600">Type:</td>
                        <td class="py-3"><?php echo $row['BookType']; ?></td>
                    </tr>
                    
                </table>
                
                <div class="mt-6 flex space-x-3">
                    <a href="edit.php?id=<?php echo $row['BookId']; ?>" 
                       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                        Edit
                    </a>
                    <a href="delete.php?id=<?php echo $row['BookId']; ?>" 
                       onclick="return confirm('Delete this book?')"
                       class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition">
                        Delete
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

    

    
</body>
</html>