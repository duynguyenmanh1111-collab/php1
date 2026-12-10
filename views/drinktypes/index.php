<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Danh sach loai do uong</h2>
    <a class="btn btn-primary" href="<?= BASE_URL ?>?action=drinktypes-create">Them loai do uong</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Ten loai</th>
            <th>Hanh dong</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($types as $type): ?>
            <tr>
                <td><?= (int) $type['id'] ?></td>
                <td><?= htmlspecialchars($type['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="d-flex gap-2">
                    <a class="btn btn-sm btn-warning"
                        href="<?= BASE_URL ?>?action=drinktypes-edit&id=<?= (int) $type['id'] ?>">Sua</a>
                    <form method="post" action="<?= BASE_URL ?>?action=drinktypes-delete"
                        onsubmit="return confirm('Ban co chac muon xoa loai do uong nay?')">
                        <input type="hidden" name="id" value="<?= (int) $type['id'] ?>">
                        <button class="btn btn-sm btn-danger" type="submit">Xoa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
