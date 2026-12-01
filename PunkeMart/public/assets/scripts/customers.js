const customerSearch = document.getElementById('customerSearch');
const customerRows = document.querySelectorAll('#customerLogBody .customer-row');
const customerSearchStatus = document.getElementById('customerSearchStatus');

customerSearch.addEventListener('input', function () {

    const search = this.value.trim().toLowerCase();
    let matches = 0;

    customerRows.forEach(function (row) {

        // Search displayed customer details, not the Update form.
        const details = Array.from(row.cells).slice(0, 4)
            .map(cell => cell.textContent.trim())
            .join(' ').replace(/\s+/g, ' ').toLowerCase();

        const match = details.includes(search);

        row.hidden = !match;
        row.style.display = match ? '' : 'none';

        if (match) matches++;
    });

    customerSearchStatus.textContent = search
        ? (matches ? matches + ' matching customer(s).' : 'No matching customers found.')
        : '';
});