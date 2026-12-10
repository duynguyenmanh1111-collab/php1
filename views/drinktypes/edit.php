<h2>Sua loai do uong</h2>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Ten loai do uong</label>
        <input class="form-control" type="text" name="name"
            value="<?= htmlspecialchars($type['name'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <button class="btn btn-primary" type="submit">Luu</button>
    <a class="btn btn-secondary" href="<?= BASE_URL ?>?action=drinktypes">Quay lai</a>
</form>