document.addEventListener('DOMContentLoaded', function () {
    const invoiceForm = document.getElementById('invoiceForm');
    const invoiceLines = document.getElementById('invoiceLines');
    const addLine = document.getElementById('addLine');
    const totalOutput = document.getElementById('invoiceTotal');

    function createRemoveButton(line) {
        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'btn btn-sm btn-outline-danger btn-remove';
        removeButton.textContent = 'Retirer';
        removeButton.addEventListener('click', function () {
            if (invoiceLines.children.length > 1) {
                line.remove();
                updateInvoiceTotal();
            }
        });
        return removeButton;
    }

    function updateInvoiceTotal() {
        let total = 0;
        invoiceLines.querySelectorAll('.invoice-line').forEach((line) => {
            const quantity = parseFloat(line.querySelector('input[name="quantity[]"]').value) || 0;
            const price = parseFloat(line.querySelector('input[name="price[]"]').value) || 0;
            total += quantity * price;
        });
        if (totalOutput) {
            totalOutput.textContent = total.toFixed(2).replace('.', ',') + ' €';
        }
    }

    function addRemoveButtons() {
        invoiceLines.querySelectorAll('.invoice-line').forEach((line) => {
            if (!line.querySelector('.btn-remove')) {
                const wrapper = document.createElement('div');
                wrapper.className = 'col-12 d-flex justify-content-end mt-2';
                wrapper.appendChild(createRemoveButton(line));
                line.appendChild(wrapper);
            }
        });
    }

    if (invoiceLines) {
        addRemoveButtons();
    }

    if (addLine) {
        addLine.addEventListener('click', function () {
            const template = document.querySelector('.invoice-line');
            const clone = template.cloneNode(true);
            clone.querySelectorAll('input').forEach((input) => {
                if (input.type === 'number') {
                    input.value = input.name === 'quantity[]' ? '1' : '0.00';
                }
            });
            clone.querySelector('select').selectedIndex = 0;
            invoiceLines.appendChild(clone);
            addRemoveButtons();
            updateInvoiceTotal();
        });
    }

    if (invoiceForm) {
        invoiceForm.addEventListener('change', function (event) {
            if (event.target.matches('select[name="product_id[]"]')) {
                const priceInput = event.target.closest('.invoice-line').querySelector('input[name="price[]"]');
                const selected = event.target.selectedOptions[0];
                if (selected && selected.dataset.price) {
                    priceInput.value = parseFloat(selected.dataset.price).toFixed(2);
                }
            }
            if (event.target.matches('input[name="quantity[]"]') || event.target.matches('input[name="price[]"]')) {
                updateInvoiceTotal();
            }
        });

        invoiceForm.addEventListener('input', function (event) {
            if (event.target.matches('input[name="quantity[]"]') || event.target.matches('input[name="price[]"]')) {
                updateInvoiceTotal();
            }
        });
    }

    updateInvoiceTotal();
});
