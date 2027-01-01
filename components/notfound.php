<?php

function notfound()
{
    ob_start()
?>

<div class="min-h-screen w-full bg-white flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-[#1a1714] border border-stone-800/80 rounded-xl p-8 shadow-2xl text-center">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider bg-amber-500/10 text-amber-400 border border-amber-500/20">
            Error 404
        </span>

        <h1 class="mt-4 text-3xl font-bold tracking-tight text-white">
            Page not found
        </h1>
        <p class="mt-2 text-sm text-stone-400 leading-relaxed">
            The page or catalog record you requested doesn't exist or may have been moved.
        </p>

        <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a
                href="dashboard.php?route=books"
                class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-[#1a1714] bg-white rounded-lg hover:bg-stone-200 transition-colors">
                Back to Dashboard
            </a>
            <button
                type="button"
                onclick="history.back()"
                class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-stone-300 bg-stone-900 border border-stone-700 rounded-lg hover:bg-stone-800 hover:text-white transition-colors cursor-pointer">
                Go Back
            </button>
        </div>
    </div>
</div>
<?php
    echo ob_get_clean();
}


?>