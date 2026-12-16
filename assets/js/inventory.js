const form = document.querySelector('form');
const search = document.querySelector('#search');
const category = document.querySelector('#category');
const statusFilter = document.querySelector('#status');
const count = document.querySelector('#count');
const empty = document.querySelector('#empty');
const rows = document.querySelectorAll('tbody tr');

function filterProducts() {
    const query = search.value.trim().toLowerCase();
    let visible = 0;

    for (const row of rows) {
        const name = row.querySelector('th').textContent.toLowerCase();
        const matchesCategory = !category.value || row.querySelector('.category').textContent === category.value;
        const matchesStatus = !statusFilter.value || row.dataset.status === statusFilter.value;
        row.hidden = !(name.includes(query) && matchesCategory && matchesStatus);
        if (!row.hidden) {
            visible++;
        }
    }

    count.textContent = `${visible} of ${rows.length} products`;
    empty.hidden = visible !== 0;
}

form.addEventListener('submit', event => event.preventDefault());
search.addEventListener('input', filterProducts);
category.addEventListener('change', filterProducts);
statusFilter.addEventListener('change', filterProducts);

document.querySelector('#reset').addEventListener('click', () => {
    search.value = '';
    category.value = '';
    statusFilter.value = '';
    filterProducts();
});

filterProducts();
