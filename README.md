# ClubHub - PHPLab04

Ứng dụng quản lý sự kiện câu lạc bộ, viết bằng PHP thuần theo mô hình MVC (OOP, Router, PDO).

## Chức năng
- Xem, lọc, sắp xếp và phân trang sự kiện
- Đăng nhập, phân quyền sinh viên và admin
- Admin tạo, sửa, xoá sự kiện, xem người tham gia và doanh thu
- Sinh viên đăng ký vé (thường, sớm, nhóm) và huỷ đăng ký

## Yêu cầu
XAMPP với PHP 8.1 trở lên và MySQL.

## Cách chạy
1. Start Apache và MySQL trong XAMPP.
2. Import `database/schema.sql` bằng phpMyAdmin.
3. Copy `config/config.example.php` thành `config/config.php`, sửa thông tin database nếu cần.
4. Chạy bằng một trong hai cách:
   - Đặt project vào `htdocs/clubhub` rồi mở `http://localhost/clubhub/`
   - Chạy `php -S localhost:8000 -t public` rồi mở `http://localhost:8000`

## Tài khoản mẫu
| Vai trò | Username | Mật khẩu |
|---|---|---|
| Admin | admin | Admin@123 |
| Sinh viên | an | Student@123 |
| Sinh viên | binh | Student@123 |

## Nguồn
Khung project do giảng viên cung cấp; các phần TODO-01 đến TODO-07 được hoàn thiện thêm.