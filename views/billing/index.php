<div class="page-head" data-motion-entrance>
    <div><span class="kicker">Point of sale</span><h2>Billing</h2><p>Medicines are allocated from the batch that expires first.</p></div>
    <a class="btn btn-ghost" href="<?= e(url('/sales')) ?>"><i data-lucide="history" aria-hidden="true"></i> Sales history</a>
</div>

<form method="post" action="<?= e(url('/billing')) ?>" data-billing-form>
    <?= csrf_field() ?>
    <input type="hidden" name="items" data-billing-items value="[]">
    <div class="billing-grid" data-motion-reveal>
        <section class="billing-catalogue panel">
            <div class="panel-head"><h3>Medicines</h3><span class="badge badge-accent"><?= count($products) ?> available</span></div>
            <div class="search-box catalogue-search"><i data-lucide="search" aria-hidden="true"></i><input class="input" type="search" data-billing-search placeholder="Find a medicine"></div>
            <div class="product-list" data-billing-products>
                <?php if ($products === []): ?>
                    <div class="empty-state"><i data-lucide="pill" aria-hidden="true"></i><h3>No sellable stock</h3><p>Record a purchase first.</p></div>
                <?php endif; ?>
                <?php foreach ($products as $product): ?>
                    <button class="product-card" type="button" data-product-id="<?= (int) $product['id'] ?>" data-product-name="<?= e($product['name']) ?>">
                        <span class="product-icon"><i data-lucide="pill" aria-hidden="true"></i></span>
                        <span class="product-copy"><strong><?= e($product['name']) ?></strong><small><?= (int) $product['stock'] ?> <?= e($product['unit']) ?> available, expiry <?= e(format_date((string) $product['first_expiry'])) ?></small></span>
                        <span class="product-price"><?= e(money($product['mrp'])) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="billing-cart panel">
            <div class="panel-head"><h3>Current bill</h3><span class="badge badge-neutral" data-billing-count>0 items</span></div>
            <div class="cart-items" data-billing-cart>
                <div class="empty-state"><i data-lucide="shopping-cart" aria-hidden="true"></i><h3>Bill is empty</h3><p>Choose a medicine to add it to the cart.</p></div>
            </div>
            <div class="form-grid compact-grid">
                <div class="field">
                    <label for="customer_id">Customer</label>
                    <select class="input" id="customer_id" name="customer_id">
                        <option value="0">Walk in customer</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= (int) $customer['id'] ?>"><?= e($customer['name']) ?><?= $customer['phone'] !== '' ? ', ' . e($customer['phone']) : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="payment_method">Payment</label>
                    <select class="input" id="payment_method" name="payment_method">
                        <option value="cash">Cash</option><option value="card">Card</option><option value="upi">UPI</option>
                    </select>
                </div>
                <div class="field">
                    <label for="sale_date">Date</label>
                    <input class="input" id="sale_date" name="sale_date" type="date" value="<?= e(date('Y-m-d')) ?>">
                </div>
                <div class="field">
                    <label for="discount">Discount</label>
                    <input class="input" id="discount" name="discount" type="number" min="0" step="0.01" value="0" data-billing-discount>
                </div>
            </div>
            <input type="hidden" name="grand_total" data-billing-grand value="0">
            <div class="cart-totals">
                <div><span>Subtotal</span><strong data-billing-subtotal><?= e(money(0)) ?></strong></div>
                <div><span>Tax</span><strong data-billing-tax><?= e(money(0)) ?></strong></div>
                <div><span>Discount</span><strong data-billing-discount-total><?= e(money(0)) ?></strong></div>
                <div class="grand"><span>Grand total</span><strong data-billing-total><?= e(money(0)) ?></strong></div>
            </div>
            <button class="btn btn-accent btn-block" type="submit" data-billing-submit disabled><i data-lucide="check" aria-hidden="true"></i> Save bill</button>
        </section>
    </div>
</form>

<script type="application/json" id="billing-data"><?= json_encode($products, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
