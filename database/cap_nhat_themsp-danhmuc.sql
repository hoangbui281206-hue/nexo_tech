-- Chạy bên capNhatTenSp trước rồi mới chạy code này
START TRANSACTION;

UPDATE products
SET description = CASE id

-- =========================
-- APPLE
-- =========================

WHEN 1 THEN '<h2>Giới thiệu iPhone 15</h2>
<p>iPhone 15 là mẫu điện thoại nổi bật của Apple, mang đến sự kết hợp giữa thiết kế hiện đại, hiệu năng ổn định và trải nghiệm sử dụng thân thiện. Sản phẩm phù hợp với người dùng cần một chiếc smartphone phục vụ tốt cho học tập, công việc, giải trí và kết nối hằng ngày.</p>
<h3>Thiết kế hiện đại</h3>
<p>iPhone 15 sở hữu phong cách thiết kế đặc trưng của Apple với vẻ ngoài tinh tế, các chi tiết được hoàn thiện tỉ mỉ và cảm giác cầm nắm thoải mái.</p>
<h3>Trải nghiệm sử dụng tiện lợi</h3>
<p>Sản phẩm đáp ứng tốt các nhu cầu chụp ảnh, xem video, sử dụng ứng dụng và kết nối với hệ sinh thái Apple. Đây là lựa chọn đáng cân nhắc cho những ai yêu thích sự đơn giản và ổn định.</p>'

WHEN 5 THEN '<h2>Giới thiệu iPhone 16</h2>
<p>iPhone 16 là dòng smartphone của Apple hướng đến trải nghiệm sử dụng hiện đại, kết hợp thiết kế sang trọng với những cải tiến về hiệu năng và khả năng tương tác. Sản phẩm phù hợp với người dùng muốn nâng cấp điện thoại để phục vụ học tập, làm việc và giải trí.</p>
<h3>Phong cách thiết kế đặc trưng</h3>
<p>Máy mang ngôn ngữ thiết kế quen thuộc của Apple, tạo cảm giác tinh tế và cao cấp. Các chi tiết được hoàn thiện chỉn chu, phù hợp với nhiều phong cách sử dụng.</p>
<h3>Đáp ứng nhu cầu hằng ngày</h3>
<p>iPhone 16 hỗ trợ tốt các hoạt động như chụp ảnh, quay video, sử dụng mạng xã hội, xem nội dung trực tuyến và làm việc trên điện thoại.</p>'

WHEN 6 THEN '<h2>Giới thiệu iPhone 16 Plus</h2>
<p>iPhone 16 Plus là lựa chọn dành cho người dùng yêu thích điện thoại màn hình lớn. Sản phẩm kết hợp thiết kế hiện đại của Apple với không gian hiển thị rộng rãi, phù hợp cho nhu cầu xem phim, giải trí, đọc nội dung và làm việc.</p>
<h3>Màn hình rộng rãi</h3>
<p>Không gian hiển thị lớn mang đến trải nghiệm thuận tiện khi xem video, đọc tài liệu và sử dụng các ứng dụng hằng ngày.</p>
<h3>Trải nghiệm Apple quen thuộc</h3>
<p>iPhone 16 Plus mang đến trải nghiệm sử dụng trực quan, khả năng kết nối với hệ sinh thái Apple và thiết kế tinh tế, phù hợp với người dùng cần một chiếc điện thoại màn hình lớn.</p>'

WHEN 7 THEN '<h2>Giới thiệu iPhone 16 Pro</h2>
<p>iPhone 16 Pro là mẫu smartphone cao cấp của Apple, hướng đến người dùng yêu thích công nghệ và cần trải nghiệm sử dụng chuyên nghiệp. Sản phẩm nổi bật với thiết kế cao cấp, khả năng xử lý mạnh mẽ và trải nghiệm camera phục vụ nhiều nhu cầu sáng tạo.</p>
<h3>Thiết kế cao cấp</h3>
<p>Máy có kiểu dáng hiện đại với những đường nét được hoàn thiện tỉ mỉ, tạo cảm giác sang trọng và chắc chắn khi sử dụng.</p>
<h3>Hỗ trợ sáng tạo nội dung</h3>
<p>iPhone 16 Pro phù hợp với nhu cầu chụp ảnh, quay video, chỉnh sửa nội dung và sử dụng các ứng dụng đòi hỏi khả năng xử lý tốt.</p>'

WHEN 8 THEN '<h2>Giới thiệu iPhone 16 Pro Max</h2>
<p>iPhone 16 Pro Max là mẫu điện thoại cao cấp nổi bật của Apple, dành cho người dùng mong muốn một thiết bị có màn hình lớn và trải nghiệm sử dụng toàn diện. Sản phẩm kết hợp thiết kế sang trọng, hiệu năng mạnh mẽ và khả năng phục vụ tốt các nhu cầu giải trí, làm việc.</p>
<h3>Không gian trải nghiệm rộng</h3>
<p>Màn hình lớn giúp việc xem phim, chơi game, đọc tài liệu và sử dụng nhiều ứng dụng trở nên thuận tiện hơn.</p>
<h3>Trải nghiệm cao cấp</h3>
<p>iPhone 16 Pro Max là lựa chọn phù hợp cho người yêu thích chụp ảnh, quay video và muốn tận hưởng hệ sinh thái Apple trên một thiết bị cao cấp.</p>'

WHEN 9 THEN '<h2>Giới thiệu iPhone 15 Plus</h2>
<p>iPhone 15 Plus là mẫu điện thoại màn hình lớn của Apple, hướng đến người dùng cần không gian hiển thị thoải mái cho công việc và giải trí. Sản phẩm sở hữu thiết kế thanh lịch, trải nghiệm sử dụng trực quan và khả năng kết nối thuận tiện.</p>
<h3>Thiết kế thanh lịch</h3>
<p>Máy mang phong cách đặc trưng của Apple với ngoại hình hiện đại, phù hợp với nhiều đối tượng người dùng.</p>
<h3>Giải trí thoải mái</h3>
<p>Màn hình lớn hỗ trợ tốt việc xem video, đọc tin tức, học tập trực tuyến và sử dụng mạng xã hội trong cuộc sống hằng ngày.</p>'

WHEN 10 THEN '<h2>Giới thiệu iPhone 15 Pro Max</h2>
<p>iPhone 15 Pro Max là smartphone cao cấp của Apple, được thiết kế dành cho người dùng yêu cầu trải nghiệm toàn diện. Sản phẩm kết hợp vẻ ngoài sang trọng với khả năng xử lý tốt và nhiều tính năng phục vụ chụp ảnh, quay video cũng như giải trí.</p>
<h3>Phong cách Pro cao cấp</h3>
<p>Thiết kế tinh tế cùng cách hoàn thiện tỉ mỉ tạo nên vẻ ngoài nổi bật, phù hợp với người dùng yêu thích những thiết bị cao cấp.</p>
<h3>Phục vụ công việc và sáng tạo</h3>
<p>iPhone 15 Pro Max là lựa chọn đáng cân nhắc cho người thường xuyên chụp ảnh, quay video, xử lý nội dung và sử dụng nhiều ứng dụng.</p>'

-- =========================
-- SAMSUNG
-- =========================

WHEN 2 THEN '<h2>Giới thiệu Samsung Galaxy S24</h2>
<p>Samsung Galaxy S24 là mẫu smartphone thuộc dòng Galaxy S cao cấp, mang đến trải nghiệm hiện đại với thiết kế gọn gàng, khả năng sử dụng linh hoạt và nhiều tính năng thông minh. Sản phẩm phù hợp với người dùng cần điện thoại phục vụ công việc, học tập và giải trí.</p>
<h3>Thiết kế tinh tế</h3>
<p>Galaxy S24 sở hữu ngoại hình hiện đại, các đường nét tối giản và cảm giác cầm nắm thuận tiện cho việc sử dụng hằng ngày.</p>
<h3>Trải nghiệm Galaxy thông minh</h3>
<p>Sản phẩm hỗ trợ các nhu cầu chụp ảnh, liên lạc, giải trí và làm việc trên điện thoại, đồng thời mang đến trải nghiệm quen thuộc trong hệ sinh thái Samsung.</p>'

WHEN 11 THEN '<h2>Giới thiệu Samsung Galaxy S25</h2>
<p>Samsung Galaxy S25 là mẫu điện thoại thuộc dòng flagship Galaxy S, hướng đến người dùng yêu thích công nghệ và trải nghiệm cao cấp. Sản phẩm kết hợp thiết kế hiện đại với hiệu năng mạnh mẽ và các tính năng thông minh phục vụ cuộc sống hằng ngày.</p>
<h3>Thiết kế hiện đại</h3>
<p>Galaxy S25 có phong cách thiết kế tinh giản, thanh lịch, phù hợp với người dùng yêu thích sự gọn gàng và cao cấp.</p>
<h3>Trải nghiệm thông minh</h3>
<p>Thiết bị hỗ trợ tốt các nhu cầu làm việc, giải trí, chụp ảnh và sử dụng ứng dụng, mang đến trải nghiệm linh hoạt trong nhiều tình huống.</p>'

WHEN 12 THEN '<h2>Giới thiệu Samsung Galaxy S25 Plus</h2>
<p>Samsung Galaxy S25 Plus là mẫu smartphone cao cấp dành cho người dùng muốn có không gian trải nghiệm rộng rãi cùng nhiều tính năng hiện đại. Sản phẩm kết hợp thiết kế tinh tế, hiệu năng mạnh mẽ và trải nghiệm giải trí tiện lợi.</p>
<h3>Không gian hiển thị rộng rãi</h3>
<p>Màn hình lớn giúp người dùng thuận tiện xem phim, đọc nội dung, chơi game và xử lý công việc trên điện thoại.</p>
<h3>Phù hợp với nhịp sống hiện đại</h3>
<p>Galaxy S25 Plus đáp ứng nhiều nhu cầu từ liên lạc, học tập đến giải trí và sáng tạo nội dung.</p>'

WHEN 13 THEN '<h2>Giới thiệu Samsung Galaxy S25 Ultra</h2>
<p>Samsung Galaxy S25 Ultra là sản phẩm cao cấp nổi bật trong dòng Galaxy S, hướng đến người dùng cần một thiết bị mạnh mẽ và đa năng. Máy kết hợp thiết kế sang trọng, trải nghiệm màn hình rộng và nhiều tính năng hỗ trợ công việc, giải trí.</p>
<h3>Phong cách cao cấp</h3>
<p>Galaxy S25 Ultra sở hữu vẻ ngoài mạnh mẽ, hiện đại, phù hợp với người dùng yêu thích thiết kế nổi bật và trải nghiệm cao cấp.</p>
<h3>Hỗ trợ công việc và sáng tạo</h3>
<p>Sản phẩm phù hợp cho nhu cầu chụp ảnh, ghi chú, làm việc đa nhiệm, giải trí và khai thác các tính năng thông minh của Samsung.</p>'

WHEN 14 THEN '<h2>Giới thiệu Samsung Galaxy A56 5G</h2>
<p>Samsung Galaxy A56 5G là mẫu smartphone thuộc dòng Galaxy A, hướng đến người dùng cần một chiếc điện thoại hiện đại, dễ sử dụng và đáp ứng tốt nhiều nhu cầu hằng ngày. Sản phẩm phù hợp cho học tập, làm việc, giải trí và kết nối.</p>
<h3>Thiết kế trẻ trung</h3>
<p>Galaxy A56 5G mang phong cách hiện đại với ngoại hình thanh lịch, phù hợp với nhiều nhóm người dùng.</p>
<h3>Kết nối và giải trí linh hoạt</h3>
<p>Thiết bị hỗ trợ kết nối 5G, sử dụng mạng xã hội, xem video, chụp ảnh và các ứng dụng phổ biến trong cuộc sống hằng ngày.</p>'

WHEN 15 THEN '<h2>Giới thiệu Samsung Galaxy A36 5G</h2>
<p>Samsung Galaxy A36 5G là chiếc điện thoại hướng đến người dùng muốn sở hữu smartphone hiện đại với trải nghiệm thân thiện và tiện lợi. Sản phẩm phù hợp với nhu cầu liên lạc, học tập, giải trí và sử dụng các ứng dụng phổ biến.</p>
<h3>Kiểu dáng hiện đại</h3>
<p>Máy sở hữu thiết kế trẻ trung, dễ dàng phù hợp với nhiều phong cách sử dụng khác nhau.</p>
<h3>Đáp ứng nhu cầu thường ngày</h3>
<p>Galaxy A36 5G hỗ trợ người dùng xem nội dung, sử dụng mạng xã hội, chụp ảnh và kết nối internet thuận tiện.</p>'

WHEN 16 THEN '<h2>Giới thiệu Samsung Galaxy Z Flip6</h2>
<p>Samsung Galaxy Z Flip6 là mẫu smartphone màn hình gập mang phong cách thời trang và khác biệt. Sản phẩm dành cho người dùng yêu thích thiết kế nhỏ gọn, sáng tạo và muốn trải nghiệm một chiếc điện thoại có khả năng gập mở linh hoạt.</p>
<h3>Thiết kế gập độc đáo</h3>
<p>Kiểu dáng gập giúp thiết bị trở nên gọn gàng hơn khi mang theo, đồng thời tạo điểm nhấn nổi bật trong phong cách cá nhân.</p>
<h3>Trải nghiệm linh hoạt</h3>
<p>Galaxy Z Flip6 hỗ trợ nhiều cách sử dụng tiện lợi, phù hợp cho chụp ảnh, quay video, liên lạc và giải trí.</p>'

-- =========================
-- XIAOMI
-- =========================

WHEN 3 THEN '<h2>Giới thiệu Xiaomi 14T</h2>
<p>Xiaomi 14T là mẫu smartphone hướng đến người dùng yêu thích công nghệ, thiết kế hiện đại và trải nghiệm giải trí linh hoạt. Sản phẩm phù hợp với nhiều nhu cầu như học tập, làm việc, chụp ảnh và sử dụng các ứng dụng hằng ngày.</p>
<h3>Thiết kế hiện đại</h3>
<p>Xiaomi 14T sở hữu phong cách trẻ trung, tạo cảm giác hiện đại và phù hợp với người dùng năng động.</p>
<h3>Trải nghiệm đa dạng</h3>
<p>Thiết bị hỗ trợ tốt các hoạt động giải trí, xem video, sử dụng mạng xã hội và chụp ảnh trong nhiều tình huống.</p>'

WHEN 17 THEN '<h2>Giới thiệu Xiaomi 15</h2>
<p>Xiaomi 15 là mẫu smartphone cao cấp của Xiaomi, hướng đến người dùng mong muốn sự kết hợp giữa thiết kế tinh tế và trải nghiệm công nghệ hiện đại. Sản phẩm phù hợp cho cả công việc, giải trí và sáng tạo nội dung.</p>
<h3>Thiết kế tinh tế</h3>
<p>Máy mang phong cách hiện đại với kiểu dáng gọn gàng, tạo cảm giác cao cấp và thuận tiện khi sử dụng.</p>
<h3>Trải nghiệm công nghệ</h3>
<p>Xiaomi 15 đáp ứng đa dạng nhu cầu từ chụp ảnh, xem phim đến sử dụng ứng dụng và làm việc trên điện thoại.</p>'

WHEN 18 THEN '<h2>Giới thiệu Xiaomi 14T Pro</h2>
<p>Xiaomi 14T Pro là mẫu smartphone thuộc phân khúc cao cấp của Xiaomi, dành cho người dùng mong muốn trải nghiệm công nghệ mạnh mẽ và linh hoạt. Sản phẩm phù hợp với nhu cầu giải trí, làm việc, chụp ảnh và sử dụng nhiều ứng dụng.</p>
<h3>Phong cách hiện đại</h3>
<p>Thiết kế của Xiaomi 14T Pro mang đến vẻ ngoài trẻ trung, sang trọng và phù hợp với người dùng yêu thích công nghệ.</p>
<h3>Đa dạng trải nghiệm</h3>
<p>Thiết bị hỗ trợ tốt các hoạt động thường ngày cũng như nhu cầu giải trí và sáng tạo nội dung trên smartphone.</p>'

WHEN 19 THEN '<h2>Giới thiệu Redmi Note 14 Pro 5G</h2>
<p>Redmi Note 14 Pro 5G là mẫu smartphone thuộc dòng Redmi Note, hướng đến người dùng cần một thiết bị hiện đại với trải nghiệm đa dạng. Sản phẩm phù hợp cho học tập, làm việc, giải trí và kết nối internet tốc độ cao.</p>
<h3>Thiết kế trẻ trung</h3>
<p>Máy có phong cách thiết kế hiện đại, phù hợp với người dùng năng động và yêu thích những thiết bị có ngoại hình nổi bật.</p>
<h3>Phục vụ nhu cầu hằng ngày</h3>
<p>Redmi Note 14 Pro 5G hỗ trợ các hoạt động như chụp ảnh, xem video, sử dụng mạng xã hội và giải trí trên điện thoại.</p>'

WHEN 20 THEN '<h2>Giới thiệu Redmi Note 14</h2>
<p>Redmi Note 14 là mẫu điện thoại hướng đến người dùng cần một chiếc smartphone tiện lợi cho cuộc sống hằng ngày. Sản phẩm có thiết kế trẻ trung, trải nghiệm thân thiện và phù hợp với nhiều nhu cầu từ liên lạc đến giải trí.</p>
<h3>Kiểu dáng năng động</h3>
<p>Redmi Note 14 sở hữu ngoại hình hiện đại, phù hợp với nhiều đối tượng người dùng và phong cách cá nhân.</p>
<h3>Tiện ích trong cuộc sống</h3>
<p>Thiết bị đáp ứng các nhu cầu phổ biến như học tập, xem video, sử dụng mạng xã hội, chụp ảnh và kết nối.</p>'

WHEN 21 THEN '<h2>Giới thiệu POCO X7 Pro</h2>
<p>POCO X7 Pro là mẫu smartphone hướng đến người dùng yêu thích hiệu năng và giải trí trên điện thoại. Sản phẩm mang phong cách trẻ trung, cá tính, phù hợp với những người thường xuyên sử dụng ứng dụng và chơi game trên smartphone.</p>
<h3>Thiết kế cá tính</h3>
<p>POCO X7 Pro sở hữu ngoại hình năng động, tạo điểm nhấn riêng cho người dùng yêu thích phong cách công nghệ hiện đại.</p>
<h3>Trải nghiệm giải trí</h3>
<p>Sản phẩm phù hợp với nhu cầu chơi game, xem video, sử dụng mạng xã hội và thực hiện nhiều tác vụ trên điện thoại.</p>'

-- =========================
-- OPPO
-- =========================

WHEN 4 THEN '<h2>Giới thiệu OPPO Reno12 5G</h2>
<p>OPPO Reno12 5G là mẫu smartphone thuộc dòng Reno, nổi bật với phong cách thiết kế trẻ trung và định hướng trải nghiệm chụp ảnh, giải trí. Sản phẩm phù hợp với người dùng yêu thích sự thời trang và thường xuyên chia sẻ hình ảnh trên mạng xã hội.</p>
<h3>Thiết kế thời trang</h3>
<p>OPPO Reno12 5G mang vẻ ngoài hiện đại, thanh lịch, phù hợp với người dùng muốn thể hiện phong cách cá nhân.</p>
<h3>Trải nghiệm chụp ảnh và kết nối</h3>
<p>Thiết bị hỗ trợ nhu cầu chụp ảnh, quay video, sử dụng mạng xã hội và kết nối 5G trong cuộc sống hằng ngày.</p>'

WHEN 22 THEN '<h2>Giới thiệu OPPO Reno13 5G</h2>
<p>OPPO Reno13 5G là mẫu smartphone mang phong cách trẻ trung của dòng Reno, hướng đến người dùng yêu thích thiết kế đẹp và trải nghiệm giải trí hiện đại. Sản phẩm phù hợp với nhu cầu chụp ảnh, làm việc và kết nối hằng ngày.</p>
<h3>Phong cách thanh lịch</h3>
<p>Máy sở hữu ngoại hình hiện đại, tạo cảm giác thời trang và phù hợp với nhiều phong cách sử dụng.</p>
<h3>Hỗ trợ sáng tạo nội dung</h3>
<p>OPPO Reno13 5G phù hợp với người thường xuyên chụp ảnh, quay video, sử dụng mạng xã hội và chia sẻ khoảnh khắc đáng nhớ.</p>'

WHEN 23 THEN '<h2>Giới thiệu OPPO Reno13 F 5G</h2>
<p>OPPO Reno13 F 5G là mẫu smartphone thuộc dòng Reno, hướng đến người dùng cần một chiếc điện thoại hiện đại với thiết kế trẻ trung và trải nghiệm sử dụng linh hoạt. Sản phẩm phù hợp cho học tập, công việc và giải trí.</p>
<h3>Thiết kế trẻ trung</h3>
<p>Máy mang phong cách hiện đại, thanh lịch, phù hợp với người dùng yêu thích những thiết bị có ngoại hình đẹp mắt.</p>
<h3>Tiện ích hằng ngày</h3>
<p>OPPO Reno13 F 5G đáp ứng các nhu cầu chụp ảnh, xem video, sử dụng ứng dụng và kết nối mạng 5G.</p>'

WHEN 24 THEN '<h2>Giới thiệu OPPO A5 Pro 5G</h2>
<p>OPPO A5 Pro 5G là mẫu điện thoại thuộc dòng OPPO A, hướng đến người dùng cần thiết bị phục vụ liên lạc, học tập và giải trí. Sản phẩm kết hợp phong cách thiết kế hiện đại với trải nghiệm sử dụng tiện lợi.</p>
<h3>Thiết kế năng động</h3>
<p>OPPO A5 Pro 5G có kiểu dáng trẻ trung, phù hợp với người dùng thường xuyên di chuyển và sử dụng điện thoại trong nhiều hoạt động.</p>
<h3>Kết nối linh hoạt</h3>
<p>Thiết bị hỗ trợ kết nối 5G và các nhu cầu phổ biến như xem nội dung trực tuyến, sử dụng mạng xã hội và liên lạc.</p>'

WHEN 25 THEN '<h2>Giới thiệu OPPO Find X8</h2>
<p>OPPO Find X8 là mẫu smartphone cao cấp của OPPO, hướng đến người dùng yêu thích công nghệ và trải nghiệm sử dụng hiện đại. Sản phẩm kết hợp thiết kế sang trọng với khả năng phục vụ đa dạng nhu cầu từ công việc đến giải trí.</p>
<h3>Thiết kế cao cấp</h3>
<p>OPPO Find X8 sở hữu phong cách thiết kế tinh tế, hiện đại và phù hợp với người dùng yêu thích những thiết bị cao cấp.</p>
<h3>Trải nghiệm toàn diện</h3>
<p>Sản phẩm phù hợp cho nhu cầu chụp ảnh, quay video, xem nội dung, làm việc và sử dụng các ứng dụng hằng ngày.</p>'

WHEN 26 THEN '<h2>vivo V50 5G – Thiết kế tinh tế, trải nghiệm hiện đại</h2>
<p>vivo V50 5G là mẫu smartphone hướng đến người dùng yêu thích thiết kế thanh lịch và trải nghiệm sử dụng tiện lợi. Sản phẩm phù hợp cho nhu cầu học tập, làm việc, giải trí và kết nối hằng ngày.</p>
<h3>Thiết kế và màn hình</h3>
<p>Máy sở hữu phong cách thiết kế hiện đại, màn hình rộng mang đến không gian thoải mái khi xem phim, đọc nội dung và sử dụng ứng dụng.</p>
<h3>Trải nghiệm sử dụng</h3>
<p>vivo V50 5G là lựa chọn đáng tham khảo cho người dùng muốn sở hữu một chiếc điện thoại có ngoại hình đẹp và hỗ trợ kết nối 5G.</p>'

    WHEN 27 THEN '<h2>vivo V40 5G – Phong cách trẻ trung, trải nghiệm tiện lợi</h2>
<p>vivo V40 5G mang đến sự kết hợp giữa thiết kế hiện đại và các tính năng phục vụ nhu cầu sử dụng hằng ngày. Đây là lựa chọn phù hợp cho người dùng thường xuyên liên lạc, chụp ảnh và giải trí trên điện thoại.</p>
<h3>Thiết kế nổi bật</h3>
<p>Sản phẩm có kiểu dáng thanh lịch, tạo cảm giác hiện đại và phù hợp với nhiều phong cách sử dụng khác nhau.</p>
<h3>Phục vụ nhu cầu hằng ngày</h3>
<p>Với khả năng kết nối 5G, vivo V40 5G hỗ trợ người dùng truy cập internet và sử dụng các dịch vụ trực tuyến thuận tiện.</p>'

    WHEN 28 THEN '<h2>vivo Y29 5G – Smartphone tiện ích cho cuộc sống năng động</h2>
<p>vivo Y29 5G là mẫu điện thoại hướng đến người dùng cần một thiết bị phục vụ liên lạc, học tập và giải trí hằng ngày. Sản phẩm có thiết kế trẻ trung và hỗ trợ kết nối mạng 5G.</p>
<h3>Thiết kế trẻ trung</h3>
<p>Kiểu dáng hiện đại giúp thiết bị phù hợp với người dùng yêu thích sự đơn giản và tiện lợi.</p>
<h3>Trải nghiệm kết nối</h3>
<p>Khả năng hỗ trợ 5G giúp người dùng thuận tiện hơn khi truy cập internet, xem nội dung trực tuyến và sử dụng các ứng dụng.</p>'

    WHEN 29 THEN '<h2>realme 14 Pro 5G – Phong cách hiện đại, hiệu năng ấn tượng</h2>
<p>realme 14 Pro 5G là mẫu smartphone dành cho người dùng yêu thích thiết kế nổi bật và trải nghiệm công nghệ hiện đại. Sản phẩm đáp ứng nhiều nhu cầu như học tập, làm việc, giải trí và sử dụng mạng xã hội.</p>
<h3>Thiết kế và trải nghiệm</h3>
<p>Điện thoại sở hữu phong cách thiết kế trẻ trung, tạo điểm nhấn khi sử dụng và phù hợp với người dùng năng động.</p>
<h3>Kết nối và giải trí</h3>
<p>Hỗ trợ kết nối 5G, realme 14 Pro 5G mang đến lựa chọn tiện lợi cho nhu cầu truy cập internet và giải trí trực tuyến.</p>'

    WHEN 30 THEN '<h2>realme 13 Plus 5G – Tối ưu trải nghiệm giải trí hằng ngày</h2>
<p>realme 13 Plus 5G là chiếc smartphone hướng đến người dùng yêu thích sự năng động và cần một thiết bị đa dụng. Sản phẩm phù hợp cho nhu cầu học tập, làm việc, xem video và sử dụng các ứng dụng phổ biến.</p>
<h3>Phong cách trẻ trung</h3>
<p>Thiết kế hiện đại giúp realme 13 Plus 5G trở thành lựa chọn đáng chú ý trong phân khúc điện thoại dành cho người dùng trẻ.</p>
<h3>Sử dụng linh hoạt</h3>
<p>Khả năng kết nối 5G hỗ trợ truy cập internet và sử dụng các dịch vụ trực tuyến thuận tiện hơn.</p>'

    WHEN 31 THEN '<h2>realme C75 – Smartphone thực dụng cho nhu cầu hằng ngày</h2>
<p>realme C75 là mẫu điện thoại hướng đến người dùng cần một thiết bị phục vụ các hoạt động thường ngày như liên lạc, học tập, xem nội dung và sử dụng mạng xã hội.</p>
<h3>Thiết kế tiện dụng</h3>
<p>Sản phẩm có phong cách thiết kế hiện đại, phù hợp với người dùng yêu thích sự đơn giản và dễ sử dụng.</p>
<h3>Đáp ứng nhu cầu cơ bản</h3>
<p>realme C75 là lựa chọn đáng tham khảo cho người dùng đang tìm kiếm một chiếc smartphone phục vụ công việc và giải trí hằng ngày.</p>'

    WHEN 32 THEN '<h2>HONOR Magic7 Pro – Smartphone cao cấp với trải nghiệm nổi bật</h2>
<p>HONOR Magic7 Pro là mẫu smartphone cao cấp hướng đến người dùng yêu thích công nghệ và mong muốn có trải nghiệm sử dụng toàn diện. Sản phẩm phù hợp cho nhu cầu làm việc, giải trí, chụp ảnh và sử dụng nhiều ứng dụng.</p>
<h3>Thiết kế cao cấp</h3>
<p>Điện thoại sở hữu phong cách thiết kế hiện đại, tạo điểm nhấn sang trọng và mang đến cảm giác nổi bật khi sử dụng.</p>
<h3>Trải nghiệm công nghệ</h3>
<p>HONOR Magic7 Pro hướng đến trải nghiệm sử dụng đa dạng, đáp ứng nhu cầu của người dùng thường xuyên sử dụng smartphone cho công việc và giải trí.</p>'

    WHEN 34 THEN '<h2>HONOR X9c 5G – Thiết kế hiện đại, trải nghiệm linh hoạt</h2>
<p>HONOR X9c 5G là mẫu smartphone dành cho người dùng cần một thiết bị hiện đại để phục vụ liên lạc, học tập, làm việc và giải trí. Sản phẩm kết hợp phong cách thiết kế trẻ trung với khả năng kết nối 5G.</p>
<h3>Thiết kế và hiển thị</h3>
<p>Máy có kiểu dáng hiện đại, màn hình rộng giúp người dùng thuận tiện khi xem phim, đọc nội dung và sử dụng các ứng dụng.</p>
<h3>Phù hợp với nhu cầu hằng ngày</h3>
<p>HONOR X9c 5G là lựa chọn đáng cân nhắc cho người dùng muốn tìm kiếm một chiếc điện thoại có thiết kế đẹp và trải nghiệm sử dụng linh hoạt.</p>'

ELSE description
END
WHERE id IN (
    1, 2, 3, 4,
    5, 6, 7, 8, 9, 10,
    11, 12, 13, 14, 15, 16,
    17, 18, 19, 20, 21,
    22, 23, 24, 25, 26, 27, 
    28, 29, 30, 31, 32, 34
);

-- Kiểm tra kết quả sau khi cập nhật
SELECT id, name, description
FROM products
WHERE id BETWEEN 1 AND 25
ORDER BY id ASC;

COMMIT;

