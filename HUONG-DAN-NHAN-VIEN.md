# Hướng dẫn sửa website Yugen Shochu

Dành cho nhân viên Yugen Bar. Không cần biết code.

Trong ngoặc là tên tiếng Anh, nếu trang quản trị của bạn đang hiển thị tiếng Anh. Muốn đổi sang tiếng Việt: bấm tên mình ở góc phải trên → **Hồ sơ (Profile)** → mục **Ngôn ngữ (Language)** chọn *Tiếng Việt* → **Cập nhật hồ sơ**.

---

## 0. Đăng nhập

1. Vào `tên-miền/wp-admin` (ví dụ `yugenshochu.com/wp-admin`).
2. Nhập tên đăng nhập và mật khẩu đã được cấp.

> **Hai loại tài khoản**
> - **Biên tập viên (Editor):** sửa chữ, đổi ảnh, thêm Act.
> - **Quản trị viên (Administrator):** làm được mọi việc trên, cộng thêm **đổi logo, hoạ tiết, số điện thoại, link mạng xã hội, chữ trên cổng 18+**.

---

## 1. Sửa chữ trên trang chủ

Mỗi ngôn ngữ có **một trang chủ riêng**: *Home* (tiếng Anh) và *Trang chủ* (tiếng Việt). Sửa bản nào thì chỉ bản đó thay đổi.

1. Menu trái → **Trang (Pages)**.
2. Bấm vào **Home** hoặc **Trang chủ**. Lá cờ bên cạnh cho biết ngôn ngữ.
3. Bạn sẽ thấy 10 thẻ (tab), xếp theo thứ tự trên website:
   `1. Hero` · `2. Yūgen` · `3. Câu chuyện` · `4. Sản phẩm` · `5. Thưởng thức` · `6. Sự kiện` · `7. Ghé thăm` · `8. Chân trang` · `9. Menu & nút` · `10. SEO`
4. Bấm vào thẻ cần sửa, gõ chữ mới vào ô.
5. Bấm nút xanh **Cập nhật (Update)** ở cột phải. Website đổi ngay.

**Mẹo:**
- **Tô hồng một từ trong tiêu đề:** đặt từ đó giữa hai dấu sao, ví dụ `stirs *inspiration*`.
- **Xuống dòng trong tiêu đề:** bấm Enter.
- **Ô để trống thì phần đó tự ẩn** trên website. Không có hàng nào bị bỏ trống lơ lửng.
- Muốn xem trước khi lưu: bấm **Xem trước thay đổi (Preview Changes)**.

### ⚠️ Những điều KHÔNG được làm (quy định về rượu)

- **Không ghi giá**, không ghi "mua ngay", "giảm giá", "khuyến mãi", không ghi link mua hàng ở bất kỳ ô nào.
- **Độ cồn** và **Dung tích** (thẻ *4. Sản phẩm*) **đang để trống có chủ đích**. Chỉ điền khi Yugen đã chốt con số chính thức.
- **Đơn vị nhập khẩu / phân phối** (thẻ *8. Chân trang*) cũng vậy: chỉ điền khi đã có giấy phép.
- Giữ nguyên ý **"Không bán online · 18+"** ở chân trang. Nếu lỡ xoá trống ô này, website vẫn tự hiện câu mặc định.

---

## 2. Đổi ảnh chai

1. **Trang (Pages)** → mở **Home** (hoặc **Trang chủ**).
2. Thẻ **1. Hero** (ảnh chai lớn đầu trang) hoặc thẻ **4. Sản phẩm** (ảnh chai trên nền xanh).
3. Rê chuột vào ảnh cũ → bấm biểu tượng **bút chì** (hoặc **Thêm ảnh**) → tab **Tải tệp lên (Upload files)** → chọn ảnh mới từ máy → **Chọn (Select)**.
4. Sửa ô **Mô tả ảnh (alt)** bên cạnh: một câu ngắn tả ảnh, dành cho người khiếm thị. Ví dụ: *Chai Yugen Shochu nhãn xanh trên nền đá*.
5. **Cập nhật (Update)**.
6. Làm lại các bước trên với trang ngôn ngữ còn lại. Ở bước chọn ảnh, chọn tab **Thư viện (Media Library)** để dùng lại ảnh vừa tải, không cần tải lên lần nữa.

**Gợi ý ảnh:**
- Ảnh hero: ảnh dọc, nền sạch, cao từ 1400px trở lên.
- Định dạng JPG, PNG hoặc WebP, dưới 8 MB. Website tự tạo các bản nhỏ cho điện thoại.

---

## 3. Đổi logo (cần tài khoản Quản trị viên)

1. Menu trái → **Giao diện (Appearance)** → **Tuỳ biến (Customize)**.
2. Bấm **Site Identity & logo**.
3. **Logo bản xanh** (dùng ở đầu trang, cổng 18+, khối UNVEILED): bấm **Thay đổi logo (Change logo)** → tải file lên.
   - Nếu được hỏi cắt ảnh, bấm **Bỏ qua cắt ảnh (Skip cropping)**.
4. **Logo bản trắng** (dùng ở chân trang, nền xanh đậm): bấm **Thay đổi** dưới ô *Logo (bản trắng)* → tải file lên.
5. Bấm **Đăng (Publish)** ở trên cùng.

Có thể dùng file **SVG** (khuyên dùng, nét nhất), PNG hoặc WebP. File SVG được tự động kiểm tra và lọc mã độc.

**Đổi hoạ tiết gạch bông:** cũng trong **Tuỳ biến**, mở mục **Hoạ tiết gạch bông**. Mỗi ô là một viên gạch vuông, website sẽ tự lặp lại thành nền.

**Đổi số điện thoại, Instagram, Facebook:** mục **Liên hệ & mạng xã hội**. Phần này dùng chung cho cả hai ngôn ngữ.

---

## 4. Thêm một Act sự kiện mới

Ví dụ: thêm *Act IV*.

**Bước 1: tạo bản tiếng Anh**
1. Menu trái → **Acts (sự kiện)** → **Thêm Act mới**.
2. Ô tiêu đề: `Act IV`
3. **Thời gian:** ví dụ `14 – 16 Mar 2025`
4. **Mô tả ngắn:** một câu về sự kiện.
5. Cột phải, khung **Languages**: chọn **English**.
6. Khung **Thuộc tính (Attributes)** → ô **Thứ tự (Order)**: gõ `4`. Các Act xếp theo số này, nhỏ trước lớn sau.
7. Bấm **Đăng (Publish)**.

**Bước 2: tạo bản tiếng Việt**
1. Vẫn ở trang vừa đăng, khung **Languages** → dòng có cờ Việt Nam → bấm dấu **+**.
2. Một trang mới mở ra, đã gắn sẵn với bản tiếng Anh. Điền:
   - Tiêu đề: `Act IV`
   - Thời gian: `14 – 16/03/2025`
   - Mô tả ngắn bằng tiếng Việt
   - Thứ tự: `4`
3. Bấm **Đăng (Publish)**.

Act mới hiện ngay trong khối **UNVEILED** trên trang chủ của từng ngôn ngữ. Nếu chỉ tạo bản tiếng Anh, Act đó sẽ không hiện trên trang tiếng Việt.

**Ẩn một Act cũ:** mở Act đó → khung Đăng → **Trạng thái: Bản nháp (Draft)** → **Cập nhật**. Làm với cả hai ngôn ngữ.

---

## 5. Cổng hỏi tuổi 18+

- Hộp hỏi tuổi hiện ở lần đầu khách vào web, trên mọi trang, và được nhớ 30 ngày.
- **Muốn xem lại hộp (để kiểm tra):** mở trình duyệt ẩn danh rồi vào website.
- Sửa chữ trong hộp (cần tài khoản Quản trị viên): **Giao diện → Tuỳ biến → Cổng xác nhận 18+**. Hộp viết song ngữ vì khách chưa chọn ngôn ngữ.

---

## Gặp sự cố?

- **Sửa rồi mà website không đổi:** bấm Ctrl+F5 (Mac: Cmd+Shift+R) để tải lại trang. Nếu website có cài cache, chờ vài phút.
- **Lỡ sửa sai:** trong trang đang sửa, khung Đăng → bấm **Bản sửa đổi (Revisions)** → kéo thanh trượt về bản cũ → **Khôi phục bản sửa đổi này (Restore This Revision)**.
- **Không thấy mục Tuỳ biến:** tài khoản của bạn là Biên tập viên. Nhờ quản lý (Quản trị viên) làm.
