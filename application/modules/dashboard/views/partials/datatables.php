<!-- Filter Panel -->
<div class="card mb-3">
    <div class="card-header bg-light">
        <h6 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Data</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <!-- Location Filters -->
            <div class="col-md-3">
                <label class="form-label">Provinsi</label>
                <select class="form-select" id="filter-provinsi">
                    <option value="">Semua Provinsi</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kabupaten</label>
                <select class="form-select" id="filter-kabupaten" disabled>
                    <option value="">Semua Kabupaten</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kecamatan</label>
                <select class="form-select" id="filter-kecamatan" disabled>
                    <option value="">Semua Kecamatan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kelurahan</label>
                <select class="form-select" id="filter-kelurahan" disabled>
                    <option value="">Semua Kelurahan</option>
                </select>
            </div>

            <!-- Contact Filters -->
            <div class="col-md-4">
                <label class="form-label">Filter Kontak</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="filter-has-email">
                    <label class="form-check-label" for="filter-has-email">
                        Punya Email
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="filter-has-website">
                    <label class="form-check-label" for="filter-has-website">
                        Punya Website
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="filter-has-phone">
                    <label class="form-check-label" for="filter-has-phone">
                        Punya Telepon
                    </label>
                </div>
            </div>

            <!-- Coordinate Filter -->
            <div class="col-md-4">
                <label class="form-label">Filter Koordinat</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="filter-has-coordinate">
                    <label class="form-check-label" for="filter-has-coordinate">
                        Punya Koordinat (Lat/Lng)
                    </label>
                </div>
            </div>

            <!-- Search -->
            <div class="col-md-4">
                <label class="form-label">Pencarian</label>
                <input type="text" class="form-control" id="filter-search" placeholder="Cari nama, alamat, email...">
            </div>

            <!-- Action Buttons -->
            <div class="col-12">
                <button type="button" class="btn btn-primary" id="btn-apply-filter">
                    <i class="fas fa-search me-1"></i>Terapkan Filter
                </button>
                <button type="button" class="btn btn-secondary" id="btn-reset-filter">
                    <i class="fas fa-redo me-1"></i>Reset Filter
                </button>
            </div>
        </div>
    </div>
</div>

<!-- DataTables -->
<div class="table-responsive">
    <table id="table-umkm" class="table table-striped table-hover" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Perusahaan</th>
                <th>Nama Komersil</th>
                <th>Lokasi</th>
                <th>Kecamatan/Kelurahan</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data will be loaded via AJAX -->
        </tbody>
    </table>
</div>

