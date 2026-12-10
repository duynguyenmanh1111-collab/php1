<h1>sua do uong</h1>
<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form method="post">
    <div class="mb-3">
        <label class="form-label">ten do uong</label>
        <input class="form-control" type="text" name="name"
            value="<?= htmlspecialchars($drink['name'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">gia</label>
        <input class="form-control" type="number" name="price" min="0" step="any"
            value="<?= htmlspecialchars($drink['price'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Loại đồ uống</label>
        <select class="form-select" name="type_id" required>
            <?php foreach ($types as $type): ?>
                <option value="<?= (int) $type['id'] ?>" <?= (int) $drink['type_id'] === (int) $type['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($type['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">luu</button>
    <a class="btn btn-secondary" href="<?= BASE_URL ?>?action=drinks">Quay lại</a>

</form>