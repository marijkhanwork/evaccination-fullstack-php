/**
 * E-Vaccination System - Hospital Portal JavaScript
 * Hospital panel specific functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    initAppointmentManagement();
    initInventoryManagement();
    initTodaySchedule();
});

/**
 * Initialize appointment management
 */
function initAppointmentManagement() {
    // Status update buttons
    document.querySelectorAll('.update-status-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const status = this.dataset.status;
            updateAppointmentStatus(id, status);
        });
    });

    // Filter appointments
    const filter = document.getElementById('appointment-filter');
    if (filter) {
        filter.addEventListener('change', function() {
            window.location.href = `?filter=${this.value}`;
        });
    }

    // Search appointments
    const search = document.getElementById('appointment-search');
    if (search) {
        search.addEventListener('input', function() {
            filterAppointments(this.value);
        });
    }
}

/**
 * Update appointment status
 */
function updateAppointmentStatus(id, status) {
    if (!confirm(`Mark this appointment as "${status}"?`)) return;
    
    const formData = new FormData();
    formData.append('booking_id', id);
    formData.append('status', status);
    formData.append('update_status', '1');
    
    fetch('appointments.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(() => {
        showToast(`Appointment marked as ${status}!`, status === 'vaccinated' ? 'success' : 'warning');
        setTimeout(() => location.reload(), 1000);
    })
    .catch(() => showToast('Error updating appointment', 'error'));
}

/**
 * Filter appointments by search
 */
function filterAppointments(query) {
    const rows = document.querySelectorAll('#appointment-table tbody tr');
    const q = query.toLowerCase().trim();
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
    });
}

/**
 * Initialize inventory management
 */
function initInventoryManagement() {
    // Stock quantity update
    document.querySelectorAll('.stock-input').forEach(input => {
        input.addEventListener('change', function() {
            const form = this.closest('form');
            if (form) {
                form.submit();
            }
        });
    });

    // Bulk update
    const bulkForm = document.getElementById('bulk-inventory-form');
    if (bulkForm) {
        bulkForm.addEventListener('submit', function(e) {
            e.preventDefault();
            updateBulkInventory(this);
        });
    }

    // Auto-refresh stock status
    const refreshBtn = document.getElementById('refresh-stock');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            showToast('Refreshing inventory...', 'info');
            setTimeout(() => location.reload(), 1000);
        });
    }
}

/**
 * Update bulk inventory
 */
function updateBulkInventory(form) {
    const formData = new FormData(form);
    
    fetch('inventory_bulk.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Inventory updated successfully!', 'success');
            location.reload();
        } else {
            showToast('Error updating inventory: ' + data.message, 'error');
        }
    })
    .catch(() => showToast('Error updating inventory', 'error'));
}

/**
 * Initialize today's schedule
 */
function initTodaySchedule() {
    const scheduleContainer = document.getElementById('today-schedule');
    if (scheduleContainer) {
        autoRefreshSchedule();
        setInterval(autoRefreshSchedule, 60000); // Refresh every minute
    }
}

/**
 * Auto-refresh today's schedule
 */
function autoRefreshSchedule() {
    const scheduleContainer = document.getElementById('today-schedule');
    if (!scheduleContainer) return;
    if (scheduleContainer.dataset.loaded === 'true') return;
    scheduleContainer.dataset.loaded = 'true';
}

/**
 * Render today's schedule
 */
function renderTodaySchedule(schedule) {
    if (schedule.length === 0) {
        return '<div class="alert alert-info">No appointments scheduled for today.</div>';
    }
    
    return `
        <div class="today-schedule-list">
            ${schedule.map(item => `
                <div class="schedule-item">
                    <div class="schedule-time">${item.time_slot}</div>
                    <div class="schedule-info">
                        <div class="schedule-child">
                            <strong>${item.child_name}</strong>
                            <span class="badge info">${item.vaccine_name}</span>
                        </div>
                        <div class="schedule-parent">
                            Parent: ${item.parent_name}
                            <span class="schedule-contact">${item.parent_contact}</span>
                        </div>
                    </div>
                    <div class="schedule-actions">
                        <button class="btn btn-success btn-sm" onclick="updateAppointmentStatus(${item.id}, 'vaccinated')">
                            <svg viewBox="0 0 24 24" style="width:0.9rem;height:0.9rem;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><path d="M20 6 9 17l-5-5"/></svg> Vaccinated
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="updateAppointmentStatus(${item.id}, 'not-vaccinated')">
                            <svg viewBox="0 0 24 24" style="width:0.9rem;height:0.9rem;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><path d="M6 6l12 12"/><path d="M18 6 6 18"/></svg> Missed
                        </button>
                    </div>
                </div>
            `).join('')}
        </div>
    `;
}

/**
 * Toggle vaccine stock status
 */
function toggleVaccineStock(vaccineId) {
    if (!confirm('Toggle vaccine stock status?')) return;
    
    const formData = new FormData();
    formData.append('vaccine_id', vaccineId);
    formData.append('toggle_stock', '1');
    
    fetch('inventory.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(() => {
        showToast('Vaccine stock toggled!', 'success');
        location.reload();
    })
    .catch(() => showToast('Error toggling stock', 'error'));
}

/**
 * Print today's schedule
 */
function printSchedule() {
    const schedule = document.getElementById('today-schedule');
    if (schedule) {
        printElement('today-schedule');
    }
}

/**
 * Export appointments to CSV
 */
function exportAppointments() {
    exportCSV('appointment-table', 'appointments_export.csv');
}

/**
 * Mark patient as arrived (check-in)
 */
function markArrived(id) {
    showToast('Patient check-in is handled from the appointment buttons on the page.', 'info');
}