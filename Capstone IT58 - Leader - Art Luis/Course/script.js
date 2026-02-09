


const quizQuestions = [
    {
        question: "A Subject That I'm Interested In",
        answers: [
            { text: "Music, Arts, Physical Education, and Health", strand: "Arts and Design" },
            { text: "Mathematics (Business)", strand: "Accountancy, Business and Management (ABM) Strand" },
            { text: "Contemporary Issues", strand: "Humanities and Social Science (HUMSS) Strand" },
            { text: "Biology", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "ICT", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" }
        ]
    },
    {
        question: "An Activity That I Enjoy The Most",
        answers: [
            { text: "Solving Math Problems", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Composing Music", strand: "Arts and Design" },
            { text: "Reading about Philosophy", strand: "Humanities and Social Science (HUMSS) Strand" },
            { text: "Making Crafts", strand: "Arts and Design" },
            { text: "Studying", strand: "Accountancy, Business and Management (ABM) Strand" }
        ]
    },
    {
        question: "Working Environment I Dream Of",
        answers: [
            { text: "Data-Driven Environment", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Creative Environment", strand: "Arts and Design" },
            { text: "An Environment of Different Cultures", strand: "Humanities and Social Science (HUMSS) Strand" },
            { text: "An Environment With a Mix of Everything", strand: "Arts and Design" },
            { text: "Investigative Environment", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Crafty Environment", strand: "Arts and Design" }
        ]
    },
    {
        question: "What's your mantra?",
        answers: [
            { text: "Every problem will be healed with the touch of a melody", strand: "Arts and Design" },
            { text: "Of course we can fix it", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "The biggest risk is not taking any", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Live with a system, calculate your actions", strand: "Accountancy, Business and Management (ABM) Strand" },
            { text: "There is always a wide range of options to choose from", strand: "Humanities and Social Science (HUMSS) Strand" }
        ]
    },
    {
        question: "Things I do during my free time",
        answers: [
            { text: "Solving puzzles", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Selling Things Online", strand: "Accountancy, Business and Management (ABM) Strand" },
            { text: "Playing Musical Instruments", strand: "Arts and Design" },
            { text: "Fixing Things and Organizing My Stuff", strand: "Arts and Design" },
            { text: "Trying Cool Science Experiments", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Reading Books", strand: "Humanities and Social Science (HUMSS) Strand" }
        ]
    },
    {
        question: "When I encounter a problem, I usually",
        answers: [
            { text: "Analyze information before making a move", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Consider various opinions from other people", strand: "Humanities and Social Science (HUMSS) Strand" },
            { text: "Stick to proven ways to solve the problem", strand: "Accountancy, Business and Management (ABM) Strand" },
            { text: "Worry about how a certain action affects another person", strand: "Humanities and Social Science (HUMSS) Strand" },
            { text: "Think outside the box", strand: "Arts and Design" },
            { text: "Plan logically", strand: "Accountancy, Business and Management (ABM) Strand" }
        ]
    },
    {
        question: "People usually describe me as...",
        answers: [
            { text: "Creative", strand: "Arts and Design" },
            { text: "Resourceful", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Analytical", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Philosophical", strand: "Humanities and Social Science (HUMSS) Strand" },
            { text: "Collaborative", strand: "Humanities and Social Science (HUMSS) Strand" },
            { text: "Practical", strand: "Accountancy, Business and Management (ABM) Strand" }
        ]
    }, 
    {
        question: "My favorite type of books to read are...",
        answers: [
            { text: "Fantasy and Fiction", strand: "Arts and Design" },
            { text: "Mystery and Thriller", strand: "Humanities and Social Science (HUMSS) Strand" },
            { text: "Science and Technology", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Biographies and Non-Fiction", strand: "Accountancy, Business and Management (ABM) Strand" },
            { text: "Self-Help and Philosophy", strand: "Humanities and Social Science (HUMSS) Strand" }
        ]
    },

    {
        question: "In a group project, I usually take on the role of...",
        answers: [
            { text: "The Creative Thinker", strand: "Arts and Design", description: "You have a unique ability to generate innovative ideas and think outside the box. Your creative mindset brings a fresh perspective to any project." },
            { text: "The Researcher", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand", description: "You excel in thorough research and analysis. Your commitment to gathering information ensures that the project is grounded in solid facts." },
            { text: "The Team Coordinator", strand: "Accountancy, Business and Management (ABM) Strand", description: "You are skilled in organizing and coordinating tasks within a team. Your ability to manage resources and ensure smooth collaboration is invaluable." },
            { text: "The Critical Analyst", strand: "Humanities and Social Science (HUMSS) Strand", description: "You have a keen eye for analyzing situations critically. Your ability to examine various perspectives and draw insightful conclusions adds depth to any project." },
            { text: "The Organizer", strand: "Accountancy, Business and Management (ABM) Strand", description: "You thrive in organizing and structuring tasks efficiently. Your attention to detail and organizational skills contribute to the success of any project." },
            { text: "The Diplomat", strand: "Humanities and Social Science (HUMSS) Strand", description: "Your diplomatic skills shine in navigating social dynamics. Your ability to mediate and maintain harmony within a group is crucial for successful teamwork." }
        ]
    },
    {
        question: "I am most fascinated by...",
        answers: [
            { text: "Art Exhibitions and Performances", strand: "Arts and Design" },
            { text: "Scientific Discoveries and Innovations", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Economic Trends and Business Strategies", strand: "Accountancy, Business and Management (ABM) Strand" },
            { text: "Historical Events and Cultural Changes", strand: "Humanities and Social Science (HUMSS) Strand" },
            { text: "Political Debates and Social Issues", strand: "Humanities and Social Science (HUMSS) Strand" }
        ]
    },
    {
        question: "If I could master one skill instantly, it would be...",
        answers: [
            { text: "Mastering a Musical Instrument", strand: "Arts and Design" },
            { text: "Coding and Programming", strand: "Science, Technology, Engineering, and Mathematics (STEM) Strand" },
            { text: "Financial Planning and Analysis", strand: "Accountancy, Business and Management (ABM) Strand" },
            { text: "Public Speaking and Debate", strand: "Humanities and Social Science (HUMSS) Strand" },
            { text: "Visual Arts and Design", strand: "Arts and Design" }
        ]
    },

    
];

let currentQuestion = 0;
let answers = [];
let nameInput, startBtn, nextBtn, restartBtn, resultTitle, resultElement;

// Move the calculateResult function to the top
function calculateResult() {
    const strandCount = {};
    answers.forEach(strand => {
        strandCount[strand] = (strandCount[strand] || 0) + 1;
    });

    let maxCount = 0;
    let resultStrand;
    Object.keys(strandCount).forEach(strand => {
        if (strandCount[strand] > maxCount) {
            maxCount = strandCount[strand];
            resultStrand = strand;
        }
    });

    return resultStrand;
}


document.addEventListener('DOMContentLoaded', function () {
    nameInput = document.getElementById('name');
    startBtn = document.getElementById('start-btn');
    nextBtn = document.getElementById('next-btn');
    restartBtn = document.getElementById('restart-btn');
    resultTitle = document.getElementById('result-title');
    resultElement = document.getElementById('result');
    loadStartPage();
});

function loadStartPage() {
    document.getElementById('question-container').style.display = 'block';
    document.getElementById('options-container').innerHTML = "";
    document.getElementById('next-btn').style.display = 'none';
    document.getElementById('result-container').style.display = 'none';
    document.getElementById('name').value = "";
    document.getElementById('name').disabled = false;
    document.getElementById('start-btn').style.display = 'block';
    document.getElementById('restart-btn').style.display = 'none';
}

function startQuiz() {
    if (nameInput.value.trim() === "") {
        alert("Please enter your name before starting the quiz.");
    } else {
        startBtn.style.display = 'none';
        nameInput.disabled = true; // Disable the name input
        nextBtn.style.display = 'block';
        loadQuestion();
    }
}

function loadQuestion() {
    const questionElement = document.getElementById('question');
    const optionsContainer = document.getElementById('options-container');
    optionsContainer.innerHTML = "";

    questionElement.innerText = `Question ${currentQuestion + 1} of ${quizQuestions.length}\n${quizQuestions[currentQuestion].question}`;

    for (let i = 0; i < quizQuestions[currentQuestion].answers.length; i++) {
        optionsContainer.innerHTML += `
            <label class="option">
                <input type="radio" name="answer" value="${i}">
                ${quizQuestions[currentQuestion].answers[i].text}
            </label>
        `;
    }
}

function nextQuestion() {
    const selectedAnswer = document.querySelector('input[name="answer"]:checked');

    if (selectedAnswer) {
        answers.push(quizQuestions[currentQuestion].answers[selectedAnswer.value].strand);

        if (currentQuestion < quizQuestions.length - 1) {
            currentQuestion++;
            loadQuestion();
        } else {
            displayResult();
        }
    } else {
        alert("Please select an answer before proceeding.");
    }
}

// ... (previous code)

function displayResult() {
    // Perform calculation based on answers
    const resultStrand = calculateResult();
    const isTie = checkForTie();

    // Display the result
    resultTitle.innerText = `Your SHS Track and Strand:`;
    resultElement.innerText = `Based on your personality, we recommend the ${resultStrand}`;

    if (isTie) {
        resultElement.innerText = "It's a tie! Your interests are diverse, and you may consider exploring multiple strands.";
    } else {
        resultElement.innerText = `Based on your personality, we recommend the ${resultStrand}`;

        // Display additional information about the recommended strand
        displayStrandInfo(resultStrand);
    }

    // Hide unnecessary elements
    document.getElementById('question-container').style.display = 'none';
    document.getElementById('options-container').style.display = 'none';
    document.getElementById('next-btn').style.display = 'none';
    document.getElementById('result-container').style.display = 'block';
    document.getElementById('restart-btn').style.display = 'block';
}

function checkForTie() {
    // Count the occurrences of each strand in the answers
    const strandCounts = {};
    answers.forEach(answer => {
        strandCounts[answer] = (strandCounts[answer] || 0) + 1;
    });

    // Check if all strands have the same count
    const uniqueCounts = [...new Set(Object.values(strandCounts))];
    return uniqueCounts.length === 1;
}

function displayStrandInfo(resultStrand) {
    const excludedChoices = ['Creative', 'Resourceful', 'Analytical', 'Philosophical', 'Collaborative', 'Practical'];

    const filteredAnswers = answers.filter(answer => !excludedChoices.includes(answer));

    const infoContainer = document.createElement('div');
    infoContainer.id = 'strand-info';

    const infoTitle = document.createElement('h3');
    infoTitle.innerText = `About the ${resultStrand} Strand:`;
    infoContainer.appendChild(infoTitle);

    // Add specific information about each strand
    const strandInfo = {
        'Arts and Design': 'Are you someone who sees the world as a canvas waiting to be painted with imagination and creativity? The Arts and Design strand might be the perfect fit for you! In this strand, you will have the chance to explore various forms of artistic expression, from visual arts to multimedia design. Develop your creative prowess and unleash the artist within you. Whether it is painting, sculpture, or digital design, the Arts and Design strand is your canvas to shape a vibrant and expressive future.',
        'Accountancy, Business and Management (ABM) Strand': 'If you possess a keen interest in numbers, business dynamics, and have a strategic mind, the ABM strand is tailor-made for you. Dive into the world of finance, entrepreneurship, and management. Learn the intricacies of accounting, economics, and business ethics. This strand equips you with the skills needed to navigate the complex world of commerce, preparing you to become a future business leader. Get ready to shape tomorrows business landscape with the knowledge and insights gained in the ABM strand.',
        'Science, Technology, Engineering, and Mathematics (STEM) Strand': 'Are you fascinated by the wonders of science, technology, engineering, and mathematics? If so, the STEM strand is where your curiosity can truly thrive. Explore the realms of physics, biology, chemistry, and mathematics. Engage in hands-on experiments, tackle real-world problems, and delve into the world of innovation. The STEM strand not only opens doors to diverse careers in science and technology but also nurtures a mindset that seeks solutions to the challenges of tomorrow. Ignite your curiosity and be a catalyst for innovation in the STEM strand.',
        'Humanities and Social Science (HUMSS) Strand': 'For those who are passionate about understanding the intricacies of society, culture, and human behavior, the HUMSS strand is the perfect avenue to explore. Delve into philosophy, literature, psychology, and sociology. Analyze historical events, study the nuances of language, and gain a deep understanding of societal structures. The HUMSS strand empowers you to become a critical thinker, an articulate communicator, and an advocate for positive change. Uncover the stories of humanity and contribute to a society that values empathy, understanding, and social justice.'
    };


   const infoText = document.createElement('p');
    infoText.innerText = strandInfo[resultStrand];
    infoContainer.appendChild(infoText);

    // Display a progress bar based on the user's answers
    const progressContainer = document.createElement('div');
    progressContainer.id = 'progress-container';

    const progressBar = document.createElement('div');
    progressBar.id = 'progress-bar';
    progressBar.style.width = `${(currentQuestion / quizQuestions.length) * 100}%`;

    progressContainer.appendChild(progressBar);
    infoContainer.appendChild(progressContainer);

    // Display the visual representation of user's answers (excluding excluded choices)
    const answersChart = document.createElement('div');
    answersChart.id = 'answers-chart';
    answersChart.innerHTML = '<h3>Your Answers:</h3>';

    const answerCounts = {};
    filteredAnswers.forEach(answer => {
        answerCounts[answer] = (answerCounts[answer] || 0) + 1;
    });

    Object.keys(answerCounts).forEach(answer => {
        const answerItem = document.createElement('div');
        answerItem.innerText = `${answer}: ${answerCounts[answer]} times`;
        answersChart.appendChild(answerItem);
    });

    infoContainer.appendChild(answersChart);

    // Append the info container to the result container
    resultElement.appendChild(infoContainer);
}

   

function restartQuiz() {
    location.reload();
}