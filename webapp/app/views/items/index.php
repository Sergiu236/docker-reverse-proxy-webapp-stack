<div class="ip-banner">
    &#9432; Serving from container IP: <strong><?= htmlspecialchars($serverIp) ?></strong>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h2>My Items</h2>
        <a href="/items/create" class="btn btn-primary">+ New Item</a>
    </div>

    <?php if (!empty($items)): ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Description</th>
                <th style="width:160px;">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= (int) $item['id'] ?></td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= htmlspecialchars($item['description'] ?? '') ?></td>
                <td>
                    <a href="/items/edit?id=<?= (int) $item['id'] ?>" class="btn btn-secondary" style="padding:6px 12px;font-size:12px;">Edit</a>
                    <form method="POST" action="/items/delete" style="display:inline;" onsubmit="return confirm('Delete this item?')">
                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                        <button type="submit" class="btn btn-danger" style="padding:6px 12px;font-size:12px;">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="color:#888;text-align:center;padding:30px 0;">No items yet. <a href="/items/create">Create your first item</a></p>
    <?php endif; ?>
</div>
