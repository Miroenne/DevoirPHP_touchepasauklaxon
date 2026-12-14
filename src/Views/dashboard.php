<?php

/**
 * @var list<\App\DTO\TripDetails>          $trips
 * @var list<\App\Models\User>|null         $users
 * @var list<\App\Models\Agency>|null       $agencies
 * @var \App\Models\User|null               $currentUser
 * @var array                               $flash
 * @var string                              $displayType
 * @var string                              $caption
 */

$trips ??= null;
$users ??= null;
$agencies ??= null;
$displayType ??= null;
$currentUser ??= null;
$caption ??= null;

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/app.css">
    <script src="/js/bootstrap.bundle.min.js" defer></script>
    <script src="/js/flash.js" defer></script>
    <title>Touche pas au klaxon - Dashboard</title>
</head>

<body>
    <header>
        <?php require __DIR__ . '/partials/navbar.php';

        ?>
    </header>
    <main>
        <?php

        if (isset($flash)): ?>
            <div id='flash' class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($flash['message']) ?>
                <button type="button" id='flashBtn' class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        <?php endif;

        partial('displayTable', [
            'currentUser' => $currentUser,
            'trips' => $trips,
            'users' => $users,
            'agencies' => $agencies,
            'displayType' => $displayType,
            'caption' => $caption
        ]);

        ?>
    </main>

</body>

</html>