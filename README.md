# Yugen Shochu — theme WordPress

Theme tự viết `yugen`, chuyển 1:1 từ bản demo tĩnh đã duyệt. Website chỉ để giới thiệu và hướng khách đến đặt chỗ tại Yugen Bar. **Không bán hàng**: không có WooCommerce, giá, giỏ hàng hay form đặt hàng.

```
yugen-shochu-wp/
├── .wp-env.json               Môi trường local (Docker)
├── yugen/                     ← THEME (zip thư mục này để cài)
│   ├── style.css, functions.php, theme.json
│   ├── header.php, footer.php, page.php, index.php, 404.php
│   ├── page-templates/home.php        Template "Trang chủ Yugen"
│   ├── template-parts/                age-gate + 7 section
│   ├── inc/                           setup, cleanup, assets, customizer, acf, acts, polylang, seo, importer
│   ├── acf-json/                      ACF Local JSON (2 field group)
│   ├── assets/                        css, js, fonts (tự host), img + pattern (ảnh TẠM từ demo)
│   └── tools/                         content.php (nội dung EN+VN), import-content.php (WP-CLI)
├── HUONG-DAN-NHAN-VIEN.md     Hướng dẫn cho nhân viên Yugen Bar
└── KHAC-DEMO-VA-VIEC-CHO.md   Chỗ khác demo + việc chờ Yugen cung cấp
```


## Demo không cần hosting (WordPress Playground)

**Mở demo:** https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/khanhngan164-source/yugen-shochu-wp/main/playground/blueprint.json

- WordPress chạy ngay trong trình duyệt của người xem, kèm đủ ACF, Polylang, Safe SVG và nội dung EN/VN.
- Đã đăng nhập sẵn bằng quyền admin: bấm vào thanh trên cùng là vào được wp-admin để thử sửa nội dung.
- Mỗi lần mở là một bản mới tinh. Sửa gì cũng chỉ nằm trong tab đó, đóng tab là mất, không ảnh hưởng người khác.
- Lần mở đầu mất khoảng 30–60 giây để khởi động. Trên điện thoại vẫn chạy được, nhưng chậm hơn máy tính.
- Cần repo ở chế độ **Public**, vì Playground tải theme thẳng từ nhánh `main`.
- Cấu hình nằm ở `playground/blueprint.json`.

## Yêu cầu

- WordPress 6.5 trở lên (đã chạy thử trên 7.1.5), PHP 8.1 trở lên (khuyến nghị 8.2+).
- GD hoặc Imagick **có hỗ trợ WebP**. Nếu không có, site vẫn chạy nhưng ảnh giữ định dạng JPEG/PNG. Hỏi hosting trước khi mua.
- 3 plugin, đều bản miễn phí trên wordpress.org:

| Plugin | Lý do |
|---|---|
| **Advanced Custom Fields** | Các ô sửa nội dung trang chủ (10 tab). Field group nằm trong `yugen/acf-json`, quản lý cùng code |
| **Polylang** | Song ngữ: EN ở `/`, VN ở `/vi/`. Tự in thẻ `hreflang` và thêm cả hai ngôn ngữ vào sitemap |
| **Safe SVG** | Lọc mã độc khi upload logo SVG. Theme giới hạn thêm: chỉ Administrator được upload SVG |

**Không dùng**: page builder, plugin SEO, plugin cổng tuổi, ACF Pro. Plugin cache thì tuỳ hosting (xem mục Deploy).

## Chạy local

**Cách 1: wp-env** (cần Docker và Node 18+). Đây là cách khuyến nghị cho lập trình viên, vì ai chạy cũng ra môi trường giống nhau.

```bash
npx @wordpress/env start
```
```bash
npx @wordpress/env run cli wp theme activate yugen
```
```bash
npx @wordpress/env run cli wp eval-file wp-content/themes/yugen/tools/import-content.php
```

Sau đó mở http://localhost:8888 (admin: `admin` / `password`).

> Lưu ý: bản demo nháp được dựng và kiểm thử bằng cách 2 dưới đây, vì container làm việc không chạy được Docker. File `.wp-env.json` theo đúng chuẩn nhưng **chưa được chạy thử**.

**Cách 2: PHP thuần + SQLite** (không cần Docker hay MySQL). Tải WordPress, cài plugin `sqlite-database-integration` (chép `db.copy` thành `wp-content/db.php`), symlink `yugen/` vào `wp-content/themes/`, rồi chạy `php -S localhost:8080` với một router script đơn giản.

## Nhập nội dung mẫu (EN + VN, đúng như demo)

Theme có sẵn một bộ nhập nội dung, **chỉ chạy được một lần** trên site mới. Bộ này làm các việc sau:
- tạo 2 ngôn ngữ (EN mặc định ở `/`, VN ở `/vi/`) và cấu hình Polylang;
- nhập 4 ảnh tạm vào Thư viện và gán logo xanh/trắng;
- tạo trang chủ EN và VN, nối bản dịch, điền toàn bộ field;
- tạo 3 Act (bản EN và VN);
- đặt trang tĩnh làm trang chủ, permalink `/%postname%/`, múi giờ Sài Gòn;
- xoá bài viết mẫu và trang mẫu của WordPress.

Chạy bằng một trong hai cách:
- **wp-admin:** Công cụ → *Nhập nội dung Yugen* → bấm nút. Dùng cách này khi hosting không có SSH.
- **WP-CLI:** `wp eval-file wp-content/themes/yugen/tools/import-content.php`

Nội dung nằm ở `yugen/tools/content.php`. Các field chờ chốt (độ cồn, dung tích, đơn vị nhập khẩu) được để trống có chủ đích.

## Kiến trúc nội dung

- **Mỗi ngôn ngữ có một trang chủ** dùng template "Trang chủ Yugen". Mọi chữ trên site, kể cả menu và footer ở trang con, đều đọc từ trang chủ của ngôn ngữ hiện tại (`yugen_home_id()`).
- Trang chủ dùng **màn hình soạn thảo cổ điển**. Với trình soạn thảo khối, các field bị dồn xuống ô "Meta Boxes" ở cuối màn hình, nhân viên sẽ không tìm thấy.
- **Act sự kiện là post type `yugen_act`**, thay cho Repeater (Repeater cần ACF Pro). Polylang dịch từng Act. Thứ tự sắp theo ô "Order", rồi theo ngày đăng.
- **Thẻ "How to enjoy" có 6 ô cố định**: ô nào trống tên thì ẩn.
- **Bảng thông số dùng các field cố định**, không dùng Repeater, để nhân viên không thể tự thêm hàng "Giá". Nội dung trống thì ẩn cả hàng.
- **Customizer** (dùng chung cho cả hai ngôn ngữ): logo xanh (Site Identity), logo trắng, 4 pattern, số điện thoại, Instagram, Facebook, chữ trên cổng 18+.
- **Menu ACF** (sửa cấu trúc field) chỉ hiện khi `WP_ENVIRONMENT_TYPE` là `local` hoặc `development`. Trên site thật, nhân viên chỉ sửa được nội dung, không sửa được cấu trúc.
- **Sửa field group:** làm ở môi trường local qua menu ACF, rồi commit thay đổi trong `yugen/acf-json/*.json`.

## SEO

Không dùng plugin SEO. Theme tự in title, description, Open Graph (`og:locale` en_US/vi_VN) và twitter card từ tab "10. SEO & chia sẻ" của từng ngôn ngữ. Polylang in `hreflang`. Sitemap dùng bản có sẵn của WordPress tại `/wp-sitemap.xml`; theme đã bỏ nhóm users và taxonomy khỏi sitemap để không lộ tên đăng nhập.

## Bảo mật và dọn dẹp

- Mọi output đều được escape (`esc_html`, `esc_attr`, `esc_url`, `wp_kses`).
- Theme gỡ: emoji, oEmbed, `wp_generator`, RSD, wlwmanifest, shortlink, header REST, XML-RPC, `X-Pingback` và `?ver=` của file core.
- Theme chặn: endpoint `/wp/v2/users` với khách chưa đăng nhập, trang tác giả (`?author=1`) và trang attachment (cả hai chuyển hướng 301 về trang chủ).
- Toàn site tắt bình luận.

## Deploy

1. Cài WordPress trên hosting rồi cài 3 plugin (Plugin → Cài mới → tìm theo tên).
2. Giao diện → Theme → Tải lên `yugen.zip` → Kích hoạt.
3. Công cụ → *Nhập nội dung Yugen*.
4. Cài đặt → Đường dẫn tĩnh → bấm *Lưu* một lần để làm mới rewrite rules.
5. Thêm vào `wp-config.php`: `define( 'WP_ENVIRONMENT_TYPE', 'production' );` và `define( 'DISALLOW_FILE_EDIT', true );`
6. Xoá `readme.html` và `license.txt` ở thư mục gốc, vì hai file này lộ phiên bản WordPress.
7. Bật nén và cache trình duyệt. Trên Apache/LiteSpeed, thêm vào `.htaccess` (hoặc bật LiteSpeed Cache nếu hosting có sẵn):

```apache
<IfModule mod_deflate.c>
  AddOutputFilterByType DEFLATE text/html text/css application/javascript image/svg+xml
</IfModule>
<IfModule mod_expires.c>
  ExpiresActive On
  ExpiresByType text/css "access plus 1 year"
  ExpiresByType application/javascript "access plus 1 year"
  ExpiresByType font/woff2 "access plus 1 year"
  ExpiresByType image/webp "access plus 1 year"
  ExpiresByType image/svg+xml "access plus 1 year"
  ExpiresByType image/png "access plus 1 year"
  ExpiresByType image/jpeg "access plus 1 year"
</IfModule>
```

8. Tạo tài khoản cho nhân viên (xem *HUONG-DAN-NHAN-VIEN.md*): một quản lý dùng quyền **Administrator** (đổi được logo và pattern), những người khác dùng quyền **Editor** (sửa chữ, ảnh, Act).

Nếu dùng plugin cache trang, cổng 18+ vẫn chạy bình thường, vì cổng quyết định ở phía trình duyệt (localStorage và cookie) chứ không phải ở server.

## Kết quả kiểm thử (bản nháp, server PHP local, chưa gzip/cache)

| Kiểm tra | Kết quả |
|---|---|
| So với demo (đo chiều cao từng section) | Khớp 100% ở 1440px và 390px, cả EN và VN |
| So từng điểm ảnh với demo | Lệch 0.24–0.39%: khử răng cưa chữ và ảnh nén lại sang WebP |
| axe-core (WCAG 2.1 A/AA + best practice) | 0 lỗi: EN, VN, 404, khi cổng 18+ đang mở; desktop và mobile |
| Lighthouse mobile, EN | Performance 98 · Accessibility 100 · Best Practices 100 · SEO 100 |
| Lighthouse mobile, VN | 97 · 100 · 100 · 100 |
| Cổng 18+ | Hiện khi vào thẳng trang con; focus nằm trong hộp; nhớ 30 ngày; hết hạn thì hiện lại |
| Upload SVG chứa `<script>`/`onload`/`javascript:` | Bị lọc sạch; tài khoản Editor không upload được SVG |
| Field trống | Hàng độ cồn, dòng nhập khẩu và Act chỉ hiện khi có dữ liệu; dòng pháp lý ở footer không bao giờ mất |

## Đóng gói theme

```bash
zip -r yugen.zip yugen -x "*.DS_Store"
```
