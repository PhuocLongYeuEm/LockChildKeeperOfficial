<!DOCTYPE html>
<html lang="vi" class="light">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="png" href="../assets/lolicon.png" />
        <title>Phòng Ngừa Lừa Đảo Online</title>
        <link rel="stylesheet" href="../css/styles.css" />
        <style>
            /* --- Section tiêu đề --- */
            section h1 {
                font-size: clamp(
                    2.6rem,
                    4vw,
                    4.5rem
                ); /* tự co giãn theo màn hình */
                font-weight: 700;
                color: var(--primary, #0f62b3);
                margin-bottom: 0.5rem;
            }

            section p {
                font-size: clamp(
                    1.8rem,
                    2.2vw,
                    3.5rem
                ); /* nhỏ hơn tiêu đề, cũng responsive */
                color: var(--muted-foreground, #333);
                max-width: 700px;
                margin: 0 auto;
                line-height: 1.6;
            }

            /* Căn giữa cho nội dung */
            section {
                text-align: center;
                padding: 5rem 1rem 3rem;
            }

            /* ===== Layout ảnh bay ra ngoài ===== */
            .prevention-card {
                position: relative;
                display: flex;
                flex-direction: column;
                margin: 3rem auto;
                max-width: 1100px;
                background-color: var(--card);
                color: var(--foreground);
                border-radius: 1rem;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
                overflow: visible;
                transition:
                    transform 0.3s ease,
                    box-shadow 0.3s ease;
                opacity: 0;
                transform: translateY(30px);
            }

            .prevention-card.visible {
                opacity: 1;
                transform: translateY(0);
            }

            .prevention-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
            }

            /* === Nội dung === */
            .card-content {
                padding: 3rem 2rem;
                max-width: 70%;
                z-index: 2;
            }

            .card-content h3 {
                font-size: 2rem;
                font-weight: 600;
                color: var(--foreground);
                margin-bottom: 0.75rem;
                text-align: left; /* ✅ Tiêu đề canh trái */
            }

            .card-content p {
                font-size: 1.3rem;
                color: var(--muted-foreground);
                line-height: 1.6;
                text-align: justify; /* ✅ Nội dung canh đều */
            }

            /* === Ảnh === */
            .card-image {
                flex: 0 0 45%;
                margin: 0 20px;
                border: 4px solid var(--primary);
                border-radius: 1rem;
                overflow: hidden;
            }

            .card-image img {
                width: 100%;
                height: auto;
                display: block;
                border-radius: 0.75rem;
            }

            /* === PC layout === */
            @media (min-width: 768px) {
                .prevention-card {
                    flex-direction: row;
                    align-items: center;
                    min-height: 340px;
                }

                .prevention-card:nth-child(even) {
                    flex-direction: row-reverse;
                }

                .card-content {
                    padding: 4rem 5rem;
                }
            }

            /* === Mobile layout === */
            @media (max-width: 767px) {
                .prevention-card {
                    flex-direction: column;
                    margin: 2rem 1rem;
                    padding: 1.5rem;
                }

                .card-image {
                    width: 90%;
                    margin: 0 auto 1.5rem auto;
                    border-width: 3px;
                }

                .card-content {
                    max-width: 100%;
                    padding: 1rem;
                }

                .card-content h3 {
                    font-size: 1.4rem;
                    text-align: left; /* ✅ Giữ tiêu đề canh trái cả mobile */
                    margin-bottom: 0.5rem;
                }

                .card-content p {
                    font-size: 1.2rem;
                    line-height: 1.5;
                    text-align: justify; /* ✅ Giữ canh đều nội dung */
                }
            }

            /* Giữ khoảng cách dưới header */
            main {
                padding-top: 50px !important;
            }

            /* === CARD CHÍNH === */
            .shadcn-card {
                background-color: rgba(
                    255,
                    76,
                    76,
                    0.05
                ); /* màu nền nhẹ từ "destructive" */
                border: 1px solid rgba(255, 76, 76, 0.2);
                border-radius: 1rem;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                padding: 1.5rem;
                margin: 3rem auto;
                max-width: 1100px;
                color: #222;
                transition:
                    transform 0.2s ease,
                    box-shadow 0.2s ease;
            }

            /* Hiệu ứng hover nhẹ */
            .shadcn-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 8px 18px rgba(0, 0, 0, 0.12);
            }

            /* === TIÊU ĐỀ === */
            .shadcn-card h4 {
                color: #1565c0; /* xanh chủ đạo */
                font-size: 2rem;
                font-weight: 600;
                margin-bottom: 0.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 0.4rem;
                text-align: center;
            }

            /* === NỘI DUNG CHÍNH === */
            .shadcn-card p {
                color: #555;
                font-size: 1.5rem;
                margin-bottom: 1rem;
                line-height: 1.6;
            }

            /* === LINK DANH SÁCH === */
            .shadcn-card .flex a {
                color: #1565c0;
                text-decoration: none;
                font-size: 1.5rem;
                font-weight: 600;
                transition:
                    color 0.2s ease,
                    text-decoration 0.2s ease;
            }

            .shadcn-card .flex a:hover {
                color: #d32f2f; /* đỏ nhấn mạnh khi hover */
                text-decoration: underline;
            }

            /* Giãn đều và đẹp */
            .shadcn-card .flex {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 0.75rem;
            }

            /* === RESPONSIVE === */
            @media (max-width: 768px) {
                .shadcn-card {
                    padding: 1.25rem;
                    margin: 1rem;
                }

                .shadcn-card h4 {
                    font-size: 1.1rem;
                }

                .shadcn-card p {
                    font-size: 0.95rem;
                }

                .shadcn-card .flex a {
                    font-size: 0.9rem;
                }
            }

            /* === KHỐI NỀN === */
            .emergency-box {
                background-color: #fff6f6;
                border: 1px solid #f5c2c7;
                border-radius: 12px;
                padding: 18px 20px;
                text-align: center;
                max-width: 1100px;
                margin: 30px auto 0;
                box-sizing: border-box;
            }

            /* === TIÊU ĐỀ === */
            .emergency-title {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                font-weight: 700;
                color: #1565c0;
                font-size: 2.5rem; /* Giữ nguyên trên PC */
                margin-bottom: 8px;
            }

            /* === MÔ TẢ === */
            .emergency-desc {
                font-size: 2rem;
                color: #555;
                margin-bottom: 10px;
            }

            /* === DANH SÁCH LIÊN HỆ === */
            .emergency-contacts {
                font-size: 2rem;
                color: #1565c0;
                font-weight: 500;
                line-height: 1.5;
            }

            /* === RESPONSIVE CHO ĐIỆN THOẠI === */
            @media (max-width: 600px) {
                .emergency-box {
                    margin: 1rem;
                    padding: 14px 12px;
                }

                .emergency-title {
                    font-size: 1.7rem; /* Nhỏ lại vừa khung điện thoại */
                }

                .emergency-desc {
                    font-size: 1.3rem;
                }

                .emergency-contacts {
                    font-size: 1.3rem;
                    line-height: 1.4;
                }
            }

            /* === CAROUSEL CSS EMBEDDED === */
            #carousel-wrapper {
                width: 100%;
                max-width: 1200px;
                margin: 40px auto;
                position: relative;
                overflow: hidden;
            }
            #carousel-track {
                display: flex;
                transition: transform 0.4s ease;
            }
            #carousel-track .prevention-card {
                min-width: 100%;
                max-width: 100%;
                margin: 0 auto;
                transition:
                    transform 0.22s ease,
                    box-shadow 0.22s ease;
            }
            .nav-btn {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                background: #2d77ff;
                border: none;
                color: white;
                font-size: 26px;
                width: 48px;
                height: 48px;
                border-radius: 50%;
                cursor: pointer;
                z-index: 20;
                display: flex;
                align-items: center;
                justify-content: center;
                transition:
                    transform 0.22s ease,
                    background 0.22s ease;
            }
            #prevBtn {
                left: 15px;
            }
            #nextBtn {
                right: 15px;
            }
            .nav-btn:hover {
                background: #1a5be0;
                transform: translateY(calc(-50% - 4px));
            }
        </style>
    </head>

    <body>
        <?php include 'navTra.php'; ?>
        <main class="pt-40 bg-background">
            <section class="text-center mb-12 pt-28">
                <h1 class="text-3xl md:text-4xl font-bold text-primary mb-4">
                    Kỹ Năng Phòng Chóng Và Xử Lí Tình Huống
                </h1>
                <p class="text-muted-foreground text-lg max-w-3xl mx-auto">
                    Cảnh giác – Chủ động – Bảo vệ bản thân và cộng đồng trước
                    các hình thức lừa đảo trực tuyến.
                </p>
            </section>

            <div id="carousel-wrapper">
                <button id="prevBtn" class="nav-btn">❮</button>

                <div id="carousel-track">
                    <!-- ===== TOÀN BỘ 8 CARD ===== -->

                    <div class="prevention-card btn-ol">
                        <div class="card-image">
                            <img
                                src="../assets/calm.png"
                                alt="Giữ vững tâm lý"
                            />
                        </div>
                        <div class="card-content">
                            <h3>1. Giữ bình tĩnh, không hoảng loạn</h3>
                            <p>
                                Đọc kĩ tin nhắn (tình huống), không phản ứng vội
                                vàng Đừng vội chuyển tiền, gửi thông tin cá
                                nhân, hay làm theo yêu cầu. Nếu nghi ngờ, dừng
                                lại và cân nhắc trước mọi bước đi
                            </p>
                        </div>
                    </div>

                    <div class="prevention-card btn-ol">
                        <div class="card-image">
                            <img
                                src="../assets/Uncall.png"
                                alt="Kiểm chứng thông tin"
                            />
                        </div>
                        <div class="card-content">
                            <h3>2. Ngừng tương tác ngay</h3>
                            <p>
                                Chấm dứt mọi liên lạc: dừng nhắn tin, không gọi
                                lại và tuyệt đối không nhấp vào đường link lạ.
                                Nếu nhận cuộc gọi video hoặc âm thanh bất ngờ,
                                hãy tắt ngay lập tức để bảo vệ hình ảnh và giọng
                                nói của mình.
                            </p>
                        </div>
                    </div>

                    <div class="prevention-card btn-ol">
                        <div class="card-image">
                            <img
                                src="../assets/Savr.png"
                                alt="Kiểm chứng thông tin"
                            />
                        </div>
                        <div class="card-content">
                            <h3>3. Lưu giữ bằng chứng</h3>
                            <p>
                                Bắt trọn bằng ảnh: chụp màn hình mọi đoạn tin,
                                số gọi và trang cá nhân khả nghi. Lưu nhật ký sự
                                kiện: ghi cẩn thận thời gian, nội dung và cách
                                họ liên hệ. Sao chép an toàn: gửi bản sao cho
                                phụ huynh hoặc lưu trữ trên cloud để tránh mất
                                dữ liệu.
                            </p>
                        </div>
                    </div>

                    <div class="prevention-card btn-ol">
                        <div class="card-image">
                            <img
                                src="../assets/warning.png"
                                alt="Kiểm chứng thông tin"
                            />
                        </div>
                        <div class="card-content">
                            <h3>4. Kiểm chứng thông tin</h3>
                            <p>
                                Khi có người lạ giả danh “người thân gặp nạn”,
                                hãy bình tĩnh gọi trực tiếp cho người đó hoặc
                                liên hệ người thân khác để xác nhận. Tra cứu tại
                                nguồn chính thống như trường học, cơ quan hoặc
                                tổ chức thật để kiểm tra độ xác thực của thông
                                tin.
                            </p>
                        </div>
                    </div>

                    <div class="prevention-card btn-ol">
                        <div class="card-image">
                            <img
                                src="../assets/whap.png"
                                alt="Bảo mật tài khoản"
                            />
                        </div>
                        <div class="card-content">
                            <h3>5. Báo ngay cho người đáng tin cậy</h3>
                            <p>
                                Học sinh: Khi gặp tình huống bất thường, hãy lập
                                tức kể cho cha mẹ hoặc thầy cô để được giúp đỡ.
                                Phụ huynh/người lớn: Báo ngay cho cơ quan chức
                                năng, công an địa phương hoặc Tổng đài 111 –
                                đường dây nóng bảo vệ trẻ em.
                            </p>
                        </div>
                    </div>

                    <div class="prevention-card btn-ol">
                        <div class="card-image">
                            <img
                                src="../assets/knp.png"
                                alt="Báo cáo hành vi"
                            />
                        </div>
                        <div class="card-content">
                            <h3>6. Không đi gặp mặt riêng</h3>
                            <p>
                                Tuyệt đối tránh việc gặp người lạ ở nơi vắng vẻ
                                hoặc đi một mình. Nếu buộc phải gặp, hãy đi cùng
                                người thân và chọn địa điểm công cộng, đông
                                người.
                            </p>
                        </div>
                    </div>

                    <div class="prevention-card btn-ol">
                        <div class="card-image">
                            <img
                                src="../assets/security.png"
                                alt="Báo cáo hành vi"
                            />
                        </div>
                        <div class="card-content">
                            <h3>7. Chủ động bảo vệ thiết bị</h3>
                            <p>
                                Đặt mật khẩu mạnh, bật xác thực hai bước. Không
                                cài ứng dụng lạ, không chia sẻ mã OTP hoặc mật
                                khẩu cho bất kỳ ai.
                            </p>
                        </div>
                    </div>

                    <div class="prevention-card btn-ol">
                        <div class="card-image">
                            <img
                                src="../assets/Speakup.png"
                                alt="Báo cáo hành vi"
                            />
                        </div>
                        <div class="card-content">
                            <h3>8. Báo cáo và ngăn chặn</h3>
                            <p>
                                Dùng tính năng báo cáo hoặc chặn trên mạng xã
                                hội để ngăn tài khoản lừa đảo. Nếu bị đe dọa,
                                hãy báo ngay cho cơ quan chức năng.
                            </p>
                        </div>
                    </div>
                </div>

                <button id="nextBtn" class="nav-btn">❯</button>
            </div>

            <a
                href="https://tuoitrethudo.vn/khong-mot-minh-khoi-dong-chien-dich-bao-ve-hoc-sinh-truc-tuyen-291377.html"
            ></a>
            <div
                class="shadcn-card rounded-xl border text-card-foreground shadow-sm mt-16 p-6 md:p-8 bg-destructive/5 border-destructive/20 max-w-4xl mx-auto"
            >
                <div class="text-center">
                    <h4
                        class="text-lg font-semibold text-primary mb-2 flex items-center justify-center gap-2"
                    >
                        Một số thông tin thú vị về đường dây nóng hỗ trợ trẻ em
                    </h4>
                    <p class="text-muted-foreground leading-relaxed mb-4">
                        Tìm hiểu tại:
                    </p>
                    <div
                        class="flex flex-wrap justify-center gap-4 text-sm text-primary font-semibold"
                    >
                        <span
                            ><a
                                href="https://tuoitrethudo.vn/khong-mot-minh-khoi-dong-chien-dich-bao-ve-hoc-sinh-truc-tuyen-291377.html"
                                >Tuổi trẻ thủ đô</a
                            ></span
                        >
                        <span
                            ><a
                                href="https://www.facebook.com/share/p/14LtpRDneW8/?mibextid=wwXIfr"
                                >Facebook</a
                            ></span
                        >
                        <span
                            ><a
                                href="https://dantri.com.vn/giao-duc/3-cach-giup-hoc-sinh-sinh-vien-day-lui-bat-coc-truc-tuyen-20251011183510248.htm"
                                >Dân Trí</a
                            ></span
                        >
                    </div>
                </div>
            </div>
            <br />

            <div
                style="
                    border: 2px solid #ccc;
                    border-radius: 10px;
                    overflow: hidden;
                    max-width: 1100px;
                    margin: auto;
                "
            >
                <iframe
                    src="https://heyzine.com/flip-book/b094a159d7.html"
                    width="100%"
                    height="800"
                    frameborder="0"
                    allowfullscreen
                ></iframe>
            </div>
            <?php include 'emergency-contact.php'; ?>
        </main>
        <footer class="bg-card border-t border-border py-12 mt-20">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h4 class="text-lg font-semibold mb-2 text-primary">
                    Tuyên Truyền Phòng Ngừa Lừa Đảo Online
                </h4>
                <p
                    class="text-muted-foreground leading-relaxed max-w-2xl mx-auto"
                >
                    Chung tay xây dựng môi trường mạng an toàn – Nhận biết sớm,
                    phản ứng đúng và bảo vệ bản thân trước mọi hình thức lừa
                    đảo.
                </p>
                <p class="text-sm text-muted-foreground mt-6">
                    © 2025 Phòng Ngừa Lừa Đảo Online. Không thu thập dữ liệu
                    người dùng.
                </p>
            </div>
        </footer>
        <script>
            const cards = document.querySelectorAll(".prevention-card");
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("visible");
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.2 },
            );
            cards.forEach((card) => observer.observe(card));
        </script>

        <script>
            /* === CAROUSEL JS EMBEDDED === */
            let currentIndex = 0;
            const track = document.getElementById("carousel-track");
            const carouselCards = document.querySelectorAll(".prevention-card");
            const total = carouselCards.length;

            function updateCarousel() {
                const width = carouselCards[0].offsetWidth;
                track.style.transform = `translateX(-${currentIndex * width}px)`;
            }

            document.getElementById("nextBtn").addEventListener("click", () => {
                currentIndex = (currentIndex + 1) % total;
                updateCarousel();
            });

            document.getElementById("prevBtn").addEventListener("click", () => {
                currentIndex = (currentIndex - 1 + total) % total;
                updateCarousel();
            });

            setInterval(() => {
                currentIndex = (currentIndex + 1) % total;
                updateCarousel();
            }, 5000);

            window.addEventListener("resize", updateCarousel);
        </script>
    </body>
</html>
