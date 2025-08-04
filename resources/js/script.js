// URL file CSV/XLS
const url = 'https://example.com/path/to/your/file'; // Ganti dengan URL file CSV/XLS Anda

// Ambil data dari URL
fetch(url)
    .then(response => response.text())
    .then(data => {
        const rows = data.split('\n');
        const dataTable = document.getElementById('data-table');

        // Tambahkan baris-baris data ke dalam tabel
        rows.forEach(row => {
            const rowData = row.split(',');
            const tr = document.createElement('tr');
            rowData.forEach(cell => {
                const td = document.createElement('td');
                td.textContent = cell;
                tr.appendChild(td);
            });
            dataTable.appendChild(tr);
        });
    })
    .catch(error => {
        console.error('Error fetching data:', error);
    });
