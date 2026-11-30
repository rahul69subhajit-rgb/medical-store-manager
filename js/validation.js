/**
 * Medical Store Management System - Client-side Form Validation & POS Helpers
 */

/**
 * Validate required inputs before form submit
 */
function validateForm(formElement) {
  let isValid = true;
  const requiredFields = formElement.querySelectorAll('[required]');

  requiredFields.forEach(function (field) {
    if (!field.value.trim()) {
      isValid = false;
      field.style.borderColor = '#DC2626';
    } else {
      field.style.borderColor = '';
    }
  });

  return isValid;
}

/**
 * POS Line Item Calculation
 */
function calculatePOSLineTotal() {
  const medicineSelect = document.getElementById('pos_medicine_id');
  const qtyInput = document.getElementById('pos_quantity');
  const priceInput = document.getElementById('pos_price');
  const discountInput = document.getElementById('pos_discount');
  const taxInput = document.getElementById('pos_tax');
  const subtotalDisplay = document.getElementById('pos_subtotal_display');
  const grandTotalDisplay = document.getElementById('pos_grandtotal_display');
  const hiddenFinalAmount = document.getElementById('pos_final_amount');

  if (!qtyInput || !priceInput) return;

  const qty = parseFloat(qtyInput.value) || 0;
  const price = parseFloat(priceInput.value) || 0;
  const discount = parseFloat(discountInput ? discountInput.value : 0) || 0;
  const taxPercent = parseFloat(taxInput ? taxInput.value : 0) || 0;

  const subtotal = qty * price;
  const afterDiscount = Math.max(0, subtotal - discount);
  const taxAmount = (afterDiscount * taxPercent) / 100;
  const grandTotal = afterDiscount + taxAmount;

  if (subtotalDisplay) {
    subtotalDisplay.innerText = '₹' + subtotal.toFixed(2);
  }
  if (grandTotalDisplay) {
    grandTotalDisplay.innerText = '₹' + grandTotal.toFixed(2);
  }
  if (hiddenFinalAmount) {
    hiddenFinalAmount.value = grandTotal.toFixed(2);
  }
}

/**
 * Purchase Line Item Calculation
 */
function calculatePurchaseTotal() {
  const qtyInput = document.getElementById('pur_quantity');
  const priceInput = document.getElementById('pur_price');
  const totalDisplay = document.getElementById('pur_total_display');
  const hiddenTotal = document.getElementById('pur_total_amount');

  if (!qtyInput || !priceInput) return;

  const qty = parseFloat(qtyInput.value) || 0;
  const price = parseFloat(priceInput.value) || 0;
  const total = qty * price;

  if (totalDisplay) {
    totalDisplay.innerText = '₹' + total.toFixed(2);
  }
  if (hiddenTotal) {
    hiddenTotal.value = total.toFixed(2);
  }
}
