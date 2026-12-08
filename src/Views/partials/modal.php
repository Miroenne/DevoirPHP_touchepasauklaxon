<?php

/**
 * @var string                          $id
 * @var string                          $type
 * @var string                          $action
 * @var \App\Models\User                $author
 * @var int                             $places
 * @var list<\App\Models\Agency>        $agencies
 * @var \App\DTO\TripDetails            $trip
 */

$id ??= '';
$type ??= '';
$action ??= '';
$author ??= null;
$places ??= 0;
$agencies ??= [];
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
                                <input type="text" class="form-control" <?= $trip ? 'disabled' : '' ?> id="totalPlace" name="totalPlace"
                                    value="<?=
                                            $trip ? htmlspecialchars($trip->trip->getTotalPlaces()) : '';
                                            ?>">
                            </div>
                        </div>
                        <div class="container text-center mt-3">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="availablePlace">Places disponibles</label>
                                <input type="text" class="form-control" id="availablePlace" name="availablePlace"
                                    value="<?= $trip ? htmlspecialchars($trip->trip->getAvailablePlaces()) : '' ?>">
                            </div>
                        </div>
                        <input type="hidden" value="
                        <?= $author ? htmlspecialchars($author->getId()) : null ?>" name="authorId">
                        <input type="hidden" value="<?= htmlspecialchars($author->getId()) ?>" name="authorId">
                        <input type="hidden" value="<?= htmlspecialchars($_SESSION['csrfToken']) ?>" name="crsfToken">
                        <input type="hidden" value="<?php
                                                    if ($type === 'tripCreate') {
                                                        $flash = ['type' => 'light', 'message' => 'Trajet créé avec succès'];
                                                    } elseif ($type === 'tripUpdate') {
                                                        $flash =  ['type' => 'light', 'message' => 'Trajet mis à jour avec succès'];
                                                    }
                                                    ?>" name="flash">
                        <input type="hidden" name="displayType" value="trips">
                        <input type="hidden" name="data" value="<?php
                                                                $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
                                                                if (str_contains($path, 'trips')): ?>
                            trips
                            <? else: ?>
                              availableTrips
                            <?php endif; ?> ">
                        <input type="hidden" name="tripId" value='<?= $trip ? $trip->trip->getId() : null ?>'>
                        <div class="container text-center mt-4">
                            <button class="btn btn-primary" type="submit">Valider</button>
                        </div>
                    </form>

                <?php elseif ($type === 'userCreate'): ?>
                    <form action="<?= htmlspecialchars($action) ?>">
                        <div>
                            <input type="text" class="form-control">
                        </div>
                        <div>
                            <input type="text" class="form-control">
                        </div>
                        <div>
                            <input type="text" class="form-control">
                        </div>
                        <div>
                            <input type="text" class="form-control">
                        </div>
                        <div>
                            <input type="text" class="form-control">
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

                <?php endif; ?>
            </div>
        </div>
    </div>
</div>