<!DOCTYPE html>
<html lang="vi" class="light">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>🎮 Game Scratch - Lock Child Keeper</title>
        <link rel="icon" type="png" href="../assets/lolicon.png" />
        <link rel="stylesheet" href="../css/style.css" />
        <link rel="stylesheet" href="../css/styles.css" />
        <style>
                main {
                  padding-top: 140px;
                  text-align: center;
                }
                iframe {
                  border: 4px solid var(--primary);
                  border-radius: 1rem;
                  box-shadow: 0 4px 16px rgba(0,0,0,0.1);
                  margin-top: 2rem;
                }
                .back-btn {
                  display: inline-block;
                  margin-top: 2rem;
                  padding: 0.75rem 1.5rem;
                  border-radius: 0.75rem;
                  background: var(--primary);
                  color: white;
                  font-weight: 600;
                  text-decoration: none;
                  transition: background 0.3s ease;
                }
                .back-btn:hover {
                  background: var(--primary-hover, #2563eb);
                }



             /* === ẨN MENU TRÊN ĐIỆN THOẠI === */
            @media (max-width: 768px) {
              /* Ẩn menu chính */
              nav .flex.items-center.gap-8 {
                display: none !important;
              }


            /* === Toàn bộ khung game chính === */
            .container {
              max-width: 1400px;          /* rộng hơn mặc định */
              width: 90%;                 /* chiếm 90% màn hình */
              margin: 3rem auto;          /* canh giữa, cách đều trên-dưới */
              padding: 2rem;              /* khoảng cách bên trong */
              background: #ffffffcc;      /* nền trắng hơi trong suốt */
              border-radius: 20px;        /* bo tròn khung */
              box-shadow: 0 6px 30px rgba(0, 0, 0, 0.15); /* đổ bóng nhẹ */
              backdrop-filter: blur(8px); /* hiệu ứng làm mờ nền nếu có stars */
            }

            /* === Phần câu hỏi & đáp án === */
            #question-card {
              padding: 2rem;
              background: white;
              border-radius: 16px;
              box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
              font-size: 1.2rem;
            }

            /* === Đáp án hiển thị lớn và dễ bấm hơn === */
            .answers button {
              display: block;
              width: 100%;
              margin: 0.8rem 0;
              padding: 1rem 1.2rem;
              font-size: 1.05rem;
              border-radius: 12px;
              border: 2px solid #ddd;
              background-color: #f8f8f8;
              transition: all 0.25s ease;
            }
            .answers button:hover {
              background-color: #e3f2fd;
              border-color: #90caf9;
            }

            /* === Cho mobile: canh vừa khung màn hình nhỏ === */
            @media (max-width: 768px) {
              .container {
                width: 95%;
                padding: 1rem;
                margin: 3rem auto;
              }

              #question-card {
                padding: 1.2rem;
                font-size: 1rem;
              }

              .answers button {
                font-size: 1rem;
                padding: 0.9rem 1rem;
              }
            }

            /* === Làm cho ảnh nhân vật & robot tự co giãn === */
            .character-scene img {
              max-width: 120px;
              height: auto;
            }
            @media (max-width: 768px) {
              .character-scene img {
                max-width: 80px;
              }
            }



            /* ===== HEADER GAME AN TOÀN ===== */
            header {
              display: flex;
              flex-direction: column;
              align-items: center;
              text-align: center;
              margin-bottom: 3rem;
            }

            /* === Dòng tiêu đề nằm trên cùng === */
            .header-text {
              margin-bottom: 3rem;
            }

            .header-text h1 {
              font-size: 2.2rem;
              font-weight: 700;
              color: #1565c0;
              margin-bottom: 0.3rem;
              line-height: 1.3;
            }

            .subtitle {
              font-size: 1rem;
              color: #666;
              line-height: 1.4;
            }

            	.score-board {
              font-size: 1rem;
              color: #333;
              text-align: right;
              line-height: 1.4;
            }


            /* === Dòng dưới: robot trái, điểm phải === */
            .header-content {
              display: flex;
              justify-content: space-between;
              align-items: center;
              gap: 1rem;
              width: 100%;
              max-width: 500px;
              margin: 0 auto;
            }

            .robot-header {
              width: 80px;
              height: auto;
            }

            .score-board {
              display: flex;
              flex-direction: column;
              align-items: flex-end;
              font-size: 1rem;
              color: #444;
              line-height: 1.5;
            }

            /* === MOBILE: thu gọn lại, không dồn chữ === */
            @media (max-width: 768px) {
              header {
                padding: 0 1rem;
              }

              .header-text h1 {
                font-size: 1.4rem;
              }

              .subtitle {
                font-size: 1rem;
              }

              .header-content {
                flex-wrap: nowrap;
                justify-content: left;
              }

              .robot-header {
                width: 80px;
              }

              .score-board {
                font-size: 0.9rem;
              }
            }
        </style>
    </head>
    <body>
        <?php include 'navTra.php'; ?>

        <div class="stars"></div>
        <div class="container">
            <header>
                <div class="header-content">
                    <img
                        src="../assets/Friendly_robot_safety_mascot_d707b14b.png"
                        alt="Robot An Toàn"
                        class="robot-header"
                    />
                    <div class="header-text">
                        <h1>🛡️ Game An Toàn Cho Trẻ Em</h1>
                        <p class="subtitle">
                            Cùng Robot An Toàn học cách bảo vệ bản thân!
                        </p>
                    </div>
                </div>
                <div class="score-board" aria-live="polite" aria-atomic="true">
                    <span>
                        Câu hỏi: <span id="current-question">1</span>/<span
                            id="total-questions"
                            >40</span
                        ></span
                    >
                    <span>⭐ Điểm: <span id="score">0</span></span>
                </div>
            </header>

            <div id="game-container">
                <div id="question-card">
                    <div class="character-scene">
                        <img
                            src="../assets/Happy_Vietnamese_child_character_adff8138.png"
                            alt="Em"
                            class="character child-character"
                        />
                        <img
                            src="../assets/Stranger_danger_warning_icon_757f9ee4.png"
                            alt="Tình huống"
                            class="character stranger-character hidden"
                            id="stranger-icon"
                        />
                    </div>

                    <div
                        class="question-text"
                        id="question-text"
                        role="status"
                        aria-live="polite"
                    ></div>
                    <div class="answers" id="answers-container"></div>

                    <div
                        class="robot-feedback hidden"
                        id="robot-feedback"
                        role="alert"
                        aria-live="assertive"
                    >
                        <img
                            src="../assets/Friendly_robot_safety_mascot_d707b14b.png"
                            alt="Robot"
                            class="robot-avatar"
                        />
                        <div class="feedback-bubble" id="feedback"></div>
                    </div>

                    <button id="next-btn" class="next-btn hidden">
                        Tiếp theo ➡️
                    </button>
                </div>
            </div>

            <div id="game-over-screen" class="hidden">
                <div class="game-over-card">
                    <img
                        src="../assets/Success_celebration_trophy_d6c7de55.png"
                        alt="Trophy"
                        class="trophy-img"
                        id="trophy-img"
                    />
                    <img
                        src="../assets/Friendly_robot_safety_mascot_d707b14b.png"
                        alt="Robot"
                        class="robot-final"
                    />
                    <h2 id="game-over-title"></h2>
                    <div class="final-score">
                        <p>Điểm của bạn:</p>
                        <h3 id="final-score">0/40</h3>
                    </div>
                    <p id="final-message" class="final-message"></p>
                    <button id="replay-btn" class="next-btn">
                        Chơi lại 🔄
                    </button>
                </div>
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
        <script src="../js/game.js"></script>
        <script src="../js/ChucNang.js"></script>
    </body>
</html>
