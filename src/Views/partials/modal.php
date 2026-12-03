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
    <div class="modal-dialog">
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
                    <form action="<?= htmlspecialchars($action) ?>" method="post">
                        <div class="container-fluid row justify-content-evenly">
                            <div class="col-4">
                                <label for="fromAgency">Agence de départ</label>
                                <select name="fromAgency" id="fromAgency">
                                    <option selected>Choisir une agence</option>
                                    <?php
                                    foreach ($agencies as $agency):
                                    ?>
                                        <option value="<?= $agency->getId() ?>"><?= htmlspecialchars($agency->getName()) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-4">
                                <label for="">Date et heure de départ</label>
                                <input type="datetime-local">
                            </div>
                        </div>
                        <div>
                            <div>
                                <label for="fromAgency">Agence de départ</label>
                                <select name="fromAgency" id="fromAgency">
                                    <option selected>Choisir une agence</option>
                                    <?php
                                    foreach ($agencies as $agency):
                                    ?>
                                        <option value="<?= $agency->getId() ?>"><?= htmlspecialchars($agency->getName()) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label for="">Date et heure de départ</label>
                                <input type="datetime-local">
                            </div>
                        </div>
                        <div>
                            <div>
                                <label for="">Agence de destination</label>
                                <select name="toAgency" id="toAgency">
                                    <option selected>Choisir une agence</option>
                                    <?php
                                    foreach ($agencies as $agency):
                                    ?>
                                        <option value="<?= $agency->getId() ?>"><?= htmlspecialchars($agency->getName()) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label for=""></label>
                                <input type="datetime-local">
                            </div>
                        </div>



                        <label for=""></label>
                        <input type="text">
                        <label for=""></label>
                        <input type="text"><input type="text">
                        <input type="text">
                        <input type="text">
                        <input type="text">
                        <input type="text">
                        <input type="text">
                    </form>

                <?php elseif ($type === 'userCreate'): ?>
                    <form action="<?= htmlspecialchars($action) ?>">
                        <div>
                            <input type="text">
                        </div>
                        <div>
                            <input type="text">
                        </div>
                        <div>
                            <input type="text">
                        </div>
                        <div>
                            <input type="text">
                        </div>
                        <div>
                            <input type="text">
                        </div>
                        <div>
                            <input type="hidden" name='password'>
                        </div>
                        <div>
                            <input type="hidden" name='mustChangePassword' value=true>
                        </div>
                        <div>
                            <input type="hidden" name="displayType" value="users">
                        </div>
                        <div>
                            <button type="submit">Valider</button>
                        </div>
                    </form>

                <?php endif; ?>
            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>

            </div>
        </div>
    </div>
</div>