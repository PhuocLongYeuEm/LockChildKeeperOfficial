<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="png" href="../assets/lolicon.png" />
        <title>Phòng Tránh Bắt Cóc - Game Nhập Vai</title>
        <style>
                          * {
                      margin: 0;
                      padding: 0;
                      box-sizing: border-box;
                  }

                  body {
                      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                      min-height: 100vh;
                      display: flex;
                      justify-content: center;
                      align-items: center;
                      color: #fff;
                      overflow-x: hidden;
                  }

                  .container {
                      width: 90%;
                      max-width: 800px;
                      background: rgba(0, 0, 0, 0.7);
                      backdrop-filter: blur(10px);
                      border-radius: 20px;
                      padding: 40px;
                      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
                      animation: fadeIn 0.5s ease-in;
                  }

                  @keyframes fadeIn {
                      from {
                          opacity: 0;
                          transform: translateY(-20px);
                      }
                      to {
                          opacity: 1;
                          transform: translateY(0);
                      }
                  }

                  h1 {
                      text-align: center;
                      font-size: 2.5em;
                      margin-bottom: 30px;
                      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
                      background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%);
                      -webkit-background-clip: text;
                      -webkit-text-fill-color: transparent;
                      background-clip: text;
                  }

                  .character-select {
                      display: flex;
                      justify-content: space-around;
                      gap: 30px;
                      margin-top: 40px;
                  }

                  .character-card {
                      flex: 1;
                      background: rgba(255, 255, 255, 0.1);
                      border: 3px solid transparent;
                      border-radius: 15px;
                      padding: 30px;
                      text-align: center;
                      cursor: pointer;
                      transition: all 0.3s ease;
                      position: relative;
                      overflow: hidden;
                  }

                  .character-card::before {
                      content: '';
                      position: absolute;
                      top: 0;
                      left: 0;
                      width: 100%;
                      height: 100%;
                      background: linear-gradient(45deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0));
                      opacity: 0;
                      transition: opacity 0.3s ease;
                  }

                  .character-card:hover::before {
                      opacity: 1;
                  }

                  .character-card:hover {
                      transform: translateY(-10px);
                      border-color: #f5576c;
                      box-shadow: 0 10px 30px rgba(245, 87, 108, 0.3);
                  }

                  .character-avatar {
                      width: 150px;
                      height: 150px;
                      margin: 0 auto 20px;
                      border-radius: 50%;
                      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                      display: flex;
                      align-items: center;
                      justify-content: center;
                      font-size: 80px;
                      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
                  }

                  .character-name {
                      font-size: 1.8em;
                      margin-bottom: 10px;
                      font-weight: bold;
                  }

                  .character-desc {
                      font-size: 1em;
                      color: #ccc;
                  }

                  .story-container {
                      display: none;
                  }

                  .story-text {
                      font-size: 1.2em;
                      line-height: 1.8;
                      margin-bottom: 30px;
                      min-height: 200px;
                      padding: 20px;
                      background: rgba(255, 255, 255, 0.05);
                      border-radius: 10px;
                      border-left: 4px solid #f5576c;
                  }

                  .character-display {
                      text-align: center;
                      margin-bottom: 20px;
                  }

                  .character-display img {
                      width: 100px;
                      height: 100px;
                      border-radius: 50%;
                      border: 3px solid #f5576c;
                  }

                  .character-display .char-avatar {
                      font-size: 60px;
                      margin-bottom: 10px;
                  }

                  .character-display .char-name {
                      font-size: 1.3em;
                      font-weight: bold;
                  }

                  .choices {
                      display: flex;
                      flex-direction: column;
                      gap: 15px;
                      margin-top: 30px;
                  }

                  .choice-btn {
                      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                      border: none;
                      padding: 20px 30px;
                      font-size: 1.1em;
                      color: white;
                      border-radius: 50px;
                      cursor: pointer;
                      transition: all 0.3s ease;
                      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
                      font-weight: 600;
                      text-align: left;
                      position: relative;
                      overflow: hidden;
                  }

                  .choice-btn::before {
                      content: '';
                      position: absolute;
                      top: 50%;
                      left: 50%;
                      width: 0;
                      height: 0;
                      border-radius: 50%;
                      background: rgba(255, 255, 255, 0.2);
                      transform: translate(-50%, -50%);
                      transition: width 0.6s, height 0.6s;
                  }

                  .choice-btn:hover::before {
                      width: 300px;
                      height: 300px;
                  }

                  .choice-btn:hover {
                      transform: translateX(10px);
                      box-shadow: 0 8px 25px rgba(118, 75, 162, 0.5);
                  }

                  .choice-btn span {
                      position: relative;
                      z-index: 1;
                  }

                  .ending-container {
                      background: rgba(255, 255, 255, 0.1);
                      border-radius: 15px;
                      padding: 30px;
                      margin-top: 30px;
                      border: 2px solid #f5576c;
                  }

                  .ending-title {
                      font-size: 2em;
                      text-align: center;
                      margin-bottom: 20px;
                      font-weight: bold;
                  }

                  .ending-good {
                      border-color: #4caf50;
                  }

                  .ending-good .ending-title {
                      color: #4caf50;
                  }

                  .ending-bad {
                      border-color: #f44336;
                  }

                  .ending-bad .ending-title {
                      color: #f44336;
                  }

                  .lesson-box {
                      background: rgba(255, 255, 255, 0.15);
                      padding: 20px;
                      border-radius: 10px;
                      margin-top: 20px;
                      border-left: 4px solid #ffd700;
                  }

                  .lesson-title {
                      font-size: 1.3em;
                      font-weight: bold;
                      margin-bottom: 10px;
                      color: #ffd700;
                  }

                  .lesson-text {
                      font-size: 1.1em;
                      line-height: 1.6;
                  }

                  .restart-btn {
                      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                      border: none;
                      padding: 15px 40px;
                      font-size: 1.2em;
                      color: white;
                      border-radius: 50px;
                      cursor: pointer;
                      margin-top: 30px;
                      transition: all 0.3s ease;
                      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
                      display: block;
                      margin-left: auto;
                      margin-right: auto;
                      font-weight: 600;
                  }

                  .restart-btn:hover {
                      transform: scale(1.05);
                      box-shadow: 0 8px 25px rgba(245, 87, 108, 0.5);
                  }

                  .hidden {
                      display: none;
                  }

                  @media (max-width: 768px) {
                      .character-select {
                          flex-direction: column;
                      }

                      h1 {
                          font-size: 1.8em;
                      }

                      .container {
                          padding: 20px;
                      }

                      .story-text {
                          font-size: 1em;
                      }

                      .choice-btn {
                          font-size: 1em;
                          padding: 15px 20px;
                      }
                  }

                  .typing-cursor {
                      display: inline-block;
                      width: 3px;
                      background-color: #f5576c;
                      animation: blink 0.7s infinite;
                  }

                  @keyframes blink {
                      0%, 50% { opacity: 1; }
                      51%, 100% { opacity: 0; }
                  }

            /* === ẨN MENU TRÊN ĐIỆN THOẠI === */
                  @media (max-width: 768px) {
                 /* Ẩn menu chính */
                 nav .flex.items-center.gap-8 {
                 display: none !important;
                 }
        </style>
        <link rel="stylesheet" href="../css/style.css" />
        <link rel="stylesheet" href="../css/styles.css" />
    </head>
    <body>
        <?php include 'navTra.php'; ?>
        <div class="container">
            <div id="characterSelection">
                <h1>🎮 Phòng Tránh Bắt Cóc 🎮</h1>
                <p
                    style="
                        text-align: center;
                        font-size: 1.2em;
                        margin-bottom: 20px;
                    "
                >
                    Chọn nhân vật của bạn để bắt đầu hành trình
                </p>
                <div class="character-select">
                    <div
                        class="character-card"
                        onclick="selectCharacter('Long', '👦')"
                    >
                        <div class="character-avatar">👦</div>
                        <div class="character-name">Long</div>
                        <div class="character-desc">
                            Nam sinh lớp 8, thích bóng đá
                        </div>
                    </div>
                    <div
                        class="character-card"
                        onclick="selectCharacter('Linh', '👧')"
                    >
                        <div class="character-avatar">👧</div>
                        <div class="character-name">Linh</div>
                        <div class="character-desc">
                            Nữ sinh lớp 8, thích vẽ tranh
                        </div>
                    </div>
                </div>
            </div>

            <div id="storyContainer" class="story-container">
                <div class="character-display">
                    <div class="char-avatar" id="charAvatar"></div>
                    <div class="char-name" id="charName"></div>
                </div>
                <div class="story-text" id="storyText"></div>
                <div class="choices" id="choicesContainer"></div>
            </div>
        </div>
        <script>
            let selectedCharacter = "";
            let selectedAvatar = "";
            let currentStoryNode = "";
            let isTyping = false;

            const storyData = {
                start: {
                    text: (char) =>
                        `Chiều thứ Sáu, trời se lạnh. ${char} vừa tan học, đang thu dọn sách vở vào cặp. Các bạn cùng lớp ồn ào chào tạm biệt nhau, mong chờ cuối tuần.\n\n"${char}, về nhà cẩn thận nhé!" - bạn Minh vẫy tay chào.\n\n${char} gật đầu, vừa bước ra cổng trường thì nhận ra rằng hôm nay bố mẹ đều bận, ${char} phải tự đi bộ về nhà một mình. Con đường về nhà qua con ngõ nhỏ, thường vắng người vào giờ này.\n\nVừa đi được vài bước, ${char} nghe thấy tiếng xe máy chạy chậm phía sau...`,
                    choices: [
                        {
                            text: "👀 Ngoảnh lại xem ai đang đi sau mình",
                            next: "lookBack",
                        },
                        {
                            text: "🚶 Cứ đi thẳng, không để ý",
                            next: "keepWalking",
                        },
                        {
                            text: "📱 Gọi điện cho mẹ báo đang về",
                            next: "callMom",
                        },
                    ],
                },
                lookBack: {
                    text: (char) =>
                        `${char} ngoảnh lại và thấy một người đàn ông lạ mặt, khoảng 40 tuổi, đang chạy xe máy chậm rãi theo sau. Khi thấy ${char} nhìn lại, người đàn ông mỉm cười thân thiện:\n\n"Em học trường X à? Chú là bạn của bố em đấy! Bố em nhờ chú đến đón em về, bảo em đi một mình không an toàn."\n\nNgười đàn ông nói rất tự nhiên, nhưng ${char} chưa bao giờ thấy người này. Điện thoại của ${char} đang ở trong cặp.`,
                    choices: [
                        {
                            text: '❌ Từ chối lịch sự: "Cháu không quen chú. Cháu tự về được ạ"',
                            next: "goodRefuse1",
                        },
                        {
                            text: '📞 Nói: "Để cháu gọi điện hỏi bố trước đã"',
                            next: "goodCall1",
                        },
                        {
                            text: '😊 Tin lời: "Vậy à, cháu lên xe ạ"',
                            next: "badTrust1",
                        },
                        {
                            text: "🏃 Chạy vào cửa hàng gần đó nhờ giúp đỡ",
                            next: "goodRun1",
                        },
                    ],
                },
                keepWalking: {
                    text: (char) =>
                        `${char} quyết định không để ý và tiếp tục đi. Nhưng tiếng xe máy vẫn chạy chậm theo sau, không vượt lên.\n\nBất giác ${char} cảm thấy lo lắng. Tim đập nhanh hơn. Con đường này vắng vẻ, chỉ có vài ngôi nhà hai bên, còn xa mới đến khu đông người.\n\nXe máy đột nhiên tăng tốc lại gần, người đàn ông gọi:\n\n"Em ơi! Chú là bạn bố em đấy! Bố em bảo chú đến đón em về!"`,
                    choices: [
                        {
                            text: "🚫 Không dừng lại, tăng tốc đi nhanh hơn",
                            next: "goodFastWalk",
                        },
                        {
                            text: '❓ Dừng lại hỏi: "Chú là bạn bố cháu sao?"',
                            next: "askQuestion",
                        },
                        {
                            text: "🏪 Chạy vào cửa hàng tạp hóa bên đường",
                            next: "goodShop",
                        },
                        {
                            text: "😕 Dừng lại và lắng nghe người đàn ông nói",
                            next: "stopListen",
                        },
                    ],
                },
                callMom: {
                    text: (char) =>
                        `${char} nhanh chóng rút điện thoại ra, bấm số mẹ. Tiếng chuông đổ vài hồi thì mẹ bắt máy:\n\n"Alo, con? Sao thế?"\n\n"Mẹ ơi, con đang đi về, có một người đàn ông lạ đi xe máy theo sau con từ nãy. Con hơi sợ ạ."\n\n"Cái gì? Con đứng yên đó, mẹ gọi bố gần đó đến đón ngay! Con vào chỗ đông người hoặc cửa hàng nào đó chờ!"\n\nNgười đàn ông thấy ${char} gọi điện thoại liền tăng ga phóng lên gần:\n\n"Em đang gọi cho ai vậy? Chú là bạn bố em, bố em bảo chú đón em đấy!"`,
                    choices: [
                        {
                            text: '📢 Nói to: "Chú đừng lại gần, con đang gọi cho mẹ!"',
                            next: "goodYell",
                        },
                        {
                            text: "🏃 Chạy về phía cửa hàng gần nhất",
                            next: "goodShop",
                        },
                        {
                            text: "📱 Tiếp tục nói chuyện với mẹ và báo cảnh sát",
                            next: "goodCallPolice",
                        },
                        {
                            text: "😰 Sợ hãi, không biết làm gì",
                            next: "confused",
                        },
                    ],
                },
                goodRefuse1: {
                    text: (char) =>
                        `${char} lùi lại một bước, giữ khoảng cách an toàn:\n\n"Cháu xin lỗi chú, nhưng cháu không quen chú. Bố cháu chưa bao giờ nói về chú. Cháu tự đi về được ạ."\n\nNgười đàn ông vẫn cố gắn thuyết phục:\n\n"Bố em đang bận, mới gọi cho chú đấy! Hay em gọi điện hỏi bố đi."\n\n${char} nhớ lại lời cô giáo dạy: "Bố mẹ sẽ luôn báo trước nếu có người đến đón. Không bao giờ tin người lạ."`,
                    choices: [
                        {
                            text: '📞 "Để cháu gọi hỏi bố trước. Chú đợi cháu một chút."',
                            next: "goodCall2",
                        },
                        {
                            text: "🏃 Quay lưng chạy về phía cổng trường",
                            next: "goodRunSchool",
                        },
                        {
                            text: "🏪 Chạy vào cửa hàng gần đó nhờ giúp",
                            next: "goodShop",
                        },
                    ],
                },
                goodCall1: {
                    text: (char) =>
                        `${char} rút điện thoại ra, nói:\n\n"Chú đợi cháu một chút, cháu gọi hỏi bố trước ạ."\n\nNgười đàn ông trông có vẻ lo lắng:\n\n"Ừ... ừ... bố em đang họp, có khi không nghe máy đâu..."\n\n${char} bấm số bố. Trong lúc đợi bố bắt máy, người đàn ông bất ngờ tắt máy xe:\n\n"Thôi được rồi, chú đi đây. Chắc bố em nhờ người khác rồi."\n\nVà người đàn ông lập tức phóng xe đi mất.\n\nBố bắt máy: "Alo, con?"\n\n"Bố ơi! Con đang về, vừa có người lạ nói là bạn của bố đến đón con. Con nói gọi bố hỏi thì người ta đi luôn ạ!"\n\n"Cái gì?! Bố không nhờ ai đón con cả! Con vào cửa hàng nào đó, bố đến ngay!"`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: AN TOÀN TRỞ VỀ 🎉`,
                    endingDesc: (char) =>
                        `Nhờ có sự thông minh và cảnh giác, ${char} đã tránh được nguy hiểm. ${char} đợi trong cửa hàng, bố đến đón sau 5 phút. Cả hai cùng đến công an phường báo cáo sự việc.\n\nCông an khen ${char} rất lanh lợi, đã không tin lời người lạ và gọi điện xác nhận ngay. Nhờ đó, người đàn ông khả nghi đó sẽ được điều tra.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN",
                        text: `✓ KHÔNG BAO GIỜ tin lời người lạ, dù họ nói là bạn của bố mẹ\n✓ Luôn GỌI ĐIỆN XÁC NHẬN với bố mẹ nếu có điều gì lạ\n✓ Người lớn thật sự được bố mẹ nhờ sẽ KHÔNG ngại khi em gọi điện hỏi\n✓ Nếu người lạ vội vàng bỏ đi khi em gọi điện = rất khả nghi!`,
                    },
                },
                badTrust1: {
                    text: (char) =>
                        `${char} nghĩ: "Có khi bố thật sự nhờ người này đón mình." ${char} bước lại gần xe.\n\nNgười đàn ông mỉm cười rộng:\n\n"Ừ, bố em nói em ngoan lắm. Lên xe đi, chú đưa em về."\n\n${char} vừa định lên xe thì bất giác cảm thấy có gì đó không ổn. Người đàn ông này... bố mình chưa bao giờ nhắc đến.\n\nNhưng đã muộn.\n\nNgười đàn ông nhanh tay kéo ${char} lên xe, tăng ga phóng đi.\n\n"Chú ơi! Chú đưa cháu đi đâu?! Đây không phải đường về nhà cháu!"\n\n"Im lặng!"\n\n${char} hoảng sợ, cố gắng la hét nhưng xe đã chạy quá nhanh...`,
                    ending: "bad",
                    nextChapter: "chapter2_start",
                    endingText: `💔 KẾT CỤC XẤU: BỊ BẮT CÓC 💔`,
                    endingDesc: (char) =>
                        `${char} đã tin lời người lạ và lên xe, rơi vào tình huống nguy hiểm. May mắn, nhờ camera an ninh và người dân báo cảnh sát, ${char} được giải cứu sau 2 ngày. Nhưng cú sốc tâm lý rất lớn, ${char} phải nghỉ học nhiều tuần để điều trị.\n\nGia đình ${char} rất đau buồn và hối hận không dạy con kỹ hơn về việc đề phòng người lạ.`,
                    lesson: {
                        title: "⚠️ BÀI HỌC QUAN TRỌNG",
                        text: `✗ KHÔNG BAO GIỜ lên xe với người lạ, dù họ nói gì đi nữa\n✗ Bố mẹ sẽ LUÔN BÁO TRƯỚC nếu nhờ ai đó đón con\n✗ Không tin người lạ chỉ vì họ biết tên, trường học của em\n✓ Khi nghi ngờ, hãy GỌI ĐIỆN CHO BỐ MẸ ngay lập tức\n✓ La hét "CỨU EM VỚI!" nếu bị kéo lên xe`,
                    },
                },
                goodRun1: {
                    text: (char) =>
                        `Bản năng tự vệ của ${char} lên tiếng. ${char} ngay lập tức quay người chạy vào cửa hàng tạp hóa gần đó:\n\n"Chú ơi! Cháu bị người lạ theo dõi ạ!"\n\nChủ cửa hàng - một ông chú to lớn - ngay lập tức ra cửa:\n\n"Cháu sao thế? Người nào?"\n\n${char} chỉ ra ngoài. Người đàn ông thấy có người lớn ra, lập tức tăng ga bỏ đi.\n\nChủ cửa hàng gọi công an và gọi cho bố mẹ ${char}. 10 phút sau, bố ${char} đến, ôm con thật chặt:\n\n"Sao con không gọi cho bố?"\n\n"Con sợ quá, chỉ nghĩ đến chạy vào chỗ có người ạ."\n\n"Con làm đúng rồi! Việc quan trọng nhất là thoát khỏi nguy hiểm!"`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: THOÁT HIỂM THÀNH CÔNG 🎉`,
                    endingDesc: (char) =>
                        `${char} đã phản ứng rất nhanh và đúng đắn. Việc chạy vào nơi có người lớn và đông người là quyết định thông minh.\n\nCông an đã ghi nhận đặc điểm người đàn ông khả nghi và tăng cường tuần tra khu vực. ${char} được bố mẹ khen ngợi về sự tỉnh táo.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN",
                        text: `✓ Khi gặp nguy hiểm, ưu tiên CHẠY VÀO NƠI ĐÔNG NGƯỜI\n✓ Cửa hàng, trường học, công an, bảo vệ = nơi an toàn\n✓ Không cần phải lịch sự với người lạ khả nghi\n✓ Hét lớn "CỨU EM VỚI!" để mọi người chú ý\n✓ An toàn của em là ưu tiên số 1!`,
                    },
                },
                goodFastWalk: {
                    text: (char) =>
                        `${char} không dừng lại, cố gắng đi nhanh hơn. Nhưng xe máy vẫn đi sát theo.\n\n"Em ơi! Em dừng lại nghe chú nói đi!"\n\nTrái tim ${char} đập thình thịch. ${char} nhìn thấy phía trước có một cửa hàng tạp hóa, quyết định chạy thẳng vào đó.\n\n"Chú ơi! Cháu bị người lạ theo dõi ạ! Chú giúp cháu với!"\n\nChủ cửa hàng - một bác gái trung niên - ngay lập tức ra cửa. Thấy có người lớn, người đàn ông đó lập tức đi mất.\n\nBác chủ cửa hàng cho ${char} ngồi nghỉ, đưa nước uống, và gọi công an cùng bố mẹ ${char}.`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: THOÁT HIỂM KỊP THỜI 🎉`,
                    endingDesc: (char) =>
                        `Nhờ không dừng lại với người lạ và nhanh chóng tìm đến nơi an toàn, ${char} đã bảo vệ được mình.\n\nMẹ ${char} đến đón, vừa khóc vừa ôm con: "May quá con biết chạy vào cửa hàng! Mẹ dạy con đúng rồi!"\n\nCông an khen ${char} rất thông minh và cảnh giác.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN",
                        text: `✓ Khi bị người lạ theo dõi, ĐỪNG DỪNG LẠI\n✓ Tìm nơi có người lớn: cửa hàng, bảo vệ, trường học\n✓ Không sợ "mất lịch sự" - an toàn quan trọng hơn\n✓ Nói to "CỨU EM VỚI!" để mọi người biết em cần giúp đỡ\n✓ Luôn tin vào bản năng của mình`,
                    },
                },
                askQuestion: {
                    text: (char) =>
                        `${char} dừng lại, hỏi:\n\n"Chú là bạn của bố cháu à? Bố cháu tên gì ạ?"\n\nNgười đàn ông ngập ngừng:\n\n"Ừ... bố em tên... tên Minh... không... tên Tuấn!"\n\n${char} giật mình. Bố mình không tên Minh hay Tuấn! Đây rõ ràng là người lừa đảo!\n\nNgười đàn ông nhận ra ${char} đã nghi ngờ, bắt đầu xuống xe:\n\n"Em lên xe đi, chú chở em về ngay!"`,
                    choices: [
                        {
                            text: "🏃 Chạy ngay về phía cổng trường",
                            next: "goodRunSchool",
                        },
                        {
                            text: '📢 Hét lớn "Cứu em với!" và chạy',
                            next: "goodYellRun",
                        },
                        {
                            text: "📱 Vừa chạy vừa gọi điện cho mẹ",
                            next: "goodCallPolice",
                        },
                        { text: "😱 Đứng im, quá sợ hãi", next: "badFreeze" },
                    ],
                },
                goodShop: {
                    text: (char) =>
                        `${char} không chần chừ, chạy thẳng vào cửa hàng tạp hóa bên đường:\n\n"Bác ơi! Bác giúp cháu với! Có người lạ theo dõi cháu!"\n\nBác chủ cửa hàng - một người phụ nữ tốt bụng - ngay lập tức ra cửa:\n\n"Người nào? Ở đâu?"\n\n${char} chỉ ra ngoài. Người đàn ông thấy có người lớn, vội vàng tăng ga bỏ đi.\n\nBác chủ cửa hàng cho ${char} ngồi nghỉ, cho uống nước, và gọi cho bố mẹ ${char}. Bác cũng gọi công an báo cáo người đàn ông khả nghi.\n\nMẹ ${char} đến đón sau 10 phút, ôm chặt con:\n\n"Con làm đúng rồi! Gặp nguy hiểm phải chạy vào chỗ đông người ngay!"`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: TÌM ĐƯỢC SỰ GIÚP ĐỠ 🎉`,
                    endingDesc: (char) =>
                        `${char} đã có quyết định sáng suót khi chạy vào nơi có người lớn. Đây là cách tự bảo vệ rất hiệu quả.\n\nCông an ghi nhận đặc điểm người đàn ông khả nghi và tăng cường tuần tra. Bác chủ cửa hàng được công an khen thưởng vì đã giúp đỡ kịp thời.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN",
                        text: `✓ CỬA HÀNG, TRƯỜNG HỌC, BẢO VỆ = nơi an toàn để nhờ giúp\n✓ Đừng ngại nói với người lớn khi gặp nguy hiểm\n✓ Người lạ thường bỏ đi khi thấy có người lớn can thiệp\n✓ Luôn nhớ: AN TOÀN là ưu tiên số 1\n✓ Không ai trách em vì đã "làm ầm" - em đã tự bảo vệ mình đúng cách!`,
                    },
                },
                stopListen: {
                    text: (char) =>
                        `${char} dừng lại, lắng nghe người đàn ông nói:\n\n"Bố em đang bận, nhờ chú đến đón em về. Bố em nói em học giỏi lắm, hay giúp mẹ việc nhà. Đúng không?"\n\n${char} gật đầu. Thông tin này thì ai cũng có thể biết được...\n\n"Bố em cũng nói em thích ăn kem. Chú mua cho em cây kem nhé, rồi chở em về."\n\nNgười đàn ông mỉm cười thân thiện, cầm túi ra một cây kem:\n\n"Đây, em cầm đi."`,
                    choices: [
                        {
                            text: '❌ Từ chối: "Cháu không ăn. Để cháu gọi bố trước"',
                            next: "goodCall2",
                        },
                        {
                            text: "🍦 Nhận kem và nói cảm ơn",
                            next: "badAccept",
                        },
                        {
                            text: "🏃 Cảm thấy không an toàn, chạy đi ngay",
                            next: "goodRunSchool",
                        },
                        {
                            text: '❓ Hỏi: "Chú biết bố cháu ở đâu không?"',
                            next: "testQuestion",
                        },
                    ],
                },
                goodYell: {
                    text: (char) =>
                        `${char} nói to:\n\n"Chú đừng lại gần! Con đang gọi cho mẹ rồi!"\n\nMột vài người đi đường quay lại nhìn. Người đàn ông thấy mọi người chú ý, vội vàng tăng ga bỏ đi.\n\nMẹ qua điện thoại:\n\n"Con ở đâu? Mẹ đến ngay! Con vào cửa hàng nào đó chờ mẹ!"\n\n${char} chạy vào cửa hàng tạp hóa gần đó. 5 phút sau, mẹ và công an đến.\n\nCông an khen ${char}:\n\n"Em làm rất đúng! Nói to để mọi người chú ý, và gọi cho gia đình ngay!"`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: HÀNH ĐỘNG ĐÚNG ĐẮN 🎉`,
                    endingDesc: (char) =>
                        `${char} đã xử lý tình huống rất tốt: gọi điện cho mẹ, nói to để mọi người chú ý, và tìm nơi an toàn chờ người thân.\n\nNhờ hành động nhanh chóng này, người đàn ông khả nghi đã bỏ đi. ${char} an toàn trở về nhà cùng mẹ.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN",
                        text: `✓ NÓI TO giúp mọi người xung quanh chú ý và hỗ trợ em\n✓ GỌI ĐIỆN cho bố mẹ ngay khi cảm thấy nguy hiểm\n✓ Tìm NƠI AN TOÀN: cửa hàng, bảo vệ, trường học\n✓ Người xấu thường sợ khi nhiều người chú ý\n✓ Đừng ngại "làm ầm" - an toàn của em quan trọng nhất!`,
                    },
                },
                goodCallPolice: {
                    text: (char) =>
                        `${char} vừa chạy vừa tiếp tục nói chuyện với mẹ:\n\n"Mẹ ơi! Người đàn ông đó đang chạy theo con! Con sợ lắm!"\n\n"Con chạy vào cửa hàng ngay! Mẹ đang gọi công an rồi!"\n\n${char} chạy thật nhanh vào cửa hàng tạp hóa. Chủ cửa hàng thấy ${char} hoảng sợ, ngay lập tức ra cửa:\n\n"Cháu sao thế?"\n\n"Bác ơi! Có người lạ đang theo dõi cháu!"\n\nChủ cửa hàng lập tức đứng ở cửa. Người đàn ông thấy vậy, vội vàng tăng ga bỏ đi.\n\nÍt phút sau, công an và mẹ ${char} đến. Công an ghi nhận thông tin và khen ${char} rất nhanh trí:\n\n"Em làm rất đúng! Gọi ngay cho mẹ, chạy vào nơi an toàn, không nghe lời người lạ!"`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: XỬ LÝ HOÀN HẢO 🎉`,
                    endingDesc: (char) =>
                        `${char} đã thể hiện khả năng tự bảo vệ xuất sắc: gọi điện cho mẹ ngay, chạy vào nơi an toàn, và không hoảng loạn.\n\nNhờ hành động đúng đắn, ${char} đã thoát khỏi nguy hiểm. Mẹ và công an đều khen ngợi sự bình tĩnh và thông minh của ${char}.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN",
                        text: `✓ GỌI BỐ MẸ NGAY là bước đầu tiên quan trọng\n✓ CHẠY VÀO NƠI AN TOÀN: cửa hàng, trường học, bảo vệ\n✓ Giữ bình tĩnh và hành động nhanh chóng\n✓ Bố mẹ và công an sẽ luôn giúp đỡ em\n✓ Em không làm gì sai - em đã tự bảo vệ mình rất tốt!`,
                    },
                },
                confused: {
                    text: (char) =>
                        `${char} đứng im, không biết phải làm gì. Tay run run giữ điện thoại.\n\n"Con? Con sao thế? Nói với mẹ!" - mẹ lo lắng qua điện thoại.\n\nNgười đàn ông đã xuống xe, bước lại gần:\n\n"Em đưa điện thoại cho chú. Chú nói chuyện với mẹ em."\n\n${char} lùi lại, nhưng chân như không còn sức.`,
                    choices: [
                        {
                            text: '📢 Hét lớn "Cứu em với!" và chạy',
                            next: "goodYellRun",
                        },
                        {
                            text: '📱 Nói với mẹ: "Mẹ ơi! Người đàn ông xuống xe rồi!"',
                            next: "goodTellMom",
                        },
                        {
                            text: "😰 Đưa điện thoại cho người đàn ông",
                            next: "badGivePhone",
                        },
                        {
                            text: "🏃 Bỏ chạy ngay về phía có người",
                            next: "goodRunSchool",
                        },
                    ],
                },
                goodCall2: {
                    text: (char) =>
                        `${char} rút điện thoại, bấm gọi bố. Trong khi đợi, người đàn ông nói:\n\n"Bố em đang họp, không nghe máy đâu. Em lên xe đi!"\n\nNhưng bố đã bắt máy:\n\n"Alo con?"\n\n"Bố ơi! Có người lạ nói là bạn của bố, đến đón con. Bố có nhờ ai không ạ?"\n\n"Cái gì?! Bố không nhờ ai cả! Con ở đâu?"\n\nNghe vậy, người đàn ông vội vàng lên xe, tăng ga bỏ đi ngay.\n\n"Bố ơi! Người đàn ông đó bỏ đi rồi ạ!"\n\n"Con vào cửa hàng nào đó chờ bố! Bố đến ngay!"`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: THOÁT HIỂM THÔNG MINH 🎉`,
                    endingDesc: (char) =>
                        `${char} đã rất thông minh khi không tin lời người lạ và gọi điện xác nhận với bố ngay.\n\nBố đến đón ${char} sau 5 phút và cùng đến công an báo cáo. Công an khen ${char} rất lanh lợi và tỉnh táo.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN",
                        text: `✓ LUÔN GỌI XÁC NHẬN với bố mẹ khi có người lạ đến đón\n✓ Người lạ vội vàng bỏ đi = chứng tỏ họ đang có ý đồ xấu\n✓ Bố mẹ sẽ KHÔNG BAO GIỜ nhờ người lạ đón con mà không báo trước\n✓ Tin tưởng vào bản năng - nếu thấy lạ, đó là vì có gì đó không đúng!\n✓ Gọi điện xác nhận KHÔNG BAO GIỜ là hành động mất lịch sự!`,
                    },
                },
                goodRunSchool: {
                    text: (char) =>
                        `${char} không chần chừ, quay lưng chạy thật nhanh về phía cổng trường. Người đàn ông la lên:\n\n"Đứng lại! Chú là bạn bố em đấy!"\n\nNhưng ${char} chạy càng nhanh hơn. May mắn, thầy bảo vệ vẫn còn ở cổng trường:\n\n"Thầy ơi! Có người lạ theo dõi em!"\n\nThầy bảo vệ ngay lập tức ra cổng. Thấy người lớn, người đàn ông vội vàng tăng ga bỏ đi.\n\nThầy bảo vệ gọi cho bố mẹ ${char} và công an. Mẹ ${char} đến sau 10 phút, ôm chặt con:\n\n"Con sợ chưa? Con làm đúng rồi! Gặp người lạ, chạy về chỗ an toàn ngay!"`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: TÌM ĐƯỢC SỰ BẢO VỆ 🎉`,
                    endingDesc: (char) =>
                        `${char} đã phản ứng rất đúng đắn khi chạy về trường - nơi có người lớn đáng tin cậy.\n\nCông an khen ${char} rất nhanh trí. Nhờ mô tả của ${char}, công an đã truy tìm được người đàn ông khả nghi này.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN",
                        text: `✓ TRƯỜNG HỌC, BẢO VỆ = nơi an toàn để chạy đến khi gặp nguy hiểm\n✓ Không cần suy nghĩ nhiều - chạy ngay khi cảm thấy nguy hiểm\n✓ Thầy cô, bảo vệ trường sẽ luôn bảo vệ em\n✓ Chạy về chỗ quen thuộc tốt hơn là đứng im\n✓ Em đã làm đúng - an toàn luôn là ưu tiên số 1!`,
                    },
                },
                goodYellRun: {
                    text: (char) =>
                        `${char} hít thật sâu một hơi, rồi hét to:\n\n"CỨU EM VỚI! CÓ NGƯỜI LẠ! CỨU EM VỚI!"\n\nVài người đi đường quay lại nhìn. ${char} chạy thật nhanh về phía có người.\n\nNgười đàn ông thấy mọi người chú ý, vội vàng lên xe phóng đi.\n\nMột bác già chạy lại:\n\n"Cháu sao thế?"\n\n"Bác ơi! Có người lạ theo dõi cháu! Cháu sợ lắm!"\n\nBác cho ${char} ngồi nghỉ, gọi công an và bố mẹ ${char}. Công an đến sau 5 phút, khen ${char}:\n\n"Em làm rất đúng! Hét to để mọi người biết, và chạy về phía đông người!"`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: DŨNG CẢM TỰ BẢO VỆ 🎉`,
                    endingDesc: (char) =>
                        `${char} đã rất dũng cảm khi hét to để kêu cứu. Đây là cách tự bảo vệ rất hiệu quả.\n\nNhờ tiếng kêu của ${char}, người xung quanh đã chú ý và giúp đỡ kịp thời. Người đàn ông khả nghi đã bỏ chạy.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN",
                        text: `✓ HÉT TO "CỨU EM VỚI!" khi gặp nguy hiểm - đừng sợ mất lịch sự\n✓ Tiếng hét sẽ làm người xấu sợ hãi và bỏ chạy\n✓ Mọi người xung quanh sẽ giúp đỡ em\n✓ Chạy về phía có người đông\n✓ Em đã rất dũng cảm và thông minh!`,
                    },
                },
                badAccept: {
                    text: (char) =>
                        `${char} nghĩ: "Chú này có vẻ tốt bụng. Có khi thật sự là bạn của bố mình."\n\n${char} nhận cây kem:\n\n"Cảm ơn chú ạ."\n\n"Giỏi lắm! Giờ em lên xe, chú chở em về nhà."\n\n${char} do dự, nhưng người đàn ông đã biết nhiều thông tin về mình... có khi thật sự là bạn bố...\n\nVừa lên xe, ${char} phát hiện chiếc xe chạy sai hướng:\n\n"Chú ơi! Đây không phải đường về nhà cháu!"\n\n"Im lặng! Ngoan ngoãn ngồi yên!"\n\nNgười đàn ông đổi giọng dữ tợn. ${char} hoảng sợ, cố gắng nhảy xuống nhưng xe đã chạy quá nhanh...`,
                    ending: "bad",
                    nextChapter: "chapter2_start",
                    endingText: `💔 KẾT CỤC XẤU: BỊ DỤ DỖ VÀ BẮT CÓC 💔`,
                    endingDesc: (char) =>
                        `${char} đã mắc bẫy của kẻ xấu. Việc nhận quà từ người lạ và tin lời họ đã dẫn đến hậu quả nghiêm trọng.\n\nMay mắn, sau 3 ngày, cảnh sát đã giải cứu ${char}. Nhưng tổn thương tâm lý rất nặng nề, ${char} phải điều trị lâu dài.`,
                    lesson: {
                        title: "⚠️ BÀI HỌC QUAN TRỌNG",
                        text: `✗ KHÔNG BAO GIỜ nhận quà từ người lạ\n✗ Kẻ xấu thường dụ dỗ bằng kẹo, kem, đồ chơi\n✗ Biết nhiều thông tin về em ≠ họ quen với bố mẹ em\n✗ Không lên xe với người lạ dù họ có tốt bụng đến đâu\n✓ Khi nghi ngờ, GỌI ĐIỆN XÁC NHẬN với bố mẹ ngay!`,
                    },
                },
                testQuestion: {
                    text: (char) =>
                        `${char} hỏi:\n\n"Chú biết bố cháu làm việc ở đâu không ạ?"\n\nNgười đàn ông ngập ngừng:\n\n"Ờ... bố em làm ở... ở công ty... công ty kia..."\n\n${char} biết rõ bố mình làm việc ở đâu. Câu trả lời này hoàn toàn sai!\n\n"Chú nói dối! Bố cháu không làm ở công ty!"\n\nNgười đàn ông đổi giọng:\n\n"Em lên xe đi! Đừng có hỏi nhiều!"\n\nAnh ta đã xuống xe, bước lại gần ${char}...`,
                    choices: [
                        {
                            text: "🏃 Chạy ngay về phía có người đông",
                            next: "goodRunSchool",
                        },
                        {
                            text: '📢 Hét lớn "Cứu em với! Người lạ!"',
                            next: "goodYellRun",
                        },
                        {
                            text: "📱 Vừa chạy vừa gọi công an",
                            next: "goodCallPolice",
                        },
                        {
                            text: "😱 Sợ quá, không dám động đậy",
                            next: "badFreeze",
                        },
                    ],
                },
                goodTellMom: {
                    text: (char) =>
                        `${char} nói qua điện thoại:\n\n"Mẹ ơi! Người đàn ông đó đã xuống xe, đang đi lại gần con!"\n\n"Con chạy ngay! Chạy về phía có người! Hét to lên!" - mẹ la lên qua điện thoại.\n\n${char} chạy thật nhanh, vừa chạy vừa hét:\n\n"Cứu em với! Có người lạ!"\n\nMột cửa hàng gần đó, chủ cửa hàng chạy ra:\n\n"Cháu sao thế?"\n\n${char} chạy vào cửa hàng. Người đàn ông thấy có người lớn, vội vàng lên xe phóng đi.\n\nMẹ và công an đến sau 5 phút. Công an khen ${char} rất dũng cảm và thông minh.`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: PHỐI HỢP HOÀN HẢO 🎉`,
                    endingDesc: (char) =>
                        `${char} đã phối hợp tuyệt vời: giữ liên lạc với mẹ, chạy vào nơi an toàn, và hét to để kêu cứu.\n\nNhờ hành động nhanh trí này, ${char} đã thoát khỏi nguy hiểm. Mẹ ôm chặt con và nói: "Con làm đúng hết rồi!"`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN",
                        text: `✓ GIỮ LIÊN LẠC với bố mẹ khi gặp nguy hiểm\n✓ Nghe lời hướng dẫn của bố mẹ qua điện thoại\n✓ CHẠY và HÉT TO để mọi người chú ý\n✓ Tìm người lớn đáng tin cậy để nhờ giúp\n✓ Phối hợp nhiều cách tự bảo vệ cùng lúc!`,
                    },
                },
                badGivePhone: {
                    text: (char) =>
                        `${char} run rẩy đưa điện thoại cho người đàn ông.\n\n"Alo? Tôi là bạn chồng chị... Tôi đang đón em về..." - người đàn ông nói dối.\n\nMẹ qua điện thoại:\n\n"Anh là ai? Tôi không biết anh! Anh đưa máy lại cho con tôi!"\n\nNgười đàn ông tắt máy, nhét điện thoại vào túi:\n\n"Lên xe đi!"\n\n${char} sợ hãi, không dám động đậy. Người đàn ông kéo ${char} lên xe...\n\nMay mắn, một người đi đường thấy cảnh tượng lạ, chạy lại:\n\n"Ông đang làm gì vậy? Tôi gọi công an đây!"\n\nNgười đàn ông hoảng sợ, thả ${char} ra và bỏ chạy.`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: MAY MẮN THOÁT HIỂM 🎉`,
                    endingDesc: (char) =>
                        `${char} đã rất may mắn khi có người đi đường can thiệp kịp thời. Nhưng đây là bài học đắt giá.\n\nĐừng bao giờ đưa điện thoại cho người lạ - đó là công cụ liên lạc duy nhất với bố mẹ. Công an khuyên ${char} lần sau phải hét to và chạy ngay.`,
                    lesson: {
                        title: "⚠️ BÀI HỌC QUAN TRỌNG",
                        text: `✗ KHÔNG BAO GIỜ đưa điện thoại cho người lạ\n✗ Điện thoại là công cụ liên lạc duy nhất với bố mẹ\n✗ Đứng im sợ hãi = nguy hiểm hơn nhiều\n✓ CHẠY NGAY khi người lạ đến gần\n✓ HÉT TO "CỨU EM VỚI!" để mọi người giúp đỡ\n✓ Lần này may mắn, nhưng lần sau phải hành động quyết liệt hơn!`,
                    },
                },
                badFreeze: {
                    text: (char) =>
                        `${char} đứng im, chân tay như tê liệt vì sợ hãi. Người đàn ông tiến lại gần:\n\n"Em ngoan, lên xe với chú đi."\n\n${char} muốn chạy nhưng cơ thể không vận động được. Người đàn ông đã tới ngay trước mặt, cố kéo ${char} lên xe.\n\nMay mắn, một người phụ nữ đi ngang qua thấy cảnh tượng lạ:\n\n"Ông đang làm gì đấy? Cháu ơi, cháu quen người này không?"\n\n${char} lắc đầu, nước mắt trào ra:\n\n"Cháu không quen ạ!"\n\nNgười phụ nữ lập tức la lên:\n\n"Bắt cóc! Cứu trẻ con với!"\n\nNgười đàn ông hoảng sợ, thả ${char} ra và bỏ chạy. Người phụ nữ ôm ${char}, gọi công an và bố mẹ.`,
                    ending: "good",
                    nextChapter: "chapter2_start",
                    endingText: `🎉 KẾT CỤC TỐT: ĐƯỢC GIẢI CỨU KỊP THỜI 🎉`,
                    endingDesc: (char) =>
                        `${char} đã rất may mắn khi có người tốt bụng đi ngang qua và cứu giúp kịp thời.\n\nTuy nhiên, đây là bài học quan trọng: KHÔNG BAO GIỜ đứng im khi gặp nguy hiểm. Công an dạy ${char} cách tự bảo vệ: chạy ngay, hét to, gọi điện.`,
                    lesson: {
                        title: "⚠️ BÀI HỌC QUAN TRỌNG",
                        text: `✗ ĐỨNG IM vì sợ = rất nguy hiểm!\n✗ Kẻ xấu sẽ lợi dụng sự sợ hãi của em\n✓ Dù sợ đến đâu, hãy CHẠY NGAY khi có thể\n✓ HÉT TO "CỨU EM VỚI!" - tiếng hét sẽ làm kẻ xấu sợ\n✓ Luyện tập tình huống để biết cách phản ứng\n✓ Lần này may mắn - lần sau phải tự bảo vệ mình tích cực hơn!`,
                    },
                    nextChapter: "chapter2_start",
                },

                chapter2_start: {
                    text: (char) =>
                        `📱 CHƯƠNG 2: NGUY HIỂM TRÊN MẠNG 📱\n\nVài ngày sau sự việc ở cổng trường, ${char} vẫn còn hồi hộp mỗi khi nhớ lại. Bố mẹ đã dạy ${char} thêm nhiều kỹ năng tự bảo vệ.\n\nTối hôm đó, ${char} đang chơi game online trên điện thoại. Một người chơi có tên "AnhTuan_Pro" nhắn tin:\n\n"Chào em! Anh thấy em chơi game giỏi quá. Anh có vài món đồ quý hiếm muốn tặng em. Em cho anh xin số điện thoại để anh gửi code nhé!"\n\n${char} nghĩ: "Có đồ quý hiếm miễn phí thì tốt quá..."\n\nNhưng đột nhiên ${char} nhớ lại lời cô giáo: "Không chia sẻ thông tin cá nhân với người lạ trên mạng."`,
                    choices: [
                        {
                            text: '❌ Từ chối lịch sự: "Em cảm ơn anh, nhưng em không đưa số điện thoại cho người lạ ạ"',
                            next: "ch2_refusePhone",
                        },
                        {
                            text: "📞 Đưa số điện thoại để nhận quà",
                            next: "ch2_givePhone",
                        },
                        {
                            text: "🚫 Block người này ngay và báo cho bố mẹ",
                            next: "ch2_blockReport",
                        },
                        {
                            text: '❓ Hỏi thêm: "Anh là ai? Tại sao anh tặng em?"',
                            next: "ch2_askMore",
                        },
                    ],
                },
                ch2_refusePhone: {
                    text: (char) =>
                        `${char} gõ tin nhắn:\n\n"Em cảm ơn anh, nhưng em không đưa số điện thoại cho người lạ ạ."\n\n"AnhTuan_Pro" trả lời:\n\n"Ủa, anh chỉ muốn cho em quà thôi mà. Thế em cho anh biết em học trường nào? Anh gặp em tặng trực tiếp cũng được."\n\nLúc này ${char} cảm thấy rất khó chịu. Người này cứ tiếp tục hỏi thông tin cá nhân.`,
                    choices: [
                        {
                            text: "🚫 Block ngay và báo cho bố mẹ",
                            next: "ch2_blockReport",
                        },
                        {
                            text: '📢 Nói: "Em không muốn nói chuyện nữa" rồi thoát game',
                            next: "ch2_quitGame",
                        },
                        {
                            text: "😕 Nói địa chỉ trường để nhận quà",
                            next: "ch2_giveSchool",
                        },
                        {
                            text: "📸 Chụp màn hình tin nhắn và gửi cho giáo viên",
                            next: "ch2_screenshot",
                        },
                    ],
                },
                ch2_givePhone: {
                    text: (char) =>
                        `${char} nghĩ: "Chắc anh này tốt bụng thật" và gõ số điện thoại gửi đi.\n\nChỉ vài phút sau, điện thoại của ${char} reo. Một giọng đàn ông lạ:\n\n"Alo, em ${char} phải không? Anh là AnhTuan_Pro đây. Anh muốn gặp em tặng quà. Em ra công viên ABC lúc 7 giờ tối nhé!"\n\n${char} giật mình. Sao người này biết tên mình? Và sao lại hẹn gặp?\n\n"Em... em không đi được ạ..."\n\n"Thế thì anh đến nhà em cũng được. Em ở đâu?"\n\n${char} hoảng sợ, tắt máy ngay.`,
                    ending: "bad",
                    nextChapter: "chapter3_start",
                    endingText: `💔 KẾT CỤC XẤU: RỦI RO BỊ LỘ THÔNG TIN 💔`,
                    endingDesc: (char) =>
                        `${char} đã mắc sai lầm khi đưa số điện thoại cho người lạ trên mạng. May mắn ${char} không đồng ý gặp mặt.\n\nNhưng số điện thoại của ${char} đã bị lộ. Vài ngày sau, ${char} liên tục nhận cuộc gọi và tin nhắn quấy rối. Bố mẹ phải đổi số điện thoại và báo công an.\n\nĐây là bài học đắt giá về an toàn mạng.`,
                    lesson: {
                        title: "⚠️ BÀI HỌC AN TOÀN MẠNG",
                        text: `✗ KHÔNG BAO GIỜ đưa số điện thoại cho người lạ trên mạng\n✗ Người lạ dùng quà vật để lấy thông tin cá nhân\n✗ Một khi đã lộ số điện thoại, rất khó kiểm soát\n✓ Từ chối lịch sự và block ngay\n✓ Báo cho bố mẹ/giáo viên khi có người lạ xin thông tin\n✓ Nhớ: KHÔNG CÓ BỮA TRƯA MIỄN PHÍ - quà miễn phí luôn có mục đích!`,
                    },
                    nextChapter: "chapter3_start",
                },
                ch2_blockReport: {
                    text: (char) =>
                        `${char} quyết định block "AnhTuan_Pro" ngay lập tức. Sau đó ${char} đến tìm mẹ:\n\n"Mẹ ơi! Con vừa bị một người lạ trên game xin số điện thoại và địa chỉ. Con đã block người đó rồi ạ."\n\nMẹ ôm ${char}:\n\n"Con làm đúng rồi! Để mẹ xem nào."\n\nMẹ kiểm tra điện thoại, chụp màn hình lại và báo cáo cho công an mạng. Mẹ cũng gửi cho giáo viên chủ nhiệm để cảnh báo các bạn khác.\n\nSáng hôm sau, cô giáo khen ${char} trước lớp:\n\n"Các em học ${char} nhé! Đây là cách xử lý rất đúng đắn với người lạ trên mạng!"`,
                    ending: "good",
                    nextChapter: "chapter3_start",
                    endingText: `🎉 KẾT CỤC TỐT: XỬ LÝ HOÀN HẢO 🎉`,
                    endingDesc: (char) =>
                        `${char} đã có phản ứng xuất sắc: block ngay người lạ và báo cho bố mẹ. Đây là cách tự bảo vệ tối ưu trên mạng.\n\nNhờ ${char} báo cáo, công an đã phát hiện "AnhTuan_Pro" là một tài khoản lừa đảo, đã tiếp cận nhiều học sinh khác. ${char} đã giúp bảo vệ các bạn cùng trường!`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN MẠNG",
                        text: `✓ BLOCK NGAY khi người lạ xin thông tin cá nhân\n✓ BÁO CHO BỐ MẸ/GIÁO VIÊN ngay lập tức\n✓ Người xấu trên mạng thường dùng quà vật để dụ dỗ\n✓ Thông tin cá nhân (SĐT, địa chỉ, trường học) = rất nguy hiểm nếu lộ\n✓ Em đã làm đúng - không chỉ tự bảo vệ mà còn giúp bảo vệ người khác!`,
                    },
                    nextChapter: "chapter3_start",
                },
                ch2_quitGame: {
                    text: (char) =>
                        `${char} gõ:\n\n"Em không muốn nói chuyện nữa."\n\nRồi ${char} thoát game. Nhưng ${char} cảm thấy không yên tâm. Người đó vẫn có thể nhắn tin lại.\n\n${char} nghĩ: "Mình nên làm gì đây?"\n\nSau khi suy nghĩ, ${char} quyết định nói với mẹ về chuyện này.`,
                    choices: [
                        {
                            text: "👨‍👩‍👧 Kể cho mẹ và xin tư vấn",
                            next: "ch2_tellMom",
                        },
                        {
                            text: "🤫 Giữ im lặng, tự xử lý",
                            next: "ch2_silent",
                        },
                    ],
                },
                ch2_askMore: {
                    text: (char) =>
                        `${char} gõ:\n\n"Anh là ai? Tại sao anh tặng em?"\n\n"AnhTuan_Pro" trả lời:\n\n"Anh là game thủ chuyên nghiệp. Anh thấy em có tài năng nên muốn giúp đỡ. Anh có thể dạy em chơi game pro và cho em nhiều đồ quý. Nhưng phải gặp mặt mới tiện."\n\n${char} cảm thấy nghi ngờ. Tại sao phải gặp mặt?`,
                    choices: [
                        {
                            text: '🚫 Từ chối và block: "Em không cần ạ"',
                            next: "ch2_blockReport",
                        },
                        {
                            text: "📱 Báo cho bố mẹ về người này",
                            next: "ch2_tellMom",
                        },
                        {
                            text: "😕 Đồng ý gặp mặt ở công viên",
                            next: "ch2_agreeMeet",
                        },
                    ],
                },
                ch2_giveSchool: {
                    text: (char) =>
                        `${char} gõ:\n\n"Em học trường X ở quận Y ạ."\n\n"AnhTuan_Pro" trả lời:\n\n"Ồ, gần nhà anh lắm! Vậy em ra cổng trường vào giờ tan học mai, anh tặng em nhé!"\n\n${char} bắt đầu cảm thấy sợ. Sao người này lại biết giờ tan học?\n\nMẹ đi vào phòng:\n\n"Con đang làm gì đấy?"\n\n${char} hốt hoảng kể lại. Mẹ xem điện thoại và tái mặt:\n\n"Con sao lại đưa địa chỉ trường cho người lạ? Nguy hiểm lắm!"`,
                    ending: "bad",
                    nextChapter: "chapter3_start",
                    endingText: `💔 KẾT CỤC XẤU: LỘ THÔNG TIN NGUY HIỂM 💔`,
                    endingDesc: (char) =>
                        `${char} đã mắc sai lầm khi tiết lộ địa chỉ trường học cho người lạ trên mạng.\n\nMay mắn mẹ phát hiện kịp và báo cho nhà trường. Thầy bảo vệ được giao nhiệm vụ kiểm tra kỹ người ra vào cổng trường. Vài ngày sau, một người đàn ông lạ xuất hiện ở cổng trường hỏi về ${char}, nhưng bị thầy bảo vệ ngăn chặn và báo công an.\n\nĐây là bài học đắt giá về việc bảo vệ thông tin cá nhân.`,
                    lesson: {
                        title: "⚠️ BÀI HỌC AN TOÀN MẠNG",
                        text: `✗ KHÔNG BAO GIỜ tiết lộ địa chỉ trường học, nhà ở cho người lạ\n✗ Thông tin này giúp kẻ xấu dễ dàng tìm và theo dõi em\n✗ Tin tưởng người lạ chỉ vì họ cho quà = rất nguy hiểm\n✓ Mọi thông tin cá nhân đều quý giá - giữ kín cẩn thận\n✓ Báo cho bố mẹ ngay khi có dấu hiệu khả nghi\n✓ Lần này may mắn - lần sau phải cảnh giác hơn!`,
                    },
                    nextChapter: "chapter3_start",
                },
                ch2_tellMom: {
                    text: (char) =>
                        `${char} đến tìm mẹ và kể lại toàn bộ câu chuyện. Mẹ lắng nghe rồi nói:\n\n"Con làm đúng rồi khi nói cho mẹ biết! Để mẹ xem nào."\n\nMẹ kiểm tra điện thoại, block "AnhTuan_Pro", và gửi ảnh chụp màn hình cho công an mạng.\n\n"Con nhớ nhé, trên mạng có rất nhiều người xấu giả làm người tốt. Họ dùng quà vật, lời khen để lấy thông tin rồi làm hại. Bố mẹ sẽ luôn ủng hộ con, chứ không bao giờ trách con đâu!"\n\n${char} gật đầu, cảm thấy an tâm hơn nhiều.`,
                    ending: "good",
                    nextChapter: "chapter3_start",
                    endingText: `🎉 KẾT CỤC TỐT: TIN TƯỞNG BỐ MẸ 🎉`,
                    endingDesc: (char) =>
                        `${char} đã thể hiện sự tin tưởng với bố mẹ - đây là điều quan trọng nhất trong an toàn.\n\nNhờ báo cáo kịp thời, mẹ đã giúp ${char} tránh khỏi nguy hiểm. Công an xác nhận "AnhTuan_Pro" là tài khoản lừa đảo, đã tiếp cận nhiều học sinh khác với mục đích xấu.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN MẠNG",
                        text: `✓ Luôn NÓI VỚI BỐ MẸ khi gặp chuyện lạ trên mạng\n✓ Bố mẹ sẽ giúp đỡ, không trách mắng\n✓ Người lạ trên mạng dùng quà vật để lấy lòng tin\n✓ Càng nhanh báo cáo, càng dễ ngăn chặn nguy hiểm\n✓ Tin tưởng gia đình là sức mạnh lớn nhất của em!`,
                    },
                    nextChapter: "chapter3_start",
                },
                ch2_silent: {
                    text: (char) =>
                        `${char} quyết định không nói gì với ai, tự xử lý.\n\nVài ngày sau, "AnhTuan_Pro" lại nhắn tin:\n\n"Em ơi! Anh vừa trúng thưởng 10 triệu từ game. Anh muốn chia cho em 2 triệu. Em cho anh số tài khoản ngân hàng của bố mẹ em nhé!"\n\n${char} ngờ ngợ nhưng nghĩ: "2 triệu thì nhiều quá..."\n\nMay mắn, lúc này mẹ đi vào phòng thấy tin nhắn và hỏi:\n\n"Con đang nhắn tin với ai vậy?"\n\n${char} kể lại. Mẹ tái mặt:\n\n"Đây là lừa đảo! Sao con không nói với mẹ từ trước?"`,
                    ending: "bad",
                    nextChapter: "chapter3_start",
                    endingText: `💔 KẾT CỤC XẤU: GIẤU DIẾM TẠO RỦI RO 💔`,
                    endingDesc: (char) =>
                        `${char} đã giấu diếm chuyện này với bố mẹ, tạo ra rủi ro không cần thiết. May mắn mẹ phát hiện kịp thời.\n\nMẹ giải thích rằng đây là chiêu lừa đảo phổ biến. Nếu ${char} đưa số tài khoản, kẻ xấu sẽ dùng để lừa đảo người khác, hoặc yêu cầu ${char} "đóng phí" để nhận tiền thưởng giả.\n\nBài học: Luôn tin tưởng và chia sẻ với bố mẹ!`,
                    lesson: {
                        title: "⚠️ BÀI HỌC AN TOÀN MẠNG",
                        text: `✗ GIẤU DIẾM với bố mẹ = tạo thêm nguy hiểm\n✗ Kẻ xấu lợi dụng sự im lặng để tiếp tục lừa đảo\n✗ "Trúng thưởng" trên mạng hầu hết là lừa đảo\n✓ Luôn NÓI VỚI BỐ MẸ ngay khi có chuyện lạ\n✓ Bố mẹ có kinh nghiệm, sẽ giúp em nhận ra lừa đảo\n✓ Lần này may mắn - đừng để có lần sau!`,
                    },
                    nextChapter: "chapter3_start",
                },
                ch2_agreeMeet: {
                    text: (char) =>
                        `${char} gõ:\n\n"Vâng, em sẽ ra công viên ABC lúc 7 giờ tối mai ạ."\n\n"AnhTuan_Pro": "Tuyệt! Nhớ đi một mình nhé, đừng bảo ai. Anh sẽ cho em thật nhiều quà!"\n\n${char} cảm thấy hồi hộp. Nhưng tối hôm đó, ${char} lo lắng và kể cho bạn thân nghe. Bạn thân sợ hãi:\n\n"Đừng đi! Đó là nguy hiểm lắm! Mình nói với giáo viên đi!"\n\nHai đứa cùng đến văn phòng cô giáo. Cô giáo nghe xong, ngay lập tức gọi bố mẹ ${char} và công an.\n\nCông an đến công viên vào giờ hẹn. Quả nhiên, một người đàn ông khả nghi xuất hiện, bị công an bắt giữ. Hóa ra đây là kẻ chuyên dụ dỗ học sinh qua game.`,
                    ending: "good",
                    nextChapter: "chapter3_start",
                    endingText: `🎉 KẾT CỤC TỐT: CÓ BẠN BÈ GIÚP ĐỠ 🎉`,
                    endingDesc: (char) =>
                        `${char} suýt mắc bẫy nguy hiểm, nhưng may mắn đã chia sẻ với bạn thân. Bạn bè và giáo viên đã giúp ${char} thoát khỏi nguy hiểm.\n\nCông an khen ${char} và bạn thân đã làm đúng khi báo cáo. Người đàn ông bị bắt là kẻ có tiền án về bắt cóc trẻ em.\n\nĐây là bài học về sức mạnh của tình bạn và sự tin tưởng.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN MẠNG",
                        text: `✗ KHÔNG BAO GIỜ đồng ý gặp người lạ quen trên mạng\n✗ "Đi một mình, đừng bảo ai" = dấu hiệu nguy hiểm!\n✓ Kể cho BẠN BÈ, GV, BỐ MẸ khi có hẹn lạ\n✓ Bạn thân tốt sẽ giúp em nhận ra nguy hiểm\n✓ Đừng ngại chia sẻ - điều đó đã cứu mạng em!\n✓ Lần này may mắn nhờ bạn - hãy luôn cảnh giác!`,
                    },
                    nextChapter: "chapter3_start",
                },
                ch2_screenshot: {
                    text: (char) =>
                        `${char} nhanh chóng chụp màn hình toàn bộ đoạn chat, rồi gửi cho cô giáo chủ nhiệm kèm tin nhắn:\n\n"Cô ơi! Em bị một người lạ trên game xin thông tin. Em đã chụp màn hình và block người đó rồi ạ."\n\nCô giáo trả lời ngay:\n\n"Em làm đúng rồi! Cô sẽ chuyển cho công an mạng. Em cũng nói với bố mẹ nhé!"\n\nSáng hôm sau, cô giáo dành 15 phút để tuyên truyền cho cả lớp về an toàn mạng, lấy ví dụ về trường hợp của ${char}.\n\n"Các em học ${char} nhé! Đây là cách xử lý mẫu mực!"`,
                    ending: "good",
                    nextChapter: "chapter3_start",
                    endingText: `🎉 KẾT CỤC TỐT: XỬ LÝ MẪU MỰC 🎉`,
                    endingDesc: (char) =>
                        `${char} đã có phản ứng hoàn hảo: chụp màn hình bằng chứng, block ngay, và báo cáo cho giáo viên.\n\nNhờ bằng chứng ${char} cung cấp, công an đã truy vết và bắt được chủ tài khoản "AnhTuan_Pro" - một kẻ chuyên dụ dỗ học sinh. ${char} đã giúp bảo vệ nhiều bạn khác!`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN MẠNG",
                        text: `✓ CHỤP MÀN HÌNH bằng chứng trước khi block\n✓ BÁO CÁO cho giáo viên/bố mẹ/công an\n✓ Bằng chứng giúp công an bắt được kẻ xấu\n✓ Hành động của em bảo vệ cả cộng đồng\n✓ Em đã làm việc rất chuyên nghiệp - đáng khen!`,
                    },
                    nextChapter: "chapter3_start",
                },

                chapter3_start: {
                    text: (char) =>
                        `🏪 CHƯƠNG 3: CHIÊU TRÒ Ở SIÊU THỊ 🏪\n\nCuối tuần, ${char} được mẹ cho đi siêu thị mua sắm cùng gia đình. Mẹ đang chọn rau củ, bảo ${char}:\n\n"Con đứng đây chờ mẹ một chút, mẹ qua khu rau nhanh thôi!"\n\n${char} gật đầu, đứng chờ bên xe đẩy. Vài phút sau, một người phụ nữ trung niên vội vàng chạy lại:\n\n"Cháu ơi! Cháu giúp cô với! Em trai cháu vừa bị ngã ở khu đồ chơi, chảy máu nhiều lắm! Cô không biết xử lý, cháu theo cô đến giúp được không?"\n\nNgười phụ nữ trông lo lắng, nước mắt lưng tròng.\n\n${char} nhìn quanh, không thấy mẹ đâu cả.`,
                    choices: [
                        {
                            text: '❌ Từ chối: "Cháu đợi mẹ ở đây. Cô tìm nhân viên siêu thị giúp đỡ ạ"',
                            next: "ch3_refuseStaff",
                        },
                        {
                            text: "😟 Theo người phụ nữ đi giúp",
                            next: "ch3_follow",
                        },
                        {
                            text: '📢 La lớn: "Mẹ ơi!" để gọi mẹ',
                            next: "ch3_callMom",
                        },
                        {
                            text: "🏃 Chạy đến quầy thu ngân tìm nhân viên",
                            next: "ch3_findStaff",
                        },
                    ],
                },
                ch3_refuseStaff: {
                    text: (char) =>
                        `${char} lắc đầu:\n\n"Cô ơi, cháu đợi mẹ ở đây. Cô tìm nhân viên siêu thị giúp đỡ ạ. Họ có hộp y tế!"\n\nNgười phụ nữ trông có vẻ khó chịu:\n\n"Thôi, không cần đâu! Cháu đi với cô đi, nhanh lên!"\n\nNgười phụ nữ cố kéo tay ${char}. ${char} giật mạnh tay lại và la lớn:\n\n"Mẹ ơi! Cứu con với!"\n\nNgười phụ nữ hoảng hốt, thả tay và chạy mất.\n\nMẹ chạy lại:\n\n"Con sao thế?"\n\n${char} kể lại. Mẹ lập tức báo cho bảo vệ siêu thị và xem camera.`,
                    ending: "good",
                    nextChapter: "chapter3_start",
                    endingText: `🎉 KẾT CỤC TỐT: CẢNH GIÁC VÀ QUYẾT ĐOÁN 🎉`,
                    endingDesc: (char) =>
                        `${char} đã có phản ứng rất đúng đắn: từ chối người lạ, đề xuất tìm nhân viên, và la lớn khi bị kéo.\n\nBảo vệ siêu thị kiểm tra camera, phát hiện không hề có "em trai bị ngã" nào cả. Người phụ nữ đó đã dùng chiêu trò để dụ dỗ trẻ em. Nhờ ${char} báo cáo, siêu thị đã tăng cường an ninh.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN NƠI CÔNG CỘNG",
                        text: `✓ KHÔNG đi theo người lạ dù họ có lý do gì\n✓ ĐỀ XUẤT tìm nhân viên/bảo vệ - họ được huấn luyện\n✓ LA LỚN "MẸ ƠI!" khi bị kéo đi\n✓ Người xấu thường dùng "em bé bị thương" để dụ dỗ\n✓ Luôn ở gần bố mẹ ở nơi đông người!`,
                    },
                    nextChapter: "finalReflection",
                },
                ch3_follow: {
                    text: (char) =>
                        `${char} nghĩ: "Em bé bị thương thì phải giúp!" và đi theo người phụ nữ.\n\nHọ đi qua khu đồ chơi, rồi tiếp tục đi. ${char} hỏi:\n\n"Cô ơi, em trai cô ở đâu ạ?"\n\n"Ở khu kho sau siêu thị, còn xa lắm!"\n\n${char} bắt đầu cảm thấy sợ. Khu kho? Sao lại xa vậy?\n\nĐến một lối đi vắng vẻ, người phụ nữ bất ngờ đổi giọng:\n\n"Im lặng đi theo tôi!"\n\n${char} hoảng sợ, định chạy nhưng người phụ nữ đã nắm chặt tay.\n\nMay mắn, một nhân viên siêu thị đi ngang thấy cảnh tượng lạ:\n\n"Chị đang làm gì vậy?"\n\nNgười phụ nữ hoảng hốt, thả ${char} ra và bỏ chạy.`,
                    ending: "bad",
                    nextChapter: "chapter3_start",
                    endingText: `💔 KẾT CỤC XẤU: TIN NGƯỜI LẠ QUÁ DỄ DÀNG 💔`,
                    endingDesc: (char) =>
                        `${char} đã mắc bẫy chiêu trò "em bé bị thương". May mắn nhân viên siêu thị phát hiện kịp thời.\n\nSau khi xem camera, bảo vệ siêu thị xác nhận không hề có "em trai bị ngã" nào cả. Đây là chiêu trò dụ dỗ trẻ em rất phổ biến.\n\n${char} được mẹ và công an dạy thêm nhiều kỹ năng an toàn. Đây là bài học đắt giá!`,
                    lesson: {
                        title: "⚠️ BÀI HỌC AN TOÀN NƠI CÔNG CỘNG",
                        text: `✗ KHÔNG BAO GIỜ đi theo người lạ, dù lý do có vẻ hợp lý\n✗ "Em bé bị thương/lạc" là chiêu trò phổ biến\n✗ Tin người dễ dàng = rất nguy hiểm\n✓ Gặp người cần giúp → Tìm NHÂN VIÊN/BẢO VỆ\n✓ Luôn ở GẦN BỐ MẸ ở nơi đông người\n✓ Lần này may mắn - phải cảnh giác hơn!`,
                    },
                    nextChapter: "finalReflection",
                },
                ch3_callMom: {
                    text: (char) =>
                        `${char} la lớn:\n\n"Mẹ ơi! Mẹ đâu rồi!"\n\nNgười phụ nữ vội vàng:\n\n"Cháu đừng kêu! Em trai cô đang đau lắm!"\n\nNhưng ${char} tiếp tục la:\n\n"Mẹ ơi!"\n\nMẹ chạy lại:\n\n"Con sao thế?"\n\n${char} chỉ vào người phụ nữ:\n\n"Bà này nói em trai bà bị thương, bảo con đi giúp ạ!"\n\nMẹ nhìn người phụ nữ:\n\n"Em trai chị bị thương? Ở đâu? Tôi cùng đi xem!"\n\nNgười phụ nữ hoảng hốt:\n\n"Thôi... không cần đâu..."\n\nVà người phụ nữ vội vàng bỏ đi. Mẹ lập tức báo cho bảo vệ siêu thị.`,
                    ending: "good",
                    nextChapter: "chapter3_start",
                    endingText: `🎉 KẾT CỤC TỐT: GỌI BỐ MẸ KỊP THỜI 🎉`,
                    endingDesc: (char) =>
                        `${char} đã làm đúng khi gọi mẹ ngay lập tức. Sự có mặt của người lớn đã làm kẻ xấu hoảng sợ và bỏ chạy.\n\nBảo vệ siêu thị xác nhận không có "em trai bị thương" nào cả. Đây là chiêu trò dụ dỗ trẻ em. Nhờ ${char} báo cáo, siêu thị đã tăng cường cảnh báo cho khách hàng.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN NƠI CÔNG CỘNG",
                        text: `✓ GỌI BỐ MẸ NGAY khi người lạ tiếp cận\n✓ Người lớn đáng tin cậy sẽ giúp em xử lý mọi tình huống\n✓ Không sợ "làm ầm" - an toàn quan trọng hơn\n✓ Kẻ xấu sợ khi có người lớn xuất hiện\n✓ Luôn ở gần bố mẹ ở nơi đông người!`,
                    },
                    nextChapter: "finalReflection",
                },
                ch3_findStaff: {
                    text: (char) =>
                        `${char} nói:\n\n"Cô đợi con một chút!"\n\nRồi ${char} chạy thật nhanh đến quầy thu ngân:\n\n"Chị ơi! Có người nói em trai bị thương ở khu đồ chơi, nhờ cháu đi giúp. Chị kiểm tra giúp cháu được không?"\n\nNhân viên thu ngân ngay lập tức gọi bảo vệ và thông báo qua loa:\n\n"Nhân viên y tế và bảo vệ vui lòng đến khu đồ chơi ngay!"\n\nKhi ${char} và bảo vệ quay lại, người phụ nữ đã biến mất. Bảo vệ kiểm tra khu đồ chơi - không có "em trai bị thương" nào cả.\n\nBảo vệ khen ${char}:\n\n"Em làm rất đúng! Đây là chiêu trò dụ dỗ trẻ em!"`,
                    ending: "good",
                    nextChapter: "finalReflection",
                    endingText: `🎉 KẾT CỤC TỐT: TÌM NGƯỜI CÓ THẨM QUYỀN 🎉`,
                    endingDesc: (char) =>
                        `${char} đã có phản ứng xuất sắc: không đi theo người lạ mà tìm nhân viên siêu thị - người có thẩm quyền và được huấn luyện xử lý tình huống.\n\nBảo vệ xác nhận đây là chiêu trò lừa đảo. ${char} đã tự bảo vệ mình và giúp siêu thị ngăn chặn kẻ xấu.`,
                    lesson: {
                        title: "💡 BÀI HỌC AN TOÀN NƠI CÔNG CỘNG",
                        text: `✓ TÌM NHÂN VIÊN/BẢO VỆ khi gặp tình huống lạ\n✓ Người có thẩm quyền biết cách xử lý đúng\n✓ Không tự đi giúp người lạ - rất nguy hiểm\n✓ Chiêu trò "em bé bị thương" rất phổ biến\n✓ Em rất thông minh và quyết đoán - đáng khen!`,
                    },
                    nextChapter: "finalReflection",
                },

                finalReflection: {
                    text: (char) =>
                        `🎓 HẾT - TỔNG KẾT HÀNH TRÌNH 🎓\n\n${char} đã trải qua 3 tình huống nguy hiểm và học được rất nhiều kỹ năng tự bảo vệ:\n\n✅ Chương 1: Biết cách đối phó với người lạ ở ngoài đường\n✅ Chương 2: Hiểu về an toàn mạng và nguy hiểm trực tuyến\n✅ Chương 3: Nhận biết chiêu trò ở nơi công cộng\n\nNhững bài học quan trọng nhất:\n• KHÔNG BAO GIỜ tin người lạ, dù họ nói gì\n• LUÔN BÁO CHO BỐ MẸ khi có điều lạ\n• TIN TƯỞNG BẢN NĂNG - nếu thấy sợ, đó là vì có gì đó không ổn\n• KHÔNG NGẠI LA LỚN để kêu cứu\n• AN TOÀN luôn quan trọng hơn lịch sự\n\n${char} giờ đã tự tin hơn và biết cách bảo vệ mình rồi!`,
                    ending: "complete",
                    endingText: `🏆 HOÀN THÀNH GAME 🏆`,
                    endingDesc: (char) =>
                        `Xin chúc mừng! ${char} đã hoàn thành hành trình học về an toàn và phòng tránh bắt cóc.\n\nHãy nhớ các bài học này và áp dụng trong cuộc sống thực. Chia sẻ với bạn bè để mọi người cùng an toàn!\n\nCảm ơn bạn đã chơi game! Hãy luôn cảnh giác và bảo vệ bản thân nhé! 💪`,
                    lesson: {
                        title: "💝 LỜI NHẮN CUỐI CÙNG",
                        text: `Bạn đã học được:\n✓ Cách đối phó với người lạ ngoài đường\n✓ An toàn trên mạng Internet\n✓ Nhận biết chiêu trò ở nơi công cộng\n✓ Tầm quan trọng của việc báo cho bố mẹ\n✓ Sức mạnh của việc nói "KHÔNG" với người lạ\n\nHãy chia sẻ game này với bạn bè để cùng học về an toàn! 🌟`,
                    },
                },
            };

            function selectCharacter(name, avatar) {
                selectedCharacter = name;
                selectedAvatar = avatar;

                document.getElementById("characterSelection").style.display =
                    "none";
                document.getElementById("storyContainer").style.display =
                    "block";

                document.getElementById("charAvatar").textContent = avatar;
                document.getElementById("charName").textContent = name;

                showStory("start");
            }

            function showStory(nodeId) {
                currentStoryNode = nodeId;
                const node = storyData[nodeId];
                const storyTextElement = document.getElementById("storyText");
                const choicesContainer =
                    document.getElementById("choicesContainer");

                choicesContainer.innerHTML = "";
                storyTextElement.innerHTML = "";

                if (node.ending) {
                    showEnding(node);
                    return;
                }

                const text =
                    typeof node.text === "function"
                        ? node.text(selectedCharacter)
                        : node.text;
                typeWriter(text, storyTextElement, () => {
                    showChoices(node.choices);
                });
            }

            function typeWriter(text, element, callback) {
                let index = 0;
                isTyping = true;
                element.innerHTML = "";

                function type() {
                    if (index < text.length) {
                        const char = text.charAt(index);
                        if (char === "\n") {
                            element.innerHTML += "<br>";
                        } else {
                            element.innerHTML += char;
                        }
                        index++;
                        setTimeout(type, 30);
                    } else {
                        isTyping = false;
                        if (callback) callback();
                    }
                }

                type();
            }

            function showChoices(choices) {
                const choicesContainer =
                    document.getElementById("choicesContainer");
                choicesContainer.innerHTML = "";

                choices.forEach((choice, index) => {
                    const button = document.createElement("button");
                    button.className = "choice-btn";
                    button.innerHTML = `<span>${choice.text}</span>`;
                    button.style.animationDelay = `${index * 0.1}s`;
                    button.onclick = () => {
                        if (!isTyping) {
                            showStory(choice.next);
                        }
                    };
                    choicesContainer.appendChild(button);
                });
            }

            function showEnding(node) {
                const storyTextElement = document.getElementById("storyText");
                const choicesContainer =
                    document.getElementById("choicesContainer");

                let endingClass = "ending-good";
                if (node.ending === "bad") endingClass = "ending-bad";
                if (node.ending === "complete") endingClass = "ending-good";

                const endingDescText =
                    typeof node.endingDesc === "function"
                        ? node.endingDesc(selectedCharacter)
                        : node.endingDesc.replace(
                              /\$\{char\}/g,
                              selectedCharacter,
                          );

                const endingHTML = `
        <div class="ending-container ${endingClass}">
            <div class="ending-title">${node.endingText}</div>
            <div style="font-size: 1.1em; line-height: 1.8; margin-top: 20px;">
                ${endingDescText}
            </div>
            <div class="lesson-box">
                <div class="lesson-title">${node.lesson.title}</div>
                <div class="lesson-text">${node.lesson.text}</div>
            </div>
        </div>
    `;

                storyTextElement.innerHTML = "";
                choicesContainer.innerHTML = "";

                // ✅ Hiển thị HTML trực tiếp, không dùng typewriter (vì nó phá HTML)
                storyTextElement.innerHTML = endingHTML;

                // ✅ Nút tiếp tục
                if (node.nextChapter) {
                    const continueBtn = document.createElement("button");
                    continueBtn.className = "restart-btn";
                    continueBtn.textContent = "➡️ Tiếp tục chương tiếp theo";
                    continueBtn.onclick = () => showStory(node.nextChapter);
                    choicesContainer.appendChild(continueBtn);
                }

                // ✅ Nút chơi lại
                const restartBtn = document.createElement("button");
                restartBtn.className = "restart-btn";
                restartBtn.textContent = "🔄 Chơi lại từ đầu";
                restartBtn.onclick = restart;
                choicesContainer.appendChild(restartBtn);
            }

            function restart() {
                document.getElementById("storyContainer").style.display =
                    "none";
                document.getElementById("characterSelection").style.display =
                    "block";
                selectedCharacter = "";
                selectedAvatar = "";
                currentStoryNode = "";
            }
        </script>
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

            function smoothNavigate(url) {
                document.body.classList.add("fade-out");
                setTimeout(() => {
                    window.location.href = url;
                }, 300);
            }
        </script>

        <script src="../js/ChucNang.js"></script>
    </body>
</html>
