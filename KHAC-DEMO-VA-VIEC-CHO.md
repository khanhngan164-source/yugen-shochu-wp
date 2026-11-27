# Chỗ khác với demo, và việc còn chờ phía Yugen

## A. Chỗ khác với bản demo đã duyệt

Bố cục, màu, font và khoảng cách được giữ nguyên. Đo chiều cao từng section thì khớp demo 100% ở 1440px và 390px; so từng điểm ảnh thì lệch dưới 0.4%, chỉ do khử răng cưa chữ và ảnh WebP. Các thay đổi dưới đây đều có lý do.

| # | Thay đổi | Lý do |
|---|---|---|
| 1 | **Nút "Follow for the next act"**: nền `#D14769` → `#B83C5C` (hover `#9E3150`) | Chữ trắng trên `#D14769` chỉ đạt tỉ lệ tương phản 4.36:1, dưới mức WCAG AA (4.5:1) với chữ 12px. `#B83C5C` vốn là màu hover trong demo, đạt khoảng 5.5:1. Nhìn bằng mắt gần như không khác |
| 2 | **Cổng 18+ giữ focus trong hộp**: phần trang phía sau bị khoá (`inert`) khi hộp đang mở | Demo có `aria-modal` nhưng phím Tab vẫn đi ra trang phía sau. Như vậy là trượt WCAG 2.4.3 |
| 3 | **Cổng 18+ hiện trước khi trang kịp vẽ** (một script rất nhỏ trong `<head>`) | Demo nạp JS kiểu `defer`, nên nội dung trang nháy lên rồi mới bị che |
| 4 | **Cổng 18+ nhớ bằng cả localStorage lẫn cookie** | Có trình duyệt chặn localStorage; khi đó khách sẽ bị hỏi lại ở mỗi trang |
| 5 | **Bấm "Not yet" hoặc "Go back"** thì focus chuyển theo nội dung mới | Người dùng trình đọc màn hình biết nội dung đã thay đổi |
| 6 | **Thêm `lang="ja"`** cho mọi chữ Nhật: chữ dọc hero, 本格焼酎, 福岡, 楽しみ方, chữ Nhật trên thẻ, 一 二 三… | Yêu cầu trong brief; giúp trình đọc màn hình phát âm đúng |
| 7 | **Thêm link "Bỏ qua, đến nội dung"** (chỉ hiện khi bấm Tab) | WCAG 2.4.1 |
| 8 | **Thẻ "How to enjoy" và các Act chuyển thành danh sách (`<ul>`)**, tên thẻ và tên Act chuyển thành `<h3>` | Cấu trúc tiêu đề đúng; giao diện không đổi |
| 9 | **Năm © tự cập nhật** (demo viết cứng 2026) | — |
| 10 | **Font tự host** (Cormorant, Jost, Be Vietnam Pro). Shippori Mincho chỉ tải các ký tự Nhật thật sự có trên trang, cộng chữ cái và chữ số Latin | Nhanh hơn: vài KB thay vì vài MB cho font Nhật. Nhân viên thêm kanji mới thì font vẫn tự đúng |
| 11 | **Logo trong link header có `alt=""`** (link đã có nhãn "Yugen Shochu — home") | Tránh trình đọc màn hình đọc "Yugen" hai lần |
| 12 | **Ảnh chuyển sang WebP và có `srcset`** | Yêu cầu hiệu năng trong brief |
| 13 | **Có thêm trang 404 và mẫu trang con** (cùng header, footer, cổng 18+) | Demo chỉ có một trang |
| 14 | **Dòng pháp lý ở footer luôn hiện**: nếu ô bị xoá trống, website tự dùng câu mặc định | Yêu cầu bắt buộc "Giữ dòng No online sale · 18+" |

## B. Việc còn chờ phía Yugen cung cấp

### Nội dung còn [CHỐT] — đang ẩn, chỉ cần điền vào ô là tự hiện

| Mục | Nơi điền | Ghi chú |
|---|---|---|
| **Độ cồn** | Trang chủ → *4. Sản phẩm* → Thông số: Độ cồn | Nguồn đang mâu thuẫn: IG ghi 40%, FB ghi 44%. Cần nhà chưng cất xác nhận |
| **Dung tích** | Trang chủ → *4. Sản phẩm* → Thông số: Dung tích | |
| **Đơn vị nhập khẩu / phân phối** | Trang chủ → *8. Chân trang* | Hiện ở chân trang, theo quyết định đã chốt |
| ~~Giá~~ | — | **Không có ô giá**, có chủ đích |

### Tài sản hình ảnh (tất cả đang dùng bản tạm, thay được hoàn toàn trong wp-admin)

- [ ] **Logo gốc dạng SVG**: bản xanh `#08442B` và bản trắng. Hiện đang dùng `wordmark_*.png` cắt từ bài social.
- [ ] **Ảnh chai packshot** nền sạch, độ phân giải cao (hero nên cao từ 1400px trở lên).
- [ ] **4 pattern gạch bông gốc** của brand. Bản hiện tại vẽ lại, gần giống nhưng không trùng 100%.
- [ ] **Ảnh chia sẻ mạng xã hội** ngang 1200×630px (Open Graph). Hiện đang dùng ảnh chai dọc, hiển thị không đẹp khi chia sẻ lên Facebook hay Zalo.
- [ ] **Favicon** (biểu tượng tab trình duyệt), vuông, từ 512×512px trở lên. Điền ở *Tuỳ biến → Site Identity → Biểu tượng trang*.

### Xác nhận

- [ ] **Diễn giải mục 幽玄 (Yūgen)** cần Yugen Bar duyệt (README demo đã lưu ý).
- [ ] **Luật sư duyệt trước khi public.** Luật Phòng, chống tác hại của rượu, bia (2019) cấm quảng cáo rượu từ 15 độ trở lên, và ranh giới giữa "giới thiệu" với "quảng cáo" cần luật sư đánh giá. Site đang để EN mặc định ở `/` theo quyết định đã chốt. Nếu luật sư yêu cầu tiếng Việt là ngôn ngữ chính, đổi được trong *Ngôn ngữ → Cài đặt*, nhưng URL sẽ thay đổi, nên cần chốt trước khi lên site thật.

### Hạ tầng

- [ ] **Hosting và tên miền**: PHP 8.2 trở lên, GD/Imagick có WebP, nên có SSH/WP-CLI (không bắt buộc).
- [ ] Khi có tên miền: chạy *Cài đặt → Đường dẫn tĩnh → Lưu*, kiểm tra `/wp-sitemap.xml`, rồi gửi sitemap lên Google Search Console.
