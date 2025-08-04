        // URL file Excel, CSV, atau XLS
        var fileUrl = '/fetch-data';

        // Ambil data dari URL
        fetch(fileUrl)
            .then(response => response.text())
            .then(data => {
                // Parse data CSV atau XLS
                var rows = parseData(data);

                // Buat tabel HTML
                var table = document.getElementById('data-table');

                // Tambahkan baris pertama sebagai header
                var headerRow = table.insertRow();
                rows[0].forEach(columnName => {
                    var cell = headerRow.insertCell();
                    cell.textContent = columnName;
                });

                // Isi baris dengan data
                for (var i = 1; i < rows.length; i++) {
                    var row = table.insertRow();
                    rows[i].forEach(cellData => {
                        var cell = row.insertCell();
                        cell.textContent = cellData;
                    });
                }
            })
            .catch(error => console.error('Error fetching data:', error));

        // Fungsi untuk mem-parsing data CSV atau XLS
        function parseData(data) {
            var rows = data.split('\n');
            var separator = rows[0].includes(';') ? ';' : ',';
            return rows.map(row => row.split(separator));
        }