<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Stock inward</span><h2>New purchase</h2><p>Add one or more batches and update stock in a single step.</p></div>
    <a class="btn btn-ghost" href="<?= e(url('/purchases')) ?>"><i data-lucide="arrow-left" aria-hidden="true"></i> Back to purchases</a>
</div>

<form method="post" action="<?= e(url('/purchases')) ?>" data-purchase-form>
    <?= csrf_field() ?>
    <input type="hidden" name="invoice_prefix" value="<?= e($settings['invoice_prefix'] ?? 'MED') ?>">
    <input type="hidden" name="items" data-purchase-items value="[]">

    <section class="panel form-panel" data-motion-reveal>
        <div class="form-grid">
            <div class="field">
                <label for="supplier_id">Supplier</label>
                <select class="input" id="supplier_id" name="supplier_id" required>
                    <option value="0">Choose a supplier</option>
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?= (int) $supplier['id'] ?>"><?= e($supplier['name']) ?> (<?= e($supplier['company_name']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field"><label for="purchase_date">Purchase date</label><input class="input" id="purchase_date" name="purchase_date" type="date" value="<?= e(date('Y-m-d')) ?>"></div>
            <div class="field span-2"><label for="notes">Notes</label><input class="input" id="notes" name="notes" maxlength="255" placeholder="Order reference or delivery note"></div>
        </div>
    </section>

    <section class="panel" data-motion-reveal>
        <div class="panel-head">
            <h3>Purchase lines</h3>
            <button class="btn btn-ghost btn-sm" type="button" data-purchase-add><i data-lucide="plus" aria-hidden="true"></i> Add line</button>
        </div>
        <div class="table-wrap">
            <table class="data purchase-lines">
                <thead><tr><th>Medicine</th><th>Batch</th><th>Expiry</th><th class="text-right">Qty</th><th class="text-right">Unit cost</th><th class="text-right">Line total</th><th></th></tr></thead>
                <tbody data-purchase-body></tbody>
            </table>
        </div>
        <div class="purchase-summary">
            <span>Subtotal: <strong data-purchase-subtotal><?= e(money(0)) ?></strong></span>
            <span>Estimated tax: <strong data-purchase-tax><?= e(money(0)) ?></strong></span>
            <span>Total: <strong data-purchase-total><?= e(money(0)) ?></strong></span>
        </div>
        <div class="form-actions">
            <button class="btn btn-accent" type="submit"><i data-lucide="save" aria-hidden="true"></i> Save purchase</button>
            <a class="btn btn-ghost" href="<?= e(url('/purchases')) ?>">Cancel</a>
        </div>
    </section>
</form>

<script type="application/json" id="purchase-medicines"><?= json_encode($medicines, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script type="application/json" id="purchase-gst"><?= json_encode($settings['default_gst_rate'] ?? 0) ?></script>
