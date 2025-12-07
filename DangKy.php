<!DOCTYPE html>
<html lang="vi" class="light">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="png" href="../assets/lolicon.png" />
        <title>Đăng Ký</title>
        <link rel="stylesheet" href="../css/styles.css" />
    </head>
    <body>
        <?php include 'navin.php'; ?>

        <main class="login-container">
            <div class="login-card">
                <h1 class="login-title">Đăng Ký</h1>
                <form id="registerForm" class="space-y-4">
                    <div>
                        <label>Họ và tên</label>
                        <input
                            id="fullname"
                            type="text"
                            class="login-input"
                            placeholder="Nhập họ tên"
                            required
                        />
                    </div>
                    <div>
                        <label>Email</label>
                        <input
                            id="email"
                            type="email"
                            class="login-input"
                            placeholder="Nhập email"
                            required
                        />
                    </div>
                    <div>
                        <label>Mật khẩu</label>
                        <input
                            id="password"
                            type="password"
                            class="login-input"
                            placeholder="Tạo mật khẩu"
                            required
                        />
                    </div>
                    <button type="submit" class="login-btn">Đăng Ký</button>
                </form>
                <p id="message" class="text-center text-sm mt-4"></p>

                Đã có tài khoản?
                <a href="DangNhap.php" class="text-primary hover:underline"
                    >Đăng nhập ngay</a
                >
            </div>
        </main>

        <footer class="bg-card border-t border-border py-12 mt-12 shadow-inner">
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
                    © 2025 Bảo vệ học sinh
                </p>
            </div>
        </footer>
        <script type="module" src="../js/firebase-config.js"></script>
        <script type="module" src="../js/firebase-authen.js"></script>
        <script type="module" src="../js/firebase-firestore.js"></script>
    </body>
</html>
