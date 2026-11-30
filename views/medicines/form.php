<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Catalogue</span><h2><?= $medicine === null ? 'Add medicine' : 'Edit medicine' ?></h2><p>Fields marked with an asterisk are required.</p></div>
    <a class="btn btn-ghost" href="<?= e(url('/medicines')) ?>"><i data-lucide="arrow-left" aria-hidden="true"></i> Back to medicines</a>
</div>

<section class="panel form-panel" data-motion-reveal>
    <form method="post" action="<?= $medicine === null ? e(url('/medicines')) : e(url('/medicines/' . $medicine['id'])) ?>">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="field span-2">
                <label for="name">Medicine name *</label>
                <input class="input" id="name" name="name" required maxlength="180" value="<?= e(old('name', $medicine['name'] ?? '')) ?>">
            </div>
            <div class="field span-2">
                <label for="generic_name">Composition or generic name</label>
                <input class="input" id="generic_name" name="generic_name" maxlength="180" value="<?= e(old('generic_name', $medicine['generic_name'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="category_id">Category</label>
                <select class="input" id="category_id" name="category_id">
                    <option value="0">Uncategorised</option>
                    <?php foreach ($categories as $category): ?>
                        <?php $selected = (int) old('category_id', (string) ($medicine['category_id'] ?? 0)) === (int) $category['id']; ?>
                        <option value="<?= (int) $category['id'] ?>" <?= $selected ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="manufacturer">Manufacturer</label>
                <input class="input" id="manufacturer" name="manufacturer" maxlength="150" value="<?= e(old('manufacturer', $medicine['manufacturer'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="unit">Unit *</label>
                <select class="input" id="unit" name="unit">
                    <?php foreach ($units as $unit): ?>
                        <option value="<?= e($unit) ?>" <?= old('unit', $medicine['unit'] ?? 'strip') === $unit ? 'selected' : '' ?>><?= e(ucfirst($unit)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="mrp">MRP *</label>
                <input class="input" id="mrp" name="mrp" type="number" step="0.01" min="0" required value="<?= e(old('mrp', $medicine['mrp'] ?? '0')) ?>">
            </div>
            <div class="field">
                <label for="purchase_price">Last purchase price</label>
                <input class="input" id="purchase_price" name="purchase_price" type="number" step="0.01" min="0" value="<?= e(old('purchase_price', $medicine['purchase_price'] ?? '0')) ?>">
            </div>
            <div class="field">
                <label for="gst_rate">GST rate (%)</label>
                <input class="input" id="gst_rate" name="gst_rate" type="number" step="0.01" min="0" max="100" value="<?= e(old('gst_rate', $medicine['gst_rate'] ?? '0')) ?>">
            </div>
            <div class="field">
                <label for="reorder_level">Reorder level</label>
                <input class="input" id="reorder_level" name="reorder_level" type="number" min="0" value="<?= e(old('reorder_level', $medicine['reorder_level'] ?? '0')) ?>">
            </div>
            <div class="field span-2">
                <label for="description">Description</label>
                <textarea class="input" id="description" name="description" rows="3" maxlength="2000"><?= e(old('description', $medicine['description'] ?? '')) ?></textarea>
            </div>
            <?php if ($medicine !== null): ?>
                <label class="check-field span-2"><input type="checkbox" name="is_active" value="1" <?= old('is_active', $medicine['is_active'] ? '1' : '') !== '' ? 'checked' : '' ?>> Active medicine</label>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button class="btn btn-accent" type="submit"><i data-lucide="save" aria-hidden="true"></i> Save medicine</button>
            <a class="btn btn-ghost" href="<?= e(url('/medicines')) ?>">Cancel</a>
        </div>
    </form>
</section>
