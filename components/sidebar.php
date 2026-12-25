<?php
require_once __DIR__ . "../../utilities/sessionManager.php";
function sidebar()
{
 $email = getSession("email");
    ob_start()
    ?>
    <aside class="flex h-screen w-64 flex-col justify-between border-r border-slate-800 bg-slate-950 p-4 text-slate-100">
        <div class="space-y-6">
            <h2 class="px-2 text-lg font-bold">Library</h2>

            <nav class="space-y-5 text-sm">
                <div>
                    <p class="mb-2 px-2 text-xs font-semibold uppercase text-slate-500">Overview</p>
                    <ul class="space-y-1">
                        <li><a href="?route=stats" class="block rounded px-2 py-1.5 hover:bg-slate-800">Stats Overview</a></li>
                    </ul>
                </div>

                <div>
                    <p class="mb-2 px-2 text-xs font-semibold uppercase text-slate-500">Books</p>
                    <ul class="space-y-1">
                        <li><a href="?route=books"  class="block rounded px-2 py-1.5 hover:bg-slate-800">All Books</a></li>
                        <li><a href="?route=addbook" class="block rounded px-2 py-1.5 hover:bg-slate-800">Add Book</a></li>
                    </ul>
                </div>

                <div>
                    <p class="mb-2 px-2 text-xs font-semibold uppercase text-slate-500">Loans</p>
                    <ul class="space-y-1">
                        <li><a href="?route=loans" class="block rounded px-2 py-1.5 hover:bg-slate-800">Manage Loans</a></li>
                    </ul>
                </div>

                
                <div>
                    <p class="mb-2 px-2 text-xs font-semibold uppercase text-slate-500">Members</p>
                    <ul class="space-y-1">
                        <li><a href="?route=memberslist" class="block rounded px-2 py-1.5 hover:bg-slate-800">Members list</a></li>
                    </ul>
                </div>
            </nav>
        </div>

        <div class="flex items-center justify-between gap-2 border-t border-slate-800 pt-3">
            <div class="min-w-0">
                <p class="truncate text-sm font-medium">Zakaria Bensaid</p>
                <p class="truncate text-xs text-slate-400"><?= $email ?></p>
            </div>
            
            <a href="/logout.php" class="shrink-0 rounded bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-500">
                Logout
            </a>
        </div>
    </aside>
<?php

echo ob_get_clean();
}
?>