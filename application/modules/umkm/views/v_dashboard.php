<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard - Data Badan Usaha</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <style>
    /* minimal custom */
    .card-summary { cursor: pointer; }
    </style>
    <!-- Leaflet CSS & MarkerCluster CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
    <script>
var baseUrl = '<?php echo site_url("umkm/admin"); ?>/';
</script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="#">Dashboard</a>
</nav>
<div class="container-fluid mt-3">

<div class="row">
  <div class="col-md-3">
    <div class="card card-summary p-3">
      <h5>Total Records</h5>
      <h2 id="total-count"><?php echo number_format($total); ?></h2>
    </div>

    <div class="card mt-3 p-2">
      <h6>Recent</h6>
      <ul class="list-group list-group-flush">
        <?php foreach($recent as $r): ?>
          <li class="list-group-item small"><?php echo htmlspecialchars($r->nama_lengkap_perusahaan); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <div class="col-md-9">
    <div class="card p-3 mb-3">
      <div class="form-row">
        <div class="form-group col-md-4">
          <label>Provinsi</label>
          <select id="filterProvinsi" class="form-control"><option value="">-- Semua Provinsi --</option></select>
        </div>
        <div class="form-group col-md-4">
          <label>Kabupaten</label>
          <select id="filterKabupaten" class="form-control"><option value="">-- Semua Kabupaten --</option></select>
        </div>
        <div class="form-group col-md-4 d-flex align-items-end">
          <button id="btnResetFilters" class="btn btn-sm btn-secondary mr-2">Reset</button>
          <button id="btnApplyFilters" class="btn btn-sm btn-primary">Apply Filters</button>
        </div>
      </div>
    </div>

    <div class="card p-3 mb-3">
      <div id="mapContainer" style="height:420px; width:100%; border:1px solid #ccc"></div>
    </div>

    <div class="card p-3 mb-3">
      <canvas id="chartProvince" height="120"></canvas>
    </div>

    <div class="card p-3">
      <table id="table-main" class="display" style="width:100%">
        <thead>
          <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Nama Komersil</th>
            <th>Provinsi</th>
            <th>Kabupaten</th>
            <th>Kecamatan</th>
            <th>Ponsel</th>
            <th>Email</th>
            <th>Action</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

<!-- modal for detail -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Detail</h5></div>
      <div class="modal-body" id="modal-body"></div>
      <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>


<script>
$(document).ready(function(){
    // DataTables
    var table = $('#table-main').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: baseUrl + 'ajax_list',
            type: 'POST'
        },
        columns: [
            { data: 0 },{ data: 1 },{ data: 2 },{ data: 3 },{ data: 4 },{ data: 5 },{ data: 6 },{ data: 7 },{ data: 8 }
        ],
        order: [[0,'desc']],
        lengthMenu: [10,25,50,100]
    });

    // Chart
    fetch(baseUrl + 'chart_by_province').then(r=>r.json()).then(d=>{
        var ctx = document.getElementById('chartProvince').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: d.labels,
                datasets: [{ label: 'Jumlah', data: d.values }]
            },
            options: { responsive:true, maintainAspectRatio:false }
        });
    });

    // Initialize map and layers
    var map = L.map('mapContainer').setView([-2.5, 118], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18 }).addTo(map);
    var markerCluster = L.markerClusterGroup();
    var heatLayer = null;

    // Load filter selects
    function loadProvinces(){
        fetch(baseUrl + 'provinces').then(r=>r.json()).then(rows=>{
            rows.forEach(function(r){
                var prov = r.provinsi || r['provinsi'];
                if (prov) $('#filterProvinsi').append(new Option(prov, prov));
            });
        });
    }

    function loadKabupaten(provinsi){
        $('#filterKabupaten').empty().append(new Option('-- Semua Kabupaten --',''));
        if (!provinsi) return;
        fetch(baseUrl + 'kabupaten/' + encodeURIComponent(provinsi)).then(r=>r.json()).then(rows=>{
            rows.forEach(function(r){
                var kab = r.kabupaten || r['kabupaten'];
                if (kab) $('#filterKabupaten').append(new Option(kab, kab));
            });
        });
    }

    // Apply filters and refresh map + table
    function applyFilters(){
        var prov = $('#filterProvinsi').val();
        var kab = $('#filterKabupaten').val();

        // reload datatable with filter params (will be sent as POST params)
        table.ajax.url(baseUrl + 'ajax_list').load();

        // fetch markers
        var url = baseUrl + 'markers';
        var params = [];
        if (prov) params.push('provinsi=' + encodeURIComponent(prov));
        if (kab) params.push('kabupaten=' + encodeURIComponent(kab));
        if (params.length) url += '?' + params.join('&');

        fetch(url).then(r=>r.json()).then(rows=>{
            markerCluster.clearLayers();
            var heatData = [];
            rows.forEach(function(r){
                var lat = parseFloat(r.latitude);
                var lng = parseFloat(r.longitude);
                if (!isNaN(lat) && !isNaN(lng)){
                    var marker = L.marker([lat, lng]);
                    var popup = '<b>' + (r.nama_lengkap_perusahaan||'') + '</b><br>' + (r.alamat_usaha||'') + '<br><button class="btn btn-sm btn-link" onclick="viewDetail(' + r.id_data_badan_usaha + ')">Lihat Detail</button>';
                    marker.bindPopup(popup);
                    markerCluster.addLayer(marker);
                    heatData.push([lat, lng, 0.5]);
                }
            });
            map.addLayer(markerCluster);
            if (heatLayer) map.removeLayer(heatLayer);
            if (heatData.length) {
                heatLayer = L.heatLayer(heatData, {radius: 25, blur:15, maxZoom: 17}).addTo(map);
            }
            // fit bounds to markers
            if (markerCluster.getLayers().length) {
                try{
                    map.fitBounds(markerCluster.getBounds(), {maxZoom: 12});
                }catch(e){ }
            }
        });
    }

    // events
    $('#filterProvinsi').on('change', function(){
        var prov = $(this).val();
        loadKabupaten(prov);
    });

    $('#btnApplyFilters').on('click', function(){ applyFilters(); });
    $('#btnResetFilters').on('click', function(){
        $('#filterProvinsi').val(''); $('#filterKabupaten').val(''); applyFilters();
    });

    // initial load
    loadProvinces();
    applyFilters();
});

function viewDetail(id){
    fetch(baseUrl + 'detail/' + id).then(r=>r.json()).then(d=>{
        var html = '<table class="table table-sm">';
        for (var k in d){ html += '<tr><th>' + k + '</th><td>' + (d[k]||'') + '</td></tr>'; }
        html += '</table>';
        $('#modal-body').html(html);
        $('#detailModal').modal('show');
    });
}
</script>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="<?php echo base_url('application/modules/dashboard/assets/js/dashboard.js'); ?>"></script>
</div> <!-- container -->

<!-- Leaflet & plugins -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="https://unpkg.com/leaflet.heat/dist/leaflet-heat.js"></script>

</body>
</html>

