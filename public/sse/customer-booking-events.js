document.addEventListener('DOMContentLoaded', function () {
    const notificationBell = document.getElementById('notificationBell');
    const notificationCount = document.getElementById('notificationCount');
    const notificationList = document.getElementById('notificationList');
    const clearNotifications = document.getElementById('clearNotifications');
    // Kiểm tra giao diện có đầy đủ thành phần thông báo không.
    if (
        !notificationBell ||
        !notificationCount ||
        !notificationList
    ) {
        return;
    }
    let unreadCount = 0;
    // Tránh thêm thông báo trùng cho cùng một lượt đặt bàn.
    const receivedNotifications = new Set();
    // Tạo kết nối SSE đến server.
    const eventSource = new EventSource('/sse/customer-bookings.php');
    // Nhận thông báo khi Owner xác nhận hoặc từ chối đặt bàn.
    eventSource.addEventListener('booking_status_updated', function (event) {
        try {
            const booking = JSON.parse(event.data);
            // Tìm dòng đặt bàn tương ứng trong bảng lịch sử.
            const bookingRow = document.querySelector(
                `[data-booking-id="${booking.booking_id}"]`
            );
            if (bookingRow) {
                const statusElement = bookingRow.querySelector(
                    '[data-booking-status]'
                );
                if (statusElement) {
                    // Xóa class trạng thái cũ.
                    statusElement.classList.remove(
                        'bg-warning',
                        'text-dark',
                        'bg-success',
                        'bg-danger',
                        'bg-secondary'
                    );
                    // Cập nhật trạng thái mới.
                    if (booking.status === 'confirmed') {
                        statusElement.textContent = 'Đã xác nhận';
                        statusElement.classList.add('bg-success');
                    } else if (booking.status === 'rejected') {
                        statusElement.textContent = 'Đã từ chối';
                        statusElement.classList.add('bg-danger');
                        // Không cho Customer hủy lượt đặt bàn đã bị từ chối.
                        const cancelForm = bookingRow.querySelector(
                            'form[action="/booking/cancel"]'
                        );
                        if (cancelForm) {
                            const actionCell = cancelForm.closest('td');
                            actionCell.textContent = '—';
                            actionCell.classList.add('text-secondary', 'small');
                        }
                    }
                    else if (booking.status === 'cancelled') {
                        statusElement.textContent = 'Đã hủy';
                        statusElement.classList.add('bg-secondary');

                        const cancelForm = bookingRow.querySelector(
                            'form[action="/booking/cancel"]'
                        );

                        if (cancelForm) {
                            const actionCell = cancelForm.closest('td');
                            actionCell.textContent = '—';
                            actionCell.classList.add('text-secondary', 'small');
                        }
                    }
                }
            }
            const notificationKey =  booking.booking_id + '-' + booking.event_type;
            if (receivedNotifications.has(notificationKey)) {
                return;
            }
            receivedNotifications.add(notificationKey);
            // Xóa nội dung "Chưa có thông báo".
            const emptyMessage =
                notificationList.querySelector('.empty-notification');
            if (emptyMessage) {
                emptyMessage.remove();
            }
            // Tạo phần tử thông báo.
            const item = document.createElement('div');
            item.className = 'notification-item p-2 border-bottom';
            const title = document.createElement('strong');
            title.className = 'd-block small';
            switch (booking.event_type) {
                case 'cancel_approved':
                    title.textContent = 'Yêu cầu hủy đã được chấp nhận';
                    break;
                case 'cancel_rejected':
                    title.textContent = 'Yêu cầu hủy đã bị từ chối';
                    break;
                case 'booking_confirmed':
                    title.textContent = 'Đặt bàn đã được xác nhận';
                    break;
                case 'booking_rejected':
                    title.textContent = 'Đặt bàn bị từ chối';
                    break;
                default:
                    title.textContent = 'Cập nhật đặt bàn';
            }
            const message = document.createElement('p');
            message.className = 'small text-secondary mb-1';
            message.textContent = booking.message;
            const time = document.createElement('small');
            time.className = 'text-muted';
            time.textContent = new Date().toLocaleTimeString('vi-VN', {
                hour: '2-digit',
                minute: '2-digit'
            });
            item.appendChild(title);
            item.appendChild(message);
            item.appendChild(time);
            // Đưa thông báo mới nhất lên đầu danh sách.
            notificationList.prepend(item);
            // Tăng số thông báo chưa đọc.
            unreadCount++;
            notificationCount.textContent = unreadCount;
            notificationCount.classList.remove('d-none');
        } catch (error) {
            console.error('Không thể xử lý thông báo:', error);
        }
    });
    // Xóa danh sách thông báo trên giao diện.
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
        console.log('SSE Customer mất kết nối. Trình duyệt sẽ tự kết nối lại.');
    };
});
