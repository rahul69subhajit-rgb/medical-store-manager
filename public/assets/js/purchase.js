/* Dynamic purchase lines: batch details in, JSON payload out. */
(function () {
    'use strict';

    var form = document.querySelector('[data-purchase-form]');
    if (!form) { return; }
    var medicinesNode = document.getElementById('purchase-medicines');
    var gstNode = document.getElementById('purchase-gst');
    var body = form.querySelector('[data-purchase-body]');
    var addButton = form.querySelector('[data-purchase-add]');
    var itemsInput = form.querySelector('[data-purchase-items]');
    var medicines = [];
    var defaultGst = 0;

    try { medicines = JSON.parse(medicinesNode.textContent); } catch (error) { medicines = []; }
    try { defaultGst = Number(gstNode.textContent); } catch (error) { defaultGst = 0; }

    function element(tag, className, text) {
        var node = document.createElement(tag);
        if (className) { node.className = className; }
        if (text !== undefined) { node.textContent = text; }
        return node;
    }

    function addRow() {
        var row = document.createElement('tr');

        var medicineCell = document.createElement('td');
        var select = element('select', 'input');
        select.setAttribute('aria-label', 'Medicine');
        var placeholder = document.createElement('option');
        placeholder.value = '0';
        placeholder.textContent = 'Choose medicine';
        select.appendChild(placeholder);
        medicines.forEach(function (medicine) {
            var option = document.createElement('option');
            option.value = medicine.id;
            option.textContent = medicine.name;
            option.dataset.price = medicine.purchase_price || '0';
            option.dataset.gst = medicine.gst_rate || String(defaultGst);
            select.appendChild(option);
        });
        medicineCell.appendChild(select);

        var batchCell = document.createElement('td');
        var batch = element('input', 'input');
        batch.type = 'text';
        batch.maxLength = 60;
        batch.placeholder = 'Batch number';
        batch.setAttribute('aria-label', 'Batch number');
        batchCell.appendChild(batch);

        var expiryCell = document.createElement('td');
        var expiry = element('input', 'input');
        expiry.type = 'date';
        expiry.value = new Date().toISOString().slice(0, 7) + '-28';
        expiry.setAttribute('aria-label', 'Expiry date');
        expiryCell.appendChild(expiry);

        var qtyCell = document.createElement('td');
        var qty = element('input', 'input');
        qty.type = 'number';
        qty.min = '1';
        qty.value = '1';
        qty.setAttribute('aria-label', 'Quantity');
        qtyCell.appendChild(qty);

        var costCell = document.createElement('td');
        var cost = element('input', 'input');
        cost.type = 'number';
        cost.min = '0';
        cost.step = '0.01';
        cost.value = '0';
        cost.setAttribute('aria-label', 'Unit cost');
        costCell.appendChild(cost);

        var totalCell = element('td', 'text-right');
        var lineTotal = element('strong', '', '\u20B90.00');
        totalCell.appendChild(lineTotal);

        var actionCell = element('td', 'text-right');
        var remove = element('button', 'icon-btn icon-danger');
        remove.type = 'button';
        var icon = document.createElement('i');
        icon.setAttribute('data-lucide', 'trash-2');
        remove.appendChild(icon);
        remove.setAttribute('aria-label', 'Remove line');
        remove.addEventListener('click', function () {
            row.remove();
            sync();
            document.dispatchEvent(new CustomEvent('lucide:refresh'));
        });
        actionCell.appendChild(remove);

        [medicineCell, batchCell, expiryCell, qtyCell, costCell, totalCell, actionCell].forEach(function (cell) {
            row.appendChild(cell);
        });
        body.appendChild(row);

        select.addEventListener('change', function () {
            var option = select.options[select.selectedIndex];
            if (option && option.dataset.price) { cost.value = option.dataset.price; }
            sync();
        });
        [batch, expiry, qty, cost].forEach(function (input) {
            input.addEventListener('input', sync);
            input.addEventListener('change', sync);
        });
        document.dispatchEvent(new CustomEvent('lucide:refresh'));
        sync();
    }

    function money(value) {
        return '\u20B9' + Number(value).toFixed(2);
    }

    function sync() {
        var lines = [];
        var subtotal = 0;
        var tax = 0;
        Array.prototype.forEach.call(body.querySelectorAll('tr'), function (row) {
            var cells = row.querySelectorAll('td');
            var select = cells[0].querySelector('select');
            var option = select.options[select.selectedIndex];
            var gst = option && option.dataset.gst ? Number(option.dataset.gst) : defaultGst;
            var quantity = Math.max(0, parseInt(cells[3].querySelector('input').value, 10) || 0);
            var cost = Math.max(0, Number(cells[4].querySelector('input').value) || 0);
            var lineTotal = quantity * cost;
            var lineTax = lineTotal * gst / 100;
            subtotal += lineTotal;
            tax += lineTax;
            cells[5].querySelector('strong').textContent = money(lineTotal + lineTax);
            lines.push({
                medicine_id: Number(select.value),
                batch_number: cells[1].querySelector('input').value.trim(),
                expiry_date: cells[2].querySelector('input').value,
                quantity: quantity,
                unit_cost: cost
            });
        });
        itemsInput.value = JSON.stringify(lines);
        form.querySelector('[data-purchase-subtotal]').textContent = money(subtotal);
        form.querySelector('[data-purchase-tax]').textContent = money(tax);
        form.querySelector('[data-purchase-total]').textContent = money(subtotal + tax);
    }

    addButton.addEventListener('click', function () { addRow(); });
    form.addEventListener('submit', function (event) {
        var lines = JSON.parse(itemsInput.value || '[]');
        var valid = lines.length > 0 && lines.every(function (line) {
            return line.medicine_id > 0 && line.quantity > 0 && line.batch_number !== '' && line.expiry_date !== '';
        });
        if (!valid) {
            event.preventDefault();
            window.alert('Complete every purchase line before saving.');
        }
    });
    addRow();
}());
