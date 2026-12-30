-- Câu 1: Lấy danh sách các khung giờ còn trống của giảng viên (JOIN + WHERE)
SELECT 
    u.full_name AS giang_vien,
    s.slot_date AS ngay_hen,
    s.start_time AS bat_dau,
    s.end_time AS ket_thuc,
    s.status AS trang_thai
FROM slots s
JOIN users u ON s.lecturer_id = u.id
WHERE u.full_name = 'TS. Nguyễn Văn An' 
  AND s.status = 'available';

-- Câu 2: Lấy danh sách lịch hẹn đang chờ giảng viên duyệt (JOIN nhiều bảng + WHERE)
SELECT 
    a.id AS ma_lich_hen,
    sv.full_name AS ten_sinh_vien,
    a.topic AS chu_de_tu_van,
    s.slot_date AS ngay_hen,
    s.start_time AS gio_bat_dau,
    a.status AS trang_thai_duyet
FROM appointments a
JOIN slots s ON a.slot_id = s.id
JOIN users sv ON a.student_id = sv.id
WHERE a.status = 'pending';

-- Câu 3: Tìm kiếm lịch hẹn theo từ khóa tiếng Việt trong chủ đề (JOIN + WHERE LIKE)
SELECT 
    sv.full_name AS sinh_vien,
    a.topic AS chu_de,
    s.slot_date AS ngay_hen,
    a.status AS trang_thai
FROM appointments a
JOIN users sv ON a.student_id = sv.id
JOIN slots s ON a.slot_id = s.id
WHERE a.topic LIKE '%đồ án%';
