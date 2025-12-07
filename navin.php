<style>
    /* === MENU DI ĐỘNG & PC === */
    .mobile-menu-button {
        background: none;
        border: none;
        font-size: 28px;
        cursor: pointer;
        color: #1565c0;
        position: fixed;
        top: 5px; /* canh giữa logo */
        right: 1px;
        z-index: 1100;
    }

    .mobile-menu {
        display: none;
        flex-direction: column;
        background-color: white;
        position: fixed;
        top: 64px;
        right: 18px;
        width: 160px;
        border: 1px solid #ccc;
        border-radius: 10px;
        padding: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 1000;
    }

    .mobile-menu button {
        padding: 10px;
        text-align: left;
        background: none;
        border: none;
        font-size: 15px;
        cursor: pointer;
        color: #333;
        border-radius: 8px;
    }

    .mobile-menu button:hover {
        background-color: #f2f2f2;
    }

    /* 🔹 Luôn hiển thị nút menu trên cả PC */
    @media (min-width: 769px) {
        .mobile-menu-button {
            display: block;
        }
    }

    /* 🔹 Chỉ ẩn menu PC gốc trên mobile (nếu có class .hidden.md:flex) */
    @media (max-width: 768px) {
        .hidden.md\:flex {
            display: none !important;
        }
    }
</style>
<nav class="fixed top-0 left-0 right-0 z-50 nav-hea border-b border-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="flex items-center h-16 justify-between">
            <div>
                <img class="w-16 h-16" src="../assets/lolicon.png" /><span
                    class="text-xl font-bold btn-outline"
                    id="homeBtn"
                    onclick="smoothNavigate('index.php')"
                    style="cursor: pointer"
                    >Lock Child Keeper</span
                >
            </div>
            <div class="hidden md:flex flex items-center gap-8">
                <button
                    id="homeBtn2"
                    class="text-foreground transition-colors btn-ol"
                    onclick="smoothNavigate('index.php')"
                >
                    Trang chủ
                </button>
                <button
                    id="protectBtn"
                    class="text-foreground transition-colors btn-ol"
                    onclick="smoothNavigate('ChongLuaDao.php')"
                >
                    Phòng Ngừa
                </button>
                <button
                    id="downloadBtn"
                    class="text-foreground transition-colors btn-ol"
                    onclick="smoothNavigate('download.php')"
                >
                    Tải Xuống
                </button>
                <button
                    id="minigameindexBtn"
                    class="text-foreground transition-colors btn-ol"
                    onclick="smoothNavigate('DangKy.php')"
                >
                    Mini Game
                </button>
                <button
                    id="minigameBtn"
                    class="text-foreground transition-colors btn-ol"
                    onclick="smoothNavigate('DangNhap.php')"
                >
                    Đăng nhập
                </button>
                <button
                    id="minigameBtn"
                    class="text-foreground transition-colors btn-ol"
                    onclick="smoothNavigate('DangKy.php')"
                >
                    Đăng ký
                </button>
                <button
                    id="themeToggle"
                    class="theme-toggle"
                    title="Chuyển chế độ sáng/tối"
                >
                    🌙
                </button>
            </div>
        </div>
    </div>
    <!-- 🔽 NÚT MENU -->
    <button class="mobile-menu-button" id="mobileMenuBtn">☰</button>

    <!-- 🔽 DANH SÁCH MENU chưa đăng nhập-->
    <div class="mobile-menu" id="mobileMenu">
        <button onclick="smoothNavigate('index.php')">Trang Chủ</button>
        <button onclick="smoothNavigate('ChongLuaDao.php')">Phòng Ngừa</button>
        <button onclick="smoothNavigate('download.php')">Tải Xuống</button>
        <button onclick="smoothNavigate('DangKy.php')">Mini Game</button>
        <button onclick="smoothNavigate('DangNhap.php')">Đăng nhập</button>
        <button onclick="smoothNavigate('DangKy.php')">Đăng ký</button>
        <button id="themeToggleMobile">🌙 Chế độ tối</button>
    </div>
</nav>
<script>
    const themeToggle = document.querySelector(".theme-toggle");

    if (themeToggle) {
        themeToggle.textContent = "";
        let iconSpan = themeToggle.querySelector("span");
        if (!iconSpan) {
            iconSpan = document.createElement("span");
            themeToggle.appendChild(iconSpan);
        }

        const savedTheme = localStorage.getItem("theme");
        if (savedTheme === "dark") {
            document.body.classList.add("dark-mode");
            document.documentElement.classList.add("dark-mode");
        } else {
            document.body.classList.remove("dark-mode");
            document.documentElement.classList.remove("dark-mode");
        }

        function updateThemeIcon() {
            const isDark = document.body.classList.contains("dark-mode");
            iconSpan.textContent = isDark ? "🌙" : "🌞";
        }

        updateThemeIcon();

        themeToggle.addEventListener("click", () => {
            document.body.classList.toggle("dark-mode");
            document.documentElement.classList.toggle("dark-mode");
            const isDark = document.body.classList.contains("dark-mode");
            localStorage.setItem("theme", isDark ? "dark" : "light");
            updateThemeIcon();
        });
    }

    function smoothNavigate(url) {
        document.body.classList.add("fade-out");
        setTimeout(() => {
            window.location.href = url;
        }, 300);
    }

    window.addEventListener("DOMContentLoaded", () => {
        document.body.classList.add("fade-in");
    });

    document.addEventListener("DOMContentLoaded", function () {
        const mobileBtn = document.getElementById("mobileMenuBtn");
        const mobileMenu = document.getElementById("mobileMenu");
        const themeToggleMobile = document.getElementById("themeToggleMobile");

        mobileBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            mobileMenu.style.display =
                mobileMenu.style.display === "flex" ? "none" : "flex";
        });

        document.addEventListener("click", (e) => {
            if (
                !mobileMenu.contains(e.target) &&
                !mobileBtn.contains(e.target)
            ) {
                mobileMenu.style.display = "none";
            }
        });

        if (themeToggleMobile) {
            themeToggleMobile.addEventListener("click", () => {
                document.body.classList.toggle("dark-mode");
            });
        }
    });

    // ✅ Ẩn menu khi scroll trang
    window.addEventListener("scroll", () => {
        if (mobileMenu.style.display === "flex") {
            mobileMenu.style.display = "none";
        }
    });
</script>
