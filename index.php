

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Show All Books</title>
</head>
<body class="bg-gray-100 p-8">  

    <header>
               <div class="text-sm text-white w-full">

   <nav class="relative h-[70px] flex items-center justify-between px-6 md:px-16 lg:px-24 xl:px-32 py-4 bg-white text-gray-900 transition-all shadow">

       <p> Book System </p>
       <ul class="hidden md:flex items-center space-x-8 md:pl-28">
           <li><a href="create.php">Add Book</a></li>
           
       </ul>


       <div class="mobile-menu absolute top-[70px] left-0 w-full bg-white shadow-sm p-6 hidden md:hidden">
           <ul class="flex flex-col space-y-4 text-lg">
                 <li><a href="create.php">Add Book</a></li>
            
           </ul>
       </div>
   </nav>
</div>

    </header> 

    <div class="books-table max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-800">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Id</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Title</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Author</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Type</th>
        
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    include("connections.php");
                    $sql = "SELECT * FROM BOOKS";
                    $result = mysqli_query($db_connection, $sql);

                    while($row = mysqli_fetch_array($result)) {
                    ?>
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo $row['BookId']; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo $row['BookTitle']; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo $row['BookAuthor']; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo $row['BookType']; ?></td>
                       
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="book-info.php?id=<?php echo $row['BookId']; ?>" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-xs">
                                    View
                                </a>
                                <a href="edit.php?id=<?php echo $row['BookId']; ?>" class="inline-flex items-center px-3 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-xs">
                                    Edit
                                </a>
                                <a href="#" class="inline-flex items-center px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-xs" onclick="confirmDelete(<?php echo $row['BookId']; ?>, '<?php echo $row['BookTitle']; ?>')">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php
                    }
                    mysqli_close($db_connection);
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>



    <script src="./js/navbar.js"></script>

    
    <script src="./js/delete-modal.js">
   
    </script>

</body>
</html>