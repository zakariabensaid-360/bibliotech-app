<?php

function addbook(Books $book, Categories $categorie)
{


    ob_start();
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $title          = trim($_POST['title']);
        $author         = trim($_POST['author']);
        $isbn           = trim($_POST['isbn']);
        $category       = trim($_POST['category']);
        $published_year = trim($_POST['published_year']);
        $quantity       = trim($_POST['quantity']);
       $ans =  $book->create($title, $author, $isbn, $published_year,  $category, $quantity);
       if($ans["ok"]) {
echo "ok";
       } else {
echo "not ok";
       }
    }
    $result = $categorie->getAll();
    $categories = $result["data"];
?>
    <div class="min-h-screen w-full flex items-center justify-center p-6 bg-slate-50">
        <div class="w-full max-w-2xl bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
            <h2 class="text-2xl font-bold text-slate-900">Add New Book</h2>
            <p class="text-sm text-slate-500 mt-1 mb-6">
                Fill in the details below to add a book to the library catalog.
            </p>

            <form method="POST" action="" class="space-y-5">
                <!-- Book Title & Category -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="title" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Book Title
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            placeholder="e.g., Clean Code"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900" />
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Category
                        </label>
                        <select
                            id="category"
                            name="category"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900">

                            <option value="" disabled selected>Select a category</option>
                            <?php for ($i = 0; $i < count($categories); $i++): ?>
                                <option value="<?= $categories[$i]->id ?> "> <?= $categories[$i]->label ?> </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <!-- Author & ISBN -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="author" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Author
                        </label>
                        <input
                            type="text"
                            id="author"
                            name="author"
                            placeholder="e.g., Robert C. Martin"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900" />
                    </div>

                    <div>
                        <label for="isbn" class="block text-sm font-medium text-slate-700 mb-1.5">
                            ISBN
                        </label>
                        <input
                            type="text"
                            id="isbn"
                            name="isbn"
                            placeholder="e.g., 978-0132350884"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900" />
                    </div>
                </div>

                <!-- Published Year & Quantity -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="published_year" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Published Year
                        </label>
                        <input
                            type="date"
                            id="published_year"
                            name="published_year"
                            placeholder="2024"
                            min="1000"
                            max="2100"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900" />
                    </div>

                    <div>
                        <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Quantity
                        </label>
                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            value="1"
                            min="1"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900" />
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button
                        type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-slate-900 rounded-lg hover:bg-slate-800 cursor-pointer">
                        Add Book
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php
    echo ob_get_clean();
}

?>