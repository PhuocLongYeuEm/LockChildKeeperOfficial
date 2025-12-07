const questions = [
    {
        question: "Một người lạ nhắn tin mời em đến chơi nhà và hứa cho quà. Em nên làm gì?",
        answers: [
            { text: "Đồng ý đi ngay vì có quà.", type: "gameover" },
            { text: "Từ chối và nói với bố mẹ ngay.", type: "correct" },
            { text: "Hỏi bạn xem có nên đi không.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Chính xác! Không bao giờ đi với người lạ và luôn báo cho bố mẹ biết.",
            warn: "⚠️ Nên hỏi người lớn đáng tin cậy (bố mẹ, giáo viên), không phải bạn bè.",
            gameover: "❌ Rất nguy hiểm! Không bao giờ đi với người lạ, dù họ hứa gì đi nữa."
        }
    },
    {
        question: "Một người lạ yêu cầu em gửi ảnh của mình qua mạng xã hội. Em nên làm gì?",
        answers: [
            { text: "Gửi ngay cho vui.", type: "gameover" },
            { text: "Không gửi, chặn người đó và báo cho bố mẹ.", type: "correct" },
            { text: "Hỏi bạn xem có nên gửi không.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Đúng rồi! Không bao giờ gửi ảnh cá nhân cho người lạ trên mạng.",
            warn: "⚠️ Không nên hỏi bạn. Hãy từ chối ngay và báo cho bố mẹ biết.",
            gameover: "❌ Nguy hiểm! Ảnh của em có thể bị sử dụng sai mục đích."
        }
    },
    {
        question: "Có người lạ gọi điện nói bố mẹ em gặp tai nạn và yêu cầu em đi theo họ. Em làm gì?",
        answers: [
            { text: "Đi theo họ ngay.", type: "gameover" },
            { text: "Gọi điện cho bố mẹ để kiểm tra trước.", type: "correct" },
            { text: "Khóc và hoảng sợ.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Rất thông minh! Luôn kiểm tra lại với bố mẹ trước khi làm gì.",
            warn: "⚠️ Hãy bình tĩnh và gọi điện cho bố mẹ để kiểm tra thông tin.",
            gameover: "❌ Đây có thể là mánh khóe của kẻ xấu. Hãy kiểm tra lại với bố mẹ!"
        }
    },
    {
        question: "Có người lạ cho em kẹo và bảo giữ bí mật, không nói với bố mẹ. Em làm gì?",
        answers: [
            { text: "Nhận kẹo và giữ bí mật.", type: "gameover" },
            { text: "Từ chối và báo cho bố mẹ ngay.", type: "correct" },
            { text: "Nhận kẹo nhưng sau đó nói với bố mẹ.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Tuyệt vời! 'Bí mật' từ người lạ luôn là tín hiệu nguy hiểm.",
            warn: "⚠️ Tốt hơn là không nhận gì từ người lạ cả. Từ chối ngay từ đầu.",
            gameover: "❌ Nguy hiểm! Người lớn tốt không bao giờ bảo trẻ em giữ bí mật với bố mẹ."
        }
    },
    {
        question: "Ai đó trên mạng xã hội rủ em chơi game và hứa tặng tiền thật. Em làm gì?",
        answers: [
            { text: "Đồng ý ngay để kiếm tiền.", type: "gameover" },
            { text: "Từ chối và báo cho bố mẹ.", type: "correct" },
            { text: "Chơi thử một lần xem sao.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Thông minh! Đây thường là mánh khóe lừa đảo trên mạng.",
            warn: "⚠️ Đừng thử! Đây có thể là lừa đảo. Hãy báo cho bố mẹ ngay.",
            gameover: "❌ Đây là chiêu lừa đảo! Không ai tặng tiền miễn phí trên mạng."
        }
    },
    {
        question: "Có người gửi link lạ cho em trên mạng và bảo bấm vào để nhận quà. Em làm gì?",
        answers: [
            { text: "Bấm ngay để xem quà gì.", type: "gameover" },
            { text: "Không bấm và hỏi bố mẹ trước.", type: "correct" },
            { text: "Hỏi bạn bè xem có nên bấm không.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Rất khôn ngoan! Link lạ có thể chứa virus hoặc lừa đảo.",
            warn: "⚠️ Hãy hỏi bố mẹ, người lớn hiểu rõ hơn về an toàn mạng.",
            gameover: "❌ Nguy hiểm! Link lạ có thể là virus hoặc lừa đảo."
        }
    },
    {
        question: "Có người lạ kêu em mở cửa nhà khi bố mẹ đi vắng. Em làm gì?",
        answers: [
            { text: "Mở cửa xem họ cần gì.", type: "gameover" },
            { text: "Không mở cửa và gọi cho bố mẹ.", type: "correct" },
            { text: "Hỏi qua cửa họ là ai.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Chính xác! Không bao giờ mở cửa cho người lạ khi ở nhà một mình.",
            warn: "⚠️ Dù biết họ là ai thì cũng không nên mở cửa. Gọi cho bố mẹ nhé!",
            gameover: "❌ Rất nguy hiểm! Không bao giờ mở cửa cho người lạ."
        }
    },
    {
        question: "Có người lạ kêu em rất xinh/đẹp trai và rủ em đi chụp ảnh làm người mẫu. Em làm gì?",
        answers: [
            { text: "Đồng ý luôn vì vui.", type: "gameover" },
            { text: "Từ chối và báo cho bố mẹ.", type: "correct" },
            { text: "Đi cùng bạn để an toàn hơn.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Rất đúng! Đây có thể là mánh khóe của kẻ xấu.",
            warn: "⚠️ Dù có bạn đi cùng vẫn nguy hiểm. Hãy từ chối và báo bố mẹ.",
            gameover: "❌ Nguy hiểm! Đây là chiêu trò phổ biến của kẻ xấu."
        }
    },
    {
        question: "Em nhận được email trúng thưởng và yêu cầu cung cấp thông tin ngân hàng của bố mẹ. Em làm gì?",
        answers: [
            { text: "Điền thông tin để nhận thưởng.", type: "gameover" },
            { text: "Xóa email và báo cho bố mẹ.", type: "correct" },
            { text: "Hỏi bạn xem có thật không.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Rất thông minh! Đây là thủ đoạn lừa đảo phổ biến.",
            warn: "⚠️ Hãy hỏi bố mẹ, không phải bạn bè. Đây chắc chắn là lừa đảo.",
            gameover: "❌ Đây là lừa đảo! Không ai tặng thưởng miễn phí qua email."
        }
    },
    {
        question: "Em thấy có người theo dõi em trên đường về nhà. Em nên làm gì?",
        answers: [
            { text: "Chạy về nhà thật nhanh.", type: "warn" },
            { text: "Vào cửa hàng đông người và gọi bố mẹ/công an.", type: "correct" },
            { text: "Đi vào ngõ vắng để tránh.", type: "gameover" }
        ],
        feedback: {
            correct: "✅ Rất thông minh! Nơi đông người sẽ an toàn hơn.",
            warn: "⚠️ Chạy về nhà có thể để lộ địa chỉ. Tốt hơn vào nơi đông người.",
            gameover: "❌ Rất nguy hiểm! Ngõ vắng càng dễ bị hại. Hãy đi đến nơi đông người."
        }
    },
    {
        question: "Có người hứa trả tiền nếu em giúp họ mang gói hàng đi giao. Em làm gì?",
        answers: [
            { text: "Đồng ý vì được trả tiền.", type: "gameover" },
            { text: "Từ chối và báo cho bố mẹ/công an.", type: "correct" },
            { text: "Hỏi xem trong gói có gì.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Rất đúng! Đây có thể là mánh khóe dùng trẻ em vận chuyển đồ bất hợp pháp.",
            warn: "⚠️ Dù biết trong gói có gì cũng không nên nhận. Hãy từ chối ngay!",
            gameover: "❌ Cực kỳ nguy hiểm! Đó có thể là ma túy hoặc đồ bất hợp pháp."
        }
    },
    {
        question: "Nếu có người lạ tiếp cận và hỏi xin tiền trên đường. Em nên làm gì?",
        answers: [
            { text: "Đưa hết tiền trong ví cho họ.", type: "warn" },
            { text: "Từ chối lịch sự, tránh xa họ và đi đến nơi có người lớn đáng tin cậy.", type: "correct" },
            { text: "Chỉ đường cho họ đến nhà mình để xin tiền bố mẹ.", type: "gameover" }
        ],
        feedback: {
            correct: "✅ Chính xác! Không nên cho tiền người lạ để tránh rắc rối và nguy hiểm.",
            warn: "⚠️ Không nên đưa hết tiền. Em cần phải giữ an toàn cho bản thân trước.",
            gameover: "❌ Rất nguy hiểm! Không bao giờ đưa thông tin về nhà mình cho người lạ."
        }
    },
    {
        question: "Ai đó động chạm vào người em khiến em khó chịu. Em nên làm gì?",
        answers: [
            { text: "Im lặng vì ngại.", type: "warn" },
            { text: "Nói 'Dừng lại!' và báo ngay cho người lớn đáng tin cậy.", type: "correct" },
            { text: "Không làm gì cả.", type: "gameover" }
        ],
        feedback: {
            correct: "✅ Hoàn toàn đúng! Em có quyền bảo vệ cơ thể của mình.",
            warn: "⚠️ Đừng ngại! Hãy mạnh dạn nói với người lớn đáng tin cậy.",
            gameover: "❌ Em phải nói ra! Không ai được làm em khó chịu."
        }
    },
    {
        question: "Ai đó trên mạng gửi cho em hình ảnh không phù hợp. Em làm gì?",
        answers: [
            { text: "Xem rồi xóa đi.", type: "warn" },
            { text: "Không xem, chặn người đó và báo cho bố mẹ.", type: "correct" },
            { text: "Gửi lại cho bạn bè xem.", type: "gameover" }
        ],
        feedback: {
            correct: "✅ Hoàn toàn đúng! Hình ảnh không phù hợp có thể gây tổn hại tâm lý.",
            warn: "⚠️ Tốt nhất là không xem và báo ngay cho bố mẹ.",
            gameover: "❌ Rất sai! Đừng lan truyền nội dung xấu. Hãy báo cho người lớn."
        }
    },
    {
        question: "Em nhận được tin nhắn đe dọa từ người lạ. Em nên làm gì?",
        answers: [
            { text: "Sợ hãi và làm theo lời họ.", type: "gameover" },
            { text: "Chụp màn hình, chặn họ và báo cho bố mẹ/công an.", type: "correct" },
            { text: "Xóa tin nhắn và quên đi.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Hoàn hảo! Đe dọa là vi phạm pháp luật, cần báo ngay cho công an.",
            warn: "⚠️ Không nên xóa! Hãy giữ bằng chứng và báo cho bố mẹ/công an.",
            gameover: "❌ Đừng sợ! Họ đang vi phạm pháp luật. Hãy báo cho bố mẹ/công an ngay."
        }
    },
    {
        question: "Em muốn kết bạn với người lạ quen qua mạng. Em nên làm gì?",
        answers: [
            { text: "Kết bạn ngay nếu họ tốt.", type: "gameover" },
            { text: "Hỏi ý kiến bố mẹ và cẩn thận với thông tin cá nhân.", type: "correct" },
            { text: "Kết bạn nhưng không gặp mặt ngoài đời.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Rất đúng! Luôn cẩn trọng với người lạ trên mạng và báo bố mẹ.",
            warn: "⚠️ Vẫn cần cẩn thận! Người trên mạng có thể giả mạo. Hãy hỏi bố mẹ.",
            gameover: "❌ Nguy hiểm! Người trên mạng có thể không như họ nói. Hãy cẩn trọng!"
        }
    },
    {
        question: "Ai đó nói với em rằng bố mẹ em nợ tiền và yêu cầu em đưa tiền. Em làm gì?",
        answers: [
            { text: "Đưa tiền ngay vì sợ bố mẹ gặp rắc rối.", type: "gameover" },
            { text: "Gọi điện hỏi bố mẹ trước khi làm bất cứ điều gì.", type: "correct" },
            { text: "Hỏi họ cần bao nhiêu tiền.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Rất thông minh! Đây là mánh khóe lừa đảo phổ biến. Luôn kiểm tra lại với bố mẹ!",
            warn: "⚠️ Đừng tin! Hãy gọi bố mẹ kiểm tra ngay. Đây có thể là lừa đảo.",
            gameover: "❌ Đây là lừa đảo! Luôn gọi điện hỏi bố mẹ trước khi đưa tiền cho ai."
        }
    },
    {
        question: "Khi bố mẹ đi vắng, có người lạ tự xưng là 'bạn của bố mẹ' đến giao hàng. Em làm gì?",
        answers: [
            { text: "Mở cửa nhận hàng vì đó là bạn của bố mẹ.", type: "gameover" },
            { text: "Gọi điện thoại video cho bố mẹ để xác nhận và không mở cửa nếu không được phép.", type: "correct" },
            { text: "Yêu cầu họ để hàng trước cửa rồi đóng cửa lại.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Rất thông minh! Luôn xác nhận với bố mẹ qua điện thoại trước khi mở cửa cho bất kỳ ai.",
            warn: "⚠️ Việc giao tiếp qua cửa cũng cần thận trọng. Tốt nhất là không mở cửa và gọi bố mẹ xác nhận.",
            gameover: "❌ Nguy hiểm! Đây có thể là một chiêu lừa để kẻ xấu đột nhập vào nhà."
        }
    },
    {
        question: "Trên mạng có người nói sẽ giúp em nổi tiếng nếu em gửi ảnh cá nhân và thông tin gia đình. Em nên làm gì?",
        answers: [
            { text: "Gửi ngay vì muốn nổi tiếng.", type: "gameover" },
            { text: "Không gửi gì cả và báo cho bố mẹ biết.", type: "correct" },
            { text: "Chỉ gửi ảnh bình thường, không gửi thông tin.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Tuyệt vời! Đây là mánh khóe lừa đảo để lấy thông tin cá nhân của em.",
            warn: "⚠️ Ngay cả ảnh bình thường cũng có thể bị lợi dụng. Không gửi gì cả!",
            gameover: "❌ Nguy hiểm! Người xấu có thể lợi dụng thông tin và ảnh để hại em."
        }
    },
    {
        question: "Một người lạ nói sẽ cho em phần thưởng nếu em giữ bí mật và không nói với ai. Em nên làm gì?",
        answers: [
            { text: "Giữ bí mật để nhận thưởng.", type: "gameover" },
            { text: "Từ chối và kể lại cho bố mẹ hoặc thầy cô.", type: "correct" },
            { text: "Nhận thưởng rồi mới nói với bố mẹ.", type: "warn" }
        ],
        feedback: {
            correct: "✅ Rất đúng! Không bao giờ giữ bí mật với người lạ. Hãy nói ngay với bố mẹ hoặc thầy cô.",
            warn: "⚠️ Dù có nhận được gì cũng phải nói ngay với bố mẹ.",
            gameover: "❌ Nguy hiểm! Kẻ xấu thường dùng phần thưởng để dụ dỗ trẻ em."
        }
    }

];

let currentQuestionIndex = 0;
let score = 0;
let gameEnded = false;

const questionText = document.getElementById('question-text');
const answersContainer = document.getElementById('answers-container');
const feedback = document.getElementById('feedback');
const nextBtn = document.getElementById('next-btn');
const currentQuestionEl = document.getElementById('current-question');
const totalQuestionsEl = document.getElementById('total-questions');
const scoreEl = document.getElementById('score');
const gameContainer = document.getElementById('game-container');
const gameOverScreen = document.getElementById('game-over-screen');
const gameOverTitle = document.getElementById('game-over-title');
const finalScoreEl = document.getElementById('final-score');
const finalMessage = document.getElementById('final-message');
const replayBtn = document.getElementById('replay-btn');
const robotFeedbackArea = document.getElementById('robot-feedback');

totalQuestionsEl.textContent = questions.length;

function loadQuestion() {
    if (currentQuestionIndex >= questions.length) {
        endGame(false);
        return;
    }

    const question = questions[currentQuestionIndex];
    questionText.textContent = question.question;
    answersContainer.innerHTML = '';
    feedback.textContent = '';
    feedback.className = 'feedback';
    nextBtn.classList.add('hidden');
    robotFeedbackArea.classList.add('hidden');

    shuffleArray(question.answers);

    question.answers.forEach((answer, index) => {
        const button = document.createElement('button');
        button.className = 'answer-btn';
        button.textContent = answer.text;
        button.addEventListener('click', () => selectAnswer(answer.type, index));
        button.setAttribute('data-type', answer.type);
        answersContainer.appendChild(button);
    });

    currentQuestionEl.textContent = currentQuestionIndex + 1;
}

function selectAnswer(type, selectedIndex) {
    if (gameEnded) return;

    const question = questions[currentQuestionIndex];
    const buttons = answersContainer.querySelectorAll('.answer-btn');
    let correctAnswerButton = null;

    buttons.forEach((btn, index) => {
        btn.disabled = true;
        if (btn.getAttribute('data-type') === 'correct') correctAnswerButton = btn;
        if (index === selectedIndex) btn.classList.add(type);
    });

    feedback.textContent = question.feedback[type];
    feedback.classList.add(type, 'show');
    robotFeedbackArea.classList.remove('hidden');

    if (type !== 'correct' && correctAnswerButton)
        correctAnswerButton.classList.add('correct-highlight');

    if (type === 'correct') {
        score++;
        scoreEl.textContent = score;
        nextBtn.classList.remove('hidden');
    } else if (type === 'warn') {
        nextBtn.classList.remove('hidden');
    } else if (type === 'gameover') {
        gameEnded = true;
        nextBtn.classList.add('hidden');
        setTimeout(() => endGame(true), 2000);
    }
}

function endGame(isGameOver) {
    gameContainer.classList.add('hidden');
    gameOverScreen.classList.remove('hidden');

    if (isGameOver) {
        gameOverTitle.textContent = '💔 Game Over';
        finalScoreEl.textContent = `${score}/${currentQuestionIndex + 1}`;
        if (score === 0) {
            finalMessage.textContent = 'Đừng lo! Hãy chơi lại để học thêm nhiều kiến thức về an toàn nhé! 💪';
        } else if (score < 5) {
            finalMessage.textContent = 'Em đã cố gắng rồi! Hãy chơi lại để hiểu rõ hơn về cách bảo vệ bản thân nhé! 🌟';
        } else {
            finalMessage.textContent = 'Em đã làm khá tốt! Tiếp tục học hỏi để an toàn hơn nhé! 🎯';
        }
    } else {
        gameOverTitle.textContent = '🎉 Chúc mừng!';
        finalScoreEl.textContent = `${score}/${questions.length}`;

        if (score === questions.length) {
            finalMessage.textContent = 'Xuất sắc! Em là chuyên gia về an toàn! Em đã biết cách bảo vệ bản thân rất tốt! 🏆⭐';
        } else if (score >= 15) {
            finalMessage.textContent = 'Tuyệt vời! Em hiểu rất rõ về an toàn. Hãy luôn nhớ những điều đã học nhé! 🌟';
        } else if (score >= 10) {
            finalMessage.textContent = 'Tốt lắm! Em đã nắm được nhiều kiến thức quan trọng về an toàn! 👍';
        } else if (score >= 5) {
            finalMessage.textContent = 'Khá đấy! Em đã học được nhiều điều. Hãy chơi lại để ghi nhớ tốt hơn nhé! 📚';
        } else {
            finalMessage.textContent = 'Em đã cố gắng! Hãy chơi lại để học thêm cách bảo vệ bản thân nhé! 💪';
        }
    }
}

function shuffleArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
}

nextBtn.addEventListener('click', () => {
    currentQuestionIndex++;
    loadQuestion();
});

replayBtn.addEventListener('click', () => {
    currentQuestionIndex = 0;
    score = 0;
    gameEnded = false;
    scoreEl.textContent = '0';
    gameOverScreen.classList.add('hidden');
    gameContainer.classList.remove('hidden');
    loadQuestion();
});

loadQuestion();
