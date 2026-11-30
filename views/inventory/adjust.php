<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Stock control</span><h2>Adjust stock</h2><p>Correct a count, quarantine damage, or record an expiry.</p></div>
    <a class="btn btn-ghost" href="<?= e(url('/inventory')) ?>"><i data-lucide="arrow-left" aria-hidden="true"></i> Back to inventory</a>
</div>

<div class="split-grid" data-motion-reveal>
    <section class="panel form-panel">
        <form method="post" action="<?= e(url('/inventory/adjust')) ?>">
            <?= csrf_field() ?>
            <div class="field">
                <label for="batch_id">Stock batch</label>
                <select class="input" id="batch_id" name="batch_id" required>
                    <?php foreach ($batches as $batch): ?>
                        <option value="<?= (int) $batch['id'] ?>" <?= old('batch_id') === (string) $batch['id'] ? 'selected' : '' ?>>
                            <?= e($batch['medicine_name']) ?>, <?= e($batch['batch_number']) ?>, <?= e(format_date((string) $batch['expiry_date'])) ?>, <?= (int) $batch['quantity_available'] ?> left
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-grid">
                <div class="field">
                    <label for="adjustment_type">Adjustment</label>
                    <select class="input" id="adjustment_type" name="adjustment_type">
                        <option value="increase">Increase stock</option>
                        <option value="decrease">Decrease stock</option>
                    </select>
                </div>
                <div class="field">
                    <label for="quantity">Quantity</label>
                    <input class="input" id="quantity" name="quantity" type="number" min="1" required value="<?= e(old('quantity', '1')) ?>">
                </div>
                <div class="field">
                    <label for="reason_code">Reason</label>
                    <select class="input" id="reason_code" name="reason_code">
                        <?php foreach ($reasons as $reason): ?>
                            <option value="<?= e($reason) ?>" <?= old('reason_code', 'correction') === $reason ? 'selected' : '' ?>><?= e(ucfirst($reason)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="reason">Note</label>
                    <input class="input" id="reason" name="reason" maxlength="255" value="<?= e(old('reason')) ?>" placeholder="Optional detail">
                </div>
            </div>
            <button class="btn btn-accent btn-block" type="submit"><i data-lucide="check" aria-hidden="true"></i> Record adjustment</button>
        </form>
    </section>
    <aside class="panel note-panel">
        <span class="feature-icon"><i data-lucide="info" aria-hidden="true"></i></span>
        <h3>How adjustments work</h3>
        <p>Increments and decrements are applied to the selected batch. Every change writes a stock adjustment record with the reason and the user who made it.</p>
        <p>Sales reduce stock automatically using first expiry first out. Use this form only for physical counts, damage, expiry and returns.</p>
    </aside>
</div>
