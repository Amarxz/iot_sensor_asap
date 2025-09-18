<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deteksi Gas IoT - Modern Dashboard</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Tailwind config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6366f1',
                        secondary: '#f59e0b',
                        success: '#10b981',
                        danger: '#ef4444',
                        warning: '#f59e0b',
                        dark: '#1f2937',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .glassmorphism {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-modern {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .card-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .status-indicator {
            position: relative;
            display: inline-block;
        }

        .status-indicator::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: inherit;
            animation: pulse 2s infinite;
        }

        .status-low::before {
            background: rgba(16, 185, 129, 0.3);
        }

        .status-medium::before {
            background: rgba(245, 158, 11, 0.3);
        }

        .status-high::before {
            background: rgba(239, 68, 68, 0.3);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .chart-container {
            position: relative;
            height: 400px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            padding: 20px;
        }

        .time-filter-btn {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .time-filter-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .time-filter-btn:hover::before {
            left: 100%;
        }

        .metric-card {
            position: relative;
            overflow: hidden;
        }

        .metric-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6, #ec4899);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .metric-card:hover::before {
            transform: scaleX(1);
        }

        .loading-spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid #6366f1;
            border-radius: 50%;
            width: 20px;
            height: 20px;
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

        .table-modern {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
        }

        .table-row:hover {
            background: rgba(99, 102, 241, 0.1);
            transform: scale(1.01);
            transition: all 0.2s ease;
        }
    </style>
</head>

<body class="min-h-screen">
    <!-- Header -->
    <div class="glassmorphism sticky top-0 z-50 mb-8">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-primary to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-wind text-white text-lg"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white">Gas IoT Monitor</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-white text-sm opacity-80">
                        <i class="fas fa-clock mr-2"></i>
                        <span id="currentTime"></span>
                    </div>
                    <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 pb-8">
        <!-- Metrics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Readings -->
            <div class="card-modern metric-card rounded-2xl p-6 text-center animate-fade-in">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-database text-white text-lg"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-gray-600 mb-2">Total Pembacaan</p>
                <p id="totalReadings" class="text-3xl font-bold text-gray-800">
                <div class="loading-spinner mx-auto"></div>
                </p>
                <div class="mt-2">
                    <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">
                        <i class="fas fa-arrow-up mr-1"></i>+12%
                    </span>
                </div>
            </div>

            <!-- Latest Value -->
            <div class="card-modern metric-card rounded-2xl p-6 text-center animate-fade-in" style="animation-delay: 0.1s">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-tachometer-alt text-white text-lg"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-gray-600 mb-2">Nilai Terkini</p>
                <p id="latestValue" class="text-3xl font-bold text-gray-800">
                <div class="loading-spinner mx-auto"></div>
                </p>
                <div class="mt-2">
                    <span class="text-xs text-gray-500">PPM</span>
                </div>
            </div>

            <!-- Latest Status -->
            <div class="card-modern metric-card rounded-2xl p-6 text-center animate-fade-in" style="animation-delay: 0.2s">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-shield-alt text-white text-lg"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-gray-600 mb-2">Status Terkini</p>
                <p id="latestStatus" class="text-2xl font-bold">
                <div class="loading-spinner mx-auto"></div>
                </p>
                <div id="statusIndicator" class="mt-2 w-16 h-1 mx-auto rounded-full bg-gray-300"></div>
            </div>

            <!-- Average Value -->
            <div class="card-modern metric-card rounded-2xl p-6 text-center animate-fade-in" style="animation-delay: 0.3s">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-line text-white text-lg"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-gray-600 mb-2">Rata-rata</p>
                <p id="averageValue" class="text-3xl font-bold text-gray-800">
                <div class="loading-spinner mx-auto"></div>
                </p>
                <div class="mt-2">
                    <span class="text-xs text-gray-500">24 Jam</span>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="card-modern rounded-2xl p-6 mb-8 animate-slide-up">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 md:mb-0">
                    <i class="fas fa-chart-area text-primary mr-3"></i>
                    Analisis Trend Gas
                </h2>

                <!-- Time Filter Buttons -->
                <div class="flex space-x-2">
                    <button onclick="changeTimeFilter('24h')" id="filter-24h" class="time-filter-btn px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 bg-primary text-white">
                        <i class="fas fa-clock mr-2"></i>24 Jam
                    </button>
                    <button onclick="changeTimeFilter('7d')" id="filter-7d" class="time-filter-btn px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 bg-gray-200 text-gray-700 hover:bg-gray-300">
                        <i class="fas fa-calendar-week mr-2"></i>7 Hari
                    </button>
                    <button onclick="changeTimeFilter('30d')" id="filter-30d" class="time-filter-btn px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 bg-gray-200 text-gray-700 hover:bg-gray-300">
                        <i class="fas fa-calendar-alt mr-2"></i>30 Hari
                    </button>
                </div>
            </div>

            <div class="chart-container">
                <canvas id="gasChart"></canvas>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card-modern rounded-2xl p-6 animate-slide-up" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-table text-primary mr-3"></i>
                    Data Pembacaan Terbaru
                </h2>
                <div class="flex items-center space-x-3">
                    <button onclick="refreshData()" class="px-4 py-2 bg-primary text-white rounded-xl hover:bg-primary/90 transition-all duration-300">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                    <select id="deviceFilter" class="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">Semua Device</option>
                    </select>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl">
                <div class="overflow-x-auto">
                    <table class="min-w-full table-modern">
                        <thead>
                            <tr class="bg-gradient-to-r from-primary to-purple-600 text-white">
                                <th class="py-4 px-6 text-left text-sm font-semibold">ID</th>
                                <th class="py-4 px-6 text-left text-sm font-semibold">Device ID</th>
                                <th class="py-4 px-6 text-left text-sm font-semibold">Nilai</th>
                                <th class="py-4 px-6 text-left text-sm font-semibold">Status</th>
                                <th class="py-4 px-6 text-left text-sm font-semibold">Waktu</th>
                                <th class="py-4 px-6 text-left text-sm font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="gasReadingsTableBody" class="text-gray-700">
                            <tr>
                                <td colspan="6" class="py-8 px-6 text-center">
                                    <div class="flex items-center justify-center">
                                        <div class="loading-spinner mr-3"></div>
                                        <span class="text-gray-500">Memuat data...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="flex flex-col md:flex-row justify-between items-center mt-6 space-y-4 md:space-y-0">
                <div class="flex items-center space-x-2">
                    <button id="prevPage" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-chevron-left mr-2"></i>Sebelumnya
                    </button>
                    <span id="pageInfo" class="px-4 py-2 text-sm text-gray-600 bg-gray-100 rounded-xl">Halaman 1 dari 1</span>
                    <button id="nextPage" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                        Selanjutnya<i class="fas fa-chevron-right ml-2"></i>
                    </button>
                </div>

                <div class="flex items-center space-x-3">
                    <label class="text-sm text-gray-600">Data per halaman:</label>
                    <select id="itemsPerPage" class="px-3 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        const API_BASE_URL = window.location.origin + '/api';
        let gasChart;
        let currentPage = 1;
        let lastPage = 1;
        let currentTimeFilter = '24h';
        let itemsPerPage = 10;
        let currentDeviceIdFilter = ''; // New variable to store the current device filter

        // Utility function to parse date string robustly, assuming API sends UTC if no timezone info
        function parseAPIDate(dateString) {
            // Check if the date string already contains timezone info (e.g., 'Z', '+HH:MM', '-HH:MM')
            if (dateString.endsWith('Z') || dateString.includes('+') || dateString.includes('-')) {
                return new Date(dateString);
            } else {
                // If no explicit timezone, parse components and assume UTC
                // Example: "2025-06-19 10:29:05" -> parts: ["2025", "06", "19", "10", "29", "05"]
                const parts = dateString.split(/[- :]/); // Splits by '-', ' ', ':'
                const year = parseInt(parts[0]);
                const month = parseInt(parts[1]) - 1; // Month is 0-indexed in JS Date (Jan=0, Dec=11)
                const day = parseInt(parts[2]);
                const hour = parseInt(parts[3]);
                const minute = parseInt(parts[4]);
                const second = parseInt(parts[5]);

                // Create a Date object assuming the components are UTC
                // This is generally more robust than string concatenation for ambiguous formats
                return new Date(Date.UTC(year, month, day, hour, minute, second));
            }
        }


        // Update current time in header
        function updateCurrentTime() {
            const now = new Date();
            // Using 'id-ID' locale for Indonesian formatting, including timezone if desired
            document.getElementById('currentTime').textContent = now.toLocaleString('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit' // Include seconds for more precision in the header time
            });
        }

        // Change time filter
        function changeTimeFilter(filter) {
            currentTimeFilter = filter;

            // Update button states
            document.querySelectorAll('.time-filter-btn').forEach(btn => {
                btn.classList.remove('bg-primary', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            });

            const activeBtn = document.getElementById(`filter-${filter}`);
            activeBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            activeBtn.classList.add('bg-primary', 'text-white');

            // Fetch new data with filter
            fetchGasReadings(1, currentTimeFilter, currentDeviceIdFilter); // Pass device filter
        }

        // Refresh data
        function refreshData() {
            fetchGasReadings(currentPage, currentTimeFilter, currentDeviceIdFilter); // Pass device filter
            showNotification('Data berhasil diperbarui!', 'success');
        }

        // Get status color and text
        function getStatusInfo(status) {
            const statusMap = {
                'low': {
                    color: 'text-green-700',
                    bg: 'bg-green-100',
                    indicator: 'bg-green-500',
                    text: 'AMAN',
                    icon: 'check-circle'
                },
                'medium': {
                    color: 'text-yellow-700',
                    bg: 'bg-yellow-100',
                    indicator: 'bg-yellow-500',
                    text: 'WASPADA',
                    icon: 'exclamation-triangle'
                },
                'high': {
                    color: 'text-red-700',
                    bg: 'bg-red-100',
                    indicator: 'bg-red-500',
                    text: 'BAHAYA',
                    icon: 'exclamation-circle'
                }
            };
            return statusMap[status] || {
                color: 'text-gray-700',
                bg: 'bg-gray-100',
                indicator: 'bg-gray-500',
                text: 'UNKNOWN',
                icon: 'question-circle'
            };
        }

        // Format time for chart based on filter
        function formatTimeForChart(dateString, filter) {
            const date = parseAPIDate(dateString); // Use the new parseAPIDate utility

            switch (filter) {
                case '24h':
                    // Changed to include seconds for finer granularity
                    return date.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    });
                case '7d':
                    return date.toLocaleDateString('id-ID', {
                        weekday: 'short',
                        day: 'numeric'
                    });
                case '30d':
                    return date.toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'short'
                    });
                default:
                    return date.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit' // Also default to including seconds
                    });
            }
        }

        // Fetch gas readings
        async function fetchGasReadings(page = 1, timeFilter = '24h', deviceId = '') {
            try {
                // Show loading states
                showLoadingStates();

                let url = `${API_BASE_URL}/gas-readings?page=${page}&per_page=${itemsPerPage}&time_filter=${timeFilter}`;
                if (deviceId) {
                    url += `&device_id=${deviceId}`;
                }

                const response = await fetch(url);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                const data = await response.json();

                // Update pagination info
                currentPage = data.meta.current_page;
                lastPage = data.meta.last_page;
                updatePaginationUI();

                // Update summary metrics
                updateMetrics(data);

                // Update table
                updateTable(data.data);

                // Update chart
                updateGasChart(data.data, timeFilter);

                // Update device filter options
                updateDeviceFilter(data.devices || []); // Assuming API returns all available device IDs

                // Check gas levels for notifications
                checkGasLevels(data.data);

            } catch (error) {
                console.error('Error fetching gas readings:', error);
                showErrorStates();
                showNotification('Gagal memuat data. Periksa koneksi atau server.', 'error');
            }
        }

        // Show loading states
        function showLoadingStates() {
            document.getElementById('totalReadings').innerHTML = '<div class="loading-spinner mx-auto"></div>';
            document.getElementById('latestValue').innerHTML = '<div class="loading-spinner mx-auto"></div>';
            document.getElementById('latestStatus').innerHTML = '<div class="loading-spinner mx-auto"></div>';
            document.getElementById('averageValue').innerHTML = '<div class="loading-spinner mx-auto"></div>';

            document.getElementById('gasReadingsTableBody').innerHTML = `
                <tr>
                    <td colspan="6" class="py-8 px-6 text-center">
                        <div class="flex items-center justify-center">
                            <div class="loading-spinner mr-3"></div>
                            <span class="text-gray-500">Memuat data...</span>
                        </div>
                    </td>
                </tr>
            `;
        }

        // Show error states
        function showErrorStates() {
            document.getElementById('totalReadings').innerHTML = '<span class="text-red-500">Error</span>';
            document.getElementById('latestValue').innerHTML = '<span class="text-red-500">Error</span>';
            document.getElementById('latestStatus').innerHTML = '<span class="text-red-500">Error</span>';
            document.getElementById('averageValue').innerHTML = '<span class="text-red-500">Error</span>';

            document.getElementById('gasReadingsTableBody').innerHTML = `
                <tr>
                    <td colspan="6" class="py-8 px-6 text-center text-red-500">
                        <i class="fas fa-exclamation-triangle text-2xl mb-2"></i>
                        <div>Gagal memuat data. Pastikan API berjalan dan URL benar.</div>
                    </td>
                </tr>
            `;
        }

        // Update metrics
        function updateMetrics(data) {
            document.getElementById('totalReadings').textContent = data.meta.total;

            if (data.data.length > 0) {
                const latestReading = data.data[0];
                document.getElementById('latestValue').textContent = latestReading.value || 'N/A';

                const statusInfo = getStatusInfo(latestReading.status);
                const statusElement = document.getElementById('latestStatus');
                statusElement.innerHTML = `<span class="${statusInfo.color} font-semibold">${statusInfo.text}</span>`; // Added font-semibold for consistency

                const statusIndicator = document.getElementById('statusIndicator');
                statusIndicator.className = `mt-2 w-16 h-1 mx-auto rounded-full ${statusInfo.indicator}`;

                // Calculate average
                const validValues = data.data.filter(r => r.value !== null && r.value !== undefined).map(r => parseFloat(r.value));
                const average = validValues.length > 0 ? (validValues.reduce((a, b) => a + b, 0) / validValues.length).toFixed(1) : 'N/A';
                document.getElementById('averageValue').textContent = average;
            } else {
                document.getElementById('latestValue').textContent = 'N/A';
                document.getElementById('latestStatus').innerHTML = '<span class="text-gray-500">N/A</span>';
                document.getElementById('averageValue').textContent = 'N/A';
                document.getElementById('statusIndicator').className = 'mt-2 w-16 h-1 mx-auto rounded-full bg-gray-300'; // Reset indicator
            }
        }

        // Update pagination UI
        function updatePaginationUI() {
            document.getElementById('pageInfo').textContent = `Halaman ${currentPage} dari ${lastPage}`;
            document.getElementById('prevPage').disabled = currentPage === 1;
            document.getElementById('nextPage').disabled = currentPage === lastPage;
        }

        // Update table
        function updateTable(readings) {
            const tableBody = document.getElementById('gasReadingsTableBody');

            if (readings.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-8 px-6 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-3 text-gray-300"></i>
                            <div>Tidak ada data pembacaan gas.</div>
                        </td>
                    </tr>
                `;
                return;
            }

            tableBody.innerHTML = '';
            readings.forEach(reading => {
                const statusInfo = getStatusInfo(reading.status);
                const row = document.createElement('tr');
                row.className = 'table-row border-b border-gray-100';
                // Use parseAPIDate for both table time displays
                const displayDate = parseAPIDate(reading.created_at);
                row.innerHTML = `
                    <td class="py-4 px-6 font-medium">#${reading.id}</td>
                    <td class="py-4 px-6">
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                            ${reading.device_id || 'N/A'}
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="font-semibold">${reading.value || 'N/A'}</span>
                        <span class="text-xs text-gray-500 ml-1">PPM</span>
                    </td>
                    <td class="py-4 px-6">
                        <span class="status-indicator ${statusInfo.bg} ${statusInfo.color} px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center status-${reading.status}">
                            <i class="fas fa-${statusInfo.icon} mr-1"></i>
                            ${statusInfo.text}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-sm text-gray-600">
                        <div>${displayDate.toLocaleDateString('id-ID')}</div>
                        <div class="text-xs text-gray-400">${displayDate.toLocaleTimeString('id-ID')}</div>
                    </td>
                    <td class="py-4 px-6">
                        <button class="text-primary hover:text-primary/80 transition-colors">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        }

        // Update device filter options
        function updateDeviceFilter(devices) {
            const select = document.getElementById('deviceFilter');
            const currentValue = select.value;

            // Clear existing options, but preserve the "Semua Device" option
            select.innerHTML = '<option value="">Semua Device</option>';
            devices.forEach(device => {
                const option = document.createElement('option');
                option.value = device;
                option.textContent = device;
                select.appendChild(option);
            });

            // Restore previously selected value if it still exists
            if ([...devices, ''].includes(currentValue)) {
                select.value = currentValue;
            } else {
                select.value = ''; // Reset if current value is no longer valid
                currentDeviceIdFilter = '';
            }
        }

        // Update chart
        function updateGasChart(readings, timeFilter) {
            const validReadings = readings.filter(reading => reading.value !== undefined && reading.value !== null);
            const sortedReadings = [...validReadings].sort((a, b) => parseAPIDate(a.created_at) - parseAPIDate(b.created_at));

            const labels = sortedReadings.map(reading => formatTimeForChart(reading.created_at, timeFilter));
            const values = sortedReadings.map(reading => parseFloat(reading.value));

            // Create gradient
            const ctx = document.getElementById('gasChart').getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(99, 102, 241, 0.3)');
            gradient.addColorStop(1, 'rgba(99, 102, 241, 0.05)');

            if (gasChart) {
                gasChart.destroy();
            }

            gasChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Nilai Gas (PPM)',
                        data: values,
                        backgroundColor: gradient,
                        borderColor: '#6366f1',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#6366f1',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#4f46e5',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    plugins: {
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: '#6366f1',
                            borderWidth: 1,
                            cornerRadius: 8,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const index = context.dataIndex;
                                    const reading = sortedReadings[index];
                                    const statusInfo = getStatusInfo(reading?.status);
                                    return [
                                        `Nilai: ${value} PPM`,
                                        `Status: ${statusInfo.text}`,
                                        `Device: ${reading?.device_id || 'N/A'}`
                                    ];
                                }
                            }
                        },
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: true,
                                color: 'rgba(0, 0, 0, 0.05)',
                            },
                            ticks: {
                                color: '#6b7280',
                                font: {
                                    size: 12
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: true,
                                color: 'rgba(0, 0, 0, 0.05)',
                            },
                            ticks: {
                                color: '#6b7280',
                                font: {
                                    size: 12
                                },
                                callback: function(value) {
                                    return value + ' PPM';
                                }
                            }
                        }
                    },
                    elements: {
                        point: {
                            hoverBorderWidth: 3
                        }
                    }
                }
            });
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize
            updateCurrentTime();
            setInterval(updateCurrentTime, 1000); // Update current time every second

            // Pagination event listeners
            document.getElementById('prevPage').addEventListener('click', () => {
                if (currentPage > 1) {
                    fetchGasReadings(currentPage - 1, currentTimeFilter, currentDeviceIdFilter);
                }
            });

            document.getElementById('nextPage').addEventListener('click', () => {
                if (currentPage < lastPage) {
                    fetchGasReadings(currentPage + 1, currentTimeFilter, currentDeviceIdFilter);
                }
            });

            // Items per page change
            document.getElementById('itemsPerPage').addEventListener('change', function() {
                itemsPerPage = parseInt(this.value);
                fetchGasReadings(1, currentTimeFilter, currentDeviceIdFilter);
            });

            // Device filter change
            document.getElementById('deviceFilter').addEventListener('change', function() {
                currentDeviceIdFilter = this.value; // Update the global device ID filter
                fetchGasReadings(1, currentTimeFilter, currentDeviceIdFilter); // Fetch data for the selected device
            });

            // Initial data load
            fetchGasReadings();

            // Auto refresh every 30 seconds
            setInterval(() => {
                fetchGasReadings(currentPage, currentTimeFilter, currentDeviceIdFilter); // Pass all current filters
            }, 30000);
        });

        // Additional utility functions
        function exportData() {
            // In a real application, this would trigger an API call to download data
            showNotification('Fungsi ekspor data belum diimplementasikan.', 'info');
        }

        function showNotification(message, type = 'info') {
            // Remove any existing notifications to avoid stacking
            const existingNotification = document.querySelector('.fixed.top-4.right-4');
            if (existingNotification) {
                existingNotification.parentNode.removeChild(existingNotification);
            }

            // Create notification element
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full opacity-0`; // Add opacity-0 initially

            let bgColor, iconClass;
            switch (type) {
                case 'success':
                    bgColor = 'bg-green-500';
                    iconClass = 'fas fa-check-circle';
                    break;
                case 'error':
                    bgColor = 'bg-red-500';
                    iconClass = 'fas fa-times-circle';
                    break;
                case 'warning':
                    bgColor = 'bg-yellow-500';
                    iconClass = 'fas fa-exclamation-triangle';
                    break;
                default:
                    bgColor = 'bg-blue-500';
                    iconClass = 'fas fa-info-circle';
            }

            notification.classList.add(bgColor, 'text-white');

            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="${iconClass} mr-2"></i>
                    <span>${message}</span>
                </div>
            `;

            document.body.appendChild(notification);

            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full', 'opacity-0');
                notification.classList.add('translate-x-0', 'opacity-100');
            }, 100);

            // Remove after 3 seconds
            setTimeout(() => {
                notification.classList.remove('translate-x-0', 'opacity-100');
                notification.classList.add('translate-x-full', 'opacity-0');
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Real-time status monitoring
        function checkGasLevels(readings) {
            if (!readings || readings.length === 0) return;

            // Get the *latest* reading from the potentially filtered data
            const latestReading = readings[0];
            const value = parseFloat(latestReading.value);

            // Define thresholds (adjust according to your requirements)
            const thresholds = {
                low: 100, // Example: below 100 PPM is low
                medium: 300, // Example: 100-300 PPM is medium
                high: 500 // Example: above 300 PPM is high (danger)
            };

            // This notification logic will trigger only once per "high" or "medium" state
            // It might be beneficial to store the last notified state to prevent spamming notifications
            // For simplicity, I'll keep it as is, but be mindful in a production system.
            if (value > thresholds.high && latestReading.status === 'high') { // Ensure status also matches
                showNotification('⚠️ PERINGATAN: Tingkat gas sangat tinggi!', 'error');
            } else if (value > thresholds.medium && latestReading.status === 'medium') { // Ensure status also matches
                showNotification('⚡ PERHATIAN: Tingkat gas sedang', 'warning');
            }
        }

        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) { // Ctrl for Windows/Linux, Cmd for Mac
                switch (e.key) {
                    case 'r':
                        e.preventDefault(); // Prevent browser refresh
                        refreshData();
                        break;
                    case '1':
                        e.preventDefault();
                        changeTimeFilter('24h');
                        break;
                    case '2':
                        e.preventDefault();
                        changeTimeFilter('7d');
                        break;
                    case '3':
                        e.preventDefault();
                        changeTimeFilter('30d');
                        break;
                }
            }
        });
    </script>
</body>

</html>