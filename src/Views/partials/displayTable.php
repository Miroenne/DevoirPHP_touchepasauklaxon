<?php

/**
 * @var \App\Models\User|null               $currentUser
 * @var string                              $displayType
 * @var string                              $caption
 * @var list<\App\Models\User>|null         $users
 * @var list<\App\Models\Agency>|null       $agencies
 * @var list<\App\DTO\TripDetails>|null     $trips
 */

$_SERVER['REQUEST_URI'] ?? '/';
$caption ??= '';

?>


<table>
    <caption class="container-fluid w-100 px-3 mx-0">
        <div class="row justify-content-between">
            <?php if ($displayType === 'users'): ?>
                <h2 class="d-inline col-6">Liste des utilisateurs</h2>
                <div class="d-inline-block col-6 text-end">
                    <button type="button" class="btn btn-primary" data-bs-toggle='modal'
                        data-bs-target='#userCreate'>
                        Ajouter un utilisateur
                    </button>
                </div>
            <?php

                partial('modal', [
                    'id' => 'userCreate',
                    'type' => 'userCreate',
                    'action' => '/userModal',
                    'currentUser' => $currentUser
                ]);

            elseif ($displayType === 'trips'): ?>
                <?php
                $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
                if ($currentUser !== null): ?>
                    <h2 class="d-inline col-6 mb-0">
                        <?= htmlspecialchars($caption)  ?>
                    </h2>
                    <div class="d-inline-block col-6 text-end">

                        <?php
                        if (str_contains($path, 'trips') && $currentUser->getIsAdmin() === true):
                        ?>
                            <button type="button" class="btn btn-primary" data-bs-toggle='modal'
                                data-bs-target='#tripCreate'>
                                Créer un trajet
                            </button>
                        <?php
                            partial('modal', [
                                'id' => 'tripCreate',
                                'type' => 'tripCreate',
                                'author' => $currentUser,
                                'agencies' => $agencies,
                                'action' => '/tripModal'
                            ]);
                        endif; ?>
                    </div>
                <?php else: ?>
                    <h2 class="text-start">Pour obtenir plus d'informations sur un trajet, veuillez vous connecter</h2>
                <?php endif; ?>
            <?php elseif ($displayType === 'agencies'): ?>
                <h2 class="d-inline col-6">Liste des agences</h2>
                <div class="d-inline-block col-6 text-end">
                    <button type="button" class="btn btn-primary" data-bs-toggle='modal'
                        data-bs-target='#agencyCreate'>
                        Ajouter une agence
                    </button>
                    <?php
                    partial('modal', [
                        'id' => 'agencyCreate',
                        'type' => 'agencyCreate',
                        'author' => $currentUser,
                        'agencies' => $agencies,
                        'action' => '/agencyModal'
                    ]);
                    ?>
                </div>
            <?php endif; ?>
        </div>
    </caption>
    <thead>
        <tr>
            <?php if ($displayType === 'users'): ?>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Admin</th>
                <th></th>
            <?php elseif ($displayType === 'trips'): ?>
                <th>Départ</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Destination</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Places</th>
                <?php if ($currentUser !== null): ?>
                    <th></th>
                <?php endif; ?>
            <?php elseif ($displayType === 'agencies'): ?>
                <th>Agence</th>
                <th></th>

            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php

        $lineNb = 1;
        if ($displayType === 'users'):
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
                            data-bs-target='#userUpdate-<?= htmlspecialchars($user->getId()) ?>'>
                            <img src="/img/ecrivez.png" alt="Modification icon">
                        </button>
                        <?php partial('modal', [
                            'id' => 'userUpdate-' . $user->getId(),
                            'type' => "userUpdate",
                            'user' => $user,
                            'currentUser' => $currentUser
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
            endforeach;
        elseif ($displayType === 'trips'):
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
                        <?php
                        if ($currentUser !== null): ?>
                            <td class='manage-btn'>


                                <button type="button" class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>" data-bs-toggle='modal'
                                    data-bs-target="#tripInfo-<?= htmlspecialchars($trip->trip->getId()) ?>">
                                    <img src="/img/oeil.png" alt="Watch icon">
                                </button>
                                <?php partial('modal', [
                                    'id' => 'tripInfo-' . $trip->trip->getId(),
                                    'type' => 'info',
                                    'trip' => $trip
                                ]);
                                if ($currentUser->getId() === $trip->trip->getAuthorId() || $currentUser->getIsAdmin()): ?>
                                    <button type="button" class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>" data-bs-toggle='modal'
                                        data-bs-target='#tripUpdate-<?= htmlspecialchars($trip->trip->getId()) ?>'>
                                        <img src="/img/ecrivez.png" alt="Modification icon">
                                    </button>
                                    <?php partial('modal', [
                                        'id' => 'tripUpdate-' . $trip->trip->getId(),
                                        'type' => "tripUpdate",
                                        'trip' => $trip,
                                        'agencies' => $agencies,
                                        'author' => $currentUser,
                                        'action' => '/tripModal'

                                    ]); ?>
                                    <form action="/deleteTrip" method='POST' class="d-inline-block">
                                        <input type="hidden" name="tripId" value="<?= htmlspecialchars($trip->trip->getId()) ?>">
                                        <input type="hidden" name="authorId" value="<?= htmlspecialchars($trip->author->getId()) ?>">
                                        <input type="hidden" name="userId" value="<?= htmlspecialchars($_SESSION['userId']) ?>">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrfToken']) ?>">
                                        <button type="submit" class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>">

                                            <img src="/img/poubelle.png" alt="Trash icon">
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>

                <?php
                    $lineNb++;
                endforeach;
            endif;
        elseif ($displayType === 'agencies'):
            foreach ($agencies as $agency): ?>
                <tr class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>">
                    <td class="col-2"><?= htmlspecialchars($agency->getName()) ?></td>
                    <td class="container col-2">
                        <button type="button" class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>" data-bs-toggle='modal'
                            data-bs-target='#agencyUpdate-<?= htmlspecialchars($agency->getId()) ?>'>
                            <img src="/img/ecrivez.png" alt="Modification icon">
                        </button>
                        <?php partial('modal', [
                            'id' => 'agencyUpdate-' . $agency->getId(),
                            'type' => "agencyUpdate",
                            'author' => $currentUser,
                            'agency' => $agency,
                            'action' => '/agencyModal'

                        ]); ?>
                        <form action="/deleteAgency" method='POST' class="d-inline-block ms-2">
                            <button type="submit" class="<?= $lineNb % 2 === 0 ? 'pair' : 'impair' ?>">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrfToken']) ?>">
                                <input type="hidden" name="agencyId" value=<?= $agency->getId() ?>>
                                <img src="/img/poubelle.png" alt="Trash icon">
                            </button>
                        </form>
                    </td>
                </tr>
            <?php
                $lineNb++;
            endforeach; ?>
        <?php endif; ?>
    </tbody>

</table>