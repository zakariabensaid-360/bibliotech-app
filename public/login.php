<?php
require_once __DIR__ . '/../utilities/redirect.php';
require_once __DIR__ . "../../utilities/sessionManager.php";
require_once __DIR__ . "../../utilities/authentication.php";
require_once __DIR__ . "../../models/Members.php";
require_once __DIR__ . "../../config/db.php";
authentication();
$email = '';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  try {
    $member = new Members($db);
    $res =  $member->validate($email, $password);
    createSession("email", htmlspecialchars($email));
    createSession("password", $res["data"]["password"]);
    createSession("first_name", $res["data"]["first_name"]);
    createSession("last_name", $res["data"]["last_name"]);
    createSession("role", $res["data"]["role"]);
    redirect("dashboard.php");
  } catch (\Throwable $th) {
    echo "password not correct or user dont exists";
    print_r($th);
  }
}



?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Bibliotech</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-stone-50 text-stone-900 antialiased flex flex-col">

  <!-- Top Navigation -->
  <header class="border-b border-stone-200/80 bg-stone-50/90 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
      <a href="/" class="flex items-center gap-2.5">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-stone-900 text-sm font-semibold text-stone-50">
          B
        </span>
        <span class="text-base font-semibold tracking-tight text-stone-950">Bibliotech</span>
      </a>

      <a href="/" class="text-sm font-medium text-stone-600 hover:text-stone-950 transition">
        Back to catalog
      </a>
    </div>
  </header>

  <!-- Main Content -->
  <main class="flex flex-1 items-center justify-center px-4 py-12 sm:px-6">
    <div class="w-full max-w-md rounded-2xl border border-stone-200 bg-white p-8">
      <div class="mb-7">
        <p class="text-xs font-medium uppercase tracking-widest text-amber-800">
          Library Account
        </p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-stone-950">
          Welcome back
        </h1>
        <p class="mt-1.5 text-sm text-stone-500">
          Sign in to manage your loans and holds.
        </p>
      </div>

      <form method="POST" action="" class="space-y-5">
        <div>
          <label for="email" class="block text-sm font-medium text-stone-700 mb-1.5">
            Email
          </label>
          <input
            id="email"
            type="email"
            name="email"
            placeholder="you@example.com"
            required
            class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder-stone-400 focus:border-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 transition">
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-stone-700 mb-1.5">
            Password
          </label>
          <input
            id="password"
            type="password"
            name="password"
            placeholder="••••••••"
            required
            class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-sm text-stone-900 placeholder-stone-400 focus:border-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-stone-900/10 transition">
        </div>

        <button
          id="sub"
          type="submit"
          class="w-full rounded-xl bg-stone-900 px-4 py-2.5 text-sm font-medium text-stone-50 hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 active:scale-[0.99] transition cursor-pointer">
          Log in
        </button>
      </form>

      <div class="mt-6 border-t border-stone-100 pt-5 text-center text-xs text-stone-500">
        Don't have a library card?
        <a href="/register" class="font-medium text-stone-900 hover:underline">Get card</a>
      </div>
    </div>
  </main>

  <footer class="border-t border-stone-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-stone-500 sm:flex-row sm:px-6">
      <span>Bibliotech · Open Catalog</span>
      <span>Hours: Mon–Sat 08:00–20:00</span>
    </div>
  </footer>

</body>

</html>