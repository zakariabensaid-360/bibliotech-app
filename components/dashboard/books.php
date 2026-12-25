<?php
require_once __DIR__ . "../../../utilities/redirect.php";
function books(Books $book): void
{
  ob_start();

  $result = $book->getAll();
  $books = $result["data"];
  $totalBooks = count($books);


  if($_SERVER["REQUEST_METHOD"]  === "POST" || $_SERVER["REQUEST_METHOD"]  === "GET"  ) {
    $action = $_POST["action"] ?? "";
    if($action == "delete-book") {
    $id = $_POST["id"];
    $status =  $book->delete($id);
    redirect("dashboard.php?route=books");
    }

    if($action == "search-book") {
      echo "test";
    }
  }
?>
<div class="w-full p-6 md:p-8 bg-slate-50 text-slate-900 overflow-y-auto">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
      <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">All Books</h1>
        <p class="text-sm text-slate-500 mt-1">Browse every book currently registered in the library catalog.</p>
      </div>
      <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white border border-slate-200 text-slate-700 shadow-sm w-fit">
        <?= $totalBooks ?> <?= $totalBooks === 1 ? 'Title' : 'Titles' ?>
      </span>
    </div>

    <form method="GET" action="dashboard.php" class="bg-white rounded-xl border border-slate-200 p-4 mb-6 shadow-sm flex flex-col sm:flex-row gap-3">
      <input type="hidden" name="action" value="books">

      <input
        type="text"
        name="q"
        value="<?= htmlspecialchars($searchQuery ?? '', ENT_QUOTES, 'UTF-8') ?>"
        placeholder="Search by title..."
        class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900"
      />

      <select
        name="author"
        aria-label="Filter by author"
        class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 sm:w-52"
      >
        <option value="">All authors</option>
        <?php foreach ($authors ?? [] as $author): ?>
          <option value="<?= htmlspecialchars((string) $author, ENT_QUOTES, 'UTF-8') ?>" <?= ($selectedAuthor ?? '') === $author ? 'selected' : '' ?>>
            <?= htmlspecialchars((string) $author, ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>

      <button
        type="submit"
        class="px-4 py-2 text-sm font-medium text-white bg-slate-900 rounded-lg hover:bg-slate-800 transition-colors cursor-pointer"
      >
        Filter
      </button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($books as $book): ?>
        <div class="min-w-0 overflow-hidden bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
          <div>
            <div class="flex items-start justify-between gap-3 mb-3">
              <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-600 shrink-0">
                #<?= htmlspecialchars((string) $book->id, ENT_QUOTES, 'UTF-8') ?>
              </span>
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium shrink-0 <?= (int) $book->copies_number > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' ?>">
                <?= (int) $book->copies_number ?> <?= (int) $book->copies_number === 1 ? 'copy' : 'copies' ?>
              </span>
            </div>
            <h2 class="text-lg font-semibold text-slate-900 leading-snug break-words">
              <?= htmlspecialchars((string) $book->title, ENT_QUOTES, 'UTF-8') ?>
            </h2>
            <p class="text-sm text-slate-500 mt-1 break-words">
              by <?= htmlspecialchars((string) $book->author, ENT_QUOTES, 'UTF-8') ?>
            </p>
          </div>

          <div>
            <div class="mt-5 pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-600">
              <div class="flex items-center justify-between gap-2">
                <span class="text-slate-400 font-medium shrink-0">ISBN</span>
                <span class="font-mono text-slate-700 truncate"><?= htmlspecialchars((string) $book->isbn, ENT_QUOTES, 'UTF-8') ?></span>
              </div>
              <div class="flex items-center justify-between gap-2">
                <span class="text-slate-400 font-medium shrink-0">Release Date</span>
                <span class="text-slate-700 truncate"><?= htmlspecialchars((string) $book->realase_date, ENT_QUOTES, 'UTF-8') ?></span>
              </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
              <a
                href="dashboard.php?route=updatebook&id=<?= (int) $book->id ?>"
                class="flex-1 inline-flex items-center justify-center px-3 py-1.5 rounded-lg text-xs font-medium border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100 transition-colors">
                Update
              </a>

              <form
                action="dashboard.php?route=books"
                method="POST"
                class="flex-1"
                onsubmit="return confirm('Delete this book?');">
                <input type="hidden" name="action" value="delete-book" />
                <input type="hidden" name="id" value="<?= (int) $book->id ?>">
                <button
                  type="submit"
                  class="w-full inline-flex items-center justify-center px-3 py-1.5 rounded-lg text-xs font-medium border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 transition-colors cursor-pointer">
                  Delete
                </button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php
  echo ob_get_clean();
}

?>