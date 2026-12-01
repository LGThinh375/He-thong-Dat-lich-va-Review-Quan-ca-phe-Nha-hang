BEGIN;

-- 1) Cap nhat 3 quan cafe tai moi tinh/thanh. Khong thay doi ID, menu, anh, danh gia hay dat ban.
WITH owner AS (
  SELECT id FROM users WHERE LOWER(email)=LOWER('owner.demo@chamvi.vn')
),
ranked_cafes AS (
  SELECT r.id, r.area, ROW_NUMBER() OVER (PARTITION BY r.area ORDER BY r.id) AS cafe_no
  FROM restaurants r JOIN owner o ON o.id=r.owner_id
  WHERE r.restaurant_type='cafe'
),
desired AS (
  SELECT * FROM (VALUES
    ('Hà Nội', 1, 'Trạm Tĩnh - Hà Nội', 'Không gian yên tĩnh, tối ưu hóa cho sự tập trung và sáng tạo với hệ thống bàn ghế chuẩn nhân công học, ổ cắm điện tích hợp tại mỗi vị trí và Wi-Fi tốc độ cao. Kết hợp cùng menu thức uống tỉnh táo và ánh sáng đạt chuẩn, quán là môi trường làm việc lý tưởng cho các freelancer, người đi làm và học sinh, sinh viên cần hoàn thành dự án hiệu quả.', '00:00', '24:00'),
    ('Hà Nội', 2, 'Mây Hiên - Hà Nội', 'Không gian được thiết kế mở, ngập tràn ánh sáng tự nhiên và cây xanh, mang lại cảm giác bình yên ngay từ bước chân đầu tiên. Tại đây, chúng tôi chú trọng vào những tách cà phê nguyên bản được pha chế tỉ mỉ, giúp bạn gác lại những âu lo thường nhật để thong thả nhâm nhi hương vị đậm đà và thoải mái sẻ chia những câu chuyện đời thường cùng bạn bè.', '07:00', '23:30'),
    ('Hà Nội', 3, 'Chạm Hẹn - Hà Nội', 'Mang phong cách ấm cúng, riêng tư với ánh sáng dịu nhẹ và giai điệu Acoustic êm dịu, đây là điểm đến lý tưởng cho những buổi gặp gỡ lãng mạn. Mỗi góc ngồi đều được sắp xếp tinh tế nhằm tạo ra sự thoải mái tuyệt đối, giúp hai tâm hồn dễ dàng kết nối, lắng nghe và ghi dấu những khoảnh khắc ngọt ngào bên nhau.', '08:00', '23:00'),
    ('TP. Hồ Chí Minh', 1, 'Góc Tập Trung - TP. Hồ Chí Minh', 'Không gian yên tĩnh, tối ưu hóa cho sự tập trung và sáng tạo với hệ thống bàn ghế chuẩn nhân công học, ổ cắm điện tích hợp tại mỗi vị trí và Wi-Fi tốc độ cao. Kết hợp cùng menu thức uống tỉnh táo và ánh sáng đạt chuẩn, quán là môi trường làm việc lý tưởng cho các freelancer, người đi làm và học sinh, sinh viên cần hoàn thành dự án hiệu quả.', '00:00', '24:00'),
    ('TP. Hồ Chí Minh', 2, 'Trốn - TP. Hồ Chí Minh', ' Giữa sự ồn ào đông đúc của Sài Gòn, Trốn mở ra như một khoảng thở tĩnh lặng dành riêng cho bạn. Chẳng cần cầu kỳ hay vội vã, nơi đây đơn giản là chốn dừng chân để bạn gạt bỏ những xô xát ngoài kia, thong thả nhâm nhi một tách cà phê thơm và cùng người quen kể nhau nghe vài ba câu chuyện phiếm. Một góc nhỏ bình yên, đủ riêng tư để lắng nghe, đủ ấm áp để sẻ chia và đủ dịu dàng để tìm lại sự an yên trong tâm hồn.', '00:00', '24:00'),
    ('TP. Hồ Chí Minh', 3, 'Tần Số - TP. Hồ Chí Minh', 'Giữa nhịp sống hối hả, Tần Số được dựng lên như một khoảng trời yên bình, nơi những tâm hồn đồng điệu tìm thấy nhau. Với lối thiết kế ấm cúng, ánh sáng vàng dịu nhẹ cùng những bản nhạc Jazz, Acoustic êm dịu, chúng tôi tạo ra một không gian đủ riêng tư để bạn và người ấy thỏa sức trò chuyện, lắng nghe và thấu hiểu. ', '08:00', '23:00'),
    ('Hải Phòng', 1, 'Nếp Work Cafe - Hải Phòng', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Hải Phòng', 2, 'Hiên Gió - Hải Phòng', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Hải Phòng', 3, 'Một Góc Hai Người - Hải Phòng', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Huế', 1, 'Bàn Học Cafe - Huế', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Huế', 2, 'Nhà Có Nắng - Huế', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Huế', 3, 'Hẹn Với Mây - Huế', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Đà Nẵng', 1, 'Study Nest - Đà Nẵng', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('Đà Nẵng', 2, 'Lặng Coffee - Đà Nẵng', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Đà Nẵng', 3, 'Thì Thầm Cafe - Đà Nẵng', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Cần Thơ', 1, 'Tĩnh Workspace - Cần Thơ', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('Cần Thơ', 2, 'Bên Thềm - Cần Thơ', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('Cần Thơ', 3, 'Ngày Mình Gặp - Cần Thơ', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Lai Châu', 1, 'Góc Chuyên Tâm - Lai Châu', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Lai Châu', 2, 'Mộc Nhiên - Lai Châu', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Lai Châu', 3, 'Dưới Ánh Đèn - Lai Châu', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Điện Biên', 1, 'Trạm Sáng Tạo - Điện Biên', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Điện Biên', 2, 'Chill Garden - Điện Biên', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Điện Biên', 3, 'Hẹn Nhau Nhé - Điện Biên', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Sơn La', 1, 'Focus Corner - Sơn La', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('Sơn La', 2, 'Góc Nhỏ - Sơn La', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Sơn La', 3, 'L’amour Corner - Sơn La', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Lạng Sơn', 1, 'Bàn Bên Cửa Sổ - Lạng Sơn', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Lạng Sơn', 2, 'Sân Vườn Mây - Lạng Sơn', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Lạng Sơn', 3, 'Khoảng Riêng - Lạng Sơn', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Cao Bằng', 1, 'Cà Phê Deadline - Cao Bằng', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Cao Bằng', 2, 'Nâu & Gió - Cao Bằng', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Cao Bằng', 3, 'Nắng Đôi - Cao Bằng', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Tuyên Quang', 1, 'Work & Read - Tuyên Quang', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Tuyên Quang', 2, 'Tiệm Thảnh Thơi - Tuyên Quang', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Tuyên Quang', 3, 'Mơ Date Cafe - Tuyên Quang', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Lào Cai', 1, 'Góc Tri Thức - Lào Cai', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Lào Cai', 2, 'Ngõ Cà Phê - Lào Cai', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Lào Cai', 3, 'Hẹn Ở Đây - Lào Cai', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Thái Nguyên', 1, 'Tập Trung Cafe - Thái Nguyên', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. ', '06:30', '23:00'),
    ('Thái Nguyên', 2, 'Gác Mộc - Thái Nguyên', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Thái Nguyên', 3, 'Góc Của Hai Ta - Thái Nguyên', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Phú Thọ', 1, 'The Study Room - Phú Thọ', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Phú Thọ', 2, 'Vườn Dịu Êm - Phú Thọ', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Phú Thọ', 3, 'Lời Yêu Cafe - Phú Thọ', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Bắc Ninh', 1, 'Nơi Làm Việc - Bắc Ninh', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Bắc Ninh', 2, 'Cà Phê Bên Hồ - Bắc Ninh', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Bắc Ninh', 3, 'Chút Lãng Mạn - Bắc Ninh', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Hưng Yên', 1, 'Mở Trang Sách - Hưng Yên', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Hưng Yên', 2, 'Mùa Thương - Hưng Yên', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Hưng Yên', 3, 'Hẹn Cuối Tuần - Hưng Yên', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Ninh Bình', 1, 'Góc Laptop - Ninh Bình', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Ninh Bình', 2, 'Góc Râm - Ninh Bình', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Ninh Bình', 3, 'Mật Ngọt - Ninh Bình', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Quảng Ninh', 1, 'Trạm Ý Tưởng - Quảng Ninh', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('Quảng Ninh', 2, 'Thềm Xanh - Quảng Ninh', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Quảng Ninh', 3, 'Tình Cờ Cafe - Quảng Ninh', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Thanh Hóa', 1, 'Sách Và Cà Phê - Thanh Hóa', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Thanh Hóa', 2, 'Mây Lang Thang - Thanh Hóa', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Thanh Hóa', 3, 'Mùa Hẹn - Thanh Hóa', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Nghệ An', 1, 'Focus Station - Nghệ An', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Nghệ An', 2, 'Nắng Trong Ngõ - Nghệ An', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Nghệ An', 3, 'Dịu Dàng - Nghệ An', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Hà Tĩnh', 1, 'Bàn Làm Việc - Hà Tĩnh', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Hà Tĩnh', 2, 'Bình Yên Cafe - Hà Tĩnh', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Hà Tĩnh', 3, 'Hẹn Bên Hiên - Hà Tĩnh', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Quảng Trị', 1, 'Học Một Chút - Quảng Trị', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Quảng Trị', 2, 'Chuyện Bên Ly - Quảng Trị', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Quảng Trị', 3, 'Café Tâm Tình - Quảng Trị', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Quảng Ngãi', 1, 'Cà Phê Thư Viện - Quảng Ngãi', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Quảng Ngãi', 2, 'Lá Và Gió - Quảng Ngãi', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Quảng Ngãi', 3, 'Một Chút Thương - Quảng Ngãi', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Gia Lai', 1, 'Workday Cafe - Gia Lai', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('Gia Lai', 2, 'Tách Nhỏ - Gia Lai', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('Gia Lai', 3, 'Nơi Có Đôi Ta - Gia Lai', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Khánh Hòa', 1, 'Góc Yên Tĩnh - Khánh Hòa', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Khánh Hòa', 2, 'Góc Phố Cafe - Khánh Hòa', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Khánh Hòa', 3, 'Chạm Nhẹ - Khánh Hòa', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Lâm Đồng', 1, 'Chốn Chuyên Tâm - Lâm Đồng', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Lâm Đồng', 2, 'Mộc Miên - Lâm Đồng', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Lâm Đồng', 3, 'Hẹn Trong Vườn - Lâm Đồng', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Đắk Lắk', 1, 'Study Corner - Đắk Lắk', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('Đắk Lắk', 2, 'Bờ Hiên - Đắk Lắk', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Đắk Lắk', 3, 'Góc Hẹn - Đắk Lắk', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Đồng Nai', 1, 'Nếp Workspace - Đồng Nai', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Đồng Nai', 2, 'Nhà Gỗ Cafe - Đồng Nai', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Đồng Nai', 3, 'Thương Cafe - Đồng Nai', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Tây Ninh', 1, 'Cà Phê Học Bài - Tây Ninh', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Tây Ninh', 2, 'Cỏ Mềm - Tây Ninh', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Tây Ninh', 3, 'Hẹn Dưới Trăng - Tây Ninh', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Vĩnh Long', 1, 'Trạm Đọc - Vĩnh Long', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Vĩnh Long', 2, 'Gió Đồng - Vĩnh Long', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Vĩnh Long', 3, 'Ngày Có Em - Vĩnh Long', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Đồng Tháp', 1, 'Góc Sáng Đèn - Đồng Tháp', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Đồng Tháp', 2, 'Bến Nhỏ - Đồng Tháp', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Đồng Tháp', 3, 'Nắng Hẹn - Đồng Tháp', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('Cà Mau', 1, 'Bàn Nhỏ Work Cafe - Cà Mau', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Giờ hoạt động được cấu hình theo dữ liệu mẫu. Dữ liệu giả lập của dự án Chamvi.', '06:30', '23:00'),
    ('Cà Mau', 2, 'Mê Cà Phê - Cà Mau', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('Cà Mau', 3, 'Cạnh Bên - Cà Mau', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00'),
    ('An Giang', 1, 'Tĩnh Lặng Workspace - An Giang', 'Không gian cà phê yên tĩnh, bàn rộng, wifi và ổ cắm; chuyên phục vụ học tập, đọc sách và làm việc. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('An Giang', 2, 'Thức Cafe - An Giang', 'Quán cà phê thư giãn, trò chuyện cùng bạn bè, có chỗ ngồi thoải mái và không gian xanh; không tập trung vào mô hình làm việc.  Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:30'),
    ('An Giang', 3, 'Chuyện Đôi Mình - An Giang', 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò, trò chuyện riêng tư và gặp gỡ đôi lứa. Dữ liệu giả lập của dự án Chamvi.', '08:00', '23:00')
  ) AS v(area, cafe_no, name, description, opening_time, closing_time)
)
UPDATE restaurants r
SET name=d.name, description=d.description, opening_time=d.opening_time::time, closing_time=d.closing_time::time
FROM ranked_cafes c JOIN desired d ON d.area=c.area AND d.cafe_no=c.cafe_no
WHERE r.id=c.id;

-- 2) Cap nhat quan thu 4: mo hinh ket hop ca phe va nha hang/quan an.
WITH owner AS (
  SELECT id FROM users WHERE LOWER(email)=LOWER('owner.demo@chamvi.vn')
),
desired AS (
  SELECT * FROM (VALUES
    ('Hà Nội', 'Bếp & Brew - Hà Nội', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('TP. Hồ Chí Minh', 'Bữa Nhà Cafe - TP. Hồ Chí Minh', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('Hải Phòng', 'Cà Phê Bếp Mở - Hải Phòng', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Huế', 'Bếp Phố Bistro - Huế', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Đà Nẵng', 'Ăn Và Uống - Đà Nẵng', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Cần Thơ', 'Bếp Nhà Mình - Cần Thơ', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('Lai Châu', 'The Coffee Kitchen - Lai Châu', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Điện Biên', 'Mâm Cơm & Cà Phê - Điện Biên', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Sơn La', 'Bếp Nhỏ Bistro - Sơn La', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Lạng Sơn', 'Cà Phê Kèm Bữa - Lạng Sơn', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Cao Bằng', 'Bếp Ấm - Cao Bằng', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Tuyên Quang', 'Bistro Góc Phố - Tuyên Quang', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Lào Cai', 'Bữa Ngon Cafe - Lào Cai', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Thái Nguyên', 'Bếp Và Tách - Thái Nguyên', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Phú Thọ', 'Cà Phê Món Nhà - Phú Thọ', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Bắc Ninh', 'Nhà Hàng Sân Vườn - Bắc Ninh', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Hưng Yên', 'Bếp Mộc - Hưng Yên', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Ninh Bình', 'Bữa Trưa Cafe - Ninh Bình', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Quảng Ninh', 'Bếp Xanh - Quảng Ninh', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Thanh Hóa', 'Brew & Dine - Thanh Hóa', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Nghệ An', 'Cà Phê Bếp Việt - Nghệ An', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Hà Tĩnh', 'Bếp Quê - Hà Tĩnh', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Quảng Trị', 'Bữa Tối & Cafe - Quảng Trị', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Quảng Ngãi', 'Bếp Ngon Bistro - Quảng Ngãi', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Gia Lai', 'Cơm Nhà Coffee - Gia Lai', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Mô phỏng hoạt động 24/24. Dữ liệu giả lập của dự án Chamvi.', '00:00', '24:00'),
    ('Khánh Hòa', 'Bếp Lửa - Khánh Hòa', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Lâm Đồng', 'Café Món Ngon - Lâm Đồng', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Đắk Lắk', 'Bếp Mùa - Đắk Lắk', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Đồng Nai', 'Bistro Bên Hiên - Đồng Nai', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Tây Ninh', 'Bếp & Bàn - Tây Ninh', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Vĩnh Long', 'Cà Phê Ẩm Thực - Vĩnh Long', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Đồng Tháp', 'Bếp Đồng Quê - Đồng Tháp', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('Cà Mau', 'Bữa Nhà Bistro - Cà Mau', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00'),
    ('An Giang', 'Brew Kitchen - An Giang', 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn, phục vụ cả đồ uống, bữa sáng và các món ăn chính; phù hợp gặp bạn bè, gia đình. Dữ liệu giả lập của dự án Chamvi.', '07:00', '23:00')
  ) AS v(area, name, description, opening_time, closing_time)
)
UPDATE restaurants r
SET name=d.name, restaurant_type='restaurant', description=d.description, opening_time=d.opening_time::time, closing_time=d.closing_time::time
FROM owner o JOIN desired d ON TRUE
WHERE r.owner_id=o.id AND r.area=d.area AND r.restaurant_type='restaurant';

-- 3) Kiem tra: moi tinh/thanh phai co dung 3 cafe + 1 nha hang = 4 dia diem demo.
DO $$
DECLARE bad_count INTEGER;
BEGIN
  SELECT COUNT(*) INTO bad_count FROM (
    SELECT r.area
    FROM restaurants r JOIN users u ON u.id=r.owner_id
    WHERE LOWER(u.email)=LOWER('owner.demo@chamvi.vn')
    GROUP BY r.area
    HAVING COUNT(*) <> 4 OR COUNT(*) FILTER (WHERE r.restaurant_type='cafe') <> 3 OR COUNT(*) FILTER (WHERE r.restaurant_type='restaurant') <> 1
  ) x;
  IF bad_count > 0 THEN RAISE EXCEPTION 'Du lieu khong dung cau truc 4 dia diem/tinh thanh. Hay kiem tra so ban ghi cafe/nha hang truoc khi COMMIT.'; END IF;
END $$;

COMMIT;

-- Bao cao sau cap nhat:
SELECT r.area,
       COUNT(*) AS tong_dia_diem,
       COUNT(*) FILTER (WHERE r.restaurant_type='cafe') AS so_quan_cafe,
       COUNT(*) FILTER (WHERE r.restaurant_type='restaurant') AS so_quan_nha_hang,
       STRING_AGG(r.name, ' | ' ORDER BY r.name) AS danh_sach_quan
FROM restaurants r JOIN users u ON u.id=r.owner_id
WHERE LOWER(u.email)=LOWER('owner.demo@chamvi.vn')
GROUP BY r.area ORDER BY r.area;


-- 1. Nhóm cafe học tập, làm việc
UPDATE restaurants
SET description = 'Không gian yên tĩnh, tối ưu hóa cho sự tập trung và sáng tạo với hệ thống bàn ghế chuẩn nhân công học, ổ cắm điện tích hợp tại mỗi vị trí và Wi-Fi tốc độ cao. Kết hợp cùng menu thức uống tỉnh táo và ánh sáng đạt chuẩn, quán là môi trường làm việc lý tưởng cho các freelancer, người đi làm và học sinh, sinh viên cần hoàn thành dự án hiệu quả.'
WHERE description LIKE 'Không gian cà phê yên tĩnh, bàn rộng%';

-- 2. Nhóm cafe thư giãn, trò chuyện
UPDATE restaurants
SET description = 'Không gian được thiết kế mở, ngập tràn ánh sáng tự nhiên và cây xanh, mang lại cảm giác bình yên ngay từ bước chân đầu tiên. Tại đây, chúng tôi chú trọng vào những tách cà phê nguyên bản được pha chế tỉ mỉ, giúp bạn gác lại những âu lo thường nhật để thong thả nhâm nhi hương vị đậm đà và thoải mái sẻ chia những câu chuyện đời thường cùng bạn bè.'
WHERE description LIKE 'Quán cà phê thư giãn, trò chuyện%';

-- 3. Nhóm cafe hẹn hò
UPDATE restaurants
SET description = 'Mang phong cách ấm cúng, riêng tư với ánh sáng dịu nhẹ và giai điệu Acoustic êm dịu, đây là điểm đến lý tưởng cho những buổi gặp gỡ lãng mạn. Mỗi góc ngồi đều được sắp xếp tinh tế nhằm tạo ra sự thoải mái tuyệt đối, giúp hai tâm hồn dễ dàng kết nối, lắng nghe và ghi dấu những khoảnh khắc ngọt ngào bên nhau.'
WHERE description LIKE 'Không gian cà phê ấm cúng dành cho các buổi hẹn hò%';

