<?php

function updatebook(Books $book)
{
    $id = $_GET["id"];
    ob_start();
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $ans = $book->get($id);
        if ($ans["ok"]) {
            $data = $ans["data"];
            $title = $data["title"];
            $author         = $data["author"];
            $isbn           = $data["isbn"];
            $published_year = $data['realase_date'];
            $quantity       = $data['copies_number'];
            $bookId = $data["id"];
        }
    };


    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $updatedTitle =  trim($_POST['title']);
        $updatedAuthor = trim($_POST['author']);
        $updatedIsbn = trim($_POST['isbn']);
        $updatedPublished_year = trim($_POST['published_year']);
        $updatedQuantity = trim($_POST['quantity']);
        
        $book->update($id, $updatedTitle);
        redirect("dashboard.php?route=books");
    }
?>
<div class="min-h-screen w-full flex items-center justify-center p-6 bg-slate-50">
    <div class="w-full max-w-2xl bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Update Book</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Modify the details below to update this book in the library catalog.
                </p>
            </div>
            <?php if (!empty($bookId)): ?>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-600 shrink-0">
                    #<?= (int) $bookId ?>
                </span>
            <?php endif; ?>
        </div>

        <form method="POST" action="dashboard.php?route=updatebook&id=<?= (int) $bookId ?>" class="space-y-5">
            <input type="hidden" name="id" value="<?= (int) $bookId ?>">

            <!-- Book Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Book Title
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= htmlspecialchars((string) ($title ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="e.g., Clean Code"
                    required
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900"
                />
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
                        value="<?= htmlspecialchars((string) ($author ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="e.g., Robert C. Martin"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900"
                    />
                </div>

                <div>
                    <label for="isbn" class="block text-sm font-medium text-slate-700 mb-1.5">
                        ISBN
                    </label>
                    <input
                        type="text"
                        id="isbn"
                        name="isbn"
                        value="<?= htmlspecialchars((string) ($isbn ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="e.g., 978-0132350884"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900"
                    />
                </div>
            </div>

            <!-- Release Date & Quantity -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="published_year" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Release Date
                    </label>
                    <input
                        type="date"
                        id="published_year"
                        name="published_year"
                        value="<?= htmlspecialchars((string) ($published_year ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900"
                    />
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Quantity
                    </label>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="0"
                        value="<?= (int) ($quantity ?? 0) ?>"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900"
                    />
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a
                    href="dashboard.php?route=books"
                    class="px-4 py-2.5 text-sm font-medium text-slate-700 bg-slate-50 border border-slate-200 rounded-lg hover:bg-slate-100 transition-colors"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="px-5 py-2.5 text-sm font-medium text-white bg-slate-900 rounded-lg hover:bg-slate-800 transition-colors cursor-pointer"
                >
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
<?php
    echo ob_get_clean();
}

?>