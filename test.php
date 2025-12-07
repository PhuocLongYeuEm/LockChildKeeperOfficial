<?php
// Danh sách các file PDF có thể tải xuống
// Bạn có thể thêm/sửa các file PDF ở đây
$pdfFiles = [
    [
        'file' => 'ky-nang-phong-chong-lua-dao-online.pdf',
        'title' => 'Hướng Dẫn Phòng Ngừa Lừa Đảo',
        'description' => 'Tài liệu hướng dẫn chi tiết về các biện pháp phòng ngừa và xử lý tình huống lừa đảo trực tuyến.',
        'size' => '23.7 MB',
        'icon' => '📄'
    ],
    [
        'file' => 'bao-ve-thong-tin-ca-nhan.pdf', // Thay đổi tên file theo file PDF của bạn
        'title' => 'Bảo Vệ Thông Tin Cá Nhân',
        'description' => 'Hướng dẫn cách bảo vệ thông tin cá nhân và tài khoản trên mạng xã hội một cách an toàn.',
        'size' => '3.8 MB',
        'icon' => '🛡️'
    ],
    [
        'file' => 'checklist.pdf', // Thay đổi tên file theo file PDF của bạn
        'title' => 'Danh Sách Kiểm Tra An Toàn',
        'description' => 'Checklist các bước cần thực hiện để đảm bảo an toàn khi sử dụng mạng xã hội và internet.',
        'size' => '3.8 MB',
        'icon' => '📋'
    ]
];

// Hàm kiểm tra file có tồn tại không
function fileExists($filename) {
    return file_exists($filename);
}

// Hàm lấy kích thước file thực tế
function getFileSize($filename) {
    if (file_exists($filename)) {
        $size = filesize($filename);
        if ($size < 1024) {
            return $size . ' B';
        } elseif ($size < 1048576) {
            return round($size / 1024, 2) . ' KB';
        } else {
            return round($size / 1048576, 2) . ' MB';
        }
    }
    return 'N/A';
}
?>
<!DOCTYPE html>
<html lang="vi" class="light">
    <head>
            <meta charset="UTF-8" />
            <meta
                name="viewport"
                content="width=device-width, initial-scale=1.0, maximum-scale=1"
            />
            <title>
                Tải Xuống - Lock Child Keeper - Bảo vệ an toàn học sinh
            </title>
            <meta
                name="description"
                content="Tải xuống các tài liệu, hướng dẫn và tài nguyên về bảo vệ học sinh trước các hành vi nguy hiểm trên mạng."
            />
            <link rel="icon" type="png" href="assets/lolicon.png" />
            <link rel="preconnect" href="https://fonts.googleapis.com" />
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
            <link
                href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
                rel="stylesheet"
            />
            <style>
                .download-section {
                    padding: 4rem 1rem;
                    max-width: 1200px;
                    margin: 0 auto;
                }

                .download-header {
                    text-align: center;
                    margin-bottom: 3rem;
                }

                .download-header h1 {
                    font-size: 2.5rem;
                    font-weight: 700;
                    color: var(--foreground, #1f2937);
                    margin-bottom: 1rem;
                }

                .download-header p {
                    font-size: 1.2rem;
                    color: var(--muted-foreground, #6b7280);
                    max-width: 700px;
                    margin: 0 auto;
                }

                .download-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                    gap: 2rem;
                    margin-top: 2rem;
                }

                .download-card {
                    background: var(--card, #ffffff);
                    border: 1px solid var(--border, #e5e7eb);
                    border-radius: 12px;
                    padding: 2rem;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                    transition: all 0.3s ease;
                    display: flex;
                    flex-direction: column;
                }

                .download-card:hover {
                    transform: translateY(-4px);
                    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
                    border-color: #1565c0;
                }

                .download-icon {
                    width: 64px;
                    height: 64px;
                    background: linear-gradient(135deg, #1565c0 0%, #42a5f5 100%);
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-bottom: 1.5rem;
                    font-size: 2rem;
                }

                .download-card h3 {
                    font-size: 1.5rem;
                    font-weight: 600;
                    color: var(--foreground, #1f2937);
                    margin-bottom: 0.75rem;
                }

                .download-card p {
                    font-size: 1rem;
                    color: var(--muted-foreground, #6b7280);
                    line-height: 1.6;
                    margin-bottom: 1.5rem;
                    flex-grow: 1;
                }

                .download-info {
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                    font-size: 0.875rem;
                    color: var(--muted-foreground, #6b7280);
                    margin-bottom: 1rem;
                }

                .download-btn {
                    width: 100%;
                    padding: 0.75rem 1.5rem;
                    background: #1565c0;
                    color: white;
                    border: none;
                    border-radius: 8px;
                    font-size: 1rem;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 0.5rem;
                    text-decoration: none;
                }

                .download-btn:hover {
                    background: #0d47a1;
                    transform: translateY(-2px);
                    box-shadow: 0 4px 12px rgba(21, 101, 192, 0.3);
                }

                .download-btn:active {
                    transform: translateY(0);
                }

                .download-buttons-group {
                    display: flex;
                    flex-direction: column;
                    gap: 0.75rem;
                    margin-top: 0;
                }

                .download-btn-android {
                    background: #3ddc84 !important;
                }

                .download-btn-android:hover {
                    background: #2eb370 !important;
                }

                .download-btn-apple {
                    background: #000000 !important;
                }

                .download-btn-apple:hover {
                    background: #333333 !important;
                }

                .download-btn-disabled {
                    background: #9ca3af !important;
                    cursor: not-allowed;
                }

                .download-btn-disabled:hover {
                    background: #9ca3af !important;
                    transform: none !important;
                    box-shadow: none !important;
                }

                .download-category {
                    margin-top: 4rem;
                }

                .category-title {
                    font-size: 2rem;
                    font-weight: 600;
                    color: var(--foreground, #1f2937);
                    margin-bottom: 1.5rem;
                    padding-bottom: 0.75rem;
                    border-bottom: 2px solid var(--border, #e5e7eb);
                }

                @media (max-width: 768px) {
                    .download-header h1 {
                        font-size: 2rem;
                    }

                    .download-header p {
                        font-size: 1rem;
                    }

                    .download-grid {
                        grid-template-columns: 1fr;
                        gap: 1.5rem;
                    }

                    .category-title {
                        font-size: 1.75rem;
                    }
                }

                body.dark-mode .download-card {
                    background: #1e293b;
                    border-color: #334155;
                }

                body.dark-mode .download-card h3 {
                    color: #f1f5f9;
                }

                body.dark-mode .download-card p {
                    color: #cbd5e1;
                }

                body.dark-mode .category-title {
                    color: #f1f5f9;
                    border-color: #334155;
                }

                body.dark-mode .download-header h1 {
                    color: #f1f5f9;
                }

                body.dark-mode .download-header p {
                    color: #cbd5e1;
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
                    <?php include 'navin.php'; ?>
                    <main class="pt-16">
                        <section class="download-section">
                            <div class="download-header">
                                <h1>📥 Tải Xuống Tài Liệu</h1>
                                <p>
                                    Tải xuống các tài liệu, hướng dẫn và tài nguyên
                                    hữu ích về bảo vệ học sinh trước các hành vi nguy
                                    hiểm trên mạng.
                                </p>
                            </div>

                            <div class="download-category">
                                <h2 class="category-title">📚 Tài Liệu Hướng Dẫn</h2>
                                <div class="download-grid">
                                    <?php foreach ($pdfFiles as $pdf): 
                                        $fileExists = fileExists($pdf['file']);
                                        $actualSize = $fileExists ? getFileSize($pdf['file']) : $pdf['size'];
                                    ?>
                                    <div class="download-card">
                                        <div class="download-icon"><?php echo $pdf['icon']; ?></div>
                                        <h3><?php echo htmlspecialchars($pdf['title']); ?></h3>
                                        <p><?php echo htmlspecialchars($pdf['description']); ?></p>
                                        <div class="download-info">
                                            <span>📦 PDF</span>
                                            <span>•</span>
                                            <span><?php echo $actualSize; ?></span>
                                        </div>
                                        <?php if ($fileExists): ?>
                                        <a
                                            href="<?php echo htmlspecialchars($pdf['file']); ?>"
                                            class="download-btn"
                                            download
                                        >
                                            <svg
                                                width="20"
                                                height="20"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path
                                                    d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"
                                                ></path>
                                                <polyline
                                                    points="7 10 12 15 17 10"
                                                ></polyline>
                                                <line
                                                    x1="12"
                                                    y1="15"
                                                    x2="12"
                                                    y2="3"
                                                ></line>
                                            </svg>
                                            Tải Xuống
                                        </a>
                                        <?php else: ?>
                                        <a
                                            href="#"
                                            class="download-btn"
                                            style="background: #9ca3af; cursor: not-allowed;"
                                            onclick="alert('File <?php echo htmlspecialchars($pdf['file']); ?> không tồn tại. Vui lòng kiểm tra lại tên file!'); return false;"
                                        >
                                            <svg
                                                width="20"
                                                height="20"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path
                                                    d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"
                                                ></path>
                                                <polyline
                                                    points="7 10 12 15 17 10"
                                                ></polyline>
                                                <line
                                                    x1="12"
                                                    y1="15"
                                                    x2="12"
                                                    y2="3"
                                                ></line>
                                            </svg>
                                            File Không Tồn Tại
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="download-category">
                                <h2 class="category-title">🎮 Tài Nguyên Giáo Dục</h2>
                                <div class="download-grid">
                                    <div class="download-card">
                                        <div class="download-icon">📺</div>
                                        <h3>Video Hướng Dẫn</h3>
                                        <p>
                                            Tuyển tập các video giáo dục về phòng
                                            ngừa lừa đảo và bảo vệ bản thân trên mạng.
                                        </p>
                                        <div class="download-info">
                                            <span>📦 MP4</span>
                                            <span>•</span>
                                            <span>Nhiều file</span>
                                        </div>
                                        <a
                                            href="https://www.youtube.com/watch?v=0NewHLI_upU"
                                            class="download-btn"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            <svg
                                                width="20"
                                                height="20"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <polygon
                                                    points="5 3 19 12 5 21 5 3"
                                                ></polygon>
                                            </svg>
                                            Xem Video
                                        </a>
                                    </div>

                                    <div class="download-card">
                                        <div class="download-icon">🎯</div>
                                        <h3>Mini Game Tương Tác</h3>
                                        <p>
                                            Trò chơi giáo dục giúp học sinh học cách
                                            nhận biết và phòng tránh các tình huống
                                            nguy hiểm.
                                        </p>
                                        <div class="download-info">
                                            <span>🎮 Online</span>
                                            <span>•</span>
                                            <span>Miễn phí</span>
                                        </div>
                                        <a
                                            href="ChonGame.php"
                                            class="download-btn"
                                        >
                                            <svg
                                                width="20"
                                                height="20"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <polygon
                                                    points="5 3 19 12 5 21 5 3"
                                                ></polygon>
                                            </svg>
                                            Chơi Ngay
                                        </a>
                                    </div>

                                    <div class="download-card">
                                        <div class="download-icon">📱</div>
                                        <h3>Ứng Dụng Di Động</h3>
                                        <p>
                                            Tải ứng dụng cho Android hoặc iOS để bảo vệ
                                            bản thân mọi lúc mọi nơi.
                                        </p>
                                        <div class="download-info">
                                            <span>📦 Mobile App</span>
                                            <span>•</span>
                                            <span>Android & iOS</span>
                                        </div>
                                        <div class="download-buttons-group">
                                            <a
                                                href="app-release.apk"
                                                class="download-btn download-btn-android"
                                                download
                                            >
                                                <svg
                                                    width="20"
                                                    height="20"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                >
                                                    <path
                                                        d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"
                                                    ></path>
                                                    <polyline
                                                        points="7 10 12 15 17 10"
                                                    ></polyline>
                                                    <line
                                                        x1="12"
                                                        y1="15"
                                                        x2="12"
                                                        y2="3"
                                                    ></line>
                                                </svg>
                                                📱 Tải cho Android
                                            </a>
                                            <a
                                                href="#"
                                                class="download-btn download-btn-apple download-btn-disabled"
                                                onclick="alert('Ứng dụng iOS đang được phát triển. Vui lòng quay lại sau!'); return false;"
                                            >
                                                <svg
                                                    width="20"
                                                    height="20"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                >
                                                    <path
                                                        d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"
                                                    ></path>
                                                    <polyline
                                                        points="7 10 12 15 17 10"
                                                    ></polyline>
                                                    <line
                                                        x1="12"
                                                        y1="15"
                                                        x2="12"
                                                        y2="3"
                                                    ></line>
                                                </svg>
                                                🍎 Đang phát triển (iOS)
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="download-category">
                                <h2 class="category-title">🔗 Liên Kết Hữu Ích</h2>
                                <div class="download-grid">
                                    <div class="download-card">
                                        <div class="download-icon">📞</div>
                                        <h3>Tổng Đài 111</h3>
                                        <p>
                                            Đường dây nóng quốc gia bảo vệ trẻ em.
                                            Liên hệ ngay khi cần hỗ trợ.
                                        </p>
                                        <div class="download-info">
                                            <span>☎️ Hotline</span>
                                            <span>•</span>
                                            <span>24/7</span>
                                        </div>
                                        <a
                                            href="tel:111"
                                            class="download-btn"
                                        >
                                            <svg
                                                width="20"
                                                height="20"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"
                                                ></path>
                                            </svg>
                                            Gọi 111
                                        </a>
                                    </div>

                                    <div class="download-card">
                                        <div class="download-icon">📰</div>
                                        <h3>Tin Tức & Cảnh Báo</h3>
                                        <p>
                                            Cập nhật các thông tin mới nhất về các
                                            hình thức lừa đảo và cách phòng tránh.
                                        </p>
                                        <div class="download-info">
                                            <span>🌐 Website</span>
                                            <span>•</span>
                                            <span>Cập nhật thường xuyên</span>
                                        </div>
                                        <a
                                            href="https://congan.quangninh.gov.vn/thong-bao/thu-doan-toi-pham/canh-giac-voi-toi-pham-lua-dao-tren-khong-gian-mang-2757.html"
                                            class="download-btn"
                                        >
                                            <svg
                                                width="20"
                                                height="20"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path
                                                    d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"
                                                ></path>
                                                <polyline
                                                    points="15 3 21 3 21 9"
                                                ></polyline>
                                                <line
                                                    x1="10"
                                                    y1="14"
                                                    x2="21"
                                                    y2="3"
                                                ></line>
                                            </svg>
                                            Xem Thêm
                                        </a>
                                    </div>

                                    <div class="download-card">
                                        <div class="download-icon">👥</div>
                                        <h3>Cộng Đồng Hỗ Trợ</h3>
                                        <p>
                                            Tham gia cộng đồng để chia sẻ kinh nghiệm
                                            và nhận hỗ trợ từ các thành viên khác.
                                        </p>
                                        <div class="download-info">
                                            <span>💬 Forum</span>
                                            <span>•</span>
                                            <span>Đang phát triển</span>
                                        </div>
                                        <a
                                            href="#"
                                            class="download-btn"
                                            onclick="alert('Tính năng đang được phát triển. Vui lòng quay lại sau!'); return false;"
                                        >
                                            <svg
                                                width="20"
                                                height="20"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path
                                                    d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"
                                                ></path>
                                                <polyline
                                                    points="7 10 12 15 17 10"
                                                ></polyline>
                                                <line
                                                    x1="12"
                                                    y1="15"
                                                    x2="12"
                                                    y2="3"
                                                ></line>
                                            </svg>
                                            Sắp Có
                                        </a>
                                    </div>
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
        </body>
    </html>

