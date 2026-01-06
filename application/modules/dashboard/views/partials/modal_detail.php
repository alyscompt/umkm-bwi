<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalDetailLabel">
                    <i class="fas fa-info-circle me-2"></i>Detail UMKM
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-detail-content">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3">Memuat data...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script id="template-detail" type="text/x-handlebars-template">
    <div class="row">
        <!-- Basic Information -->
        <div class="col-md-6 mb-3">
            <h6 class="text-primary border-bottom pb-2">
                <i class="fas fa-building me-2"></i>Informasi Perusahaan
            </h6>
            <table class="table table-sm table-borderless">
                <tr>
                    <td width="40%"><strong>Nama Lengkap:</strong></td>
                    <td>{{nama_lengkap_perusahaan}}</td>
                </tr>
                <tr>
                    <td><strong>Nama Komersil:</strong></td>
                    <td>{{nama_komersil}}</td>
                </tr>
                <tr>
                    <td><strong>Tempat Usaha:</strong></td>
                    <td>{{tempat_usaha}}</td>
                </tr>
            </table>
        </div>

        <!-- Location Information -->
        <div class="col-md-6 mb-3">
            <h6 class="text-primary border-bottom pb-2">
                <i class="fas fa-map-marker-alt me-2"></i>Lokasi
            </h6>
            <table class="table table-sm table-borderless">
                <tr>
                    <td width="40%"><strong>Provinsi:</strong></td>
                    <td>{{provinsi}}</td>
                </tr>
                <tr>
                    <td><strong>Kabupaten:</strong></td>
                    <td>{{kabupaten}}</td>
                </tr>
                <tr>
                    <td><strong>Kecamatan:</strong></td>
                    <td>{{kecamatan}}</td>
                </tr>
                <tr>
                    <td><strong>Kelurahan:</strong></td>
                    <td>{{kelurahan}}</td>
                </tr>
            </table>
        </div>

        <!-- Address -->
        <div class="col-12 mb-3">
            <h6 class="text-primary border-bottom pb-2">
                <i class="fas fa-home me-2"></i>Alamat Lengkap
            </h6>
            <p class="mb-1">{{alamat_usaha}}</p>
            <small class="text-muted">
                RT: {{no_rt}} | RW: {{no_rw}} | Kode Pos: {{kode_pos}}
            </small>
        </div>

        <!-- Contact Information -->
        <div class="col-md-6 mb-3">
            <h6 class="text-primary border-bottom pb-2">
                <i class="fas fa-phone me-2"></i>Kontak
            </h6>
            <table class="table table-sm table-borderless">
                <tr>
                    <td width="40%"><strong>Ponsel:</strong></td>
                    <td>
                        {{#if ponsel}}
                            <a href="tel:{{ponsel}}" class="text-decoration-none">
                                <i class="fas fa-phone me-1"></i>{{ponsel}}
                            </a>
                        {{else}}
                            <span class="text-muted">-</span>
                        {{/if}}
                    </td>
                </tr>
                <tr>
                    <td><strong>Telepon:</strong></td>
                    <td>
                        {{#if telp_ext}}
                            <a href="tel:{{telp_ext}}" class="text-decoration-none">
                                <i class="fas fa-phone me-1"></i>{{telp_ext}}
                            </a>
                        {{else}}
                            <span class="text-muted">-</span>
                        {{/if}}
                    </td>
                </tr>
                <tr>
                    <td><strong>Email:</strong></td>
                    <td>
                        {{#if email}}
                            <a href="mailto:{{email}}" class="text-decoration-none">
                                <i class="fas fa-envelope me-1"></i>{{email}}
                            </a>
                        {{else}}
                            <span class="text-muted">-</span>
                        {{/if}}
                    </td>
                </tr>
                <tr>
                    <td><strong>Website:</strong></td>
                    <td>
                        {{#if website}}
                            <a href="{{website}}" target="_blank" class="text-decoration-none">
                                <i class="fas fa-globe me-1"></i>{{website}}
                            </a>
                        {{else}}
                            <span class="text-muted">-</span>
                        {{/if}}
                    </td>
                </tr>
            </table>
        </div>

        <!-- Coordinates -->
        <div class="col-md-6 mb-3">
            <h6 class="text-primary border-bottom pb-2">
                <i class="fas fa-map me-2"></i>Koordinat
            </h6>
            <table class="table table-sm table-borderless">
                <tr>
                    <td width="40%"><strong>Latitude:</strong></td>
                    <td>{{latitude}}</td>
                </tr>
                <tr>
                    <td><strong>Longitude:</strong></td>
                    <td>{{longitude}}</td>
                </tr>
            </table>
        </div>

        <!-- Map -->
        {{#if latitude}}
        {{#if longitude}}
        <div class="col-12 mb-3">
            <h6 class="text-primary border-bottom pb-2">
                <i class="fas fa-map-marked-alt me-2"></i>Peta Lokasi
            </h6>
            <div id="map-container" style="height: 400px; width: 100%; border-radius: 8px; overflow: hidden;">
                <div id="map" style="height: 100%; width: 100%;"></div>
            </div>
        </div>
        {{/if}}
        {{/if}}
    </div>
</script>

