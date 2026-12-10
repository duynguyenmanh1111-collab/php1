<h1>Them do uong</h1>
<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if (empty($types)): ?>
    <div class="alert alert-warning">Khong co loai do uong nao. Vui long them loai do uong truoc.</div>
<?php endif; ?>
<form method="post">
    <div class="mb-3">
        <label class="form-label">ten do uong</label>
        <input class="form-control" type="text" name="name" required>
    </div>
    <div class="mb-3">
        <label class="form-label">gia</label>
        <input class="form-control" type="number" name="price" min="0" step="any" required>
    </div>
    <div class="mb-3">
        <label class="form-label">loai do uong</label>
        <select class="form-select" name="type_id" required>
            <?php foreach ($types as $type): ?>
                <option value="<?= (int) $type['id'] ?>">
                    <?= htmlspecialchars($type['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Them</button>
    <a class="btn btn-secondary" href="<?= BASE_URL ?>?action=drinks">huy</a>
</form>