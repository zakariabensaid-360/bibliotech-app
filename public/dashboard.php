<?php
require_once __DIR__ . "../../models/Stats.php";
require_once __DIR__ . "../../models/Books.php";
require_once __DIR__ . "../../models/Dvds.php";
require_once __DIR__ . "../../models/Categories.php";
require_once __DIR__ . "../../models/Loans.php";
require_once __DIR__ . "../../models/Members.php";
require_once __DIR__ . "../../config/db.php";
require_once __DIR__ . "../../utilities/authentication.php";
require_once __DIR__ . "../../utilities/isAdmin.php";
include_once __DIR__ . "../../components/sidebar.php";
include_once __DIR__ . "../../components/notfound.php";
include_once __DIR__ . "../../components/dashboard/stats.php";
include_once __DIR__ . "../../components/dashboard/books.php";
include_once __DIR__ . "../../components/dashboard/addbook.php";
include_once __DIR__ . "../../components/dashboard/adddvd.php";
include_once __DIR__ . "../../components/dashboard/dvds.php";
include_once __DIR__ . "../../components/dashboard/updatebook.php";
include_once __DIR__ . "../../components/dashboard/loans.php";
include_once __DIR__ . "../../components/dashboard/dvdloans.php";
include_once __DIR__ . "../../components/dashboard/memberslist.php";
include_once __DIR__ . "../../components/dashboard/searchbook.php";
include_once __DIR__ . "../../components/dashboard/searchdvd.php";
include_once __DIR__ . "../../components/dashboard/updatedvd.php";
authentication();
$stats = new Stats($db);
$book = new Books($db);
$categorie = new Categories($db);
$loans = new Loans($db);
$member = new Members($db);
$dvd =  new Dvds($db);


function renderDashboardPages($book, $categorie, $stats, $loans, $member, $dvd)
{
    $routesAllowed = ["loans", "stats", "dvdloans", "memberlist"];
    if ($_SERVER["REQUEST_METHOD"] == "GET" || $_SERVER["REQUEST_METHOD"] == "POST") {
        $currentRoute = $_GET["route"] ?? "stats";
        if(!in_array($currentRoute, $routesAllowed) && !isAdmin()) {
            echo "you are not allowed";
        return;
        }
        switch ($currentRoute) {
            case 'stats':
                stats($stats);
                break;
            case 'books':
                books($book);
                break;
            case 'addbook':
                addbook($book, $categorie);
                break;
            case 'updatebook':
                updatebook($book, $categorie);
                break;
            case 'loans':
                loans($loans, $member, $book);
                break;
            case 'dvdloans':
                dvdloans($loans, $member, $dvd);
                break;
            case 'memberslist':
                memberslist($member);
                break;
            case 'searchbook':
                searchbook($book);
                break;
            case 'dvds':
                dvds($dvd);
                break;
            case 'adddvd':
                adddvd($dvd, $categorie);
                break;
            case 'searchdvd':
                searchdvd($dvd);
                break;
            case 'updatedvd':
                updatedvd($dvd, $categorie);
                break;
            default:
                notfound();
                break;
        }
    }
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class=" flex  h-screen overflow-hidden">
    <?php sidebar(); ?>
    <?php renderDashboardPages($book, $categorie, $stats, $loans, $member, $dvd) ?>
</body>

</html>