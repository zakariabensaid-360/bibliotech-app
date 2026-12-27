<?php
function loans(Loans $loans, Members $members, Books $books)
{

    $LoansResult = $loans->getAllLoans();
    $Loansdata = $LoansResult["data"];

    $MembersResult = $members->getAll();
    $MembersData = $MembersResult["data"];

    $BooksResults = $books->getAll();
    $BooksData = $BooksResults["data"];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action = $_POST["action"];

        if ($action == "register") {
            $memberId = $_POST["member_id"];
            $bookId = $_POST["book_id"];
            $loan_date = $_POST["loan_date"];
            $return_date = $_POST["return_date"];
            $loans->createLoan($memberId, $bookId, $loan_date, $return_date);
        } 

        if ($action == "delete") {
             $loanId = $_POST["loan_id"];
             $loans->delete($loanId);
        } 

     redirect("dashboard.php?route=loans");
    }
    ob_start();

?>
<div class="min-h-screen w-full bg-stone-50 p-6 md:p-8 text-stone-900 overflow-y-auto">
    <div class="mx-auto max-w-5xl space-y-6">
        <!-- Register Loan -->
        <div class="bg-white rounded-2xl border border-stone-200 p-6">
            <p class="text-xs font-medium uppercase tracking-widest text-amber-800">Loans</p>
            <h2 class="mt-1 text-2xl font-semibold tracking-tight text-stone-950">Register Loan</h2>
            <p class="text-sm text-stone-500 mt-1 mb-6">
                Link a member and a book; return date is calculated automatically.
            </p>

            <form method="POST" action="dashboard.php?route=loans" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="member_id" class="block text-sm font-medium text-stone-700 mb-1.5">
                        Member
                    </label>
                    <select
                        id="member_id"
                        name="member_id"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition">
                        <option value="">Select member...</option>
                        <?php for ($i = 0; $i < count($MembersData); $i++): ?>
                            <option value="<?= $MembersData[$i]["id"] ?>">#<?= $MembersData[$i]["id"] ?> — <?= $MembersData[$i]["first_name"] . " " . $MembersData[$i]["last_name"] ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <input type="hidden" name="action" value="register" />
                <div>
                    <label for="book_id" class="block text-sm font-medium text-stone-700 mb-1.5">
                        Book
                    </label>
                    <select
                        id="book_id"
                        name="book_id"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition">
                        <option value="">Select book...</option>
                        <?php for ($i = 0; $i < count($BooksData); $i++): ?>
                            <option value="<?= $BooksData[$i]->id ?>"><?= $BooksData[$i]->title ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div>
                    <label for="loan_date" class="block text-sm font-medium text-stone-700 mb-1.5">
                        Loan Date
                    </label>
                    <input
                        type="date"
                        id="loan_date"
                        name="loan_date"
                        value="2026-12-24"
                        required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition" />
                </div>

                <div>
                    <label for="return_date" class="block text-sm font-medium text-stone-700 mb-1.5">
                        Return Date
                    </label>
                    <input
                        type="date"
                        id="return_date"
                        name="return_date"
                        value="2027-01-07"
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition" />
                </div>

                <div class="sm:col-span-2 lg:col-span-4 flex justify-end pt-4 border-t border-stone-100">
                    <button
                        type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-stone-50 bg-stone-900 rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 active:scale-[0.99] transition cursor-pointer">
                        Register Loan
                    </button>
                </div>
            </form>
        </div>

        <!-- Loans List with Delete -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-stone-200 bg-stone-50 text-xs font-medium uppercase tracking-wider text-stone-500">
                            <th class="px-6 py-3">ID</th>
                            <th class="px-6 py-3">Member</th>
                            <th class="px-6 py-3">Book</th>
                            <th class="px-6 py-3">Taken Date</th>
                            <th class="px-6 py-3">Return Date</th>
                            <th class="px-6 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-sm">
                        <?php for ($i = 0; $i < count($Loansdata); $i++): ?>
                            <tr class="hover:bg-stone-50/80 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs text-stone-500">#<?= $Loansdata[$i]["id"] ?></td>
                                <td class="px-6 py-4 font-medium text-stone-950"><?= $Loansdata[$i]["first_name"] . " " . $Loansdata[$i]["last_name"] ?></td>
                                <td class="px-6 py-4 text-stone-600"><?= $Loansdata[$i]["title"] ?></td>
                                <td class="px-6 py-4 text-xs text-stone-600"><?= $Loansdata[$i]["taken_at"] ?></td>
                                <td class="px-6 py-4 text-xs text-stone-600"><?= $Loansdata[$i]["return_date"] ?></td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="" class="inline">
                                        <input type="hidden" name="action" value="delete" />
                                        <input type="hidden" name="loan_id" value="<?= $Loansdata[$i]["id"] ?>">
                                        <button
                                            type="submit"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium border border-red-200/80 bg-red-50 text-red-700 hover:bg-red-100 transition-colors cursor-pointer">
                                            Delete Loan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
    echo ob_get_clean();
}


?>