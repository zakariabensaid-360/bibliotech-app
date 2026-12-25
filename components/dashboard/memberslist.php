<?php
function memberslist(Members $members) {


ob_start()
?>
<div class="w-full p-6 md:p-8 bg-slate-50 text-slate-900 overflow-y-auto">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900">All Members</h1>
      <p class="text-sm text-slate-500 mt-1">Browse every registered library member and their account status.</p>
    </div>
    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white border border-slate-200 text-slate-700 shadow-sm w-fit">
      3 Members
    </span>
  </div>

  <form class="bg-white rounded-xl border border-slate-200 p-4 mb-6 shadow-sm flex flex-col sm:flex-row gap-3">
    <input
      type="text"
      placeholder="Search by name, email, or phone..."
      class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900"
    />
    <select
      aria-label="Filter by status"
      class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 sm:w-44"
    >
      <option value="">All statuses</option>
      <option value="active">Active</option>
      <option value="inactive">Inactive</option>
      <option value="suspended">Suspended</option>
    </select>
    <button
      type="submit"
      class="px-4 py-2 text-sm font-medium text-white bg-slate-900 rounded-lg hover:bg-slate-800 transition-colors cursor-pointer"
    >
      Filter
    </button>
  </form>

  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
            <th class="px-5 py-3">ID</th>
            <th class="px-5 py-3">Member</th>
            <th class="px-5 py-3">Email</th>
            <th class="px-5 py-3">Telephone</th>
            <th class="px-5 py-3">Registered</th>
            <th class="px-5 py-3">Status</th>
            <th class="px-5 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm">
          <tr class="hover:bg-slate-50/70">
            <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-600 whitespace-nowrap">#1</td>
            <td class="px-5 py-4 font-medium text-slate-900 whitespace-nowrap">Salma Bennani</td>
            <td class="px-5 py-4 text-slate-600">salma@example.com</td>
            <td class="px-5 py-4 font-mono text-xs text-slate-600 whitespace-nowrap">+212 600 000 001</td>
            <td class="px-5 py-4 text-xs text-slate-600 whitespace-nowrap">2026-10-12</td>
            <td class="px-5 py-4 whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-emerald-50 text-emerald-700 border-emerald-200">
                Active
              </span>
            </td>
            <td class="px-5 py-4 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-2">
                <a
                  href="#"
                  class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100 transition-colors"
                >
                  Update
                </a>
                <button
                  type="button"
                  class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 transition-colors cursor-pointer"
                >
                  Delete
                </button>
              </div>
            </td>
          </tr>
          <tr class="hover:bg-slate-50/70">
            <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-600 whitespace-nowrap">#2</td>
            <td class="px-5 py-4 font-medium text-slate-900 whitespace-nowrap">Youssef El Amrani</td>
            <td class="px-5 py-4 text-slate-600">youssef@example.com</td>
            <td class="px-5 py-4 font-mono text-xs text-slate-600 whitespace-nowrap">+212 600 000 002</td>
            <td class="px-5 py-4 text-xs text-slate-600 whitespace-nowrap">2026-11-03</td>
            <td class="px-5 py-4 whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-slate-100 text-slate-700 border-slate-200">
                Inactive
              </span>
            </td>
            <td class="px-5 py-4 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-2">
                <a
                  href="#"
                  class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100 transition-colors"
                >
                  Update
                </a>
                <button
                  type="button"
                  class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 transition-colors cursor-pointer"
                >
                  Delete
                </button>
              </div>
            </td>
          </tr>
          <tr class="hover:bg-slate-50/70">
            <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-600 whitespace-nowrap">#3</td>
            <td class="px-5 py-4 font-medium text-slate-900 whitespace-nowrap">Nadia Tahiri</td>
            <td class="px-5 py-4 text-slate-600">nadia@example.com</td>
            <td class="px-5 py-4 font-mono text-xs text-slate-600 whitespace-nowrap">+212 600 000 003</td>
            <td class="px-5 py-4 text-xs text-slate-600 whitespace-nowrap">2026-11-19</td>
            <td class="px-5 py-4 whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-red-50 text-red-700 border-red-200">
                Suspended
              </span>
            </td>
            <td class="px-5 py-4 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-2">
                <a
                  href="#"
                  class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100 transition-colors"
                >
                  Update
                </a>
                <button
                  type="button"
                  class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 transition-colors cursor-pointer"
                >
                  Delete
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>


<?php

echo ob_get_clean();
}


?>