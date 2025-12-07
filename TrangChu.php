<!DOCTYPE html>
<html lang="vi" class="light">
    <head>
        <meta charset="UTF-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0, maximum-scale=1"
        />
        <title>
            Lock Child Keeper - Bảo vệ an toàn học sinh - Phát Hiện Hành Vi Nguy
            Hiểm Trên Mạng
        </title>
        <meta
            name="description"
            content="Nền tảng an toàn trực tuyến giúp nhận biết và cảnh báo sớm các hành vi đáng ngờ như dụ dỗ, bắt cóc hoặc gạ gẫm trên mạng xã hội, nhằm bảo vệ học sinh cấp THCS."
        />
        <link rel="icon" type="png" href="assets/lolicon.png" />
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?
        family=Architects+Daughter&
        family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&
        family=Fira+Code:wght@300..700&
        family=Geist+Mono:wght@100..900&
        family=Geist:wght@100..900&
        family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&
        family=IBM+Plex+Sans:ital,wght@0,100..700;1,100..700&
        family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&
        family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&
        family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&
        family=Lora:ital,wght@0,400..700;1,400..700&
        family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&
        family=Montserrat:ital,wght@0,100..900;1,100..900&
        family=Open+Sans:ital,wght@0,300..800;1,300..800&
        family=Outfit:wght@100..900&
        family=Oxanium:wght@200..800&
        family=Playfair+Display:ital,wght@0,400..900;1,400..900&
        family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&
        family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;
          1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&
        family=Roboto+Mono:ital,wght@0,100..700;1,100..700&
        family=Roboto:ital,wght@0,100..900;1,100..900&
        family=Source+Code+Pro:ital,wght@0,200..900;1,200..900&
        family=Source+Serif+4:ital,opsz,wght@0,8..60,200..900;1,8..60,200..900&
        family=Space+Grotesk:wght@300..700&
        family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&
        display=swap"
            rel="stylesheet"
        />
        <style>
            	#ai-analyzer {
            		display: none;
            		padding: 50px 20px;
            		text-align: center;
            		background: #fff; !important
            		border: 2px solid #90caf9;   !important
            		box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            		animation: fadeIn 0.5s ease-in-out;
            		position: relative;
            		overflow: visible;
            		scroll-margin-top: 100px;
            }

            body.dark-mode #ai-analyzer {
            		background: #3b485d; !important
            		border: 2px solid #90caf9;   !important
            }

            #about-online-kidnapping {
            	scroll-margin-top: 80px;
            	padding: 4rem 1rem;

            	backdrop-filter: blur(3px); /* nhẹ hơn, không che màu nội dung */
            }

            /* Thẻ info-box */
            #about-online-kidnapping .info-box {
            	border-radius: 20px;
            	border: 1px solid rgba(229, 231, 235, 0.7); /* viền mờ nhẹ */
            	box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            	max-width: 900px;
            	margin: 0 auto;
            	padding: 3rem 2rem;
            	text-align: center;
            	transition: transform 0.3s ease, box-shadow 0.3s ease;
            	backdrop-filter: blur(8px); /* chỉ làm mờ nền sau, không làm đục chữ */
            }

            	@media (max-width: 768px){
             .info-box h1 { font-size: 1.6rem; }
             .info-box p { font-size: 1.1rem; }
            	}


            #about-online-kidnapping .info-box:hover {
            	transform: translateY(-3px);
            	box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            }

            /* Tiêu đề */
            #about-online-kidnapping h2 {
            	color: #1f2937; /* màu tối rõ hơn */
            	font-size: 2rem;
            	font-weight: 600;
            	margin-bottom: 1rem;
            	letter-spacing: 0.3px;
            	display: flex;
            	align-items: center;
            	justify-content: center;
            	gap: 10px;
            }

            #about-online-kidnapping h2 svg {
            	width: 35px;
            	height: 35px;
            	color: #e63946; /* vẫn giữ đỏ cảnh báo */
            	flex-shrink: 0;
            }

            @media (min-width: 768px) {
            	#about-online-kidnapping h2 {
            		font-size: 2.4rem;
            	}
            }

            /* Đoạn văn */
            #about-online-kidnapping p {
            	color: #000;
            	font-size: 1.1rem;
            	line-height: 1.8;
            	text-align: justify;
            }

            body.dark-mode #about-online-kidnapping p {
            	color: #fff
            }

            #about-online-kidnapping p b {
            	color: #000; /* chữ in đậm rõ ràng */
            }

            body.dark-mode #about-online-kidnapping p b {
            	color: #eee; /* chữ in đậm rõ ràng */
            }

            /* 🌊 Thanh tiêu đề xanh đậm */
            #ai-analyzer header {
            	background: #1565c0;          /* xanh đậm sang trọng */
            	color: #ff7043;               /* chữ trắng rõ nét */
            	padding: 12px;
            	border-radius: 8px;
            	margin-bottom: 20px;
            	font-weight: 700;
            	font-size: 20px;
            	letter-spacing: 0.5px;
            }

            @keyframes fadeIn {
            	from { opacity: 0; transform: translateY(20px); }
            	to { opacity: 1; transform: translateY(0); }
            }


            #result {
            	max-height: 350px;             /* không quá cao */
            	overflow-y: auto;              /* có thanh cuộn khi dài */
            	padding: 12px;
            	background: rgba(255, 255, 255, 0.8);
            	border: 1px solid rgba(0, 0, 0, 0.1);
            	border-radius: 8px;
            	margin-top: 15px;
            	scroll-margin-top: 100px;      /* giúp khi cuộn tự động không bị che */
            }

            .emergency-box {
              background-color: #fff6f6;
              border: 1px solid #f5c2c7;
              border-radius: 12px;
              padding: 18px 20px;
              text-align: center;
              max-width: 1200px;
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
              font-size: 3rem; /* Giữ nguyên trên PC */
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
            	padding: 14px 12px;
              }

              .emergency-title {
            	font-size: 1.5rem; /* Nhỏ lại vừa khung điện thoại */
              }

              .emergency-desc {
            	font-size: 1.35rem;
              }

              .emergency-contacts {
            	font-size: 1.25rem;
            	line-height: 1.4;
              }
            }

            .useful-links {
              border: 1px solid #222;
              border-radius: 10px;
              padding: 20px;
            }

            .link-list {
              display: flex;
              flex-direction: column; /* ⬅ xếp dọc từng link một */
              gap: 10px;              /* khoảng cách giữa các link */
            }

            .link-list a {
              display: block;          /* mỗi link chiếm 1 hàng riêng */
              color: #001a80;
              text-decoration: none;
              font-weight: 600;
            }

            .link-list a:hover {
              text-decoration: underline;
            }
        </style>
        <link rel="stylesheet" href="css/styles.css" />
    </head>
    <body style="padding-top: 0px">
        <div id="root">
            <div
                role="region"
                aria-label="Notifications (F8)"
                tabindex="-1"
                style="pointer-events: none"
            >
                <ol
                    tabindex="-1"
                    class="fixed top-0 z-[100] flex max-h-screen w-full flex-col-reverse p-4 sm:bottom-0 sm:right-0 sm:top-auto sm:flex-col md:max-w-[420px]"
                ></ol>
            </div>
            <div class="min-h-screen shadcn-card">
                <?php include 'navTra.php'; ?>
                <main class="pt-16">
                    <!-- Mục Tải Xuống -->
                    <section class="py-8 md:py-12 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-900 dark:to-gray-800 border-b border-border">
                        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                            <div class="flex flex-col md:flex-row items-center justify-between gap-4 p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                            <polyline points="7 10 12 15 17 10"></polyline>
                                            <line x1="12" y1="15" x2="12" y2="3"></line>
                                        </svg>
                                    </div>
                                    <div>
                                        <h2 class="text-xl md:text-2xl font-bold text-foreground mb-1">📥 Tải Xuống Tài Liệu</h2>
                                        <p class="text-sm md:text-base text-muted-foreground">Tài liệu hướng dẫn, ứng dụng và tài nguyên hữu ích</p>
                                    </div>
                                </div>
                                <a href="download.php" class="btn-ol inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 hover-elevate active-elevate-2 shadow-xs active:shadow-none min-h-10 rounded-md px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white transition-colors">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                    Tải Xuống Ngay
                                </a>
                            </div>
                        </div>
                    </section>
                    <section
                        class="relative min-h-[80vh] flex items-center justify-center overflow-hidden"
                    >
                        <div class="absolute inset-0"></div>
                        <div
                            class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center py-20"
                        >
                            <div
                                class="whitespace-nowrap inline-flex items-center rounded-md border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 hover-elevate border-transparent bg-secondary text-secondary-foreground mb-6"
                                data-testid="badge-safety"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-lock w-4 h-4 mr-2 inline"
                                >
                                    <rect
                                        width="18"
                                        height="11"
                                        x="3"
                                        y="11"
                                        rx="2"
                                        ry="2"
                                    ></rect>
                                    <path
                                        d="M7 11V7a5 5 0 0 1 10 0v4"
                                    ></path></svg
                                >An toàn - Không lưu dữ liệu
                            </div>
                            <div class="info-box">
                                <h1
                                    class="text-4xl md:text-5xl lg:text-6xl font-bold text-foreground mb-6"
                                    data-testid="text-hero-title"
                                >
                                    Bảo Vệ Học Sinh Trước<br /><span
                                        class="text-primary"
                                        >Hành Vi Nguy Hiểm Trên Mạng</span
                                    >
                                </h1>
                                <p
                                    data-replit-metadata="client/src/components/hero.tsx:54:8"
                                    class="text-lg md:text-xl text-muted-foreground leading-relaxed mb-8 max-w-3xl mx-auto"
                                    data-testid="text-hero-description"
                                >
                                    Nền tảng an toàn trực tuyến giúp nhận biết
                                    và cảnh báo sớm các hành vi đáng ngờ như dụ
                                    dỗ, bắt cóc hoặc gạ gẫm trên mạng xã hội,
                                    nhằm bảo vệ học sinh cấp THCS.
                                </p>
                            </div>
                            <div
                                class="flex flex-col sm:flex-row gap-4 justify-center items-center"
                            >
                                <button
                                    class="btn-ol inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 hover-elevate active-elevate-2 shadow-xs active:shadow-none min-h-10 rounded-md px-8"
                                    data-testid="button-analyze-now"
                                >
                                    <img
                                        class="w-5 h-5"
                                        src="https://icons.veryicon.com/png/o/business/erp-system-background-icon/analysis-10.png"
                                    />Phân tích nội dung
                                </button>
                                <button
                                    class="btn-ol inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 hover-elevate active-elevate-2 shadow-xs active:shadow-none min-h-10 rounded-md px-8"
                                    data-testid="button-learn-more"
                                    href="#prevention"
                                >
                                    Giải pháp phòng ngừa
                                </button>
                            </div>
                            <div
                                class="mt-12 flex flex-wrap justify-center gap-8 text-sm text-muted-foreground"
                            >
                                <div
                                    class="flex items-center gap-2"
                                    data-testid="indicator-ai"
                                >
                                    <div
                                        class="w-2 h-2 rounded-full bg-chart-3"
                                    ></div>
                                    <span>An toàn cho trẻ em</span>
                                </div>
                                <div
                                    class="flex items-center gap-2"
                                    data-testid="indicator-privacy"
                                >
                                    <div
                                        class="w-2 h-2 rounded-full bg-chart-3"
                                    ></div>
                                    <span>Cảnh báo nguy hiểm</span>
                                </div>
                                <div
                                    data-replit-metadata="client/src/components/hero.tsx:88:10"
                                    class="flex items-center gap-2"
                                    data-testid="indicator-free"
                                >
                                    <div
                                        class="w-2 h-2 rounded-full bg-chart-3"
                                    ></div>
                                    <span>Hỗ trợ miễn phí</span>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section
                        class="py-16 md:py-20 bg-muted/30"
                        id="how-it-works"
                    >
                        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                            <!-- === KHỐI AI PHÂN TÍCH === -->
                            <section
                                style="border-radius: 12px"
                                id="ai-analyzer"
                                class="info-box"
                            >
                                <header>
                                    ⚠️ Scam Warning - AI Phân Tích Nội Dung
                                </header>

                                <main>
                                    <p>
                                        Nhập đoạn văn, tin nhắn hoặc bình luận
                                        cần kiểm tra:
                                    </p>
                                    <textarea
                                        id="inputText"
                                        placeholder="Ví dụ: Bạn đã may mắn trúng thưởng chương trình bốc thăm ngẫu nhiên trong 10.000 học sinh THCS cả nước với phần thưởng 100.000$, bạn có muốn nhận không ?"
                                        style="
                                            width: 100%;
                                            max-width: 600px;
                                            height: 120px;
                                            border-radius: 10px;
                                            padding: 10px;
                                        "
                                    ></textarea>
                                    <br /><br />
                                    <button
                                        id="analyzeBtn"
                                        style="
                                            padding: 10px 20px;
                                            border-radius: 10px;
                                            cursor: pointer;
                                            background: #0078ff;
                                            color: white;
                                            border: none;
                                        "
                                    >
                                        🚀 Phân tích ngay
                                    </button>
                                    <div
                                        id="result"
                                        style="
                                            margin-top: 20px;
                                            text-align: left;
                                            max-width: 600px;
                                            margin-inline: auto;
                                        "
                                    ></div>
                                </main>
                            </section>
                            <!-- === HẾT KHỐI AI PHÂN TÍCH === -->
                            <br /><br />
                            <section
                                class="shadow-sm p-6 md:p-8 hover-elevate transition-all duration-300"
                                id="about-online-kidnapping"
                            >
                                <div
                                    class="info-box flex flex-col items-start gap-4"
                                >
                                    <div
                                        class="w-16 h-16 rounded-xl bg-primary/10 flex items-center justify-center overflow-hidden"
                                    >
                                        <svg
                                            class="w-10 h-10 text-primary"
                                            fill="none"
                                            stroke="currentColor"
                                            viewbox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >
                                            <path
                                                d="M12 9v2m0 4h.01M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                            ></path>
                                        </svg>
                                    </div>
                                    <!-- Text content -->
                                    <div>
                                        <h2
                                            class="text-xl font-semibold text-foreground mb-2 flex items-center gap-2"
                                        >
                                            Bắt cóc trực tuyến là gì?
                                        </h2>
                                        <p
                                            class="text-muted-foreground leading-relaxed"
                                        >
                                            <b>Bắt cóc trực tuyến</b> là hình
                                            thức tội phạm mạng trong đó kẻ xấu
                                            sử dụng Internet, mạng xã hội hoặc
                                            trò chơi trực tuyến để tiếp cận và
                                            thao túng trẻ em. Chúng thường giả
                                            danh bạn bè, gửi quà tặng, hoặc tạo
                                            lòng tin nhằm lừa đảo, chiếm đoạt
                                            thông tin cá nhân, thậm chí dụ dỗ
                                            gặp mặt ngoài đời. <br /><br />
                                            Việc nhận biết sớm các dấu hiệu đáng
                                            ngờ và trò chuyện cởi mở giữa cha mẹ
                                            và con cái là biện pháp quan trọng
                                            giúp ngăn chặn nguy cơ này.
                                        </p>
                                    </div>
                                </div>
                            </section>
                            <br /><br />
                            <div class="info-box">
                                <h2
                                    class="text-3xl md:text-4xl font-semibold text-foreground mb-4 flex items-center justify-center gap-3"
                                    data-testid="text-prevention-title"
                                    id="prevention"
                                >
                                    Giải Pháp Phòng Ngừa
                                </h2>
                                <p
                                    class="text-muted-foreground leading-relaxed max-w-3xl mx-auto mt-4 mb-8"
                                    data-testid="text-prevention-description"
                                >
                                    Các biện pháp toàn diện giúp học sinh, phụ
                                    huynh và giáo viên bảo vệ trẻ em khỏi nguy
                                    cơ trên mạng xã hội.
                                </p>
                                <div
                                    class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 mt-8"
                                >
                                    <div
                                        class="shadcn-card rounded-xl border bg-card border-card-border text-card-foreground shadow-sm p-6 md:p-8 hover-elevate transition-all duration-300"
                                        data-testid="solution-card-0"
                                    >
                                        <div
                                            class="flex flex-col items-start gap-4"
                                        >
                                            <div
                                                class="w-16 h-16 rounded-xl bg-primary/10 flex items-center justify-center overflow-hidden"
                                            >
                                                <img
                                                    class="w-14 h-15"
                                                    src="assets/warning.png"
                                                />
                                            </div>
                                            <div>
                                                <h3
                                                    class="text-xl font-semibold text-foreground mb-2"
                                                    data-testid="solution-title-0"
                                                >
                                                    Kiểm chứng thông tin
                                                </h3>
                                                <p
                                                    class="text-muted-foreground leading-relaxed"
                                                    data-testid="solution-description-0"
                                                >
                                                    Khi có người lạ giả danh
                                                    “người thân gặp nạn”, hãy
                                                    bình tĩnh gọi trực tiếp cho
                                                    người đó hoặc liên hệ với
                                                    người thân khác để xác nhận.
                                                    Kiểm tra thông tin tại nguồn
                                                    chính thống như trường học,
                                                    cơ quan hoặc tổ chức.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="shadcn-card rounded-xl border bg-card border-card-border text-card-foreground shadow-sm p-6 md:p-8 hover-elevate transition-all duration-300"
                                        data-testid="solution-card-1"
                                    >
                                        <div
                                            class="flex flex-col items-start gap-4"
                                        >
                                            <div
                                                class="w-16 h-16 rounded-xl bg-primary/10 flex items-center justify-center"
                                            >
                                                <img
                                                    class="lucide lucide-lock w-16 h-16 text-chart-2"
                                                    src="assets/scrrt.png"
                                                />
                                            </div>
                                            <div>
                                                <h3
                                                    class="text-xl font-semibold text-foreground mb-2"
                                                    data-testid="solution-title-1"
                                                >
                                                    Bảo Mật Tài Khoản
                                                </h3>
                                                <p
                                                    class="text-muted-foreground leading-relaxed"
                                                    data-testid="solution-description-1"
                                                >
                                                    Chủ động phản ứng: sử dụng
                                                    tính năng báo cáo hoặc chặn
                                                    tài khoản lừa đảo trên mạng
                                                    xã hội. Nếu gặp tống tiền
                                                    hay đe dọa, báo ngay cho cơ
                                                    quan chức năng để được hỗ
                                                    trợ.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="shadcn-card rounded-xl border bg-card border-card-border text-card-foreground shadow-sm p-6 md:p-8 hover-elevate transition-all duration-300"
                                        data-testid="solution-card-2"
                                    >
                                        <div
                                            class="flex flex-col items-start gap-4"
                                        >
                                            <div
                                                class="w-16 h-16 rounded-xl bg-primary/10 flex items-center justify-center"
                                            >
                                                <img
                                                    class="w-16 h-16"
                                                    src="assets/Speakup.png"
                                                />
                                            </div>
                                            <div>
                                                <h3
                                                    class="text-xl font-semibold text-foreground mb-2"
                                                    data-testid="solution-title-2"
                                                >
                                                    Báo Cáo Hành Vi
                                                </h3>
                                                <p
                                                    class="text-muted-foreground leading-relaxed"
                                                    data-testid="solution-description-2"
                                                >
                                                    Học sinh: Khi gặp tình huống
                                                    bất thường, hãy lập tức kể
                                                    cho cha mẹ hoặc thầy cô biết
                                                    để được giúp đỡ kịp thời.
                                                    Phụ huynh/người lớn: Báo
                                                    ngay cho cơ quan chức năng,
                                                    công an địa phương hoặc Tổng
                                                    đài 111 – đường dây nóng bảo
                                                    vệ trẻ em.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="shadcn-card rounded-xl border bg-card border-card-border text-card-foreground shadow-sm p-6 md:p-8 hover-elevate transition-all duration-300"
                                        data-testid="solution-card-3"
                                    >
                                        <div
                                            class="flex flex-col items-start gap-4"
                                        >
                                            <div
                                                class="w-16 h-16 rounded-xl bg-primary/10 flex items-center justify-center"
                                            >
                                                <img
                                                    class="w-16 h-16"
                                                    src="assets/clam.png"
                                                />
                                            </div>
                                            <div>
                                                <h3
                                                    class="text-xl font-semibold text-foreground mb-2"
                                                    data-testid="solution-title-3"
                                                >
                                                    Giữ Vững Tâm Lý
                                                </h3>
                                                <p
                                                    class="text-muted-foreground leading-relaxed"
                                                    data-testid="solution-description-3"
                                                >
                                                    Đọc kĩ tin nhắn (tình
                                                    huống), không phản ứng vội
                                                    vàng Đừng vội chuyển tiền,
                                                    gửi thông tin cá nhân, hay
                                                    làm theo yêu cầu. Nếu nghi
                                                    ngờ, dừng lại và cân nhắc
                                                    trước mọi bước đi.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php include 'emergency-contact.php'; ?>
                            </div>
                        </div>
                    </section>
                    <section class="py-16 md:py-20 bg-muted/30">
                        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                            <h2
                                class="text-3xl md:text-4xl font-semibold text-foreground mb-8 text-center"
                            >
                                Video Tham Khảo
                            </h2>
                            <div
                                class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 mb-12"
                            >
                                <div
                                    class="shadcn-card rounded-xl border bg-card border-card-border text-card-foreground shadow-sm p-6 md:p-8 hover-elevate transition-all duration-300"
                                >
                                    <h3
                                        class="text-xl font-semibold text-foreground mb-4"
                                    >
                                        Vạch trần chiêu trò "bắt cóc trực tuyến"
                                    </h3>
                                    <video controls class="w-full rounded-lg">
                                        <source
                                            src="assets/video1 (1).mp4"
                                            type="video/mp4"
                                        />
                                        Trình duyệt của bạn không hỗ trợ video.
                                    </video>
                                </div>
                                <div
                                    class="shadcn-card rounded-xl border bg-card border-card-border text-card-foreground shadow-sm p-6 md:p-8 hover-elevate transition-all duration-300"
                                >
                                    <h3
                                        class="text-xl font-semibold text-foreground mb-4"
                                    >
                                        Kịch bản lừa đảo bắt cóc online "thao
                                        túng tâm lý" nhiều nạn nhân"
                                    </h3>
                                    <video controls class="w-full rounded-lg">
                                        <source
                                            src="assets/video1 (2).mp4"
                                            type="video/mp4"
                                        />
                                        Trình duyệt của bạn không hỗ trợ video.
                                    </video>
                                </div>
                            </div>
                            <div
                                class="useful-links shadcn-card rounded-xl border bg-card border-card-border text-card-foreground shadow-sm p-6 md:p-8"
                            >
                                <h3
                                    class="text-xl font-semibold text-foreground mb-4"
                                >
                                    Liên Kết Hữu Ích
                                </h3>
                                <ul class="space-y-2 text-muted-foreground">
                                    <li>
                                        <a
                                            href="https://vt.tiktok.com/ZSyQhDxaq/"
                                            class="hover:text-primary transition-colors"
                                            >- TỔNG ĐÀI 111 - Tổng đài quốc gia
                                            bảo vệ trẻ em</a
                                        >
                                    </li>

                                    <li>
                                        <a
                                            href="thongbao.pdf"
                                            class="hover:text-primary transition-colors"
                                            target="_blank"
                                            >- CÔNG AN Thông báo phương thức,
                                            thủ đoạn "Bắt cóc online"</a
                                        >
                                    </li>

                                    <li>
                                        <a
                                            href="https://youtu.be/cgixtj8rYWQ?si=t_OYuYLu4er7hxww"
                                            class="hover:text-primary transition-colors"
                                            >- ANTV - Chiêu trò "Bắt cóc
                                            online"</a
                                        >
                                    </li>

                                    <li>
                                        <a
                                            href="https://youtu.be/xaPW-_16Isk?si=HQgNtHFSOcMRaKKX"
                                            class="hover:text-primary transition-colors"
                                            >- VTV24 - Thủ đoạn “Bắt cóc trực
                                            tuyến”</a
                                        >
                                    </li>

                                    <li>
                                        <a
                                            href="https://youtu.be/QsKC1pHvsQ4?si=GCB5Ae2PLS1Q97sc"
                                            class="hover:text-primary transition-colors"
                                            >- VTV24 - Chiến dịch "Không một
                                            mình"</a
                                        >
                                    </li>

                                    <li>
                                        <a
                                            href="https://youtu.be/EUQTu3pDcvE?si=Y8i6w0VIen76pmEG"
                                            class="hover:text-primary transition-colors"
                                            >- VTV SHOWS - Bài hát chủ đề chiến
                                            dịch "Không một mình"</a
                                        >
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </section>
                </main>
                <footer class="bg-card border-t border-border py-12">
                    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                            <div>
                                <div class="flex items-center gap-2 mb-4">
                                    <svg
                                        class="lucide lucide-shield w-6 h-6 text-primary"
                                        fill="none"
                                        height="24"
                                        stroke="currentColor"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        viewbox="0 0 24 24"
                                        width="24"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"
                                        ></path>
                                    </svg>
                                    <h3
                                        class="text-lg font-semibold text-foreground mb-4"
                                    >
                                        Bảo Vệ Học Sinh
                                    </h3>
                                </div>
                                <p
                                    class="text-sm text-muted-foreground leading-relaxed"
                                    data-testid="text-footer-about"
                                >
                                    Nền tảng an toàn trực tuyến giúp nhận biết
                                    và cảnh báo sớm các hành vi đáng ngờ như dụ
                                    dỗ, bắt cóc hoặc gạ gẫm trên mạng xã hội,
                                    nhằm bảo vệ học sinh cấp THCS.
                                </p>
                            </div>
                            <div>
                                <h3
                                    class="text-lg font-semibold text-foreground mb-4"
                                >
                                    Liên Hệ
                                </h3>
                                <div class="space-y-3">
                                    <div class="flex items-center gap-2">
                                        <svg
                                            class="lucide lucide-mail w-4 h-4 text-muted-foreground"
                                            fill="none"
                                            height="24"
                                            stroke="currentColor"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            viewbox="0 0 24 24"
                                            width="24"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >
                                            <rect
                                                height="16"
                                                rx="2"
                                                width="20"
                                                x="2"
                                                y="4"
                                            ></rect>
                                            <path
                                                d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"
                                            ></path></svg
                                        ><span
                                            class="text-sm text-muted-foreground"
                                            data-testid="text-footer-email"
                                            >ngocntt.tdn@ta.sgdbinhduong.edu.vn</span
                                        >
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg
                                            class="lucide lucide-github w-4 h-4 text-muted-foreground"
                                            fill="none"
                                            height="24"
                                            stroke="currentColor"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            viewbox="0 0 24 24"
                                            width="24"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >
                                            <path
                                                d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"
                                            ></path>
                                            <path
                                                d="M9 18c-4.51 2-5-2-7-2"
                                            ></path></svg
                                        ><a
                                            class="text-sm text-muted-foreground hover:text-primary transition-colors"
                                            data-testid="link-footer-github"
                                            href="https://github.com/PhuocLongYeuEm"
                                            rel="noopener noreferrer"
                                            target="_blank"
                                            >GitHub</a
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="pt-8 border-t border-border flex flex-col md:flex-row justify-between items-center gap-4"
                        >
                            <p
                                class="text-sm text-muted-foreground"
                                data-testid="text-footer-copyright"
                            >
                                © 2025 Bảo Vệ Học Sinh.
                            </p>
                            <div
                                class="flex items-center gap-2 text-sm text-muted-foreground"
                            >
                                <span> </span
                                ><span
                                    class="font-semibold text-primary"
                                    data-testid="text-footer-tech"
                                >
                                </span>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script>
            function smoothNavigate(url) {
                document.body.classList.add("fade-out");
                setTimeout(() => {
                    window.location.href = url;
                }, 300);
            }

            window.addEventListener("DOMContentLoaded", () => {
                document.body.classList.add("fade-in");
            });
        </script>
        <script>
            document
                .querySelector('[data-testid="button-analyze-now"]')
                .addEventListener("click", () => {
                    const analyzer = document.getElementById("ai-analyzer");
                    analyzer.style.display = "block";
                    analyzer.scrollIntoView({ behavior: "smooth" });
                });

            document
                .querySelector('[data-testid="button-learn-more"]')
                .addEventListener("click", () => {
                    document
                        .getElementById("prevention")
                        .scrollIntoView({ behavior: "smooth" });
                });

            document
                .getElementById("analyzeBtn")
                .addEventListener("click", async () => {
                    const text = document
                        .getElementById("inputText")
                        .value.trim();
                    const resultDiv = document.getElementById("result");

                    if (!text) {
                        alert("⚠️ Vui lòng nhập nội dung cần phân tích.");
                        return;
                    }

                    resultDiv.innerHTML =
                        "<p>⏳ Đang phân tích dữ liệu với Gemini...</p>";

                    try {
                        const res = await fetch("analyze.php", {
                            method: "POST",
                            headers: { "Content-Type": "application/json" },
                            body: JSON.stringify({ text }),
                        });

                        const data = await res.json();

                        if (data.error) {
                            resultDiv.innerHTML = `<p style="color:red;">❌ ${data.error}</p>`;
                            return;
                        }

                        resultDiv.innerHTML = `
						<h3>✅ Kết quả phân tích:</h3>
						<p><b>Nội dung gốc:</b> ${data.noidung_goc || "Không có"}</p>
						<p><b>Độc hại:</b> ${data.doc_hai || "Không xác định"}</p>
						<p><b>Ngôn ngữ:</b> ${data.ngon_ngu || "Không rõ"}</p>
						<p><b>Cảm xúc:</b> ${data.cam_xuc || "Không rõ"}</p>
						<p><b>Mức độ rủi ro:</b> ${data.muc_do_rui_ro || "Không rõ"}</p>
						<p><b>Kết luận:</b> ${data.ket_luan || "Không rõ"}</p>
					`;
                    } catch (err) {
                        console.error("Lỗi kết nối:", err);
                        resultDiv.innerHTML = `<p style="color:red;">❌ Không thể kết nối đến máy chủ.</p>`;
                    }
                });
        </script>
    </body>
</html>
