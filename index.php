document.addEventListener("DOMContentLoaded", () => {
    const quizRoot = document.getElementById("quiz-root");
    if (quizRoot) loadLessonQuiz(quizRoot.getAttribute("data-lesson"));

    const finalQuizRoot = document.getElementById("final-quiz-root");
    if (finalQuizRoot) loadFinalQuiz();
});

function loadLessonQuiz(lessonId) {
    const questions = [
        { q: "ما هو أول خطوة في بداية مشروع؟", a: "تحديد الفكرة", o: ["التمويل","التسويق","تحديد الفكرة"] },
        { q: "ما الهدف من خطة العمل؟", a: "تنظيم المشروع", o: ["جمع الأموال","تنظيم المشروع","زيادة التكاليف"] }
    ];

    renderQuiz("quiz-root", questions);
}

function loadFinalQuiz() {
    const questions = [
        { q: "ريادة الأعمال تعتمد على:", a: "الابتكار", o: ["الابتكار","التقليد","الانتظار"] },
        { q: "من عناصر نجاح المشروع:", a: "دراسة السوق", o: ["الصدفة","دراسة السوق","اختيار اسم جميل"] },
        { q: "إدارة الوقت تساعد في:", a: "رفع الإنتاجية", o: ["زيادة التوتر","رفع الإنتاجية","إضاعة الوقت"] }
    ];

    renderQuiz("final-quiz-root", questions);
}

function renderQuiz(id, questions) {
    const root = document.getElementById(id);
    if (!root) return;

    let current = 0;
    let score = 0;

    function showQuestion() {
        const q = questions[current];
        root.innerHTML = `
            <div class="quiz-question">
                <h4>${q.q}</h4>
                ${q.o
                    .map(
                        (opt) =>
                            `<div class="quiz-option" data-answer="${opt}">${opt}</div>`
                    )
                    .join("")}
            </div>
        `;

        document.querySelectorAll(".quiz-option").forEach((op) => {
            op.addEventListener("click", () => {
                if (op.dataset.answer === q.a) {
                    op.classList.add("quiz-correct");
                    score++;
                } else {
                    op.classList.add("quiz-wrong");
                }

                setTimeout(() => {
                    current++;
                    if (current < questions.length) showQuestion();
                    else finishQuiz();
                }, 800);
            });
        });
    }

    function finishQuiz() {
        root.innerHTML = `
            <h3>النتيجة النهائية</h3>
            <p>${score} من ${questions.length}</p>
        `;
    }

    showQuestion();
}
