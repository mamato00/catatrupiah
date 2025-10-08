document.addEventListener('DOMContentLoaded', function() {
    const filterPemasukan = document.querySelector('input[name="filter-pemasukan"]');
    const filterPengeluaran = document.querySelector('input[name="filter-pengeluaran"]');
    const sortType = document.getElementById("sort-type");
    const filterType = document.getElementById("filter-type");
    const searchBox = document.getElementById("search-box");

    filterPemasukan.addEventListener('change', sendFilterRequest);
    filterPengeluaran.addEventListener('change', sendFilterRequest);
    sortType.addEventListener('change', sendFilterRequest);
    filterType.addEventListener('change', sendFilterRequest);
    searchBox.addEventListener('input', sendFilterRequest);
});

function ajaxResponse() {
    if (ajaxRequest.readyState != 4) {
        return;
    } else {
        if (ajaxRequest.status == 200) {
            document.querySelector('.transactions').innerHTML = ajaxRequest.responseText;
        } else {
            alert("Request failed: " + ajaxRequest.statusText);
        }
    }
}

function sendFilterRequest() {
    ajaxRequest = new XMLHttpRequest();
    var svcUrl = "transactions.php";
    var params = [];

    if (document.querySelector('input[name="filter-pemasukan"]').checked) {
        params.push("pemasukan=1");
    } else {
        params.push("pemasukan=0");
    }

    if (document.querySelector('input[name="filter-pengeluaran"]').checked) {
        params.push("pengeluaran=1");
    } else {
        params.push("pengeluaran=0");
    }

    const sortType = document.getElementById("sort-type").value;
    if (sortType) {
        params.push("orderby=" + sortType);
    }

    const filterType = document.getElementById("filter-type").value;
    if (filterType) {
        params.push("category=" + filterType);
    }

    const keyword =  document.getElementById("search-box").value;
    if (keyword) {
        params.push("keyword=" + encodeURIComponent(keyword));
    }

    var queryString = params.join('&');

    ajaxRequest.onreadystatechange = ajaxResponse;
    ajaxRequest.open("GET", svcUrl + "?" + queryString, true);
    ajaxRequest.send(null);
}
