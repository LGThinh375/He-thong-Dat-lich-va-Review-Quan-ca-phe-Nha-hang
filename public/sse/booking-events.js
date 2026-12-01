document.addEventListener('DOMContentLoaded', function () {
    // 1. Kết nối SSE
    const eventSource = new EventSource('/sse/bookings.php');
    // Các thành phần giao diện
    const notificationCount =
        document.getElementById('notificationCount');
    const notificationList =
        document.getElementById('notificationList');
    const bookingTableBody =
        document.getElementById('booking-table-body');
    const clearButton =
        document.getElementById('clearNotifications');
    let unreadCount = 0;
    // 2. Cập nhật số thông báo trên chuông
    function updateNotificationCount() {
        if (!notificationCount) return;
        notificationCount.textContent = unreadCount;
        if (unreadCount > 0) {
            notificationCount.classList.remove('d-none');
        } else {
            notificationCount.classList.add('d-none');
        }
    }
    // 3. Thêm thông báo vào danh sách
    function addNotification(booking) {
        if (!notificationList) return;
        const emptyMessage =
            notificationList.querySelector('.empty-notification');
        if (emptyMessage) {
            emptyMessage.remove();
        }
        const item = document.createElement('div');
        item.className = 'dropdown-item-text border-bottom py-2';
        const title = document.createElement('strong');
        title.className = 'd-block text-success';
        if (booking.type === 'cancel_requested') {
            title.className = 'd-block text-danger';
            title.textContent = 'Khách hàng yêu cầu hủy đặt bàn';
        } else {
            title.className = 'd-block text-success';
            title.textContent = 'Có đặt bàn mới';
        }
        const content = document.createElement('p');
        content.className = 'small mb-1 text-wrap';
        content.textContent =
            booking.customer_name +
            ' vừa đặt bàn tại ' +
            booking.restaurant_name +
            ' (' + booking.party_size + ' người).';
        const time = document.createElement('small');
        time.className = 'text-secondary';
        time.textContent = new Date().toLocaleTimeString('vi-VN', {
            hour: '2-digit',
            minute: '2-digit'
        });
        item.append(title, content, time);
        notificationList.prepend(item);
    }
    // 4. Thêm booking mới vào bảng
    function addBookingToTable(booking) {
        // Tìm bảng booking trên trang hiện tại.
        const tableBody = document.querySelector('[data-booking-table]');
        // Trang hiện tại không có bảng booking thì bỏ qua.
        if (!tableBody) return;
        const view = tableBody.dataset.bookingView;
        // Kiểm tra booking đã tồn tại chưa.
        const existingRow = tableBody.querySelector(
            `[data-booking-id="${booking.id}"]`
        );
        if (existingRow) return;
        // Xóa dòng thông báo bảng trống nếu có.
        const emptyRow = document.getElementById('empty-booking-row');
        if (emptyRow) emptyRow.remove();
        const row = document.createElement('tr');
        row.dataset.bookingId = booking.id;

        // Hàm tạo ô dữ liệu.
        function createCell(value, className = '') {
            const cell = document.createElement('td');
            cell.textContent = value ?? '';
            if (className) cell.className = className;
            return cell;
        }
        // Định dạng ngày giờ.
        function formatBookingTime(value) {
            if (!value) return '';
            const match = value.match(
                /^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/
            );
            if (!match) return value;
            return `${match[3]}/${match[2]}/${match[1]} ${match[4]}:${match[5]}`;
        }
        const status = booking.booking_status || 'pending';

        const statusLabels = {
            pending: 'Chờ xác nhận',
            confirmed: 'Đã xác nhận',
            rejected: 'Đã từ chối',
            cancelled: 'Đã hủy',
            completed: 'Hoàn thành'
        };

        const statusClasses = {
            pending: 'bg-warning text-dark',
            confirmed: 'bg-success',
            rejected: 'bg-danger',
            cancelled: 'bg-secondary',
            completed: 'bg-primary'
        };

        // Cột khách hàng.
        const customerCell = document.createElement('td');

        const customerName = document.createElement('div');
        customerName.className = 'fw-semibold';
        customerName.textContent = booking.customer_name || 'Không rõ';

        customerCell.appendChild(customerName);

        // Cột nhà hàng.
        const restaurantCell = createCell(booking.restaurant_name);

        // Cột ngày giờ.
        const timeCell = createCell(
            formatBookingTime(booking.booking_time),
            'text-nowrap'
        );
        // Cột số khách.
        const partyCell = createCell(`${booking.party_size || 0} người`);
        // Cột trạng thái.
        const statusCell = document.createElement('td');
        const badge = document.createElement('span');
        badge.className =
            `badge ${statusClasses[status] || 'bg-secondary'}`;
        badge.textContent = statusLabels[status] || status;
        statusCell.appendChild(badge);
        if (view === 'owner') {
            // Chỉ trang Owner có cột ghi chú.
            const noteCell = createCell(booking.note || 'Không có');
            noteCell.style.maxWidth = '200px';
            // Chỉ trang Owner có nút thao tác.
            const actionCell = document.createElement('td');
            if (status === 'pending') {
                const container = document.createElement('div');
                container.className = 'd-flex gap-2 flex-wrap';
                const csrfToken = tableBody.dataset.csrfToken;
                function createActionForm(newStatus, label, buttonClass, iconClass) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/owner/bookings/status';
                    const fields = {
                        csrf_token: csrfToken,
                        booking_id: booking.id,
                        booking_status: newStatus
                    };

                    Object.entries(fields).forEach(([name, value]) => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = name;
                        input.value = value ?? '';
                        form.appendChild(input);
                    });
                    const button = document.createElement('button');
                    button.type = 'submit';
                    button.className = `btn ${buttonClass} btn-sm`;
                    const icon = document.createElement('i');
                    icon.className = `${iconClass} me-1`;
                    button.append(icon, document.createTextNode(label));
                    form.appendChild(button);
                    form.addEventListener('submit', function (event) {
                        if (!confirm(
                            newStatus === 'confirmed'
                                ? 'Bạn có chắc chắn muốn xác nhận lượt đặt bàn này?'
                                : 'Bạn có chắc chắn muốn từ chối lượt đặt bàn này?'
                        )) {
                            event.preventDefault();
                        }
                    });
                    return form;
                }
                container.append(
                    createActionForm(
                        'confirmed',
                        'Xác nhận',
                        'btn-success',
                        'fa-solid fa-check'
                    ),
                    createActionForm(
                        'rejected',
                        'Từ chối',
                        'btn-danger',
                        'fa-solid fa-xmark'
                    )
                );
                actionCell.appendChild(container);
            } else {
                actionCell.textContent = 'Đã xử lý';
            }
            // Owner: 7 cột.
            row.append(
                customerCell,
                restaurantCell,
                timeCell,
                partyCell,
                noteCell,
                statusCell,
                actionCell
            );
        } else if (view === 'dashboard') {
            // Dashboard: chỉ có 5 cột, không có thao tác.
            row.append(
                customerCell,
                restaurantCell,
                timeCell,
                partyCell,
                statusCell
            );
        } else {
            return;
        }
        tableBody.prepend(row);
    }
    // 5. Nhận sự kiện booking mới từ PHP
    eventSource.addEventListener('booking_created', function (event) {
        try {
            const booking = JSON.parse(event.data);
            console.log('Có booking mới:', booking);
            // Tăng số lượng chưa đọc
            unreadCount++;
            updateNotificationCount();
            // Thêm vào danh sách thông báo
            addNotification(booking);
            // Cập nhật bảng booking
            addBookingToTable(booking);
        } catch (error) {
            console.error('Không thể xử lý dữ liệu SSE:', error);
        }
    });
    // Nhận thông báo khi Customer yêu cầu hủy đặt bàn.
    eventSource.addEventListener(
        'booking_cancel_requested',
        function (event) {
            try {
                const booking = JSON.parse(event.data);
                console.log('Customer yêu cầu hủy:', booking);
                unreadCount++;
                updateNotificationCount();
                addNotification({
                    ...booking,
                    type: 'cancel_requested'
                });

            } catch (error) {
                console.error(
                    'Không thể xử lý yêu cầu hủy:',
                    error
                );
            }
        }
    );
    // 8. Xóa danh sách thông báo
    if (clearButton) {
        clearButton.addEventListener('click', function () {
            if (!notificationList) return;
            notificationList.innerHTML = '';
            const emptyMessage = document.createElement('p');
            emptyMessage.className =
                'empty-notification text-secondary small text-center py-3 mb-0';
            emptyMessage.textContent = 'Chưa có thông báo';
            notificationList.appendChild(emptyMessage);
            unreadCount = 0;
            updateNotificationCount();
        });
    }
});