// Initialize charts when document is ready
$(document).ready(function() {
    console.log('Document ready, initializing charts...');
    
    // Wait a bit to ensure ApexCharts is loaded
    setTimeout(function() {
        console.log('Checking dependencies...');
        
        // Check if ApexCharts is available
        if (typeof ApexCharts === 'undefined') {
            console.error('ApexCharts library tidak ditemukan! Pastikan library sudah di-load.');
            $('#chartKategori, #chartSkala, #chartStatus, #chartJenisKelamin').html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> ApexCharts library tidak ditemukan. Pastikan library sudah di-load.</div>');
            return;
        }
        console.log('✓ ApexCharts loaded');
        
        // Check if base_url is defined
        if (typeof base_url === 'undefined') {
            console.error('base_url tidak didefinisikan!');
            $('#chartKategori, #chartSkala, #chartStatus, #chartJenisKelamin').html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Konfigurasi base_url tidak ditemukan</div>');
            return;
        }
        console.log('✓ base_url defined:', base_url);
        
        console.log('ApexCharts version:', ApexCharts.version || 'loaded');
        console.log('Starting to load charts...');
        
        // Load chart data
        loadChartKategori();
        loadChartSkala();
        loadChartStatus();
        
        // Load jenis kelamin chart with slight delay to ensure other charts load first
        setTimeout(function() {
            console.log('Loading Jenis Kelamin chart...');
            loadChartJenisKelamin();
        }, 300);
    }, 200); // Increased delay to ensure all libraries are loaded
});

// Load Kategori Pie Chart
function loadChartKategori() {
    console.log('Loading Chart Kategori...');
    
    // Check if element exists
    var chartElement = document.querySelector("#chartKategori");
    if (!chartElement) {
        console.error('Element #chartKategori tidak ditemukan');
        return;
    }
    console.log('Chart element found:', chartElement);

    // Check if base_url is defined
    if (typeof base_url === 'undefined') {
        console.error('base_url tidak didefinisikan!');
        $('#chartKategori').html('<div class="alert alert-danger">Konfigurasi base_url tidak ditemukan</div>');
        return;
    }

    var requestUrl = base_url + 'umkm/dashboard/get_chart_data?type=kategori';
    console.log('Request URL:', requestUrl);

    $.ajax({
        url: requestUrl,
        type: 'GET',
        data: { type: 'kategori' },
        dataType: 'json',
        timeout: 10000,
        success: function(response) {
            console.log('Chart Kategori Response:', response);
            console.log('Response type:', typeof response);
            
            // Validate response
            if (!response) {
                console.error('Response is null or undefined');
                $('#chartKategori').html('<div class="alert alert-warning">Response tidak valid</div>');
                return;
            }

            // Check for error in response
            if (response.error) {
                console.error('Error in response:', response.error);
                $('#chartKategori').html('<div class="alert alert-danger">Error: ' + response.error + '</div>');
                return;
            }

            // Validate response structure
            if (!response.labels || !response.series) {
                console.error('Response tidak memiliki labels atau series:', response);
                $('#chartKategori').html('<div class="alert alert-warning">Format data tidak valid</div>');
                return;
            }

            // Check if data is empty
            if (!Array.isArray(response.labels) || !Array.isArray(response.series)) {
                console.error('Labels atau series bukan array:', response);
                $('#chartKategori').html('<div class="alert alert-warning">Format data tidak valid</div>');
                return;
            }

            if (response.labels.length === 0 || response.series.length === 0) {
                console.warn('Data kosong - labels:', response.labels.length, 'series:', response.series.length);
                $('#chartKategori').html('<div class="alert alert-info"><i class="fas fa-info-circle"></i> Tidak ada data kategori untuk ditampilkan. Pastikan ada data di database dengan field kategori yang terisi.</div>');
                return;
            }

            console.log('Data valid - Labels count:', response.labels.length, 'Series count:', response.series.length);

            // Generate more colors for many categories
            var colorPalette = [
                '#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0', 
                '#6610f2', '#fd7e14', '#20c997', '#e83e8c', '#6f42c1',
                '#0dcaf0', '#198754', '#ffc107', '#dc3545', '#0d6efd',
                '#fd7e14', '#20c997', '#e83e8c', '#6f42c1', '#495057'
            ];
            
            // Extend colors if needed
            while (colorPalette.length < response.labels.length) {
                colorPalette = colorPalette.concat(colorPalette);
            }

            var options = {
                series: response.series,
                chart: {
                    type: 'pie',
                    height: 400,
                    width: '100%',
                    toolbar: {
                        show: true,
                        tools: {
                            download: true,
                            selection: false,
                            zoom: false,
                            zoomin: false,
                            zoomout: false,
                            pan: false,
                            reset: false
                        }
                    }
                },
                labels: response.labels,
                colors: colorPalette.slice(0, response.labels.length),
                legend: {
                    position: 'bottom',
                    fontSize: '12px',
                    itemMargin: {
                        horizontal: 5,
                        vertical: 5
                    },
                    formatter: function(seriesName, opts) {
                        // Truncate long labels for legend
                        var maxLength = 40;
                        if (seriesName.length > maxLength) {
                            return seriesName.substring(0, maxLength) + '...';
                        }
                        return seriesName;
                    },
                    height: 'auto',
                    width: '100%'
                },
                tooltip: {
                    y: {
                        formatter: function(val, opts) {
                            var total = opts.w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                            var percent = ((val / total) * 100).toFixed(2);
                            return val + " UMKM (" + percent + "%)";
                        }
                    },
                    x: {
                        formatter: function(val, opts) {
                            return opts.w.globals.labels[opts.dataPointIndex];
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val, opts) {
                        return val.toFixed(1) + "%";
                    },
                    style: {
                        fontSize: '11px',
                        fontWeight: 600
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '0%'
                        },
                        expandOnClick: true
                    }
                },
                responsive: [{
                    breakpoint: 768,
                    options: {
                        chart: {
                            height: 350
                        },
                        legend: {
                            fontSize: '10px'
                        }
                    }
                }, {
                    breakpoint: 480,
                    options: {
                        chart: {
                            height: 300
                        },
                        legend: {
                            fontSize: '9px',
                            position: 'bottom'
                        },
                        dataLabels: {
                            enabled: false
                        }
                    }
                }]
            };

            // Check if ApexCharts is available
            if (typeof ApexCharts === 'undefined') {
                console.error('ApexCharts tidak tersedia');
                $('#chartKategori').html('<div class="alert alert-danger">ApexCharts library tidak ditemukan. Pastikan library sudah di-load.</div>');
                return;
            }

            // Clear any existing content
            $(chartElement).empty();
            
            // Ensure element is visible and has dimensions
            $(chartElement).css({
                'min-height': '400px',
                'width': '100%',
                'display': 'block'
            });
            
            console.log('Creating ApexCharts instance...');
            console.log('Chart element dimensions:', {
                width: $(chartElement).width(),
                height: $(chartElement).height(),
                offsetWidth: chartElement.offsetWidth,
                offsetHeight: chartElement.offsetHeight
            });
            
            try {
                // Destroy existing chart if any
                if (window.chartKategoriInstance) {
                    try {
                        window.chartKategoriInstance.destroy();
                        window.chartKategoriInstance = null;
                    } catch(e) {
                        console.warn('Error destroying existing chart:', e);
                    }
                }
                
                // Small delay to ensure DOM is ready
                setTimeout(function() {
                    try {
                        var chart = new ApexCharts(chartElement, options);
                        window.chartKategoriInstance = chart; // Store reference
                        
                        console.log('Chart instance created, rendering...');
                        
                        chart.render().then(function() {
                            console.log('Chart Kategori berhasil di-render');
                            console.log('Chart element after render:', {
                                element: chartElement,
                                hasSVG: $(chartElement).find('svg').length > 0,
                                svgCount: $(chartElement).find('svg').length
                            });
                            
                            // Verify chart is actually rendered
                            if ($(chartElement).find('svg').length === 0) {
                                console.warn('Chart rendered but no SVG found!');
                                $(chartElement).html('<div class="alert alert-warning">Chart di-render tapi tidak terlihat. Periksa console untuk detail.</div>');
                            }
                        }).catch(function(error) {
                            console.error('Error during chart render:', error);
                            console.error('Error details:', error.message, error.stack);
                            $(chartElement).html('<div class="alert alert-danger">Error saat render chart: ' + error.message + '</div>');
                        });
                    } catch (error) {
                        console.error('Error creating chart:', error);
                        console.error('Error stack:', error.stack);
                        $(chartElement).html('<div class="alert alert-danger">Error saat membuat chart: ' + error.message + '</div>');
                    }
                }, 50);
            } catch (error) {
                console.error('Error in chart setup:', error);
                $(chartElement).html('<div class="alert alert-danger">Error saat setup chart: ' + error.message + '</div>');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error);
            console.error('Status Code:', xhr.status);
            console.error('Response Text:', xhr.responseText);
            console.error('Ready State:', xhr.readyState);
            
            var errorMessage = 'Gagal memuat data chart. ';
            if (xhr.status === 404) {
                errorMessage += 'Endpoint tidak ditemukan (404). Periksa URL: ' + requestUrl;
            } else if (xhr.status === 500) {
                errorMessage += 'Server error (500). Periksa log server.';
            } else if (status === 'timeout') {
                errorMessage += 'Request timeout. Periksa koneksi.';
            } else {
                errorMessage += 'Error: ' + error + ' (Status: ' + xhr.status + ')';
            }
            
            $('#chartKategori').html('<div class="alert alert-danger">' + errorMessage + '</div>');
        }
    });
}

// Load Skala Bar Chart
function loadChartSkala() {
    var chartElement = document.querySelector("#chartSkala");
    if (!chartElement) {
        console.error('Element #chartSkala tidak ditemukan');
        return;
    }

    $.ajax({
        url: base_url + 'umkm/dashboard/get_chart_data',
        type: 'GET',
        data: { type: 'skala' },
        dataType: 'json',
        success: function(response) {
            console.log('Chart Skala Response:', response);
            
            if (!response || !response.labels || !response.series) {
                console.error('Response tidak valid:', response);
                $('#chartSkala').html('<div class="alert alert-warning">Data chart tidak tersedia</div>');
                return;
            }

            if (response.labels.length === 0 || response.series.length === 0) {
                $('#chartSkala').html('<div class="alert alert-info">Tidak ada data untuk ditampilkan</div>');
                return;
            }
            var options = {
                series: [{
                    name: 'Jumlah UMKM',
                    data: response.series
                }],
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: true
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        endingShape: 'rounded',
                        borderRadius: 4
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val;
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: response.labels
                },
                yaxis: {
                    title: {
                        text: 'Jumlah UMKM'
                    }
                },
                fill: {
                    opacity: 1,
                    colors: ['#198754']
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " UMKM";
                        }
                    }
                },
                colors: ['#198754']
            };

            try {
                var chart = new ApexCharts(chartElement, options);
                chart.render();
                console.log('Chart Skala berhasil di-render');
            } catch (error) {
                console.error('Error rendering chart:', error);
                $('#chartSkala').html('<div class="alert alert-danger">Error saat menampilkan chart: ' + error.message + '</div>');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error);
            console.error('Response:', xhr.responseText);
            $('#chartSkala').html('<div class="alert alert-danger">Gagal memuat data chart. Error: ' + error + '</div>');
        }
    });
}

// Load Status Bar Chart
function loadChartStatus() {
    var chartElement = document.querySelector("#chartStatus");
    if (!chartElement) {
        console.error('Element #chartStatus tidak ditemukan');
        return;
    }

    $.ajax({
        url: base_url + 'umkm/dashboard/get_chart_data',
        type: 'GET',
        data: { type: 'status' },
        dataType: 'json',
        success: function(response) {
            console.log('Chart Status Response:', response);
            
            if (!response || !response.labels || !response.series) {
                console.error('Response tidak valid:', response);
                $('#chartStatus').html('<div class="alert alert-warning">Data chart tidak tersedia</div>');
                return;
            }

            if (response.labels.length === 0 || response.series.length === 0) {
                $('#chartStatus').html('<div class="alert alert-info">Tidak ada data untuk ditampilkan</div>');
                return;
            }
            var options = {
                series: [{
                    name: 'Jumlah UMKM',
                    data: response.series
                }],
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: true
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        endingShape: 'rounded',
                        borderRadius: 4
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val;
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: response.labels
                },
                yaxis: {
                    title: {
                        text: 'Jumlah UMKM'
                    }
                },
                fill: {
                    opacity: 1,
                    colors: ['#0dcaf0']
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " UMKM";
                        }
                    }
                },
                colors: ['#0dcaf0']
            };

            try {
                var chart = new ApexCharts(chartElement, options);
                chart.render();
                console.log('Chart Status berhasil di-render');
            } catch (error) {
                console.error('Error rendering chart:', error);
                $('#chartStatus').html('<div class="alert alert-danger">Error saat menampilkan chart: ' + error.message + '</div>');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error);
            console.error('Response:', xhr.responseText);
            $('#chartStatus').html('<div class="alert alert-danger">Gagal memuat data chart. Error: ' + error + '</div>');
        }
    });
}

// Load Jenis Kelamin Pie Chart
function loadChartJenisKelamin() {
    console.log('Loading Chart Jenis Kelamin...');
    
    // Check if element exists
    var chartElement = document.querySelector("#chartJenisKelamin");
    if (!chartElement) {
        console.error('Element #chartJenisKelamin tidak ditemukan');
        return;
    }
    console.log('Chart element found:', chartElement);

    // Check if base_url is defined
    if (typeof base_url === 'undefined') {
        console.error('base_url tidak didefinisikan!');
        $('#chartJenisKelamin').html('<div class="alert alert-danger">Konfigurasi base_url tidak ditemukan</div>');
        return;
    }

    var requestUrl = base_url + 'umkm/dashboard/get_chart_data';
    console.log('Request URL:', requestUrl);

    $.ajax({
        url: requestUrl,
        type: 'GET',
        data: { type: 'jenis_kelamin' },
        dataType: 'json',
        timeout: 10000,
        success: function(response) {
            console.log('Chart Jenis Kelamin Response:', response);
            console.log('Response type:', typeof response);
            
            // Validate response
            if (!response) {
                console.error('Response is null or undefined');
                $('#chartJenisKelamin').html('<div class="alert alert-warning">Response tidak valid</div>');
                return;
            }

            // Check for error in response
            if (response.error) {
                console.error('Error in response:', response.error);
                $('#chartJenisKelamin').html('<div class="alert alert-danger">Error: ' + response.error + '</div>');
                return;
            }

            // Validate response structure
            if (!response.labels || !response.series) {
                console.error('Response tidak memiliki labels atau series:', response);
                $('#chartJenisKelamin').html('<div class="alert alert-warning">Format data tidak valid</div>');
                return;
            }

            // Check if data is empty
            if (!Array.isArray(response.labels) || !Array.isArray(response.series)) {
                console.error('Labels atau series bukan array:', response);
                $('#chartJenisKelamin').html('<div class="alert alert-warning">Format data tidak valid</div>');
                return;
            }

            if (response.labels.length === 0 || response.series.length === 0) {
                console.warn('Data kosong - labels:', response.labels.length, 'series:', response.series.length);
                console.warn('Full response:', JSON.stringify(response));
                $('#chartJenisKelamin').html('<div class="alert alert-info"><i class="fas fa-info-circle"></i> Tidak ada data jenis kelamin untuk ditampilkan. Pastikan ada data di database dengan field jenis_kelamin yang terisi di tabel 27_11_umkm_data_blok_3.</div>');
                return;
            }

            console.log('Data valid - Labels count:', response.labels.length, 'Series count:', response.series.length);

            // Color palette for jenis kelamin (blue for laki-laki, pink for perempuan)
            var colorPalette = [];
            response.labels.forEach(function(label) {
                var normalizedLabel = label.toLowerCase();
                if (normalizedLabel.includes('laki') || normalizedLabel === 'l') {
                    colorPalette.push('#3498db'); // Blue for Laki-laki
                } else if (normalizedLabel.includes('perempuan') || normalizedLabel === 'p') {
                    colorPalette.push('#e91e63'); // Pink for Perempuan
                } else {
                    colorPalette.push('#95a5a6'); // Gray for others
                }
            });

            var options = {
                series: response.series,
                chart: {
                    type: 'pie',
                    height: 400,
                    width: '100%',
                    toolbar: {
                        show: true,
                        tools: {
                            download: true,
                            selection: false,
                            zoom: false,
                            zoomin: false,
                            zoomout: false,
                            pan: false,
                            reset: false
                        }
                    }
                },
                labels: response.labels,
                colors: colorPalette,
                legend: {
                    position: 'bottom',
                    fontSize: '14px',
                    itemMargin: {
                        horizontal: 10,
                        vertical: 5
                    },
                    formatter: function(seriesName, opts) {
                        var total = opts.w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                        var value = opts.w.globals.series[opts.seriesIndex];
                        var percent = ((value / total) * 100).toFixed(1);
                        return seriesName + ': ' + value + ' (' + percent + '%)';
                    },
                    height: 'auto',
                    width: '100%'
                },
                tooltip: {
                    y: {
                        formatter: function(val, opts) {
                            var total = opts.w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                            var percent = ((val / total) * 100).toFixed(2);
                            return val + " orang (" + percent + "%)";
                        }
                    },
                    x: {
                        formatter: function(val, opts) {
                            return opts.w.globals.labels[opts.dataPointIndex];
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val, opts) {
                        return val.toFixed(1) + "%";
                    },
                    style: {
                        fontSize: '12px',
                        fontWeight: 600,
                        colors: ['#fff']
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '0%'
                        },
                        expandOnClick: true
                    }
                },
                responsive: [{
                    breakpoint: 768,
                    options: {
                        chart: {
                            height: 350
                        },
                        legend: {
                            fontSize: '12px'
                        }
                    }
                }, {
                    breakpoint: 480,
                    options: {
                        chart: {
                            height: 300
                        },
                        legend: {
                            fontSize: '11px',
                            position: 'bottom'
                        },
                        dataLabels: {
                            enabled: false
                        }
                    }
                }]
            };

            // Check if ApexCharts is available
            if (typeof ApexCharts === 'undefined') {
                console.error('ApexCharts tidak tersedia');
                $('#chartJenisKelamin').html('<div class="alert alert-danger">ApexCharts library tidak ditemukan. Pastikan library sudah di-load.</div>');
                return;
            }

            // Clear any existing content
            $(chartElement).empty();
            
            // Ensure element is visible and has dimensions
            $(chartElement).css({
                'min-height': '400px',
                'width': '100%',
                'display': 'block'
            });
            
            console.log('Creating ApexCharts instance...');
            
            try {
                // Destroy existing chart if any
                if (window.chartJenisKelaminInstance) {
                    try {
                        window.chartJenisKelaminInstance.destroy();
                        window.chartJenisKelaminInstance = null;
                    } catch(e) {
                        console.warn('Error destroying existing chart:', e);
                    }
                }
                
                // Small delay to ensure DOM is ready
                setTimeout(function() {
                    try {
                        console.log('Creating ApexCharts instance with options:', JSON.stringify(options, null, 2));
                        var chart = new ApexCharts(chartElement, options);
                        window.chartJenisKelaminInstance = chart; // Store reference
                        
                        console.log('Chart instance created, rendering...');
                        console.log('Chart element:', chartElement);
                        console.log('Chart element dimensions:', {
                            width: $(chartElement).width(),
                            height: $(chartElement).height(),
                            offsetWidth: chartElement.offsetWidth,
                            offsetHeight: chartElement.offsetHeight
                        });
                        
                        chart.render().then(function() {
                            console.log('Chart Jenis Kelamin berhasil di-render');
                            // Verify chart is actually rendered
                            setTimeout(function() {
                                if ($(chartElement).find('svg').length === 0) {
                                    console.warn('Chart rendered but no SVG found!');
                                    $(chartElement).html('<div class="alert alert-warning">Chart di-render tapi tidak terlihat. Periksa console untuk detail.</div>');
                                } else {
                                    console.log('Chart SVG found, chart should be visible');
                                }
                            }, 500);
                        }).catch(function(error) {
                            console.error('Error during chart render:', error);
                            console.error('Error details:', error.message, error.stack);
                            $(chartElement).html('<div class="alert alert-danger">Error saat render chart: ' + error.message + '</div>');
                        });
                    } catch (error) {
                        console.error('Error creating chart:', error);
                        console.error('Error stack:', error.stack);
                        $(chartElement).html('<div class="alert alert-danger">Error saat membuat chart: ' + error.message + '</div>');
                    }
                }, 100);
            } catch (error) {
                console.error('Error in chart setup:', error);
                $(chartElement).html('<div class="alert alert-danger">Error saat setup chart: ' + error.message + '</div>');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error);
            console.error('Status Code:', xhr.status);
            console.error('Response Text:', xhr.responseText);
            console.error('Ready State:', xhr.readyState);
            console.error('Request URL:', requestUrl);
            
            var errorMessage = 'Gagal memuat data chart. ';
            if (xhr.status === 404) {
                errorMessage += 'Endpoint tidak ditemukan (404). Periksa URL: ' + requestUrl;
            } else if (xhr.status === 500) {
                errorMessage += 'Server error (500). Periksa log server. Response: ' + (xhr.responseText ? xhr.responseText.substring(0, 200) : 'No response');
            } else if (status === 'timeout') {
                errorMessage += 'Request timeout. Periksa koneksi.';
            } else {
                errorMessage += 'Error: ' + error + ' (Status: ' + xhr.status + ')';
            }
            
            $('#chartJenisKelamin').html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> ' + errorMessage + '</div>');
        }
    });
}
