$(document).ready(function() {
    // Check if Bootstrap is available
    if (typeof bootstrap === 'undefined') {
        console.error('Bootstrap 5 tidak ditemukan! Pastikan bootstrap.bundle.min.js sudah di-load.');
    }
     // Check if base_url is defined
    if (typeof base_url === 'undefined') {
        console.error('base_url tidak didefinisikan! Pastikan script base_url sudah di-load sebelum script ini.');
        $('#dataTable').html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Konfigurasi base_url tidak ditemukan. Periksa konfigurasi.</div>');
        return;
    }
    
    // Check if DataTable element exists
    if ($('#dataTable').length === 0) {
        console.error('Element #dataTable tidak ditemukan!');
        return;
    }
    
    // Check if DataTables library is loaded
    if (typeof $.fn.DataTable === 'undefined') {
        console.error('DataTables library tidak ditemukan! Pastikan DataTables sudah di-load.');
        $('#dataTable').html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> DataTables library tidak ditemukan. Pastikan library sudah di-load.</div>');
        return;
    }
    
    // Initialize DataTable
    var table = $('#dataTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: base_url + 'umkm/dashboard/get_data',
            type: 'POST',
            data: function(d) {
                // Add custom filters
                d.filter_kategori = $('#filterKategori').val();
                d.filter_skala = $('#filterSkala').val();
                d.filter_status = $('#filterStatus').val();
                d.filter_nama_perusahaan = $('#filterNamaPerusahaan').val();
                d.filter_tanggal_start = $('#filterTanggalStart').val();
                d.filter_tanggal_end = $('#filterTanggalEnd').val();
            },
            error: function(xhr, error, thrown) {
                console.error('DataTables AJAX Error:', error);
                console.error('Response:', xhr.responseText);
                alert('Terjadi kesalahan saat memuat data. Silakan refresh halaman.');
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'nib', name: 'nib' },
            { data: 'nama_badan_usaha', name: 'nama_badan_usaha' },
            { data: 'kategori', name: 'kategori' },
            { data: 'skala_usaha', name: 'skala_usaha' },
            { data: 'status_badan_usaha', name: 'status_badan_usaha' },
            { 
                data: 'modal_usaha', 
                name: 'modal_usaha',
                render: function(data, type, row) {
                    if (data === null || data === undefined) return 'Rp 0';
                    return 'Rp ' + data;
                }
            },
            { data: 'tanggal_beroperasi', name: 'tanggal_beroperasi' },
            { 
                data: 'action', 
                name: 'action',
                orderable: false,
                searchable: false
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            processing: "Memproses...",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            loadingRecords: "Memuat data...",
            zeroRecords: "Tidak ada data yang ditemukan",
            emptyTable: "Tidak ada data dalam tabel",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        },
        responsive: true,
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
    });

    // Apply filter button
    $('#btnApplyFilter').on('click', function() {
        table.ajax.reload();
    });

    // Reset filter button
    $('#btnResetFilter').on('click', function() {
        $('#filterKategori').val('');
        $('#filterSkala').val('');
        $('#filterStatus').val('');
        $('#filterNamaPerusahaan').val('');
        $('#filterTanggalStart').val('');
        $('#filterTanggalEnd').val('');
        table.ajax.reload();
    });

    // Detail button click handler
    $(document).on('click', '.btn-detail', function() {
        var id = $(this).data('id');
        loadDetail(id);
    });
    
    // Handle modal close events
    $('#detailModal').on('hidden.bs.modal', function() {
        // Clean up backdrop if exists
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
        $('body').css('padding-right', '');
    });
    
    // Handle close button clicks
   $(document).on('click', '[data-bs-dismiss="modal"]', function() {
        var modalElement = document.getElementById('detailModal');
        if (modalElement && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            try {
                // Try to get existing instance first
                var modal = null;
                if (typeof bootstrap.Modal.getInstance === 'function') {
                    modal = bootstrap.Modal.getInstance(modalElement);
                } else if (typeof bootstrap.Modal.getOrCreateInstance === 'function') {
                    modal = bootstrap.Modal.getOrCreateInstance(modalElement);
                }
                
                if (modal) {
                    modal.hide();
                } else {
                    // If no instance found, manually close the modal
                    $(modalElement).removeClass('show').css('display', 'none');
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css('padding-right', '');
                }
            } catch (e) {
                console.error('Error closing modal:', e);
                // Fallback: manually close modal
                $(modalElement).removeClass('show').css('display', 'none');
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').css('padding-right', '');
            }
        }
    });

    // Function to load detail
    function loadDetail(id) {
        // Get modal element
        var modalElement = document.getElementById('detailModal');
        if (!modalElement) {
            console.error('Modal element tidak ditemukan');
            return;
        }
        
        // Show loading state
        $('#detailModalBody').html(`
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Memuat data...</p>
            </div>
        `);
        // Initialize or get Bootstrap 5 modal instance
        var modal;
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            try {
                // Get existing instance or create new one
                modal = bootstrap.Modal.getInstance(modalElement);
                if (!modal) {
                    // Create new instance with default config
                    modal = new bootstrap.Modal(modalElement, {
                        backdrop: true,
                        keyboard: true,
                        focus: true
                    });
                }
                modal.show();
            } catch (e) {
                console.error('Error initializing Bootstrap Modal:', e);
                console.error('Error details:', e.message, e.stack);
                // Fallback: try to show modal directly with manual backdrop
                $(modalElement).addClass('show').css({
                    'display': 'block',
                    'padding-right': '17px'
                });
                $('body').addClass('modal-open').css('padding-right', '17px');
                $('body').append('<div class="modal-backdrop fade show"></div>');
            }
        } else {
            console.warn('Bootstrap 5 tidak tersedia, menggunakan fallback method');
            // Fallback for Bootstrap 4 or if Bootstrap is not loaded
            $(modalElement).addClass('show').css({
                'display': 'block',
                'padding-right': '17px'
            });
            $('body').addClass('modal-open').css('padding-right', '17px');
            $('body').append('<div class="modal-backdrop fade show"></div>');
        }

        $.ajax({
            url: base_url + 'umkm/dashboard/get_detail',
            type: 'POST',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data) {
                    var data = response.data;
                    
                    // Validate data object
                    if (!data || typeof data !== 'object') {
                        $('#detailModalBody').html(`
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> Data tidak valid
                            </div>
                        `);
                        return;
                    }
                    
                    var html = `
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-hashtag"></i> ID:</strong><br>
                                <span>${data.id || '-'}</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-building"></i> Nama Badan Usaha:</strong><br>
                                <span>${data.nama_badan_usaha || '-'}</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-barcode"></i> NIB:</strong><br>
                                <span>${data.nib || '-'}</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-id-card"></i> NPWP Usaha:</strong><br>
                                <span>${data.npwp_usaha || '-'}</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-tags"></i> Kategori:</strong><br>
                                <span>${data.kategori || '-'}</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-industry"></i> Skala Usaha:</strong><br>
                                <span>${data.skala_usaha || '-'}</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-check-circle"></i> Status Badan Usaha:</strong><br>
                                <span>${data.status_badan_usaha || '-'}</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-money-bill-wave"></i> Modal Usaha:</strong><br>
                                <span>Rp ${data.modal_usaha ? formatNumber(data.modal_usaha) : '0'}</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-calendar"></i> Tanggal Beroperasi:</strong><br>
                                <span>${data.tanggal_beroperasi || '-'}</span>
                               
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-code"></i> Kode KBLI:</strong><br>
                                <span>${data.kode_kbli || '-'}</span>
                            </div>
                            <div class="col-12 mb-3">
                                <strong><i class="fas fa-briefcase"></i> Kegiatan Utama:</strong><br>
                                <span>${data.kegiatan_utama || '-'}</span>
                            </div>
                            <div class="col-12 mb-3">
                                <strong><i class="fas fa-box"></i> Produk Utama:</strong><br>
                                <span>${data.produk_utama || '-'}</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-clock"></i> Created At:</strong><br>
                                <span>${data.created_at ? formatDateTime(data.created_at) : '-'}</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong><i class="fas fa-sync"></i> Updated At:</strong><br>
                                <span>${data.updated_at ? formatDateTime(data.updated_at) : '-'}</span>
                            </div>
                        </div>
                    `;
                    $('#detailModalBody').html(html);
                } else {
                    $('#detailModalBody').html(`
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> ${response.message || 'Gagal memuat data'}
                        </div>
                    `);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error loading detail:', status, error);
                console.error('Response:', xhr.responseText);
                $('#detailModalBody').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan saat memuat data: ${error}
                    </div>
                `);
            }
        });
    }

    // Helper functions
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    } 

    function formatDate(dateString) {
        var date = new Date(dateString);
        var day = String(date.getDate()).padStart(2, '0');
        var month = String(date.getMonth() + 1).padStart(2, '0');
        var year = date.getFullYear();
        return day + '/' + month + '/' + year;
    }

    function formatDateTime(dateString) {
        var date = new Date(dateString);
        var day = String(date.getDate()).padStart(2, '0');
        var month = String(date.getMonth() + 1).padStart(2, '0');
        var year = date.getFullYear();
        var hours = String(date.getHours()).padStart(2, '0');
        var minutes = String(date.getMinutes()).padStart(2, '0');
        return day + '/' + month + '/' + year + ' ' + hours + ':' + minutes;
    }
});

