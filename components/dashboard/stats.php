<?php
function stats(Stats $stats)
{
  ob_start();

  $StatsResult = $stats->getStats();
  $Statsdata = $StatsResult["data"];
  $LonasResults = $stats->getLatestLoans();
  $Loansdata = $LonasResults["data"];

 //  $test = $stats->
  ?>
<div class="w-full p-6 md:p-8 bg-slate-50 min-h-screen text-slate-900 overflow-y-auto">
  <!-- Header -->
  <div class="mb-8">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Stats Overview</h1>
    <p class="text-sm text-slate-500 mt-1">Summary of all library books and active member loans.</p>
  </div>

  <!-- Summary Stat Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
    <!-- Total Books -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">All Books</span>
        <span class="p-2 rounded-lg bg-slate-100 text-slate-700">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </span>
      </div>
      <p class="text-3xl font-bold text-slate-900 mt-3"><?=   $Statsdata ->total_books ?></p>
      <p class="text-xs text-slate-500 mt-1">Total copies in catalog</p>
    </div>

    <!-- Books on Loan -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Books on Loan</span>
        <span class="p-2 rounded-lg bg-amber-50 text-amber-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
          </svg>
        </span>
      </div>
      <p class="text-3xl font-bold text-slate-900 mt-3"><?=   $Statsdata ->total_loans ?></p>
      <p class="text-xs text-amber-600 mt-1 font-medium">14.9% of total collection</p>
    </div>

    <!-- Available Books -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Available</span>
        <span class="p-2 rounded-lg bg-emerald-50 text-emerald-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </span>
      </div>
      <p class="text-3xl font-bold text-slate-900 mt-3"><?=   $Statsdata ->books_available ?></p>
      <p class="text-xs text-emerald-600 mt-1 font-medium">Ready to borrow</p>
    </div>


  </div>

  <!-- Books Currently on Loan Table -->
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
      <div>
        <h2 class="text-base font-semibold text-slate-900">Books Taken by Members</h2>
        <p class="text-xs text-slate-500">Currently active and overdue loans</p>
      </div>
      <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 w-fit">
        <?= count($Loansdata)  ?> Active Loans
      </span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
            <th class="px-6 py-3 font-semibold">Book Title</th>
            <th class="px-6 py-3 font-semibold">Member</th>
            <th class="px-6 py-3 font-semibold">Loan Date</th>
            <th class="px-6 py-3 font-semibold">Due Date</th>
            <th class="px-6 py-3 font-semibold">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 text-sm">
          <?php for($i = 0; $i < count($Loansdata); $i++): ?>
          <tr class="hover:bg-slate-50 transition-colors">
            <td class="px-6 py-4 font-medium text-slate-900"> <?= $Loansdata[$i]->title  ?></td>
            <td class="px-6 py-4 text-slate-600"><?= $Loansdata[$i]->first_name  ?></td>
            <td class="px-6 py-4 text-slate-600"><?= $Loansdata[$i]->taken_at  ?></td>
            <td class="px-6 py-4 text-slate-600"><?= $Loansdata[$i]->return_date  ?></td>
            <td class="px-6 py-4">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                On Loan
              </span>
            </td>
          </tr>
          <?php endfor; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php 
echo ob_get_clean();
}


?>