document.addEventListener('DOMContentLoaded', function () {
    const notificationBell = document.getElementById('notificationBell');
    const notificationCount = document.getElementById('notificationCount');
    const notificationList = document.getElementById('notificationList');
    const clearNotifications = document.getElementById('clearNotifications');
    if (!notificationBell || !notificationCount || !notificationList) {
        return;
    }
    let unreadCount = 0;
    const receivedReports = new Set();
    const eventSource = new EventSource(
        '/sse/admin-reports.php'
    );
    eventSource.addEventListener('report_created', function (event) {
        try {
            const report = JSON.parse(event.data);
            if (receivedReports.has(report.report_id)) {
                return;
            }
            receivedReports.add(report.report_id);
            const emptyMessage =
                notificationList.querySelector('.empty-notification');
            if (emptyMessage) {
                emptyMessage.remove();
            }
            const item = document.createElement('div');
            item.className = 'notification-item p-2 border-bottom';
            const title = document.createElement('strong');
            title.className = 'd-block small';
            title.textContent = 'Có báo cáo mới từ khách hàng';
            const message = document.createElement('p');
            message.className = 'small text-secondary mb-1';
            message.textContent = report.message;
            const time = document.createElement('small');
            time.className = 'text-muted';
            const eventDate = new Date(
                report.event_time
            );
            time.textContent = eventDate.toLocaleTimeString('vi-VN', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            });
            item.appendChild(title);
            item.appendChild(message);
            item.appendChild(time);
            notificationList.prepend(item);
            unreadCount++;
            notificationCount.textContent = unreadCount;
            notificationCount.classList.remove('d-none');
        } catch (error) {
            console.error('Không thể xử lý báo cáo:', error);
        }
    });
    if (clearNotifications) {
        clearNotifications.addEventListener('click', function () {
            notificationList.replaceChildren();
            const emptyMessage = document.createElement('p');
            emptyMessage.className =
                'empty-notification text-secondary small text-center py-3 mb-0';
            emptyMessage.textContent = 'Chưa có thông báo';
            notificationList.appendChild(emptyMessage);
            unreadCount = 0;
            notificationCount.textContent = '0';
            notificationCount.classList.add('d-none');
        });
    }
    eventSource.onerror = function () {
        console.log('SSE Admin mất kết nối. Trình duyệt sẽ tự kết nối lại.');
    };
});
