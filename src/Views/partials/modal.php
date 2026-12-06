<?php

/**
 * @var string                          $id
 * @var string                          $type
 * @var string                          $action
 * @var \App\Models\User                $author
 * @var int                             $places
 * @var list<\App\Models\Agency>        $agencies
 */

$id ??= '';
$type ??= '';
$action ??= '';
$author ??= null;
$places ??= 0;
$agencies ??= [];

?>


<div class="modal fade" tabindex="-1" id="<?= htmlspecialchars($id) ?>">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-0">
                <?php if ($type === 'info'): ?>
                    <p>Auteur: <?= htmlspecialchars($author->getfirstName()) . ' ' . htmlspecialchars($author->getlastName()) ?></p>
                    <p>Téléphone: <?= htmlspecialchars($author->getPhoneNumber()) ?></p>
                    <p>Email: <?= htmlspecialchars($author->getEmail()) ?></p>
                    <p>Nombre de places total: <?= htmlspecialchars($places) ?></p>
                <?php
                elseif ($type === 'tripUpdate' || $type === 'tripCreate'): ?>
                    <form action="<?= htmlspecialchars($action) ?>" method="post" class="text-center">
                        <div class="container text-center">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="fromAgency">Agence de départ</label>
                                <select name="fromAgency" id="fromAgency" class="form-control">
                                    <option selected value="" disabled>Choisir une agence</option>
                                    <?php
                                    foreach ($agencies as $agency):
                                    ?>
                                        <option value="<?= $agency->getId() ?>"><?= htmlspecialchars($agency->getName()) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="container text-center">
                            <div class="container w-75 text-start">
                                <label class="form-label " for="departureAt">Départ</label>
                                <input type="datetime-local" class="form-control" id="departureAt" name="departureAt">
                            </div>
                        </div>
                        <div class="container text-center">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="">Agence de destination</label>
                                <select name="toAgency" id="toAgency" class="form-control">
                                    <option selected>Choisir une agence</option>
                                    <?php
                                    foreach ($agencies as $agency):
                                    ?>
                                        <option value="<?= $agency->getId() ?>"><?= htmlspecialchars($agency->getName()) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="container text-center">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="arrivalAt">Arrivée prévue</label>
                                <input type="datetime-local" class="form-control" name="arrivalAt">
                            </div>
                        </div>
                        <div class="container text-center">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="totalPlaces">Total de places</label>
                                <input type="text" class="form-control" id="totalPlace" name="totalPlace">
                            </div>
                        </div>
                        <div class="container text-center">
                            <div class="container w-75 text-start">
                                <label class="form-label" for="availablePlace">Places disponibles</label>
                                <input type="text" class="form-control" id="availablePlace" name="availablePlace">
                            </div>
                        </div>
                        <input type="hidden" value="
                        <?= $author ? htmlspecialchars($author->getId()) : null ?>" name="authorId">
                        <input type="hidden" value="" name="">
                        <input type="hidden" value="" name="">
                        <input type="hidden" value="" name="">
                        <div class="container text-center mt-3">
                            <button type="submit">Valider</button>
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