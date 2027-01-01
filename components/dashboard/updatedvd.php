<?php

function updatedvd(Dvds $dvd)
{
    $id = $_GET["id"];
    ob_start();
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $ans = $dvd->get($id);
        if ($ans["ok"]) {
            $data = $ans["data"];
            $title = $data["title"];
            $author         = $data["author"];
            $duration_min           = $data["duration_min"];
            $published_year = $data['realase_date'];
            $quantity       = $data['copies_number'];
            $dvdId = $data["id"];
        }
    };


    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $updatedTitle =  trim($_POST['title']);
        $updatedAuthor = trim($_POST['author']);
        $updatedduration_min = trim($_POST['duration_min']);
        $updatedPublished_year = trim($_POST['published_year']);
        $updatedQuantity = trim($_POST['quantity']);
        
        $dvd->update($id, $updatedTitle);
        redirect("dashboard.php?route=dvds");
    }
?>
<div class="min-h-screen w-full flex items-center justify-center p-6 bg-stone-50 text-stone-900">
    <div class="w-full max-w-2xl bg-white border border-stone-200 rounded-2xl p-8">
        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <p class="text-xs font-medium uppercase tracking-widest text-amber-800">dvds</p>
                <h2 class="mt-1 text-2xl font-semibold tracking-tight text-stone-950">Update dvd</h2>
                <p class="text-sm text-stone-500 mt-1">
                    Modify the details below to update this dvd in the library catalog.
                </p>
            </div>
            <?php if (!empty($dvdId)): ?>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-stone-100 text-stone-600 shrink-0">
                    #<?= (int) $dvdId ?>
                </span>
            <?php endif; ?>
        </div>

        <form method="POST" action="dashboard.php?route=updatedvd&id=<?= (int) $dvdId ?>" class="space-y-5">
            <input type="hidden" name="id" value="<?= (int) $dvdId ?>">

            <!-- dvd Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-stone-700 mb-1.5">
                    dvd Title
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= htmlspecialchars((string) ($title ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="e.g., Clean Code"
                    required
                    class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition"
                />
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
                        value="<?= htmlspecialchars((string) ($author ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="e.g., Robert C. Martin"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition"
                    />
                </div>

                <div>
                    <label for="duration_min" class="block text-sm font-medium text-stone-700 mb-1.5">
                        duration_min
                    </label>
                    <input
                        type="text"
                        id="duration_min"
                        name="duration_min"
                        value="<?= htmlspecialchars((string) ($duration_min ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="e.g., 978-0132350884"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition"
                    />
                </div>
            </div>

            <!-- Release Date & Quantity -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="published_year" class="block text-sm font-medium text-stone-700 mb-1.5">
                        Release Date
                    </label>
                    <input
                        type="date"
                        id="published_year"
                        name="published_year"
                        value="<?= htmlspecialchars((string) ($published_year ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition"
                    />
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-stone-700 mb-1.5">
                        Quantity
                    </label>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="0"
                        value="<?= (int) ($quantity ?? 0) ?>"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition"
                    />
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-stone-100">
                <a
                    href="dashboard.php?route=dvds"
                    class="px-4 py-2.5 text-sm font-medium text-stone-700 bg-stone-50 border border-stone-200 rounded-xl hover:bg-stone-100 hover:text-stone-950 transition-colors"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="px-5 py-2.5 text-sm font-medium text-stone-50 bg-stone-900 rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 active:scale-[0.99] transition cursor-pointer"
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