
    


     

    
  
   

<?php 
$statistics = $this->dashboard_model->get_statistics();

        $filter_options = $this->dashboard_model->get_filter_options();     
?>

<div class="row">

 <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total UMKM</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($statistics['total'], 0, ',', '.'); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                         <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Skala Mikro
                                            </div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo number_format($statistics['by_mikro'], 0, ',', '.'); ?></div>
                                                </div>
                                                <div class="col">
                                                    <div class="progress progress-sm mr-2">
                                                        <div class="progress-bar bg-success" role="progressbar"
                                                            style="width: 85%" aria-valuenow="85" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Skala Kecil
                                            </div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo number_format($statistics['by_kecil'], 0, ',', '.'); ?></div>
                                                </div>
                                                <div class="col">
                                                    <div class="progress progress-sm mr-2">
                                                        <div class="progress-bar bg-info" role="progressbar"
                                                            style="width: 20%" aria-valuenow="20" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">                                        
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Skala Menengah
                                            </div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo number_format($statistics['by_menengah'], 0, ',', '.'); ?></div>
                                                </div>
                                                <div class="col">
                                                    <div class="progress progress-sm mr-2">
                                                        <div class="progress-bar bg-warning" role="progressbar"
                                                            style="width: 10%" aria-valuenow="10" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


<!-- <div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-blue-50"><b>Total UMKM</b></h6>
                        <h2 class="card-title mb-0"><?php echo number_format($statistics['total'], 0, ',', '.'); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-building fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
     
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-blue-50"><b>Skala Mikro</b></h6>
                        <h2 class="card-title mb-0"><?php echo number_format($statistics['by_mikro'], 0, ',', '.'); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-building fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-blue-50"><b>Skala Kecil</b></h6>
                        <h2 class="card-title mb-0"><?php echo number_format($statistics['by_kecil'], 0, ',', '.'); ?></h2>
                    </div>
                    <div class="stat-icon">
                       <i class="fas fa-building fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-blue-50"><b>Skala Menengah</b></h6>
                        <h2 class="card-title mb-0"><?php echo number_format($statistics['by_menengah'], 0, ',', '.'); ?></h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-building fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->

<!-- Charts Section -->
<div class="row">
     <!-- <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie"></i> Distribusi Kategori
                </h5>
            </div>
            <div class="card-body">
                <div id="chartKategori"></div>
            </div>
        </div>
    </div> -->

    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar"></i> Distribusi Kategori (Bar Chart)
                </h5>
            </div>
            <div class="card-body">
                <div id="chartKategoriBar"></div>
            </div>
        </div>
    </div>
    
    <!-- <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar"></i> Distribusi Skala Usaha
                </h5>
            </div>
            <div class="card-body">
                <div id="chartSkala"></div>
            </div>
        </div>
    </div>   -->
   
</div>

<!-- Jenis Kelamin Pie Chart Section -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie"></i> Distribusi Jenis Kelamin
                </h5>
            </div>
            <div class="card-body">
                <div id="chartJenisKelamin"></div>
            </div>
        </div>
    </div>
</div>

 <!-- Progress Bar Chart Section -->

   
<!-- <div class="row mb-4">
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-tasks"></i> Distribusi Kategori (Progress Bar)
                </h5>
            </div>
            <div class="card-body">
                <div id="chartKategoriProgress"></div>
            </div>
        </div>
    </div>
</div> -->


<!-- <div class="row mb-4">
     <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar"></i> Distribusi Status Badan Usaha
                </h5>
            </div>
            <div class="card-body">
                <div id="chartStatus"></div>
            </div>
        </div>
    </div>
</div> -->

<!-- DataTables Section -->
<div class="row">
    <div class="col-12"> 
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-table"></i> Data UMKM
                </h5>
            </div>
            <div class="card-body">
                <!-- Filter Panel -->
                <div class="row mb-3 filter-panel">
                    <div class="col-md-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select form-control form-control-sm" id="filterKategori">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($filter_options['kategori'] as $kategori): ?>
                                <option value="<?php echo html_escape($kategori->kategori); ?>">
                                    <?php echo html_escape($kategori->kategori); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Skala Usaha</label>
                        <select class="form-select form-control form-control-sm" id="filterSkala">
                            <option value="">Semua Skala</option>
                            <?php foreach ($filter_options['skala_usaha'] as $skala): ?>
                                <option value="<?php echo html_escape($skala->skala_usaha); ?>">
                                    <?php echo html_escape($skala->skala_usaha); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Status Badan Usaha</label>
                        <select class="form-select form-control form-control-sm" id="filterStatus">
                            <option value="">Semua Status</option>
                            <?php foreach ($filter_options['status_badan_usaha'] as $status): ?>
                                <option value="<?php echo html_escape($status->status_badan_usaha); ?>">
                                    <?php echo html_escape($status->status_badan_usaha); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                  
                  <!--   <div class="col-md-3">
                        <label class="form-label">Tanggal Beroperasi</label>
                        <div class="input-group input-group-sm">
                            <input type="date" class="form-control" id="filterTanggalStart" placeholder="Dari">
                            <input type="date" class="form-control" id="filterTanggalEnd" placeholder="Sampai">
                        </div>
                    </div> -->
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-sm btn-primary col-md-2" id="btnApplyFilter">
                            <i class="fas fa-filter"></i> Terapkan Filter
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary col-md-2" id="btnResetFilter">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                    </div>
                </div>
                
                <!-- DataTable -->
                <div class="table-responsive">
                    <table id="dataTable" class="table table-striped table-bordered table-hover" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NIB</th>
                                <th>Nama Badan Usaha</th>
                                <th>Kategori</th>
                                <th>Skala Usaha</th>
                                <th>Status</th>
                                <th>Modal Usaha</th>
                                <th>Tanggal Beroperasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<!-- Detail Modal -->




 
    
    <!-- jQuery -->
   
    
    <!-- Bootstrap JS -->
    
    <!-- jQuery -->
   
<script>
    function get_detail_umkm(id)
{  
   
    $('#ajax-modalin').load(site+"umkm/dashboard/get_data_umkm_detail/"+id, 
        '', function()
        {

          $('#ajax-modal').modal('show');
        });
    $('.modal-title').text('Data Detail UMKM');
  
}
</script>


