<?php
function memberslist(Members $members) {

$result = $members->getAll();

if($result["ok"]) {
  $data = $result["data"];
} else {
  echo "error durning fetching all the users";
}

ob_start()
?>
<div class="w-full p-6 md:p-8 bg-stone-50 min-h-screen text-stone-900 overflow-y-auto">
  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
    <div>
      <p class="text-xs font-medium uppercase tracking-widest text-amber-800">Members</p>
      <h1 class="mt-1 text-2xl font-semibold tracking-tight text-stone-950">All Members</h1>
      <p class="text-sm text-stone-500 mt-1">Browse every registered library member and their account status.</p>
    </div>
    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white border border-stone-200 text-stone-700 w-fit">
      <?= count($data) ?> Members
    </span>
  </div>

  <!-- Search & Filter Bar -->
  <form class="bg-white rounded-2xl border border-stone-200 p-4 mb-6 flex flex-col sm:flex-row gap-3">
    <input
      type="text"
      placeholder="Search by name, email, or phone..."
      class="flex-1 rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition"
    />
    <select
      aria-label="Filter by status"
      class="rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2 text-sm text-stone-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 focus:border-stone-400 transition sm:w-44"
    >
      <option value="">All statuses</option>
      <option value="active">Active</option>
      <option value="inactive">Inactive</option>
      <option value="suspended">Suspended</option>
    </select>
    <button
      type="submit"
      class="px-5 py-2 text-sm font-medium text-stone-50 bg-stone-900 rounded-xl hover:bg-stone-800 transition-colors cursor-pointer"
    >
      Filter
    </button>
  </form>

  <!-- Members Table -->
  <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-stone-200 bg-stone-50 text-xs font-medium uppercase tracking-wider text-stone-500">
            <th class="px-5 py-3">ID</th>
            <th class="px-5 py-3">Member</th>
            <th class="px-5 py-3">Email</th>
            <th class="px-5 py-3">Telephone</th>
            <th class="px-5 py-3">Registered</th>
            <th class="px-5 py-3">Status</th>
            <th class="px-5 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-stone-100 text-sm">


<?php for ($i=0; $i < count($data); $i++): ?>
          <tr class="hover:bg-stone-50/80 transition-colors">
            <td class="px-5 py-4 font-mono text-xs text-stone-500 whitespace-nowrap">#<?= $data[$i]["id"] ?></td>
            <td class="px-5 py-4 font-medium text-stone-950 whitespace-nowrap"><?= $data[$i]["first_name"] . " " . $data[$i]["last_name"] ?></td>
            <td class="px-5 py-4 text-stone-600"><?= $data[$i]["email"] ?></td>
            <td class="px-5 py-4 font-mono text-xs text-stone-600 whitespace-nowrap"><?= $data[$i]["telephone"] ?></td>
            <td class="px-5 py-4 text-xs text-stone-600 whitespace-nowrap"><?= $data[$i]["date_of_registration"] ?></td>
            <td class="px-5 py-4 whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 <?= $data[$i]['status_'] === 'active' ? 'bg-emerald-50 text-emerald-700 ring-emerald-200/70' : 'bg-amber-50 text-amber-800 ring-amber-200/70' ?>" >
                <?= $data[$i]["status_"] ?>
              </span>
            </td>
            <td class="px-5 py-4 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-2">
                <a
                  href="#"
                  class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium border border-stone-200 bg-stone-50 text-stone-700 hover:bg-stone-100 hover:text-stone-950 transition-colors"
                >
                  Update
                </a>
                <button
                  type="button"
                  class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium border border-red-200/80 bg-red-50 text-red-700 hover:bg-red-100 transition-colors cursor-pointer"
                >
                  Delete
                </button>
              </div>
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