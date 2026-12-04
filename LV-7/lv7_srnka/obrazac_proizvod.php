<?php

?>

<form method="POST" action="<?= e($akcija) ?>">
    <?php if (isset($p["id"])): ?>
        <input type="hidden" name="id" value="<?= e($p["id"]) ?>">
    <?php endif; ?>
    <p><label>Naziv:<br><input type="text" name="naziv" maxlength="100" value="<?= e($p["naziv"]) ?>"></label></p>
    <p><label>Opis:<br><textarea name="opis" rows="4" cols="40" maxlength="1000"><?= e($p["opis"]) ?></textarea></label></p>
    <p><label>Količina:<br><input type="number" name="kolicina" min="0" step="1" value="<?= e($p["kolicina"]) ?>"></label></p>
    <p><label>Cijena (€):<br><input type="text" name="cijena" value="<?= e($p["cijena"]) ?>"></label></p>
    <p><button type="submit"><?= e($gumb) ?></button></p>
</form>