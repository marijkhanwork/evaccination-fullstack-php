/**
 * E-Vaccination System - Admin Portal JavaScript
 * Admin panel specific functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize admin specific features
    initAdminCharts();
    initAdminFilters();
    initBulkActions();
});

/**
 * Initialize admin dashboard charts (simple statistics)
 */
function initAdminCharts() {
    const chartContainers = document.querySelectorAll('.stats-chart');
    chartContainers.forEach(container => {
        const data = JSON.parse(container.dataset.chart || '[]');
        if (data.length > 0) {
            renderSimpleChart(container, data);
        }
    });
}

/**
 * Render simple bar chart
 */
function renderSimpleChart(container, data) {
    const max = Math.max(...data);
    container.innerHTML = `
        <div style="display:flex; align-items:flex-end; height:150px; gap:10px; padding:10px 0;">
            ${data.map((value, index) => `
                <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:4px;">
                    <div style="width:100%; background:var(--primary-gradient); border-radius:4px 4px 0 0; height:${(value/max)*100}%; min-height:4px; transition:height 0.5s ease;"></div>
                    <span style="font-size:0.65rem; color:var(--text-muted);">${index + 1}</span>
                </div>
            `).join('')}
        </div>
    `;
}

/**
 * Initialize admin filters
 */
function initAdminFilters() {
    // Date filter for reports
    const dateFilter = document.getElementById('report-date-filter');
    if (dateFilter) {
        dateFilter.addEventListener('change', function() {
            filterTableByDate(this.value);
        });
    }

    // Status filter for bookings
    const statusFilter = document.getElementById('booking-status-filter');
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            filterTableByStatus(this.value);
        });
    }

    // Search filter
    const searchInput = document.getElementById('table-search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterTableBySearch(this.value);
        });
    }
}

/**
 * Filter table by date
 */
function filterTableByDate(date) {
    const rows = document.querySelectorAll('#report-table tbody tr');
    rows.forEach(row => {
        const rowDate = row.dataset.date;
        if (date === 'all' || rowDate === date) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

/**
 * Filter table by status
 */
function filterTableByStatus(status) {
    const rows = document.querySelectorAll('#bookings-table tbody tr');
    rows.forEach(row => {
        const rowStatus = row.dataset.status;
        if (status === 'all' || rowStatus === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

/**
 * Filter table by search query
 */
function filterTableBySearch(query) {
    const rows = document.querySelectorAll('.searchable-table tbody tr');
    const q = query.toLowerCase().trim();
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
    });
}

/**
 * Initialize bulk actions
 */
function initBulkActions() {
    // Select all checkbox
    const selectAll = document.getElementById('select-all');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            document.querySelectorAll('.select-item').forEach(cb => {
                cb.checked = this.checked;
            });
            updateBulkActions();
        });
    }

    // Individual checkboxes
    document.querySelectorAll('.select-item').forEach(cb => {
        cb.addEventListener('change', updateBulkActions);
    });
}

/**
 * Update bulk actions based on selected items
 */
function updateBulkActions() {
    const selected = document.querySelectorAll('.select-item:checked');
    const count = selected.length;
    const bulkActions = document.getElementById('bulk-actions');
    
    if (bulkActions) {
        if (count > 0) {
            bulkActions.style.display = 'flex';
            bulkActions.querySelector('.selected-count').textContent = `${count} selected`;
        } else {
            bulkActions.style.display = 'none';
        }
    }
}

/**
 * Handle bulk delete
 */
function bulkDelete() {
    const selected = document.querySelectorAll('.select-item:checked');
    if (selected.length === 0) {
        showToast('No items selected', 'warning');
        return;
    }
    
    if (!confirm(`Delete ${selected.length} selected item(s)?`)) return;
    
    const ids = Array.from(selected).map(cb => cb.value);
    const form = document.getElementById('bulk-form');
    if (form) {
        document.getElementById('bulk-ids').value = ids.join(',');
        document.getElementById('bulk-action').value = 'delete';
        form.submit();
    }
}

/**
 * Handle bulk status update
 */
function bulkUpdateStatus(status) {
    const selected = document.querySelectorAll('.select-item:checked');
    if (selected.length === 0) {
        showToast('No items selected', 'warning');
        return;
    }
    
    if (!confirm(`Update ${selected.length} selected item(s) to ${status}?`)) return;
    
    const ids = Array.from(selected).map(cb => cb.value);
    const form = document.getElementById('bulk-form');
    if (form) {
        document.getElementById('bulk-ids').value = ids.join(',');
        document.getElementById('bulk-action').value = 'update_status';
        document.getElementById('bulk-status').value = status;
        form.submit();
    }
}

/**
 * Toggle vaccine availability
 */
function toggleVaccineStatus(id) {
    if (!confirm('Toggle vaccine availability status?')) return;
    showToast('This action is handled through the main form on the page.', 'info');
}

/**
 * Toggle hospital vaccine availability
 */
function toggleHospitalVaccine(hospitalId, vaccineId) {
    showToast('This action is handled through the main form on the page.', 'info');
}

/**
 * Quick approve booking from dashboard
 */
function quickApproveBooking(id) {
    if (!confirm('Approve this booking request?')) return;
    
    fetch(`approve_booking.php?id=${id}`)
        .then(() => {
            showToast('Booking approved!', 'success');
            location.reload();
        })
        .catch(() => showToast('Error approving booking', 'error'));
}

/**
 * Quick reject booking from dashboard
 */
function quickRejectBooking(id) {
    if (!confirm('Reject this booking request?')) return;
    
    const reason = prompt('Enter rejection reason (optional):');
    fetch(`reject_booking.php?id=${id}&reason=${encodeURIComponent(reason)}`)
        .then(() => {
            showToast('Booking rejected!', 'warning');
            location.reload();
        })
        .catch(() => showToast('Error rejecting booking', 'error'));
}