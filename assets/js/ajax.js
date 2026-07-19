/**
 * E-Vaccination System - AJAX Functions
 * All AJAX requests for dynamic content loading
 */

const API = {
    /**
     * Base URL for AJAX requests
     */
    baseUrl: 'ajax.php',
    
    /**
     * Make a GET request
     */
    get: function(endpoint, params = {}) {
        const url = new URL(this.baseUrl, window.location.origin);
        url.searchParams.append('action', endpoint);
        for (const [key, value] of Object.entries(params)) {
            url.searchParams.append(key, value);
        }
        
        return fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(response => response.json());
    },
    
    /**
     * Make a POST request
     */
    post: function(endpoint, data = {}) {
        const formData = new FormData();
        formData.append('action', endpoint);
        for (const [key, value] of Object.entries(data)) {
            formData.append(key, value);
        }
        
        return fetch(this.baseUrl, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        }).then(response => response.json());
    }
};

/**
 * Load vaccines for a child
 */
function loadChildVaccines(childId) {
    return API.get('get_child_vaccines', { child_id: childId });
}

/**
 * Load hospital details
 */
function loadHospitalDetails(hospitalId) {
    return API.get('get_hospital_details', { hospital_id: hospitalId });
}

/**
 * Load booking details
 */
function loadBookingDetails(bookingId) {
    return API.get('get_booking_details', { booking_id: bookingId });
}

/**
 * Check vaccine availability
 */
function checkVaccineAvailability(vaccineId, hospitalId) {
    return API.get('check_availability', {
        vaccine_id: vaccineId,
        hospital_id: hospitalId
    });
}

/**
 * Get upcoming vaccinations
 */
function getUpcomingVaccinations(childId) {
    return API.get('get_upcoming_vaccinations', { child_id: childId });
}

/**
 * Get vaccination history
 */
function getVaccinationHistory(childId) {
    return API.get('get_vaccination_history', { child_id: childId });
}

/**
 * Get notifications
 */
function getNotifications(userId) {
    return API.get('get_notifications', { user_id: userId });
}

/**
 * Mark notification as read
 */
function markNotificationRead(notificationId) {
    return API.post('mark_notification_read', { notification_id: notificationId });
}

/**
 * Get dashboard stats
 */
function getDashboardStats(role) {
    return API.get('get_dashboard_stats', { role: role });
}

/**
 * Get report data
 */
function getReportData(params) {
    return API.get('get_report_data', params);
}