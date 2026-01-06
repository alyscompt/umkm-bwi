<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
  #chart-container {
    width: 90%;
    margin: auto;
  }

  .panel-card {
    background: rgb(250, 255, 248);
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
    margin-bottom: 2rem;
  }

  .panel-active {
    background: rgb(248, 254, 255);
  }

  .panel-no-active {
    background: rgb(255, 248, 248);
  }

  .panel-card>.number {
    font-size: 24px;

    font-weight: 600;
  }

  #myChart{
    width: 100% !important; height: auto !important
  }
  
  @media (min-width: 768px) {
    #chart-container {
      max-width: 65%;
      margin: auto;
    }
  }


  @media (max-width: 768px) {
    #myChart {
      /* max-width: 65%; */
      margin: auto;
    }
  }
</style>

<style>
  .spinner {
    font-size: 24px;
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
    }
  }
</style>


<div class="panel panel-primary">
  <div class="panel-heading" style="background-color:#D6A431;">Dashboard</div>
  <div class="panel-body">
    <div style="display:none"> Selamat Datang
      <span style="text-transform:uppercase; font-weight:bold;">
        <?php echo $this->siup->nama_user(); ?> ||
        <?php echo $this->siup->company_user_detail(); ?>
      </span>
    </div>


    <br><br>

    <div class="row " style="padding:0px">
      <div class="col-lg-4 col-sm-12">
        <div class="panel-card">
          <h5>Total UMKM</h5>

          <div class="number"><?= number_format($count->total, 0, '', '.'); ?></div>
        </div>

      </div>
      <div class="col-lg-4 col-sm-12">
        <div class="panel-card panel-active">
          <h5>UMKM Aktif</h5>

          <div class="number"><?= number_format($count->aktif, 0, '', '.'); ?></div>
        </div>

      </div>
      <div class="col-lg-4 col-sm-12">
        <div class="panel-card panel-no-active">
          <h5>UMKM Tidak Aktif</h5>

          <div class="number"><?= number_format($count->tidak_aktif, 0, '', '.'); ?></div>
        </div>

      </div>
    </div>

    <div class="row">
      <div class="col-lg-6 col-sm-12">
        <div class="p-2 bg-white">
          <h3>Sebaran UMKM</h3>
          <div class="form-group">
            <label>Kategori </label>
            <select onchange="setKategori()" title="Pilih kategori untuk filter spesifikasi usaha" class="form-control"
              name="kategori" id="id_kategori">

              <option value="all" selected>-- Semua Kategori -- </option>
              <?php foreach ($list_kbli as $i => $v) { ?>

                <option value="<?= $v->ID ?>"><?= $v->JUDUL ?></option>

              <?php } ?>
            </select>

          </div>
          <br>
          <div>
            <div id="loading"
              style="display: none; text-align:center; background:#9AD0F5; color:#ffffff; padding:2rem; font-size:24px">
              <i class="glyphicon glyphicon-refresh spinner"> </i> Menyiapkan Data...
            </div>
            <canvas id="myChart"></canvas>
          </div>
        </div>
      </div>

      <div class="col-lg-6 col-sm-12">

        <div class="p-2 bg-white">

          <h3>Top 5 Kategori UMKM</h3>
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Jumlah Umkm</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($toplist as $ii => $vv) { ?>
                <tr>
                  <td><?= $ii + 1 ?></td>
                  <td><?= $vv->JUDUL ?></td>
                  <td><?= number_format($vv->jml_umkm, 0, '', '.'); ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>




          <div id="chart-container">
            <canvas id="myPieChart"></canvas>
          </div>

        </div>

      </div>
    </div>


  </div>
</div>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>



<script>



  const ctx = document.getElementById('myChart').getContext('2d');

  // Chart awal
  const myChart2 = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: [],
      datasets: [
        {
          label: 'Jumlah UMKM',
          data: []
        }
      ]
    },
    options: {
        responsive: true,  // Aktifkan responsive
        // maintainAspectRatio: false, // Hilangkan aspek rasio default
        scales: {
          x: {
            ticks: { autoSkip: false }
          },
          y: {
            beginAtZero: true
          }
        }
      }
  });


  window.addEventListener("resize", () => {
      myChart2.update();
    });




  function setKategori() {
    const loading = document.getElementById('loading');
    let q = document.getElementById('id_kategori').value

    console.log(q)

    loading.style.display = 'block';


    let canvas = document.getElementById('myChart');
    let ctx = canvas.getContext('2d');
    // ctx.fillStyle = 'red';
    // ctx.fillRect(50, 50, 150, 100);

    // ctx.clearRect(0, 0, canvas.width, canvas.height);




    let url = "<?= base_url() ?>";
    let res = fetch(url + "/home/main/sebaranUmkm/" + q);
    res.then(response => response.json())
      .then(data => {
        console.log(data)
        //   const datax = [
        //   { kec: "singojuruh", count: 10 },
        //   { kec: "banyuwangi", count: 20 },
        //   { kec: "rogojampi", count: 15 },
        //   { kec: "kabat", count: 11 }
        // ];


        setTimeout(() => {
          myChart2.data.datasets[0].data = data.data.map(row => row.jml_umkm);
          myChart2.data.labels = data.data.map(row => row.nama_kec);
          myChart2.update();
          loading.style.display = 'none';

          console.log("update data...")
        }, 50);

        // console.log(barChart)
        // myChart2
        if (typeof barChart !== 'undefined') {

          myChart.data.labels = [];
          myChart.data.datasets = [];
          barChart.update();

          setTimeout(() => {
            myChart.data.datasets[0].data = data.data.map(row => row.jml_umkm);
            myChart.data.labels = data.data.map(row => row.nama_kec);
            myChart.update();

            console.log("update data...")
          }, 500);
        }

        // else {
        //   console.log("new data...")
        //   let barChart = new Chart(
        //     document.getElementById('myChart'),
        //     {
        //       type: 'bar',
        //       data: {
        //         labels: data.data.map(row => row.nama_kec),
        //         datasets: [
        //           {
        //             label: 'Jumlah UMKM',
        //             data: data.data.map(row => row.jml_umkm)
        //           }
        //         ]
        //       },

        //     }
        //   );
        // }
      })
      .catch(error => { loading.style.display = 'none'; })

  }
</script>


<script>
  (function () {

    setTimeout(setKategori(), 500);
    $('#id_kategori').select2();
  })()
</script>