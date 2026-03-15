// Reports and Analytics Management
let revenueChart = null;
let orderStatusChart = null;

// Format currency for Indian Rupees
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount);
}

// Format large numbers with comma separation
function formatNumber(num) {
    return new Intl.NumberFormat('en-IN').format(num);
}

// Format currency specifically for PDF export (using Rs. instead of ₹ symbol)
function formatPDFCurrency(amount) {
    return `Rs. ${new Intl.NumberFormat('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount)}`;
}

// Function to generate and download PDF report
async function generatePDFReport() {
    try {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({
            orientation: 'portrait',
            unit: 'mm',
            format: 'a4'
        });
        const dateRange = document.getElementById('date-range-preset').value;
        const dateText = getDateRangeText();

        // Get restaurant name from API
        const restaurantResponse = await fetch('php_actions/fetch_current_restaurant_details.php');
        const restaurantData = await restaurantResponse.json();
        const restaurantName = restaurantData.success ? restaurantData.restaurant.restaurant_name : 'Restaurant';

        // Current date and time
        const now = new Date();
        const dateTimeStr = now.toLocaleString('en-IN', {
            dateStyle: 'medium',
            timeStyle: 'short'
        });

        // Add header with restaurant name
        doc.setFontSize(24);
        doc.setFont(undefined, 'bold');
        doc.text(`${restaurantName} Sales Report`, 15, 20);

        // Add date and time at top right
        doc.setFontSize(10);
        doc.setFont(undefined, 'normal');
        doc.text(dateTimeStr, doc.internal.pageSize.width - 15, 15, { align: 'right' });

        // Add period text
        doc.setFontSize(12);
        doc.text(`Report Period: ${dateText}`, 15, 30);

        // Add horizontal line
        doc.setLineWidth(0.5);
        doc.line(15, 35, doc.internal.pageSize.width - 15, 35);

        // Add Key Statistics section
        const statsStartY = 45;

        doc.setFontSize(16);
        doc.setFont(undefined, 'bold');
        doc.text('Key Statistics', 15, statsStartY + 15);

        // Format currency values for PDF
        const totalRevenue = parseFloat(document.getElementById('total-revenue').textContent.replace(/[^0-9.-]+/g, ''));
        const avgOrderValue = parseFloat(document.getElementById('avg-order-value').textContent.replace(/[^0-9.-]+/g, ''));

        const stats = [
            ['Total Revenue', formatPDFCurrency(totalRevenue)],
            ['Total Orders', document.getElementById('total-orders').textContent],
            ['Completed Orders', document.getElementById('completed-orders').textContent],
            ['Average Order Value', formatPDFCurrency(avgOrderValue)]
        ];

        doc.autoTable({
            startY: statsStartY + 20,
            margin: { left: 20, right: 20 },
            head: [['Metric', 'Value']],
            body: stats,
            theme: 'striped',
            headStyles: {
                fillColor: [63, 81, 181]
            },
            columnStyles: {
                0: { cellWidth: 100 },
                1: { cellWidth: 70 }
            }
        });

        // Add Best Selling Items section
        const bestSellingStartY = doc.lastAutoTable.finalY + 25;

        doc.setFontSize(16);
        doc.setFont(undefined, 'bold');
        doc.text('Best Selling Items', 15, bestSellingStartY + 15);
        const tableBody = document.getElementById('bestselling-items-body');
        const itemsData = Array.from(tableBody.querySelectorAll('tr')).map(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length === 5) {
                // Parse the revenue value and format it for PDF
                const revenue = parseFloat(cells[4].textContent.replace(/[^0-9.-]+/g, ''));
                return [
                    cells[0].textContent,
                    cells[1].querySelector('.text-sm')?.textContent || '',
                    cells[2].textContent,
                    cells[3].textContent,
                    formatPDFCurrency(revenue)
                ];
            }
            return null;
        }).filter(item => item !== null);

        doc.autoTable({
            startY: bestSellingStartY + 20,
            margin: { left: 20, right: 20 },
            head: [['Rank', 'Item Name', 'Orders', 'Quantity', 'Revenue']],
            body: itemsData,
            theme: 'striped',
            headStyles: {
                fillColor: [63, 81, 181]
            },
            columnStyles: {
                0: { cellWidth: 15 },  // Rank
                1: { cellWidth: 55 },  // Item Name
                2: { cellWidth: 25 },  // Orders
                3: { cellWidth: 25 },  // Quantity
                4: { cellWidth: 35 }   // Revenue
            },
            tableWidth: 155
        });

        // Save the PDF
        const timestamp = new Date().toISOString().split('T')[0];
        doc.save(`restaurant-report-${timestamp}.pdf`);
        showToast('Report exported successfully!', 'success');
    } catch (error) {
        console.error('Error generating PDF:', error);
        showToast('Failed to generate PDF report', 'error');
    }
}

function getDateRangeText() {
    const dateRange = document.getElementById('date-range-preset').value;
    const specificDate = document.getElementById('specific-date')?.value;

    switch (dateRange) {
        case 'today':
            return 'Today';
        case '7':
            return 'Last 7 Days';
        case '30':
            return 'Last 30 Days';
        case 'all':
            return 'All Time';
        case 'custom':
            return `Specific Date: ${specificDate}`;
        default:
            return 'Custom Range';
    }
}

function initializeReports() {
    const dateRangePreset = document.getElementById('date-range-preset');
    const customDateInputs = document.getElementById('custom-date-inputs');
    const specificDate = document.getElementById('specific-date');
    const viewBy = document.getElementById('view-by');

    // Add PDF export button listener
    document.getElementById('export-pdf-btn')?.addEventListener('click', generatePDFReport);

    // Set default date for the custom date picker
    specificDate.value = new Date().toISOString().split('T')[0];

    // Event Listeners
    dateRangePreset.addEventListener('change', function () {
        if (this.value === 'custom') {
            customDateInputs.classList.remove('hidden');
        } else {
            customDateInputs.classList.add('hidden');
        }
        updateAllReports();
    });

    specificDate.addEventListener('change', updateAllReports);
    viewBy.addEventListener('change', updateAllReports);

    // Initial load with default "Last 30 Days"
    updateAllReports();
}

// Helper to generate the API query string
function getApiQueryString() {
    const range = document.getElementById('date-range-preset').value;
    const date = document.getElementById('specific-date').value;
    const viewBy = document.getElementById('view-by').value;

    let queryParams = `range=${range}&view_by=${viewBy}`;
    if (range === 'custom') {
        queryParams += `&date=${date}`;
    }
    return queryParams;
}

async function updateAllReports() {
    const queryParams = getApiQueryString();

    try {
        // Fetch the main stats for the cards
        const statsResponse = await fetch(`php_actions/fetch_date_range_stats.php?${queryParams}`);
        if (!statsResponse.ok) throw new Error(`HTTP error! status: ${statsResponse.status}`);

        const statsResult = await statsResponse.json();
        if (statsResult.success) {
            const stats = statsResult.data;
            document.getElementById('total-revenue').textContent = formatCurrency(stats.total_revenue || 0);
            document.getElementById('total-orders').textContent = formatNumber(stats.total_orders || 0);
            document.getElementById('completed-orders').textContent = formatNumber(stats.completed_orders || 0);
            document.getElementById('avg-order-value').textContent = formatCurrency(stats.avg_order_value || 0);
        } else {
            console.error('Failed to fetch stats:', statsResult.error);
            showToast('Failed to load statistics', 'error');
        }

        // Update the charts and tables
        await Promise.all([
            updateRevenueChart(queryParams),
            updateOrderStatusChart(queryParams),
            updateBestSellingItems(queryParams)
        ]);
    } catch (error) {
        console.error('Error updating reports:', error);
        showToast('Failed to update reports', 'error');
    }
}

async function updateRevenueChart(queryParams) {
    try {
        const response = await fetch(`php_actions/fetch_revenue_analytics.php?${queryParams}`);
        const result = await response.json();

        if (!result.success) {
            throw new Error(result.error || 'Failed to fetch revenue data');
        }

        const data = result.data;

        const chartData = {
            labels: data.map(item => item.date),
            datasets: [{
                label: 'Revenue (Paid)',
                data: data.map(item => parseFloat(item.paid_revenue || 0)),
                borderColor: 'rgb(99, 102, 241)',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                fill: true,
                tension: 0.4
            }]
        };

        if (revenueChart) {
            revenueChart.destroy();
        }

        revenueChart = new Chart(document.getElementById('revenue-chart'), {
            type: 'line',
            data: chartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: (context) => `${context.dataset.label}: ${formatCurrency(context.parsed.y)}`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) => formatCurrency(value)
                        }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Error updating revenue chart:', error);
    }
}

async function updateOrderStatusChart(queryParams) {
    try {
        const response = await fetch(`php_actions/fetch_order_status_distribution.php?${queryParams}`);
        const result = await response.json();

        if (!result.success) throw new Error(result.error);
        const data = result.data;

        const statusColors = {
            'completed': 'rgb(34, 197, 94)',
            'pending': 'rgb(234, 179, 8)',
            'preparing': 'rgb(59, 130, 246)',
            'delivering': 'rgb(168, 85, 247)',
            'cancelled': 'rgb(239, 68, 68)'
        };

        const chartData = {
            labels: data.map(item => item.status.charAt(0).toUpperCase() + item.status.slice(1)),
            datasets: [{
                data: data.map(item => item.count),
                backgroundColor: data.map(item => statusColors[item.status.toLowerCase()] || '#cbd5e1'),
                borderWidth: 0
            }]
        };

        if (orderStatusChart) {
            orderStatusChart.destroy();
        }

        orderStatusChart = new Chart(document.getElementById('order-status-chart'), {
            type: 'doughnut',
            data: chartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { position: 'right' },
                    tooltip: {
                        callbacks: {
                            label: (context) => `${context.label}: ${formatNumber(context.parsed)}`
                        }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Error updating order status chart:', error);
    }
}

async function updateBestSellingItems(queryParams) {
    try {
        const response = await fetch(`php_actions/fetch_bestselling_items.php?${queryParams}`);
        const result = await response.json();

        if (!result.success) throw new Error(result.error);
        let data = result.data;

        // Get date range parameters
        const range = document.getElementById('date-range-preset').value;
        const specificDate = document.getElementById('specific-date').value;

        // Calculate date range
        const endDate = new Date();
        let startDate = new Date();

        switch (range) {
            case 'today':
                startDate = new Date();
                startDate.setHours(0, 0, 0, 0);
                break;
            case '7':
                startDate.setDate(endDate.getDate() - 6);
                startDate.setHours(0, 0, 0, 0);
                break;
            case '30':
                startDate.setDate(endDate.getDate() - 29);
                startDate.setHours(0, 0, 0, 0);
                break;
            case 'custom':
                startDate = new Date(specificDate);
                startDate.setHours(0, 0, 0, 0);
                endDate.setTime(startDate.getTime() + 24 * 60 * 60 * 1000);
                break;
            case 'all':
                startDate = new Date(0); // Beginning of time
                break;
        }

        // Data is already filtered and sorted by the SQL query

        const tableBody = document.getElementById('bestselling-items-body');

        if (data.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No data available for the selected period</td></tr>';
            return;
        }

        tableBody.innerHTML = data.map((item, index) => `
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-sm font-bold text-gray-900">#${index + 1}</td>
                <td class="px-6 py-4">
                    <div class="text-sm font-bold text-gray-900">${item.item_name}</div>
                    <div class="text-xs text-gray-500">${item.category_name || 'No Category'}</div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900 text-right">${formatNumber(item.order_count || 0)}</td>
                <td class="px-6 py-4 text-sm text-gray-900 text-right">${formatNumber(item.total_quantity || 0)}</td>
                <td class="px-6 py-4 text-sm text-gray-900 text-right">${formatCurrency(item.total_revenue || 0)}</td>
            </tr>
        `).join('');
    } catch (error) {
        console.error('Error updating best selling items:', error);
    }
}
