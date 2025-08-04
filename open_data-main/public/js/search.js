function searchData() {
    var searchInput = document.getElementById('searchInput').value;
    
    // Kirim permintaan pencarian ke backend (Laravel)
    fetch('https://opendata.surabaya.go.id/api/3/action/datastore_search?resource_id=' + searchInput)
      .then(response => response.json())
      .then(data => {
        displaySearchResults(data);
      })
      .catch(error => console.error('Error:', error));
  }
  
  function displaySearchResults(data) {
    var searchResultsDiv = document.getElementById('searchResults');
    searchResultsDiv.innerHTML = ''; // Bersihkan hasil pencarian sebelumnya
    
    if (data.length === 0) {
      searchResultsDiv.innerHTML = 'No results found.';
    } else {
      data.forEach(item => {
        var resultItem = document.createElement('div');
        resultItem.textContent = item.title;
        searchResultsDiv.appendChild(resultItem);
      });
    }
  }
  