/**
 * E-Vaccination System - Dashboard JavaScript
 * Dashboard specific functionality for all roles
 */

document.addEventListener('DOMContentLoaded', function() {
    initDashboardCharts();
    initQuickActions();
    initNotifications();
    initActivityLog();
});

/**
 * Initialize dashboard charts
 */
function initDashboardCharts() {
    // Find all chart containers
    const chartContainers = document.querySelectorAll('.dashboard-chart');
    chartContainers.forEach(container => {
        const type = container.dataset.type || 'bar';
        const data = JSON.parse(container.dataset.data || '[]');
        const labels = JSON.parse(container.dataset.labels || '[]');
        
        if (data.length > 0) {
            renderChart(container, type, data, labels);
        }
    });
}

/**
 * Render chart based on type
 */
function renderChart(container, type, data, labels) {
    const max = Math.max(...data, 1);
    
    if (type === 'bar') {
        container.innerHTML = `
            <div class="chart-bar-container">
                ${data.map((value, index) => `
                    <div class="chart-bar-wrapper">
                        <div class="chart-bar" style="height: ${(value/max)*100}%;">
                            <span class="chart-value">${value}</span>
                        </div>
                        <span class="chart-label">${labels[index] || index + 1}</span>
                    </div>
                `).join('')}
            </div>
        `;
    } else if (type === 'donut') {
        const total = data.reduce((a, b) => a + b, 0);
        let startAngle = 0;
        
        container.innerHTML = `
            <div class="chart-donut-container">
                <svg viewBox="0 0 100 100" class="chart-donut">
                    ${data.map((value, index) => {
                        const percentage = total > 0 ? (value / total) * 100 : 0;
                        const angle = (percentage / 100) * 360;
                        const endAngle = startAngle + angle;
                        
                        // Calculate SVG arc path
                        const startRad = (startAngle - 90) * Math.PI / 180;
                        const endRad = (endAngle - 90) * Math.PI / 180;
                        const x1 = 50 + 40 * Math.cos(startRad);
                        const y1 = 50 + 40 * Math.sin(startRad);
                        const x2 = 50 + 40 * Math.cos(endRad);
                        const y2 = 50 + 40 * Math.sin(endRad);
                        const largeArc = angle > 180 ? 1 : 0;
                        
                        const path = `
                            <path d="M50 50 L${x1} ${y1} A40 40 0 ${largeArc} 1 ${x2} ${y2} Z"
                                  fill="${getColor(index)}" />
                        `;
                        
                        startAngle = endAngle;
                        return path;
                    }).join('')}
                    <circle cx="50" cy="50" r="25" fill="#fff" />
                </svg>
                <div class="chart-donut-center">
                    <span class="chart-total">${total}</span>
                    <span class="chart-total-label">Total</span>
                </div>
            </div>
        `;
    }
}

/**
 * Get color for chart
 */
function getColor(index) {
    const colors = [
        '#4f46e5', '#06b6d4', '#10b981', '#f59e0b', 
        '#ef4444', '#8b5cf6', '#ec4899', '#14b8a6'
    ];
    return colors[index % colors.length];
}

/**
 * Initialize quick actions
 */
function initQuickActions() {
    const quickActions = document.querySelectorAll('.quick-action');
    quickActions.forEach(action => {
        action.addEventListener('click', function(e) {
            const url = this.dataset.url;
            const confirmMsg = this.dataset.confirm;
            
            if (confirmMsg && !confirm(confirmMsg)) {
                e.preventDefault();
                return;
            }
            
            if (url) {
                window.location.href = url;
            }
        });
    });
}

/**
 * Initialize notifications
 */
function initNotifications() {
    // Notification bell click
    const bell = document.getElementById('notification-bell');
    const dropdown = document.getElementById('notification-dropdown');
    
    if (bell && dropdown) {
        bell.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.toggle('active');
            if (dropdown.classList.contains('active')) {
                loadNotifications();
            }
        });
        
        document.addEventListener('click', function() {
            dropdown.classList.remove('active');
        });
    }
    
    // Mark all as read
    const markAllBtn = document.getElementById('mark-all-read');
    if (markAllBtn) {
        markAllBtn.addEventListener('click', function() {
            markAllNotificationsRead();
        });
    }
}

/**
 * Load notifications
 */
function loadNotifications() {
    const container = document.getElementById('notification-list');
    if (!container) return;
    
    API.get('get_notifications')
        .then(data => {
            if (data.notifications) {
                container.innerHTML = data.notifications.map(n => `
                    <div class="notification-item ${n.is_read ? 'read' : 'unread'}" data-id="${n.id}">
                        <div class="notification-icon">${n.icon || '<svg viewBox="0 0 24 24"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><polyline points="22 6 12 13 2 6"/></svg>'}</div>
                        <div class="notification-content">
                            <div class="notification-title">${n.title}</div>
                            <div class="notification-message">${n.message}</div>
                            <div class="notification-time">${n.created_at}</div>
                        </div>
                        ${!n.is_read ? `<button class="notification-mark-read" onclick="markNotificationRead(${n.id})"><svg viewBox="0 0 24 24" style="width:0.9rem;height:0.9rem;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><path d="M20 6 9 17l-5-5"/></svg></button>` : ''}
                    </div>
                `).join('');
                
                // Update badge count
                const unread = data.notifications.filter(n => !n.is_read).length;
                const badge = document.getElementById('notification-badge');
                if (badge) {
                    badge.textContent = unread > 0 ? unread : '';
                    badge.style.display = unread > 0 ? 'flex' : 'none';
                }
            }
        })
        .catch(() => {});
}

/**
 * Mark notification as read
 */
function markNotificationRead(id) {
    API.post('mark_notification_read', { notification_id: id })
        .then(() => {
            loadNotifications();
        })
        .catch(() => {});
}

/**
 * Mark all notifications as read
 */
function markAllNotificationsRead() {
    API.post('mark_all_notifications_read')
        .then(() => {
            loadNotifications();
            showToast('All notifications marked as read', 'success');
        })
        .catch(() => {});
}

/**
 * Initialize activity log
 */
function initActivityLog() {
    const logContainer = document.getElementById('activity-log');
    if (!logContainer) return;
    
    const refreshBtn = document.getElementById('refresh-log');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            loadActivityLog();
        });
    }
    
    loadActivityLog();
}

/**
 * Load activity log
 */
function loadActivityLog() {
    const container = document.getElementById('activity-log');
    if (!container) return;
    
    API.get('get_activity_log')
        .then(data => {
            if (data.logs) {
                container.innerHTML = data.logs.map(log => `
                    <div class="activity-item">
                        <div class="activity-time">${log.time}</div>
                        <div class="activity-icon">${log.icon || '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l2 2"/></svg>'}</div>
                        <div class="activity-content">
                            <div class="activity-user">${log.user}</div>
                            <div class="activity-action">${log.action}</div>
                        </div>
                    </div>
                `).join('');
            }
        })
        .catch(() => {});
}

/**
 * Auto-refresh dashboard data
 */
function autoRefreshDashboard() {
    const dashboard = document.querySelector('.dashboard-container');
    if (!dashboard) return;
    
    const refreshInterval = parseInt(dashboard.dataset.refresh || '30000');
    if (refreshInterval > 0) {
        setInterval(() => {
            // Refresh stats
            const statsContainer = document.querySelector('.stats-grid');
            if (statsContainer) {
                refreshStats();
            }
        }, refreshInterval);
    }
}

/**
 * Refresh dashboard stats
 */
function refreshStats() {
    const role = document.querySelector('.dashboard-container')?.dataset.role || 'admin';
    
    API.get('get_dashboard_stats', { role: role })
        .then(data => {
            if (data.stats) {
                document.querySelectorAll('.stat-value').forEach(el => {
                    const key = el.dataset.statKey;
                    if (key && data.stats[key] !== undefined) {
                        el.textContent = data.stats[key];
                    }
                });
            }
        })
        .catch(() => {});
}