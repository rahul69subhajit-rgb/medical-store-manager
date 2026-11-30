/* Counter billing: build a cart, keep the JSON payload in sync with the form. */
(function () {
    'use strict';

    var node = document.getElementById('billing-data');
    var form = document.querySelector('[data-billing-form]');
    if (!node || !form) { return; }

    var products = {};
    try {
        JSON.parse(node.textContent).forEach(function (product) { products[product.id] = product; });
    } catch (error) {
        products = {};
    }

    var cart = [];
    var list = form.querySelector('[data-billing-products]');
    var cartNode = form.querySelector('[data-billing-cart]');
    var itemsInput = form.querySelector('[data-billing-items]');
    var grandInput = form.querySelector('[data-billing-grand]');
    var discountInput = form.querySelector('[data-billing-discount]');
    var submit = form.querySelector('[data-billing-submit]');
    var count = form.querySelector('[data-billing-count]');

    function money(value) {
        return '\u20B9' + Number(value).toFixed(2);
    }

    function stockLimit(product) {
        return (product.batches || []).reduce(function (sum, batch) {
            return sum + Number(batch.quantity_available || 0);
        }, 0);
    }

    function add(id) {
        var product = products[id];
        if (!product) { return; }
        var limit = stockLimit(product);
        if (limit <= 0) { return; }
        var line = cart.find(function (row) { return row.id === id; });
        if (line) {
            line.qty = Math.min(limit, line.qty + 1);
        } else {
            cart.push({
                id: id,
                name: product.name,
                price: Number(product.mrp || 0),
                gst: Number(product.gst_rate || 0),
                qty: 1,
                limit: limit
            });
        }
        render();
    }

    function render() {
        cartNode.textContent = '';
        if (cart.length === 0) {
            var empty = document.createElement('div');
            empty.className = 'empty-state';
            empty.textContent = 'Bill is empty. Choose a medicine to add it to the cart.';
            cartNode.appendChild(empty);
        }

        var subtotal = 0;
        var tax = 0;
        cart.forEach(function (line, index) {
            var row = document.createElement('div');
            row.className = 'cart-row';

            var copy = document.createElement('div');
            var name = document.createElement('strong');
            name.textContent = line.name;
            var note = document.createElement('small');
            note.textContent = money(line.price) + ' each, up to ' + line.limit + ' available';
            var remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'modal-close';
            remove.setAttribute('aria-label', 'Remove ' + line.name);
            var icon = document.createElement('i');
            icon.setAttribute('data-lucide', 'x');
            remove.appendChild(icon);
            remove.addEventListener('click', function () {
                cart.splice(index, 1);
                render();
            });
            copy.appendChild(name);
            copy.appendChild(note);
            copy.appendChild(remove);

            var qty = document.createElement('input');
            qty.className = 'input';
            qty.type = 'number';
            qty.min = '1';
            qty.max = String(line.limit);
            qty.value = String(line.qty);
            qty.setAttribute('aria-label', 'Quantity for ' + line.name);
            qty.addEventListener('change', function () {
                var value = parseInt(qty.value, 10);
                line.qty = isNaN(value) ? 1 : Math.max(1, Math.min(line.limit, value));
                qty.value = String(line.qty);
                render();
            });

            var total = document.createElement('strong');
            total.className = 'cart-line-total';
            var lineSubtotal = line.qty * line.price;
            var lineTax = lineSubtotal * line.gst / 100;
            subtotal += lineSubtotal;
            tax += lineTax;
            total.textContent = money(lineSubtotal + lineTax);

            row.appendChild(copy);
            row.appendChild(qty);
            row.appendChild(total);
            cartNode.appendChild(row);
        });

        var discount = Math.max(0, Number(discountInput.value || 0));
        var grand = Math.max(0, subtotal - discount + tax);
        form.querySelector('[data-billing-subtotal]').textContent = money(subtotal);
        form.querySelector('[data-billing-tax]').textContent = money(tax);
        form.querySelector('[data-billing-discount-total]').textContent = money(discount);
        form.querySelector('[data-billing-total]').textContent = money(grand);
        grandInput.value = grand.toFixed(2);
        itemsInput.value = JSON.stringify(cart.map(function (line) {
            return { medicine_id: line.id, quantity: line.qty };
        }));
        count.textContent = cart.length + (cart.length === 1 ? ' item' : ' items');
        submit.disabled = cart.length === 0;
        document.dispatchEvent(new CustomEvent('lucide:refresh'));
    }

    list.addEventListener('click', function (event) {
        var product = event.target.closest('[data-product-id]');
        if (product) { add(Number(product.dataset.productId)); }
    });

    var search = form.querySelector('[data-billing-search]');
    if (search) {
        search.addEventListener('input', function () {
            var term = search.value.trim().toLowerCase();
            list.querySelectorAll('[data-product-id]').forEach(function (card) {
                card.hidden = term !== '' && card.dataset.productName.toLowerCase().indexOf(term) === -1;
            });
        });
    }

    discountInput.addEventListener('input', render);
    form.addEventListener('submit', function (event) {
        if (cart.length === 0) { event.preventDefault(); }
    });
    render();
}());
