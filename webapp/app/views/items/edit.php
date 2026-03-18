<div class="card" style="max-width:560px;margin:32px auto;">
    <h2 style="margin-bottom:20px;">Edit Item</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/items/update">
        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required value="<?= htmlspecialchars($item['name']) ?>">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($item['description'] ?? '') ?></textarea>
        </div>
        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="/items" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
