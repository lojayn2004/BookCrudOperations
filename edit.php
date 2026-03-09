<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Edit Book</title>
</head>
<body class="bg-gray-100 p-8">  

<section class="flex flex-col  items-center justify-center py-12 px-4">
    <form class="md:gap-10 lg:gap-20 max-w-2xl w-full" action="process.php" method="post">

        <?php
    include 'connections.php';
    $bookId = $_GET['id'];


    $sql = "SELECT * FROM BOOKS WHERE BOOKID = $bookId";
    $result = mysqli_query($db_connection, $sql);


    $row = mysqli_fetch_array($result);
    ?>

        
        
       
        <div class="p-5  self-center">
            <div class="header text-center mb-6">
                <h1 class="text-3xl font-bold text-blue-500">Edit Book Details</h1>
            </div>
            
            <div class="mb-5">
                <label class="block text-sm text-gray-500 mb-2">Book Title</label>
                <input type="text" name="BookTitle" value="<?php echo $row['BookTitle']; ?>" class="w-full px-3 py-3 border border-gray-300 rounded-lg text-sm outline-none focus:border-indigo-500 transition-colors"/>
            </div>

            <div class="mb-5">
                <label class="block text-sm text-gray-500 mb-2">Book Author</label>
                <input type="text" name="BookAuthor" value="<?php echo $row['BookAuthor']; ?>" class="w-full px-3 py-3 border border-gray-300 rounded-lg text-sm outline-none focus:border-indigo-500 transition-colors"/>
            </div>


               <div class="mb-5 hidden">
               
                <input type="text" name="id" value="<?php echo $row['BookId']; ?>" class="w-full px-3 py-3 border border-gray-300 rounded-lg text-sm outline-none focus:border-indigo-500 transition-colors"/>
            </div>

            <div class="mb-5">
                <label class="block text-sm text-gray-500 mb-2">Book Type</label>
                <select name="BookType"  class="w-full px-3 py-3 border border-gray-300 rounded-lg text-sm outline-none focus:border-indigo-500 transition-colors">
                    <option value="Adventure" <?php if($row["BookType"] == "Adventure") echo "selected"; ?> >Adventure</option>
<option value="Fantasy" <?php if($row["BookType"] == "Fantasy") echo "selected"; ?>>Fantasy</option>
<option value="ScienceFiction" <?php if($row["BookType"] == "ScienceFiction") echo "selected"; ?>>Science Fiction</option>
<option value="Horror" <?php if($row["BookType"] == "Horror") echo "selected"; ?>>Horror</option>
                </select>
            </div>

            <div class="mb-5">
                <label class="block text-sm text-gray-500 mb-2">Book Description</label>
                <textarea rows="4"  name="BookDescription" class="w-full px-3 py-3 border border-gray-300 rounded-lg text-sm outline-none resize-y focus:border-indigo-500 transition-colors">
                    <?php echo htmlspecialchars($row['BookDescription']); ?>
                </textarea>
            </div>

            <button type="submit" name="editBook" class="w-full py-3.5 bg-blue-500 text-white rounded-lg text-sm cursor-pointer transition-all hover:-translate-y-0.5">
                Edit Book
            </button>
        </div>
        
      
    </form>
</section>
   
</body>
</html>