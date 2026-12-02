<?php

/**
 * @var string       $id
 * @var string       $type
 * @var string       $action
 * @var string       $author
 * @var string       $phoneNumber
 * @var string       $email
 * @var string       $places
 */
?>


<div class="modal fade" tabindex="-1" id="<?= htmlspecialchars($id) ?>">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php if ($type === 'info'): ?>
                    <p>Auteur: <?= htmlspecialchars($author) ?></p>
                    <p>Téléphone: <?= htmlspecialchars($phoneNumber) ?></p>
                    <p>Email: <?= htmlspecialchars($email) ?></p>
                    <p>Nombre de places total: <?= htmlspecialchars($places) ?></p>
                <?php
                elseif ($type === 'tripUpdate' || $type === 'tripCreate'): ?>
                    <input type="time" name="" id="">
                <?php elseif ($type === 'userCreate'): ?>
                    <form action="">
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
                    </form>

                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <div>
                    <button type="submit"></button>
                </div>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>

            </div>
        </div>
    </div>
</div>