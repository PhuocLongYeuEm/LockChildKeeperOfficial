<!DOCTYPE html>
<html lang="vi" class="light">
    <head>
        <link rel="icon" type="png" href="../assets/lolicon.png" />
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Chọn Trò Chơi - Lock Child Keeper</title>
        <link rel="stylesheet" href="../css/styles.css" />
        <style>
            main {
                padding-top: 140px !important;
                text-align: center;
            }

            .game-select-container {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 2rem;
                margin-top: 3rem;
            }

            .game-card {
                background-color: var(--card);
                color: var(--foreground);
                border-radius: 1rem;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
                max-width: 700px;
                width: 100%;
                overflow: hidden;
                transition:
                    transform 0.3s ease,
                    box-shadow 0.3s ease;
                cursor: pointer;
            }

            .game-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            }

            .game-card img {
                width: 100%;
                height: auto;
                display: block;
            }

            .game-card h2 {
                font-size: 1.5rem;
                font-weight: 600;
                margin: 1rem 0 0.5rem 0;
            }

            .game-card p {
                color: var(--muted-foreground);
                font-size: 0.9rem;
                margin-bottom: 1rem;
            }

            @media (min-width: 768px) {
                .game-select-container {
                    flex-direction: row;
                    justify-content: center;
                }
            }
        </style>
    </head>

    <body>
        <?php include 'navTra.php'; ?>

        <!-- Phần nội dung chính -->
        <main class="pt-40 bg-background">
            <section class="text-center mb-12 pt-20">
                <h1 class="text-3xl md:text-4xl font-bold text-primary mb-4">
                    Chọn Trò Chơi Của Bạn 🎮
                </h1>
                <p class="text-muted-foreground text-lg max-w-3xl mx-auto">
                    Cùng Robot An Toàn khám phá những trò chơi giúp rèn luyện kỹ
                    năng phòng tránh và bảo vệ bản thân!
                </p>
            </section>

            <div class="game-select-container">
                <div class="game-card" onclick="smoothNavigate('game.php')">
                    <img
                        src="../assets/Friendly_robot_safety_mascot_d707b14b.png"
                        alt="Game 1"
                    />
                    <h2>🧩 Game Trắc Nghiệm An Toàn</h2>
                    <p>
                        Trả lời các câu hỏi để kiểm tra kiến thức bảo vệ bản
                        thân khi gặp tình huống nguy hiểm. Hãy tham gia để bảo
                        vệ chính mình, giúp đỡ bạn bè và mọi người xung quanh.
                    </p>
                </div>

                <div class="game-card" onclick="smoothNavigate('game2.php')">
                    <img
                        src="https://yt3.googleusercontent.com/ytc/AIdro_lYmzcoX1XPwXFtlpprnzLgl_ChY0fULwGCA_kVvsXqiw=s900-c-k-c0x00ffffff-no-rj"
                        alt="Game 2"
                    />
                    <h2>🎮 Game Tương Tác Scratch</h2>
                    <p>
                        Tham gia trò chơi sinh động được xây dựng bằng Scratch
                        để học an toàn khi tham gia hoạt động trên các nền tảng
                        mạng xã hội trực tuyến có nhiều tiềm ẩn nguy hiểm.
                    </p>
                </div>

                <div class="game-card" onclick="smoothNavigate('game3.php')">
                    <img
                        src="../assets/Happy_Vietnamese_child_character_adff8138.png"
                        alt="Game 3"
                    />
                    <h2>🎮Phòng Tránh Bắt Cóc - Game Nhập Vai</h2>
                    <p>
                        Nơi bạn sẽ hóa thân thành học sinh trung học lựa chọn
                        quyết định vận mệnh của mình. Liệu bạn có đủ tỉnh táo để
                        nhận ra nguy hiểm và thoát khỏi những tình huống bắt cóc
                        đầy rẫy cạm bẫy ?
                    </p>
                </div>
            </div>
        </main>
    </body>
</html>
