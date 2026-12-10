<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>danh sach do uong</h2>
    <a class="btn btn-primary" href="<?= BASE_URL ?>?action=drinks-create">Thêm đồ uống</a>
</div>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>stt</th>
            <th>ten do uong</th>
            <th>gia</th>
            <th>loai do uong</th>
            <th>hanh dong</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($drinks as $drink): ?>
            <tr>
                <td><?= (int) $drink['id'] ?></td>
                <td><?= htmlspecialchars($drink['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($drink['price'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($drink['type_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td class="d-flex gap-2">
                    <a class="btn btn-sm btn-warning"
                        href="<?= BASE_URL ?>?action=drinks-edit&id=<?= (int) $drink['id'] ?>">Sửa</a>
                    <form method="post" action="<?= BASE_URL ?>?action=drinks-delete"
                        onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                        <input type="hidden" name="id" value="<?= (int) $drink['id'] ?>">
                        <button class="btn btn-sm btn-danger" type="submit">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

    </tbody>
</table>