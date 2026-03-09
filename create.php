<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Add New Book</title>
</head>
<body class="bg-gray-100 p-8">  

<section class="flex flex-col  items-center justify-center py-12 px-4">
    <form class="md:gap-10 lg:gap-20 max-w-2xl w-full" action="process.php" method="post">
        
       
        <div class="p-5  self-center">
            <div class="header text-center mb-6">
                <h1 class="text-3xl font-bold text-blue-500">Add New Book</h1>
            </div>
            
            <div class="mb-5">
                <label class="block text-sm text-gray-500 mb-2">Book Title</label>
                <input type="text" name="BookTitle" placeholder="Fairy tale" class="w-full px-3 py-3 border border-gray-300 rounded-lg text-sm outline-none focus:border-indigo-500 transition-colors"/>
            </div>

            <div class="mb-5">
                <label class="block text-sm text-gray-500 mb-2">Book Author</label>
                <input type="text" name="BookAuthor" placeholder="Author name" class="w-full px-3 py-3 border border-gray-300 rounded-lg text-sm outline-none focus:border-indigo-500 transition-colors"/>
            </div>

            <div class="mb-5">
                <label class="block text-sm text-gray-500 mb-2">Book Type</label>
                <select name="BookType"  class="w-full px-3 py-3 border border-gray-300 rounded-lg text-sm outline-none focus:border-indigo-500 transition-colors">
                    <option value="Adventure">Adventure</option>
                    <option value="Fantasy">Fantasy</option>
                    <option value="ScienceFiction">Science Fiction</option>
                    <option value="Horror">Horror</option>
                </select>
            </div>

            <div class="mb-5">
                <label class="block text-sm text-gray-500 mb-2">Book Description</label>
                <textarea rows="4" name="BookDescription" class="w-full px-3 py-3 border border-gray-300 rounded-lg text-sm outline-none resize-y focus:border-indigo-500 transition-colors"></textarea>
            </div>

            <button type="submit" name="createBook" class="w-full py-3.5 bg-blue-500 text-white rounded-lg text-sm cursor-pointer transition-all hover:-translate-y-0.5">
                Add Book
            </button>
        </div>
        
      
    </form>
</section>
   
</body>
</html>