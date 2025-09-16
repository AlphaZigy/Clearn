const startButton = document.getElementById('start-btn'); 
const nextButton = document.getElementById('next-btn');
const questionContainerElement = document.getElementById('question-container');
let shuffledQuestions, currentQuestionIndex;
const questionElement = document.getElementById('questionss');
const ansbtelemnt = document.getElementById('answer-buttons');
const homeBUtton = document.getElementById('home-btn');
const auth = document.getElementById('info-container')
startButton.addEventListener('click', startg);
let score = 0;

 var quizEndTime = new Date();
 quizEndTime.setMinutes(20);
//  console.log(quizEndTime);
 function updateCountdown() {
    var now = new Date().getTime();
    var timeLeft = quizEndTime - now;
    var minutes = Math.floor(timeLeft / (1000 * 60));
    var seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

    document.getElementById("countdown").textContent = minutes + "m " + seconds + "s";

    if (timeLeft < 0) {
        // alert('Time up');
        // window.location.href = 'http://127.0.0.1:8000/srl/video';
    }
}

nextButton.addEventListener('click', ()=> {
    currentQuestionIndex++;
    nextQuestion();
    console.log(score);
})
 

function startg(){
    if ((score/questions.length)*100 < 0.5) {
        setInterval(updateCountdown, 1000);
        startButton.classList.add('hide');
        questionContainerElement.classList.remove('hide');
        shuffledQuestions = questions.sort(() => Math.random() - .5);
        currentQuestionIndex = 0;
        nextQuestion();
    } else {
        window.location.href = 'http://127.0.0.1:8000/goals';
    }
}

function nextQuestion(){
    shwqsn(shuffledQuestions[currentQuestionIndex]);
}

function shwqsn(question){
    resetstte()
    questionElement.innerText = question.question
    question.answers.forEach(answer => {
    const button = document.createElement('button')
    button.innerText = answer.text
    button.classList.add('btn')
    if(answer.correct) {
        button.dataset.correct = answer.correct
    }
    button.addEventListener('click', slctans)
    ansbtelemnt.appendChild(button)
});
}

function slctans(e){
   const selectedButton = e.target
    const correct = selectedButton.dataset.correct
    setStatusClass(document.body, correct)
    Array.from(ansbtelemnt.children).forEach(button => {
        setStatusClass(button, button.dataset.correct)
    })
    if(correct) {
        score = score + 1;
    }

    if(shuffledQuestions.length > currentQuestionIndex + 1){
        nextButton.classList.remove('hide')
    }
    else {  
        if ((score/shuffledQuestions.length)*100 < 0.5) {
            startButton.innerText = 'Try Again'
            startButton.classList.remove('hide')
        }     
        else {
             startButton.innerText = 'Set Your Goals'
            startButton.classList.remove('hide')
        }
        
    }
} 

function setStatusClass(element, correct){
    clearStatusClass(element)
    if(correct) {
        element.classList.add('correct');
    }
    else {
        element.classList.add('wrong')
    }
}   

function resetstte(){
    nextButton.classList.add('hide')
    while(ansbtelemnt.firstChild) {
        ansbtelemnt.removeChild(ansbtelemnt.firstChild)
    }
}

function clearStatusClass(element)
{
    element.classList.remove('correct')
    element.classList.remove('wrong')
}

const questions =  [
    {
        "question": "The SMART goal framework emphasizes that goals should be all of the following EXCEPT:",
        "answers": [
            {"text": "Specific","correct": false},
            {"text": "Measurable","correct": false},
            {"text": "Attainable","correct": true},
            {"text": "Time-bound","correct": false}
        ]
    },
    {
        "question": "Which of the following is an example of a SMART goal related to academics?",
        "answers": [
            {"text": "Get good grades","correct": false},
            {"text": "Improve my writing skills by 20% within 3 months","correct": true},
            {"text": "Study more","correct": false},
            {"text": "Do well in school","correct": false}
        ]
    },
    {
        "question": "When breaking down a large goal into subgoals, it's important to:",
        "answers": [
            {"text": "Focus on making the subgoals complex and challenging","correct": false},
            {"text": "Ensure each subgoal is independent of the others","correct": false},
            {"text": "Break down the goal into steps that are too large to complete quickly","correct": false},
            {"text": "Make subgoals specific and achievable","correct": true}
        ]
    },
    {
        "question": "Which of these is NOT a helpful strategy for overcoming obstacles when pursuing goals?",
        "answers": [
            {"text": "Giving up easily at the first sign of difficulty","correct": true},
            {"text": "Seeking help from mentors or peers when needed","correct": false},
            {"text": "Developing a plan B in case of unforeseen circumstances","correct": false},
            {"text": "Using positive self-talk to stay motivated","correct": false}
        ]
    },
    {
        "question": "Self-monitoring progress towards goals can be done through:",
        "answers": [
            {"text": "Regularly reflecting on your values and aspirations","correct": false},
            {"text": "Keeping a journal to track your progress","correct": true},
            {"text": "Waiting for the end of the goal timeframe to assess achievement","correct": false},
            {"text": "Ignoring setbacks and focusing only on successes","correct": false}
        ]
    },
    {
        "question": "The concept of 'growth mindset' encourages students to view challenges as:",
        "answers": [
            {"text": "Insurmountable obstacles","correct": false},
            {"text": "Opportunities to learn and improve","correct": true},
            {"text": "Signs of weakness","correct": false},
            {"text": "Reasons to give up on their goals","correct": false}
        ]
    },
    {
        "question": "When rewarding yourself for progress towards goals, it's important to focus on:",
        "answers": [
            {"text": "External rewards like gifts or money","correct": false},
            {"text": "The feeling of accomplishment and intrinsic motivation","correct": true},
            {"text": "Punishing yourself for setbacks","correct": false},
            {"text": "Comparing your progress to others","correct": false}
        ]
    },
    {
        "question": "Effective goal setting in a self-regulated learning course should consider a student's:",
        "answers": [
            {"text": "Learning style only","correct": false},
            {"text": "Values, aspirations, and learning style","correct": true},
            {"text": "Test scores and grades","correct": false},
            {"text": "Availability of resources","correct": false}
        ]
    },
    {
        "question": "Which of the following is the BEST way to ensure a goal remains relevant over time?",
        "answers": [
            {"text": "Choosing a goal based solely on external pressure","correct": false},
            {"text": "Regularly reflecting on whether the goal aligns with your values","correct": true},
            {"text": "Setting a very short deadline for achieving the goal","correct": false},
            {"text": "Making the goal extremely difficult","correct": false}
        ]
    },
    {
        "question": "Self-regulation involves all of the following EXCEPT:",
        "answers": [
            {"text": "Procrastinating on important tasks","correct": true},
            {"text": "Setting and working towards goals","correct": false},
            {"text": "Managing your emotions effectively","correct": false},
            {"text": "Monitoring your progress and adapting strategies","correct": false}
        ]
    }
]