<?php

/**
 * @var \App\Models\User|null       $currentUser
 * @var list<\App\Models\User>      $users
 */

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/app.css">
    <script src="/js/bootstrap.bundle.min.js" defer></script>
    <script src="/js/flash.js" defer></script>
    <title>Touche pas au klaxon - Utilisateurs</title>
</head>

<body>
    <header>
        <?php require __DIR__ . '/partials/navbar.php' ?>
    </header>

    <table>
        <caption class="container px-0">
            <div class="row justify-content-between">
                <h2 class="d-inline col-6">Ensemble des utilisateurs</h2>
                <div class="d-inline-block col-6 text-end">
                    <button type="button" class="btn btn-primary" data-bs-toggle='modal'
                        data-bs-target='#userCreate'>
                        Ajouter un utilisateur
                    </button>
                </div>
            </div>
        </caption>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Admin</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            $lineNb = 1;
            foreach ($users as $user):
            ?>
                <tr class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>">
                    <td><?= htmlspecialchars($user->getlastName()) ?></td>
                    <td><?= htmlspecialchars($user->getfirstName()) ?></td>
                    <td><?= htmlspecialchars($user->getEmail()) ?></td>
                    <td><?= htmlspecialchars($user->getPhoneNumber()) ?></td>
                    <td><?php if ($user->getIsAdmin() === true): ?>
                            Oui
                        <?php else: ?>
                            Non
                        <?php endif; ?>
                    </td>
                    <td>
                        <button type="button" class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>" data-bs-toggle='modal'
                            data-bs-target='#tripUpdate-<?= htmlspecialchars($user->getId()) ?>'>
                            <img src="/img/ecrivez.png" alt="Modification icon">
                        </button>
                        <?php partial('tripModal', [
                            'id' => 'tripUpdate-' . $user->getId(),
                            'type' => "tripUpdate",
                        ]); ?>
                        <form action="/deleteTrip" method='POST' class="d-inline-block">
                            <button type="submit" class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>">
                                <input type="hidden" name="id" value=<?= $user->getId() ?>>
                                <img src="/img/poubelle.png" alt="Trash icon">
                            </button>
                        </form>
                    </td>
                </tr>
            <?php
                $lineNb++;
            endforeach; ?>
        </tbody>

    </table>


</body>

</html>