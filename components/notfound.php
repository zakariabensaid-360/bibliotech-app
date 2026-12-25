<?php

function notfound()
{
    ob_start()
?>

    <div class="min-h-screen w-full bg-slate-50 flex items-center justify-center p-6">
        <div class="w-full max-w-lg bg-white border border-slate-200 rounded-xl p-8 shadow-sm text-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                Error 404
            </span>

            <h1 class="mt-4 text-4xl font-bold tracking-tight text-slate-900">
                Page not found
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                The page or catalog record you requested doesn't exist or may have been moved.
            </p>

            <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a
                    href="dashboard.php?route=books"
                    class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white bg-slate-900 rounded-lg hover:bg-slate-800 transition-colors">
                    Back to Dashboard
                </a>
                <button
                    type="button"
                    onclick="history.back()"
                    class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-slate-700 bg-slate-50 border border-slate-200 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer">
                    Go Back
                </button>
            </div>
        </div>
    </div>

<?php
    echo ob_get_clean();
}


?>