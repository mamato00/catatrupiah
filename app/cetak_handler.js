document.addEventListener('DOMContentLoaded', function() {
    const cetakProses = document.getElementById("cetak-proses");
    
    cetakProses.addEventListener('click', sendCetakRequest);
});

function ajaxResponseCetak() {
    if (ajaxRequest.readyState != 4) {
        return;
    } else {
        if (ajaxRequest.status == 200) {
            document.querySelector('.data-table').innerHTML = ajaxRequest.responseText;
        } else {
            alert("Request failed: " + ajaxRequest.statusText);
        }
    }
}

function sendCetakRequest() {
    ajaxRequest = new XMLHttpRequest();
    var svcUrl = "cetak-data-table.php";
    var params = [];
    
    const startDate = document.getElementById("tanggal-awal").value;
    const endDate = document.getElementById("tanggal-akhir").value;
    params.push("start=" + startDate);
    params.push("end=" + endDate);

    var queryString = params.join('&');

    ajaxRequest.onreadystatechange = ajaxResponseCetak;
    ajaxRequest.open("GET", svcUrl + "?" + queryString, true);
    ajaxRequest.send(null);
}