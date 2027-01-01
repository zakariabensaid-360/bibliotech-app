<?php

function adddvd(dvds $dvd, Categories $categorie)
{


    ob_start();
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $title          = trim($_POST['title']);
        $author         = trim($_POST['author']);
        $duration_min           = trim($_POST['duration_min']);
        $category       = trim($_POST['category']);
        $published_year = trim($_POST['published_year']);
        $quantity       = trim($_POST['quantity']);
       $ans =  $dvd->create($title, $author, $duration_min, $published_year,  $category, $quantity);
       if($ans["ok"]) {
echo "ok";
       } else {
echo $ans["error_sql"];
       }
    }
    $result = $categorie->getAll();
    $categories = $result["data"];
?>
<div class="min-h-screen w-full flex items-center justify-center p-6 bg-stone-50 text-stone-900">
    <div class="w-full max-w-2xl bg-white border border-stone-200 rounded-2xl p-8">
        <p class="text-xs font-medium uppercase tracking-widest text-amber-800">dvds</p>
        <h2 class="mt-1 text-2xl font-semibold tracking-tight text-stone-950">Add New dvd</h2>
        <p class="text-sm text-stone-500 mt-1 mb-6">
            Fill in the details below to add a dvd to the library catalog.
        </p>

        <form method="POST" action="" class="space-y-5">
            <!-- dvd Title & Category -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-sm font-medium text-stone-700 mb-1.5">
                        dvd Title
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        placeholder="e.g., Clean Code"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition" />
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-stone-700 mb-1.5">
                        Category
                    </label>
                    <select
                        id="category"
                        name="category"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition">

                        <option value="" disabled selected>Select a category</option>
                        <?php for ($i = 0; $i < count($categories); $i++): ?>
                            <option value="<?= $categories[$i]->id ?> "> <?= $categories[$i]->label ?> </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <!-- Author & duration_min -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="author" class="block text-sm font-medium text-stone-700 mb-1.5">
                        Author
                    </label>
                    <input
                        type="text"
                        id="author"
                        name="author"
                        placeholder="e.g., Robert C. Martin"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition" />
                </div>

                <div>
                    <label for="duration_min" class="block text-sm font-medium text-stone-700 mb-1.5">
                        duration_min
                    </label>
                    <input
                        type="text"
                        id="duration_min"
                        name="duration_min"
                        placeholder="e.g., 978-0132350884"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition" />
                </div>
            </div>

            <!-- Published Year & Quantity -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="published_year" class="block text-sm font-medium text-stone-700 mb-1.5">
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
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition" />
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-stone-700 mb-1.5">
                        Quantity
                    </label>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        value="1"
                        min="1"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition" />
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-stone-100">
                <button
                    type="submit"
                    class="px-5 py-2.5 text-sm font-medium text-stone-50 bg-stone-900 rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 active:scale-[0.99] transition cursor-pointer">
                    Add dvd
                </button>
            </div>
        </form>
    </div>
</div>
<?php
    echo ob_get_clean();
}

?>