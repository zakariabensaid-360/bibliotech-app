<?php

function searchbook(Books $book)
{
    ob_start();
    $data = [];
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $q = $_POST["q"] ?? "";
        $result = $book->search($q);
        if($result["ok"]) {
             $data = $result["data"];
        } else {
            echo $result["message"];
        }
       
    }

?>
    <div class="w-full p-6 md:p-8 bg-stone-50 min-h-screen text-stone-900 overflow-y-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-medium uppercase tracking-widest text-amber-800">Books</p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-stone-950">Search Books</h1>
                <p class="text-sm text-stone-500 mt-1">Find books in the catalog by title, author, or ISBN.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white border border-stone-200 text-stone-700 w-fit">
                3 Results
            </span>
        </div>

        <!-- Simple Search Bar -->
        <form method="POST" class="bg-white rounded-2xl border border-stone-200 p-3 mb-6 flex flex-col sm:flex-row gap-3">
            <input
                type="search"
                name="q"
                placeholder="Search by title, author, or ISBN..."
                class="flex-1 rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition" />
            <button
                type="submit"
                class="px-5 py-2.5 text-sm font-medium text-stone-50 bg-stone-900 rounded-xl hover:bg-stone-800 transition-colors cursor-pointer shrink-0">
                Search
            </button>
        </form>

        <!-- Book Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

        <?php if(count($data) == 0) {
           echo "not found";
        } ?>
            <?php for ($i = 0; $i < count($data); $i++): ?>
                <article class="min-w-0 overflow-hidden bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-300 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-900 ring-1 ring-amber-200/70">
                                <?= $data[$i]["id"] ?>
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/70 shrink-0">
                                <?= $data[$i]["copies_number"] ?> copies
                            </span>
                        </div>
                        <h2 class="text-base font-semibold text-stone-950 leading-snug break-words">
                            <?= $data[$i]["title"] ?>
                        </h2>
                        <p class="text-sm text-stone-500 mt-1 break-words">
                            <?= $data[$i]["author"] ?>
                        </p>
                    </div>

                    <div>
                        <div class="mt-5 pt-4 border-t border-stone-100 space-y-2 text-xs text-stone-600">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-stone-400 font-medium shrink-0">ISBN</span>
                                <span class="font-mono text-stone-700 truncate">978-1449373320</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-stone-400 font-medium shrink-0">Release Date</span>
                                <span class="text-stone-700 truncate">2024-03-16</span>
                            </div>
                        </div>

                        <div class="mt-4 pt-3.5 border-t border-stone-100 flex items-center gap-2">
                            <a
                                href="#"
                                class="flex-1 inline-flex items-center justify-center px-3 py-1.5 rounded-lg text-xs font-medium border border-stone-200 bg-stone-50 text-stone-700 hover:bg-stone-100 hover:text-stone-950 transition-colors">
                                View Details
                            </a>
                            <a
                                href="#"
                                class="flex-1 inline-flex items-center justify-center px-3 py-1.5 rounded-lg text-xs font-medium bg-stone-900 text-stone-50 hover:bg-stone-800 transition-colors">
                                Loan Book
                            </a>
                        </div>
                    </div>
                </article>
            <?php endfor; ?>

        </div>
    </div>

<?php

    echo ob_get_clean();
}
?>