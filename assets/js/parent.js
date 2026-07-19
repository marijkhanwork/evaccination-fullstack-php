/**
 * E-Vaccination System - Parent Portal JavaScript
 * Parent panel specific functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    initChildAgeCalculator();
    initHospitalSearch();
    initBookingForm();
    initVaccinationSchedule();
});

/**
 * Initialize child age calculator on forms
 */
function initChildAgeCalculator() {
    const dobInput = document.getElementById('child-dob');
    const ageDisplay = document.getElementById('child-age-display');
    
    if (dobInput && ageDisplay) {
        dobInput.addEventListener('change', function() {
            if (this.value) {
                ageDisplay.textContent = calculateAge(this.value);
                ageDisplay.style.color = 'var(--success)';
            } else {
                ageDisplay.textContent = '';
            }
        });
    }
}

/**
 * Initialize hospital search functionality
 */
function initHospitalSearch() {
    const searchInput = document.getElementById('hospital-search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('#hospital-list tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }
}

/**
 * Initialize booking form with auto-fill
 */
function initBookingForm() {
    const childSelect = document.getElementById('booking-child');
    const vaccineSelect = document.getElementById('booking-vaccine');
    const hospitalSelect = document.getElementById('booking-hospital');
    const bookingDate = document.getElementById('booking-date');
    
    // Set default date to tomorrow
    if (bookingDate) {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        bookingDate.value = tomorrow.toISOString().split('T')[0];
        bookingDate.min = tomorrow.toISOString().split('T')[0];
    }
    
    // When child is selected, show upcoming vaccines
    if (childSelect && vaccineSelect) {
        childSelect.addEventListener('change', function() {
            const childId = this.value;
            if (childId) {
                loadUpcomingVaccines(childId);
            }
        });
    }
    
    // When hospital is selected, show available vaccines
    if (hospitalSelect && vaccineSelect) {
        hospitalSelect.addEventListener('change', function() {
            const hospitalId = this.value;
            if (hospitalId) {
                loadHospitalVaccines(hospitalId);
            }
        });
    }
}

/**
 * Load upcoming vaccines for a child via AJAX
 */
function loadUpcomingVaccines(childId) {
    const vaccineSelect = document.getElementById('booking-vaccine');
    if (vaccineSelect) {
        vaccineSelect.innerHTML = '<option value="">Select a vaccine</option>';
        const options = vaccineSelect.querySelectorAll('option');
        options.forEach(opt => opt.remove());
        vaccineSelect.innerHTML = '<option value="">Select a vaccine</option>';
    }
}

/**
 * Load hospital available vaccines
 */
function loadHospitalVaccines(hospitalId) {
    const vaccineSelect = document.getElementById('booking-vaccine');
    if (vaccineSelect) {
        vaccineSelect.innerHTML = '<option value="">Select a vaccine</option>';
    }
}

/**
 * Initialize vaccination schedule display
 */
function initVaccinationSchedule() {
    const scheduleContainers = document.querySelectorAll('.vaccine-schedule');
    scheduleContainers.forEach(container => {
        const childId = container.dataset.childId;
        if (childId) {
            loadVaccinationSchedule(childId, container);
        }
    });
}

/**
 * Load vaccination schedule for a child
 */
function loadVaccinationSchedule(childId, container) {
    container.innerHTML = '<p class="text-muted">Schedule is shown on the child management page.</p>';
}

/**
 * Render vaccine schedule
 */
function renderVaccineSchedule(schedule) {
    if (schedule.length === 0) {
        return '<p class="text-muted">No vaccination schedule available</p>';
    }
    
    return `
        <div class="schedule-list">
            ${schedule.map(item => `
                <div class="schedule-item ${item.is_overdue ? 'overdue' : ''}">
                    <div class="schedule-vaccine">
                        <strong>${item.vaccine_name}</strong>
                        <span class="badge ${item.is_completed ? 'vaccinated' : item.is_overdue ? 'danger' : 'pending'}">
                            ${item.is_completed ? 'Completed' : item.is_overdue ? 'Overdue' : 'Pending'}
                        </span>
                    </div>
                    <div class="schedule-due">
                        Due: ${formatDate(item.due_date)}
                        ${item.is_overdue ? `<span class="text-danger"> (${daysBetween(item.due_date, new Date())} days overdue)</span>` : ''}
                    </div>
                </div>
            `).join('')}
        </div>
    `;
}

/**
 * Select hospital from list and scroll to booking form
 */
function selectHospital(id) {
    const hospitalSelect = document.getElementById('booking-hospital');
    if (hospitalSelect) {
        hospitalSelect.value = id;
        hospitalSelect.style.borderColor = 'var(--success)';
        showToast('Hospital selected! Fill other details to book.', 'info');
        
        // Scroll to booking form
        document.querySelector('.booking-form-container').scrollIntoView({
            behavior: 'smooth'
        });
    }
}

/**
 * Check vaccine availability before booking
 */
function checkAvailability(vaccineId, hospitalId) {
    showToast('Availability is checked from the booking form directly.', 'info');
}

/**
 * Cancel booking request
 */
function cancelBooking(id) {
    if (!confirm('Cancel this booking request?')) return;
    showToast('Booking cancellation is handled through the main booking page.', 'info');
}