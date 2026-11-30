<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Administration</span><h2>Store settings</h2><p>Identity and defaults used across invoices and reports.</p></div>
</div>

<section class="panel form-panel wide-form" data-motion-reveal>
    <form method="post" action="<?= e(url('/settings')) ?>">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="field"><label for="store_name">Store name</label><input class="input" id="store_name" name="store_name" required maxlength="150" value="<?= e($settings['store_name'] ?? '') ?>"></div>
            <div class="field"><label for="store_phone">Phone</label><input class="input" id="store_phone" name="store_phone" value="<?= e($settings['store_phone'] ?? '') ?>"></div>
            <div class="field span-2"><label for="store_address">Address</label><textarea class="input" id="store_address" name="store_address" rows="2"><?= e($settings['store_address'] ?? '') ?></textarea></div>
            <div class="field"><label for="store_email">Email</label><input class="input" id="store_email" name="store_email" type="email" value="<?= e($settings['store_email'] ?? '') ?>"></div>
            <div class="field"><label for="gst_number">GST number</label><input class="input" id="gst_number" name="gst_number" value="<?= e($settings['gst_number'] ?? '') ?>"></div>
            <div class="field"><label for="drug_license_no">Drug license number</label><input class="input" id="drug_license_no" name="drug_license_no" value="<?= e($settings['drug_license_no'] ?? '') ?>"></div>
            <div class="field"><label for="currency">Currency</label><input class="input" id="currency" name="currency" maxlength="3" value="<?= e($settings['currency'] ?? 'INR') ?>"></div>
            <div class="field"><label for="default_gst_rate">Default GST rate (%)</label><input class="input" id="default_gst_rate" name="default_gst_rate" type="number" step="0.01" min="0" max="100" value="<?= e($settings['default_gst_rate'] ?? '0') ?>"></div>
            <div class="field"><label for="invoice_prefix">Invoice prefix</label><input class="input" id="invoice_prefix" name="invoice_prefix" maxlength="10" value="<?= e($settings['invoice_prefix'] ?? 'INV') ?>"></div>
        </div>
        <div class="form-actions">
            <button class="btn btn-accent" type="submit"><i data-lucide="save" aria-hidden="true"></i> Save settings</button>
        </div>
    </form>
</section>
