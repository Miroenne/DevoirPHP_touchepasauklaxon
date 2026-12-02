<?php

/**
 * @var list<\App\DTO\TripDetails>          $trips
 * @var list<\App\Models\User>|null         $users
 * @var list<\App\Models\Agency>|null       $agencies
 * @var \App\Models\User|null               $currentUser
 * @var array                               $flash
 */

$trips ??= null;
$users ??= null;
$agencies ??= null;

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
        <?php endif; ?>
        <table>
            <caption>
                <?php if ($currentUser !== null): ?>
                    <h2>Trajets proposés</h2>
                <?php else : ?>
                    <h2>Pour obtenir plus d'informations sur un trajet, veuillez vous connecter</h2>
                <?php endif; ?>
            </caption>
            <thead>
                <tr class="mx-auto w-50">
                    <?php if ($trips !== null): ?>
                        <th>Départ</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Destination</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Places</th>
                        <th></th>
                    <?php
                    elseif ($users !== null): ?>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Admin</th>
                        <th></th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $lineNb = 1;
                if ($trips !== null):
                    foreach ($trips as $trip):

                ?>
                        <tr class="mx-auto w-50 <?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>">
                            <td><?= htmlspecialchars($trip->departureAgency->getName()) ?></td>
                            <td><?= htmlspecialchars($trip->trip->getDepartureAt()->format('d/m/Y')) ?></td>
                            <td><?= htmlspecialchars($trip->trip->getDepartureAt()->format('H:i')) ?></td>
                            <td><?= htmlspecialchars($trip->arrivalAgency->getName()) ?></td>
                            <td><?= htmlspecialchars($trip->trip->getArrivalAt()->format('d/m/Y')) ?></td>
                            <td><?= htmlspecialchars($trip->trip->getArrivalAt()->format('H:i')) ?></td>
                            <td><?= htmlspecialchars($trip->trip->getAvailablePlaces()) ?></td>
                            <td class='manage-btn'>

                                <?php
                                if ($currentUser !== null): ?>
                                    <button type="button" class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>" data-bs-toggle='modal' data-bs-target="#tripInfo-<?= htmlspecialchars($trip->trip->getId()) ?>">
                                        <img src="/img/oeil.png" alt="Watch icon">
                                    </button>
                                    <?php partial('tripModal', [
                                        'id' => 'tripInfo-' . $trip->trip->getId(),
                                        'type' => 'info',
                                        'author' => $trip->author->getfirstName() . ' ' . $trip->author->getlastName(),
                                        'phoneNumber' => $trip->author->getPhoneNumber(),
                                        'email' => $trip->author->getEmail(),
                                        'places' => $trip->trip->getTotalPlaces()
                                    ]);
                                    if ($currentUser->getId() === $trip->trip->getAuthorId() || $currentUser->getIsAdmin()): ?>
                                        <button type="button" class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>" data-bs-toggle='modal' data-bs-target='#tripUpdate-<?= htmlspecialchars($trip->trip->getId()) ?>'>
                                            <img src="/img/ecrivez.png" alt="Modification icon">
                                        </button>
                                        <?php partial('tripModal', [
                                            'id' => 'tripUpdate-' . $trip->trip->getId(),
                                            'type' => "tripUpdate",

                                        ]); ?>
                                        <form action="/deleteTrip" method='POST' class="d-inline-block">
                                            <button type="submit" class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>">
                                                <input type="hidden" name="id" value=<?= $trip->trip->getId() ?>>
                                                <img src="/img/poubelle.png" alt="Trash icon">
                                            </button>
                                        </form>
                                <?php endif;
                                endif; ?>
                            </td>
                        </tr>

                <?php
                        $lineNb++;
                    endforeach;


                endif; ?>
            </tbody>

        </table>
    </main>

</body>

</html>