<?php


?>


<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bibliotech — Library Catalog</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-50 text-stone-900 antialiased">

  <!-- Top Navigation -->
  <header class="sticky top-0 z-30 border-b border-stone-200/80 bg-stone-50/90 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
      <a href="/" class="flex items-center gap-2.5">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-stone-900 text-sm font-semibold text-stone-50">
          B
        </span>
        <span class="text-base font-semibold tracking-tight text-stone-950">Bibliotech</span>
      </a>



      <div class="flex items-center gap-2.5">
        <a href="/login.php" class="rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-200/60">
          Sign in
        </a>
        <a href="/register" class="rounded-lg bg-stone-900 px-3.5 py-2 text-sm font-medium text-stone-50 hover:bg-stone-800">
          Get card
        </a>
      </div>
    </div>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:py-14">

    <!-- Hero + Compact Metrics -->
    <section class="grid gap-8 lg:grid-cols-12 lg:items-end">
      <div class="lg:col-span-7">
        <p class="text-xs font-medium uppercase tracking-widest text-amber-800">
          Open Stacks & Digital Holds
        </p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-stone-950 sm:text-4xl">
          Find your next read without the noise.
        </h1>
        <p class="mt-3 max-w-xl text-sm leading-relaxed text-stone-600 sm:text-base">
          Browse books, technical monographs, and reference editions. Reserve copies in one click or track active loans from your account.
        </p>
      </div>

      <div class="grid grid-cols-3 gap-3 lg:col-span-5">
        <div class="rounded-xl border border-stone-200 bg-white p-3.5">
          <div class="text-lg font-semibold text-stone-950">12,480</div>
          <div class="text-xs text-stone-500">Titles</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-3.5">
          <div class="text-lg font-semibold text-stone-950">9,820</div>
          <div class="text-xs text-stone-500">Available</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-3.5">
          <div class="text-lg font-semibold text-stone-950">14 days</div>
          <div class="text-xs text-stone-500">Loan period</div>
        </div>
      </div>
    </section>

    <!-- Static Featured / Recent Additions Grid -->
    <section id="catalog" class="mt-12">
      <div class="mb-5 flex items-center justify-between">
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Recent Additions</h2>
        <span class="text-xs text-stone-500">Showing 3 of 12,480</span>
      </div>

      <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <!-- Card 1 -->
        <article class="flex flex-col justify-between rounded-2xl border border-stone-200 bg-white p-4 transition hover:border-stone-300">
          <div>
            <div class="flex h-44 items-center justify-center rounded-xl bg-amber-50/80 p-6 text-center">
              <div>
                <span class="inline-block rounded-md bg-white px-2 py-0.5 text-[11px] font-medium text-amber-900 ring-1 ring-amber-200">
                  Databases
                </span>
                <p class="mt-3 font-serif text-lg font-medium text-stone-900">Designing Data-Intensive Notes</p>
              </div>
            </div>
            <div class="mt-4 flex items-start justify-between gap-2">
              <div>
                <h3 class="text-sm font-semibold text-stone-950">Designing Data-Intensive Notes</h3>
                <p class="text-xs text-stone-500">M. Kleppmann · 2024</p>
              </div>
              <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 ring-1 ring-emerald-200/70">
                3 available
              </span>
            </div>
          </div>

          <div class="mt-5 flex items-center justify-between border-t border-stone-100 pt-3.5">
            <a href="/books/101" class="text-xs font-medium text-stone-600 hover:text-stone-950">Details</a>
            <a
              href="/books/101"
              class="rounded-lg bg-stone-900 px-3 py-1.5 text-xs font-medium text-stone-50 hover:bg-stone-800"
            >
              Borrow
            </a>
          </div>
        </article>

        <!-- Card 2 -->
        <article class="flex flex-col justify-between rounded-2xl border border-stone-200 bg-white p-4 transition hover:border-stone-300">
          <div>
            <div class="flex h-44 items-center justify-center rounded-xl bg-stone-100 p-6 text-center">
              <div>
                <span class="inline-block rounded-md bg-white px-2 py-0.5 text-[11px] font-medium text-stone-700 ring-1 ring-stone-200">
                  Architecture
                </span>
                <p class="mt-3 font-serif text-lg font-medium text-stone-900">Clean Routers & PDO</p>
              </div>
            </div>
            <div class="mt-4 flex items-start justify-between gap-2">
              <div>
                <h3 class="text-sm font-semibold text-stone-950">Clean Routers & PDO</h3>
                <p class="text-xs text-stone-500">A. Bensaid · 2026</p>
              </div>
              <span class="shrink-0 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-800 ring-1 ring-amber-200/70">
                Waitlist
              </span>
            </div>
          </div>

          <div class="mt-5 flex items-center justify-between border-t border-stone-100 pt-3.5">
            <a href="/books/102" class="text-xs font-medium text-stone-600 hover:text-stone-950">Details</a>
            <a
              href="/books/102"
              class="rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-xs font-medium text-stone-800 hover:bg-stone-50"
            >
              Join hold
            </a>
          </div>
        </article>

        <!-- Card 3 -->
        <article class="flex flex-col justify-between rounded-2xl border border-stone-200 bg-white p-4 transition hover:border-stone-300">
          <div>
            <div class="flex h-44 items-center justify-center rounded-xl bg-sky-50/80 p-6 text-center">
              <div>
                <span class="inline-block rounded-md bg-white px-2 py-0.5 text-[11px] font-medium text-sky-900 ring-1 ring-sky-200">
                  Security
                </span>
                <p class="mt-3 font-serif text-lg font-medium text-stone-900">Practical Web Threat Models</p>
              </div>
            </div>
            <div class="mt-4 flex items-start justify-between gap-2">
              <div>
                <h3 class="text-sm font-semibold text-stone-950">Practical Web Threat Models</h3>
                <p class="text-xs text-stone-500">S. Haddad · 2025</p>
              </div>
              <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 ring-1 ring-emerald-200/70">
                5 available
              </span>
            </div>
          </div>

          <div class="mt-5 flex items-center justify-between border-t border-stone-100 pt-3.5">
            <a href="/books/103" class="text-xs font-medium text-stone-600 hover:text-stone-950">Details</a>
            <a
              href="/books/103"
              class="rounded-lg bg-stone-900 px-3 py-1.5 text-xs font-medium text-stone-50 hover:bg-stone-800"
            >
              Borrow
            </a>
          </div>
        </article>
      </div>
    </section>

  </main>

  <footer class="mt-16 border-t border-stone-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 py-6 text-xs text-stone-500 sm:flex-row sm:px-6">
      <span>Bibliotech · Open Catalog</span>
      <span>Hours: Mon–Sat 08:00–20:00</span>
    </div>
  </footer>

</body>
</html>