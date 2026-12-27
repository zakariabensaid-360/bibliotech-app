<?php
require_once __DIR__ . '/../utilities/redirect.php';
require_once __DIR__ . "../../utilities/sessionManager.php";
require_once __DIR__ . "../../utilities/auth.php";
require_once __DIR__ . "../../models/Members.php";
require_once __DIR__ . "../../config/db.php";
auth();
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
    redirect("dashboard.php");
  } catch (\Throwable $th) {
    echo "password not correct or user dont exists";
    print_r($th);
  }
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

  <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8 border border-slate-200">
    <div class="mb-6 text-center">
      <h1 class="text-2xl font-bold text-slate-900">Welcome back</h1>
      <p class="text-sm text-slate-500 mt-1">Sign in to your account</p>
    </div>

    <form method="POST" action="" class="space-y-5">
      <div>
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
          Email
        </label>
        <input
          id="email"
          type="email"
          name="email"
          placeholder="you@example.com"
          required
          class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-slate-900 placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
          Password
        </label>
        <input
          id="password"
          type="password"
          name="password"
          placeholder="••••••••"
          required
          class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-slate-900 placeholder-slate-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
      </div>

      <button
        id="sub"
        type="submit"
        class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 active:scale-[0.99] transition cursor-pointer">
        Log in
      </button>
    </form>
  </div>

</body>

</html>