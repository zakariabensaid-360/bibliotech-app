<?php
require_once __DIR__ . "../../utilities/sessionManager.php";
require_once __DIR__ . "../../utilities/isAdmin.php";
function sidebar()
{
    $email = getSession("email");
    $first_name = getSession("first_name");
    $last_name = getSession("last_name");
    $full_name = $first_name . " " . $last_name;
    ob_start()
?>
    <aside class="flex h-screen w-64 flex-col justify-between border-r border-stone-800 bg-stone-900 p-4 text-stone-100 overflow-y-auto">
        <div class="space-y-6">
            <a href="?route=stats" class="flex items-center gap-2.5 px-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-stone-50 text-sm font-semibold text-stone-900">
                    B
                </span>
                <span class="text-base font-semibold tracking-tight text-stone-50">Bibliotech</span>
            </a>

            <nav class="space-y-5 text-sm">
                <div>
                    <p class="mb-2 px-2 text-[11px] font-medium uppercase tracking-widest text-amber-400">Overview</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="?route=stats" class="block rounded-lg px-2.5 py-2 font-medium text-stone-300 transition hover:bg-stone-800 hover:text-stone-50">
                                Stats Overview
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="overflow-y-auto <?= isAdmin() ? 'block' : 'hidden' ?>">
                    <p class="mb-2 px-2 text-[11px] font-medium uppercase tracking-widest text-amber-400">Manage Books</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="?route=books" class="block rounded-lg px-2.5 py-2 font-medium text-stone-300 transition hover:bg-stone-800 hover:text-stone-50">
                                All Books
                            </a>
                        </li>
                        <li>
                            <a href="?route=addbook" class="block rounded-lg px-2.5 py-2 font-medium text-stone-300 transition hover:bg-stone-800 hover:text-stone-50">
                                Add Book
                            </a>
                        </li>
                        <li>
                            <a href="?route=searchbook&" class="block rounded-lg px-2.5 py-2 font-medium text-stone-300 transition hover:bg-stone-800 hover:text-stone-50">
                                Search Book
                            </a>
                        </li>
                    </ul>
                </div>

                <div class=" <?= isAdmin() ? 'block' : 'hidden' ?>">
                    <p class="mb-2 px-2 text-[11px] font-medium uppercase tracking-widest text-amber-400 ">Manage dvds</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="?route=dvds" class="block rounded-lg px-2.5 py-2 font-medium text-stone-300 transition hover:bg-stone-800 hover:text-stone-50">
                                All Dvds
                            </a>
                        </li>
                                                <li>
                            <a href="?route=adddvd" class="block rounded-lg px-2.5 py-2 font-medium text-stone-300 transition hover:bg-stone-800 hover:text-stone-50">
                                Add Dvd
                            </a>
                        </li>
                                                                        <li>
                            <a href="?route=searchdvd" class="block rounded-lg px-2.5 py-2 font-medium text-stone-300 transition hover:bg-stone-800 hover:text-stone-50">
                                Search Dvd
                            </a>
                        </li>
                    </ul>
                </div>
                <div>
                    <p class="mb-2 px-2 text-[11px] font-medium uppercase tracking-widest text-amber-400">Loans</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="?route=loans" class="block rounded-lg px-2.5 py-2 font-medium text-stone-300 transition hover:bg-stone-800 hover:text-stone-50">
                                Manage Book Loans
                            </a>
                        </li>
                                                <li>
                            <a href="?route=dvdloans" class="block rounded-lg px-2.5 py-2 font-medium text-stone-300 transition hover:bg-stone-800 hover:text-stone-50">
                                Manage Dvd Loans
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <p class="mb-2 px-2 text-[11px] font-medium uppercase tracking-widest text-amber-400">Members</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="?route=memberslist" class="block rounded-lg px-2.5 py-2 font-medium text-stone-300 transition hover:bg-stone-800 hover:text-stone-50">
                                Members list
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <div class="flex items-center justify-between gap-2 border-t border-stone-800 pt-3.5">
            <div class="min-w-0">
                <p class="truncate text-sm font-medium text-stone-50"><?= $full_name ?></p>
                <p class="truncate text-xs text-stone-400"><?= $email ?></p>
            </div>

            <a href="/logout.php" class="shrink-0 rounded-lg border border-stone-700 bg-stone-800 px-3 py-1.5 text-xs font-medium text-stone-200 transition hover:border-stone-600 hover:bg-stone-700 hover:text-white">
                Logout
            </a>
        </div>
    </aside>
<?php

    echo ob_get_clean();
}
?>