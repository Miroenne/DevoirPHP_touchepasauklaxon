<?php

/**
 * @var string                          $id
 * @var string                          $type
 * @var string                          $action
 * @var \App\Models\Agency              $agency
 * @var \App\Models\User                $author
 * @var \App\Models\User                $user
 * @var int                             $places
 * @var list<\App\Models\Agency>        $agencies
 * @var \App\DTO\TripDetails            $trip
 */

$id ??= '';
$type ??= '';
$action ??= '';
$author ??= null;
$user ??= null;
$places ??= 0;
$agencies ??= [];
$agency ??= null;
$trip ??= null;
$tripDepartureAgency ??= null;
$tripArrivalAgency ??= null;

?>


<div class="modal fade" tabindex="-1" id="<?= htmlspecialchars($id) ?>">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-0">
                <?php if ($type === 'info'): ?>
                    <p>Auteur: <?= htmlspecialchars($trip->author->getfirstName()) . ' ' . htmlspecialchars($trip->author->getlastName()) ?></p>
                    <p>Téléphone: <?= htmlspecialchars($trip->author->getPhoneNumber()) ?></p>
                    <p>Email: <?= htmlspecialchars($trip->author->getEmail()) ?></p>
                    <p>Nombre de places total: <?= htmlspecialchars($trip->trip->getTotalPlaces()) ?></p>
                <?php
                elseif ($type === 'tripUpdate' || $type === 'tripCreate'): ?>
                    <form action="<?= htmlspecialchars($action) ?>" method="post" class="text-center">
                        <div class="container text-center mt-2">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="fromAgency">Agence de départ</label>
                                <select name="fromAgency" id="fromAgency" class="form-control">
                                    <option <?= $trip === null ? '' : 'selected' ?>>Choisir une agence</option>
                                    <?php
                                    foreach ($agencies as $agency):
                                        if ($trip !== null):
                                            $tripDepartureAgency = $trip->trip->getFromAgencyId();
                                            if ($tripDepartureAgency === $agency->getId()): ?>
                                                <option selected value="<?= $agency->getId() ?>"><?= htmlspecialchars($agency->getName()) ?></option>
                                            <?php else : ?>
                                                <option value="<?= $agency->getId() ?>"><?= htmlspecialchars($agency->getName()) ?></option>
                                            <?php endif;
                                        else : ?>
                                            <option value="<?= $agency->getId() ?>"><?= htmlspecialchars($agency->getName()) ?></option>

                                        <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label class="form-label " for="departureAt">Départ</label>
                                <input type="datetime-local" class="form-control" id="departureAt" name="departureAt"
                                    value="<?= $trip ? $trip->trip->getDepartureAt()->format('Y-m-d\TH:i') : '' ?>">
                            </div>
                        </div>
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="">Agence de destination</label>
                                <select name="toAgency" id="toAgency" class="form-control">
                                    <option <?= $trip ? '' : 'selected' ?>>Choisir une agence</option>

                                    <?php
                                    foreach ($agencies as $agency):
                                        if ($trip !== null):
                                            $tripArrivalAgency = $trip->trip->getToAgencyId();
                                            if ($tripArrivalAgency === $agency->getId()): ?>
                                                <option selected value="<?= $agency->getId() ?>"><?= htmlspecialchars($agency->getName()) ?></option>
                                            <?php else : ?>
                                                <option value="<?= $agency->getId() ?>"><?= htmlspecialchars($agency->getName()) ?></option>
                                            <?php endif;
                                        else : ?>
                                            <option value="<?= $agency->getId() ?>"><?= htmlspecialchars($agency->getName()) ?></option>

                                        <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>
                        </div>
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="arrivalAt">Arrivée prévue</label>
                                <input type="datetime-local" class="form-control" name="arrivalAt"
                                    value="<?= $trip ? $trip->trip->getArrivalAt()->format('Y-m-d\TH:i') : '' ?>">
                            </div>
                        </div>
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="totalPlaces">Total de places</label>
                                <input type="text" class="form-control" <?= $trip ? 'readonly' : '' ?> id="totalPlaces" name="totalPlaces"
                                    value="<?=
                                            $trip ? htmlspecialchars($trip->trip->getTotalPlaces()) : '';
                                            ?>">
                            </div>
                        </div>
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="availablePlaces">Places disponibles</label>
                                <input type="text" class="form-control" id="availablePlaces" name="availablePlaces"
                                    value="<?= $trip ? htmlspecialchars($trip->trip->getAvailablePlaces()) : '' ?>">
                            </div>
                        </div>
                        <input type="hidden" value="<?= $author ? htmlspecialchars($author->getId()) : null ?>" name="authorId">
                        <input type="hidden" value="<?= htmlspecialchars($_SESSION['csrfToken']) ?>" name="csrf_token">
                        <input type="hidden" value="<?php if ($type === 'tripCreate'): ?>Trajet créé avec succès<?php elseif ($type === 'tripUpdate'): ?>Trajet mis à jour avec succès<?php endif; ?>" name="flashMessage">
                        <input type="hidden" name="displayType" value="trips">
                        <input type="hidden" name="data" value="<?php if ($author !== null && $author->getIsAdmin() === true): ?>trips<?php endif; ?>">
                        <input type="hidden" name="tripId" value='<?= $trip === null ? null : htmlspecialchars($trip->trip->getId()) ?>'>
                        <div class="container text-center mt-4">
                            <button class="btn btn-primary" type="submit">Valider</button>
                        </div>
                    </form>

                <?php elseif ($type === 'userCreate' || $type === 'userUpdate'): ?>
                    <form action="<?= htmlspecialchars($action) ?>">
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="firstName">Prénom</label>
                                <input type="text" class="form-control" id="firstName"
                                    value="<?= $user ? htmlspecialchars($user->getfirstName()) : '' ?>">
                            </div>
                        </div>
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="lastName">Nom</label>
                                <input type="text" class="form-control" id="lastName"
                                    value="<?= $user ? htmlspecialchars($user->getlastName()) : '' ?>">
                            </div>
                        </div>
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" class="form-control" id="email" required
                                    value="<?= $user ? htmlspecialchars($user->getEmail()) : '' ?>">
                            </div>
                        </div>
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="phoneNumber">Téléphone</label>
                                <input type="text" class="form-control" id="phoneNumber"
                                    value="<?= $user ? htmlspecialchars($user->getPhoneNumber()) : '' ?>">
                            </div>
                        </div>
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label class="form-check-label" for="isAdmin">Administrateur</label>
                                <input type="checkbox" class="form-check-input" id="isAdmin" value="1"
                                    <?php if ($user && $user->getIsAdmin() === true): ?> checked <?php endif; ?>>
                            </div>
                        </div>
                        <div>
                            <input type="hidden" name='password' class="form-control">
                        </div>
                        <div>
                            <input type="hidden" name='mustChangePassword' value=true class="form-control">
                        </div>
                        <div>
                            <input type="hidden" name="displayType" value="users" class="form-control">
                        </div>
                        <div>
                            <button type="submit">Valider</button>
                        </div>
                    </form>
                <?php elseif ($type === 'agencyCreate' || $type === 'agencyUpdate'): ?>
                    <form action="<?= htmlspecialchars($action) ?>" method="post" class="text-center">
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label for="agencyName">Nom de l'agence</label>
                                <input type="text" class="form-control" id="agencyName"
                                    name="agencyName" value="<?= $agency ? htmlspecialchars($agency->getName()) : '' ?>">
                            </div>
                        </div>
                        <input type="hidden" name="agencyId" value="<?= $agency ? htmlspecialchars($agency->getId()) : null ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrfToken']) ?>">
                        <input type="hidden" name="displayType" value="agencies">
                        <input type="hidden" name="create" value="<?= $type === 'agencyCreate' ? true : false ?>">
                        <input type="hidden" name="flashMessage"
                            value="<?php if ($type === 'agencyCreate'): ?>Agence ajoutée avec succès<?php elseif ($type === 'agencyUpdate'): ?>Agence mise à jour avec succès<?php endif; ?>">
                        <div class="container text-center mt-4">
                            <button class="btn btn-primary" type="submit">Valider</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>