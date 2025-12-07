<!DOCTYPE html>

<html class="light" lang="vi">
	<head>
		<link href="assets/lolicon.png" rel="icon" type="png" />
		<meta charset="utf-8" />
		<meta
			content="width=device-width, initial-scale=1.0, maximum-scale=1"
			name="viewport"
		/>
		<title>
			Lock Child Keeper - Bảo vệ an toàn học sinh - Phát Hiện Hành Vi Nguy Hiểm
			Trên Mạng
		</title>
		<meta
			content="Nền tảng an toàn trực tuyến giúp nhận biết và cảnh báo sớm các hành vi đáng ngờ như dụ dỗ, bắt cóc hoặc gạ gẫm trên mạng xã hội, nhằm bảo vệ học sinh cấp THCS."
			name="description"
		/>
		<link href="../css/styles.css" rel="stylesheet" />
	</head>
	<body style="padding-top: 0px">
		<div id="root">
			<div
				aria-label="Notifications (F8)"
				role="region"
				style="pointer-events: none"
				tabindex="-1"
			>
				<ol
					class="fixed top-0 z-[100] flex max-h-screen w-full flex-col-reverse p-4 sm:bottom-0 sm:right-0 sm:top-auto sm:flex-col md:max-w-[420px]"
					tabindex="-1"
				></ol>
			</div>
			<div class="min-h-screen shadcn-card">
				<?php include 'navin.php'; ?>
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
									class="lucide lucide-lock w-4 h-4 mr-2 inline"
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
									<rect height="11" rx="2" ry="2" width="18" x="3" y="11"></rect>
									<path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg
								>An toàn - Không lưu dữ liệu
							</div>
							<div class="info-box">
								<h1
									class="text-4xl md:text-5xl lg:text-6xl font-bold text-foreground mb-6"
									data-testid="text-hero-title"
								>
									Bảo Vệ Học Sinh Trước<br /><span class="text-primary"
										>Hành Vi Nguy Hiểm Trên Mạng</span
									>
								</h1>
								<p
									class="text-lg md:text-xl text-muted-foreground leading-relaxed mb-8 max-w-3xl mx-auto"
									data-testid="text-hero-description"
								>
									Nền tảng an toàn trực tuyến giúp nhận biết và cảnh báo sớm các hành vi
									đáng ngờ như dụ dỗ, bắt cóc hoặc gạ gẫm trên mạng xã hội, nhằm bảo vệ
									học sinh cấp THCS.
								</p>
								<div
									class="flex flex-col sm:flex-row gap-4 justify-center items-center"
								>
									<button
										onclick="window.location.href = 'DangNhap.php'"
										class="btn-ol inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 hover-elevate active-elevate-2 shadow-xs active:shadow-none min-h-10 rounded-md px-8"
										data-testid="button-analyze-now"
									>
										<img
											class="w-5 h-5"
											src="https://icons.veryicon.com/png/o/business/erp-system-background-icon/analysis-10.png"
										/>Tìm hiểu nền tảng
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
									<div class="flex items-center gap-2" data-testid="indicator-ai">
										<div class="w-2 h-2 rounded-full bg-chart-3"></div>
										<span>An toàn cho trẻ em</span>
									</div>
									<div class="flex items-center gap-2" data-testid="indicator-privacy">
										<div class="w-2 h-2 rounded-full bg-chart-3"></div>
										<span>Cảnh báo nguy hiểm</span>
									</div>
									<div class="flex items-center gap-2" data-testid="indicator-free">
										<div class="w-2 h-2 rounded-full bg-chart-3"></div>
										<span>Hỗ trợ miễn phí</span>
									</div>
								</div>
							</div>
						</div>
					</section>
					<section class="py-16 md:py-20 bg-muted/30" id="about-online-kidnapping">
						<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
							<section
								class="shadow-sm p-6 md:p-8 hover-elevate transition-all duration-300"
							>
								<div
									class="py-16 rounded-xl border border-card-border text-card-foreground BCTT info-box flex flex-col items-start gap-4"
								>
									<div
										class="w-16 h-16 rounded-xl bg-primary/10 flex items-center justify-center overflow-hidden"
									>
										<svg
											class="w-10 h-10 text-primary"
											fill="none"
											stroke="currentColor"
											viewBox="0 0 24 24"
											xmlns="http://www.w3.org/2000/svg"
										>
											<path
												d="M12 9v2m0 4h.01M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9
                        4.03-9 9-9 9 4.03 9 9z"
												stroke-linecap="round"
												stroke-linejoin="round"
												stroke-width="2"
											></path>
										</svg>
									</div>

									<div>
										<h2
											class="text-xl font-semibold text-foreground mb-2 flex items-center gap-2"
										>
											Bắt cóc trực tuyến là gì?
										</h2>

										<p class="text-muted-foreground leading-relaxed">
											<b>Bắt cóc trực tuyến</b> là hình thức tội phạm mạng trong đó kẻ xấu
											sử dụng Internet, mạng xã hội hoặc trò chơi trực tuyến để tiếp cận và
											thao túng trẻ em. Chúng thường giả danh bạn bè, gửi quà tặng, hoặc
											tạo lòng tin nhằm lừa đảo, chiếm đoạt thông tin cá nhân, thậm chí dụ
											dỗ gặp mặt ngoài đời. <br /><br />
											Việc nhận biết sớm các dấu hiệu đáng ngờ và trò chuyện cởi mở giữa
											cha mẹ và con cái là biện pháp quan trọng giúp ngăn chặn nguy cơ này.
										</p>
									</div>
								</div>
							</section>
						</div>
					</section>
<section id="prevention">
    <div class="container">

        <h2 class="title">Giải Pháp Phòng Ngừa</h2>
        <p class="subtitle">
            Các biện pháp toàn diện giúp học sinh, phụ huynh và giáo viên bảo vệ trẻ trước nguy cơ trên mạng xã hội.
        </p>

        <div class="grid">

            <div class="box">
                <img class="icon" src="assets/warning.png">
                <div>
                    <h3>Kiểm chứng thông tin</h3>
					<p>
						Khi có người lạ giả danh “người
						thân gặp nạn”, hãy bình tĩnh gọi
						trực tiếp cho người đó hoặc liên
						hệ với người thân khác để xác
						nhận. Kiểm tra thông tin tại
						nguồn chính thống như trường
						học, cơ quan hoặc tổ chức.
					</p>
                </div>
            </div>

            <div class="box">
                <img class="icon" src="assets/scrrt.png">
                <div>
                    <h3>Bảo mật tài khoản</h3>
                    <p>
						Chủ động phản ứng: sử dụng tính
						năng báo cáo hoặc chặn tài khoản
						lừa đảo trên mạng xã hội. Nếu
						gặp tống tiền hay đe dọa, báo
						ngay cho cơ quan chức năng để
						được hỗ trợ.
					</p>
                </div>
            </div>

            <div class="box">
                <img class="icon" src="assets/Speakup.png">
                <div>
                    <h3>Báo cáo hành vi</h3>
                    <p>
						Học sinh: Khi gặp tình huống bất
						thường, hãy lập tức kể cho cha
						mẹ hoặc thầy cô biết để được
						giúp đỡ kịp thời. Phụ
						huynh/người lớn: Báo ngay cho cơ
						quan chức năng, công an địa
						phương hoặc Tổng đài 111 – đường
						dây nóng bảo vệ trẻ em.
					</p>
                </div>
            </div>

            <div class="box">
                <img class="icon" src="assets/clam.png">
                <div>
                    <h3>Giữ vững tâm lý</h3>
                    <p>
						Đọc kĩ tin nhắn (tình huống),
						không phản ứng vội vàng Đừng vội
						chuyển tiền, gửi thông tin cá
						nhân, hay làm theo yêu cầu. Nếu
						nghi ngờ, dừng lại và cân nhắc
						trước mọi bước đi.
					</p>
                </div>
            </div>

        </div>
    </div>
</section>

<section id="videos">
  <div class="videos-container">

    <h2 class="videos-title">Video Tham Khảo</h2>

    <div class="videos-grid">

      <div class="video-box">
        <h3>Video 1</h3>
        <video controls>
          <source src="assets/video1 (1).mp4" type="video/mp4">
        </video>
      </div>

      <div class="video-box">
        <h3>Video 2</h3>
        <video controls>
          <source src="assets/video1 (2).mp4" type="video/mp4">
        </video>
      </div>

    </div>

    <div class="links-box">
      <h3>Liên Kết Hữu Ích</h3>
      <ul>
        <li><a href="https://vt.tiktok.com/ZSyQhDxaq/">- TỔNG ĐÀI 111</a></li>
        <li><a href="thongbao.pdf" target="_blank">- CÔNG AN – Phương thức "Bắt cóc online"</a></li>
        <li><a href="https://youtu.be/cgixtj8rYWQ">- ANTV</a></li>
        <li><a href="https://youtu.be/xaPW-_16Isk">- VTV24</a></li>
        <li><a href="https://youtu.be/QsKC1pHvsQ4">- Chiến dịch "Không một mình"</a></li>
        <li><a href="https://youtu.be/EUQTu3pDcvE">- Bài hát chủ đề</a></li>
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
									<h3 class="text-lg font-semibold text-foreground mb-4">
										Bảo Vệ Học Sinh
									</h3>
								</div>
								<p
									class="text-sm text-muted-foreground leading-relaxed"
									data-testid="text-footer-about"
								>
									Nền tảng an toàn trực tuyến giúp nhận biết và cảnh báo sớm các hành vi
									đáng ngờ như dụ dỗ, bắt cóc hoặc gạ gẫm trên mạng xã hội, nhằm bảo vệ
									học sinh cấp THCS.
								</p>
							</div>
							<div>
								<h3 class="text-lg font-semibold text-foreground mb-4">Liên Hệ</h3>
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
											<rect height="16" rx="2" width="20" x="2" y="4"></rect>
											<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg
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
											<path d="M9 18c-4.51 2-5-2-7-2"></path></svg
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
							<div class="flex items-center gap-2 text-sm text-muted-foreground">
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
			document
				.querySelector('[data-testid="button-analyze-now"]')
				.addEventListener("click", () => {
					document
						.querySelector("#how-it-works")
						.scrollIntoView({ behavior: "smooth" });
				});

			document
				.querySelector('[data-testid="button-learn-more"]')
				.addEventListener("click", () => {
					document
						.querySelector("#prevention")
						.scrollIntoView({ behavior: "smooth" });
				});

			function scrollToAnalyzer() {
				const targetSection = document.getElementById("ai-analyzer");
				if (targetSection) {
					targetSection.scrollIntoView({ behavior: "smooth" });
				}
			}
		</script>
	</body>
</html>
