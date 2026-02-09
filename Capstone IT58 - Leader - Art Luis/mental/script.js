const questions = [
    "How would you describe your overall mood today?",
    "How are your sleep patterns changing?",
    "Is concentration on tasks proving to be challenging for you?",
    "Do you feel overwhelmed recently?",
    "Are you having thoughts of hurting yourself or others?",
    "Have you lost interest in activities you used to enjoy?",
    "How frequently do you engage in physical exercise?",
    "Do you feel supported by friends and family?",
    "Is maintaining a healthy work-life balance a challenge for you?",
    "How effectively do you cope with stress?",
    "How satisfied are you with your personal relationships?",
    "Do you participate in activities that bring you joy?",
    "How often do you take breaks to relax during the day?",
    "Is your diet balanced and nutritious?",
    "Have you sought professional help for your mental health?",
    "How would you rate your overall satisfaction with life?",
    "Do you have a regular sleep routine?",
    "How often do you engage in activities that promote relaxation?",
    "How connected do you feel to others in your community?",
    "Do you have a sense of purpose in your life?",
    "Are you content with your current work or study environment?",
    "How frequently do you practice mindfulness or meditation?",
    "Do you have a support system in place for challenging times?",
    "How well do you adapt to changes in your routine?",
    "Do you have a hobby or activity that brings you a sense of accomplishment?",
    "How often do you openly communicate about your feelings with others?",
    "Are you satisfied with the balance between personal and social time?",
    "How do you handle setbacks or failures in your life?",
    "Do you set realistic goals for yourself?",
    "How would you rate your level of self-compassion?",
];


let currentQuestion = 0;
let answers = [];
let backBtn;
let questionsPerPage = 5;

document.addEventListener('DOMContentLoaded', function () {
    loadQuestion();
    backBtn = document.getElementById('back-btn');
});

function loadQuestion() {
    const questionElement = document.getElementById('question');
    const optionsContainer = document.getElementById('options-container');
    optionsContainer.innerHTML = "";

    for (let i = 0; i < questionsPerPage; i++) {
        const questionIndex = currentQuestion + i;

        if (questionIndex < questions.length) {
            const currentQuestionText = questions[questionIndex];

            optionsContainer.innerHTML += `
                <div class="question-container">
                    <div class="question-text">${currentQuestionText}</div>
                    <div class="likert-scale">
                        <label class="likert-option"><input type="radio" name="answer-${questionIndex}" value="1">Not at all</label>
                        <label class="likert-option"><input type="radio" name="answer-${questionIndex}" value="2">Slightly</label>
                        <label class="likert-option"><input type="radio" name="answer-${questionIndex}" value="3">Moderately</label>
                        <label class="likert-option"><input type="radio" name="answer-${questionIndex}" value="4">Very</label>
                        <label class="likert-option"><input type="radio" name="answer-${questionIndex}" value="5">Extremely</label>
                    </div>
                </div>
            `;
        }
    }

    if (currentQuestion < questions.length - questionsPerPage) {
        const nextBtnContainer = document.getElementById('options-container');
        nextBtnContainer.style.display = 'block';
    }
}

function nextQuestion() {
    for (let i = 0; i < questionsPerPage; i++) {
        const selectedAnswer = document.querySelector(`input[name="answer-${currentQuestion + i}"]:checked`);
        if (selectedAnswer) {
            answers.push(parseInt(selectedAnswer.value));
        } else {
            return;
        }
    }

    currentQuestion += questionsPerPage;

    if (currentQuestion < questions.length) {
        loadQuestion();
    } else {
        displayResult();
    }
}

function restartTest() {
    // Reload the page
    location.reload();
}


function displayResult() {
    const questionContainer = document.getElementById('question-container');
    const resultContainer = document.getElementById('result-container');
    const resultTitle = document.getElementById('result-title');
    const resultElement = document.getElementById('result');
    const feelingsElement = document.getElementById('feelings');
    const actionsElement = document.getElementById('actions');
    const additionalInfoElement = document.getElementById('additional-info');

    questionContainer.style.display = 'none';
    resultContainer.style.display = 'block';

    // Calculate a simple average of answers as a placeholder for mental health assessment
    const averageScore = answers.reduce((sum, value) => sum + value, 0) / answers.length;

    // Justification for each mental health status based on the average score
    let mentalHealthStatus, feelings, actions, additionalInfo;

    if (averageScore < 2) {
        // Low mental health status justification
        mentalHealthStatus = 'Low';

        const feelingsVariations = [
            'Based on your responses, it appears that you are doing well overall.',
            'Your answers suggest that you are in good spirits.',
            'You seem to be on a positive track according to your responses.'
        ];

        const actionsVariations = [
            'In maintaining your current routines, consider incorporating activities that promote mental well-being. If necessary, seek support from friends, family, or mental health professionals to ensure a sustained positive outlook.',
            'Consider integrating more activities that bring you joy into your daily life. Seeking support from loved ones can also contribute to your overall well-being.',
            'Maintaining your current routines is essential. If needed, reaching out to friends, family, or mental health professionals can provide valuable support.'
        ];

        const additionalInfoVariations = [
            'It is crucial to prioritize activities that bring you joy and fulfillment. Regular engagement in hobbies, mindfulness practices, and maintaining a healthy work-life balance can contribute significantly to preserving and enhancing your mental health.',
            'Dedicating time to activities that bring you joy is essential. Mindfulness practices and a balanced work-life routine can positively impact your mental well-being.',
            'Focusing on activities that bring you joy is important for your mental health. Incorporating mindfulness practices and maintaining a balanced work-life routine can contribute to your overall well-being.'
        ];

        feelings = feelingsVariations[Math.floor(Math.random() * feelingsVariations.length)];
        actions = actionsVariations[Math.floor(Math.random() * actionsVariations.length)];
        additionalInfo = additionalInfoVariations[Math.floor(Math.random() * additionalInfoVariations.length)];
    } else if (averageScore < 3.5) {
        // Moderate mental health status justification
        mentalHealthStatus = 'Moderate';

        const feelingsVariations = [
            'Your responses suggest that you may be facing some challenges in your mental well-being.',
            'It seems like you\'re experiencing some ups and downs based on your answers.',
            'You might be dealing with some difficulties according to your responses.'
        ];

        const actionsVariations = [
            'Consider opening up to someone you trust about your experiences, or if needed, seek professional help. This proactive approach can provide valuable insights and support to address the challenges you might be facing.',
            'Exploring new ways to cope with challenges is essential. Talking to friends or professionals can offer valuable support.',
            'Addressing the challenges you\'re facing is crucial. Seeking guidance from trusted individuals or professionals can make a positive impact.'
        ];

        const additionalInfoVariations = [
            'Establishing a consistent sleep routine and incorporating physical exercise into your daily life can positively impact your mental well-being. Additionally, exploring mindfulness and stress management techniques can contribute to a more balanced and resilient mindset.',
            'Cultivating a regular sleep pattern and engaging in physical activities are beneficial for your mental health. Exploring mindfulness practices can also contribute to a more balanced state of mind.',
            'Incorporating a consistent sleep routine and regular exercise into your lifestyle can positively affect your mental well-being. Exploring mindfulness techniques may also enhance your overall resilience.'
        ];

        feelings = feelingsVariations[Math.floor(Math.random() * feelingsVariations.length)];
        actions = actionsVariations[Math.floor(Math.random() * actionsVariations.length)];
        additionalInfo = additionalInfoVariations[Math.floor(Math.random() * additionalInfoVariations.length)];
    } else {
        // High mental health status justification
        mentalHealthStatus = 'High';

        const feelingsVariations = [
            'It is advisable to consult with a mental health professional given the indications from your responses.',
            'Considering the responses, seeking guidance from a mental health professional is recommended.',
            'Given your answers, reaching out to a mental health professional is a prudent step.'
        ];

        const actionsVariations = [
            'Consider reaching out to a mental health professional to discuss your experiences and receive tailored support. This step is crucial in managing high levels of stress and ensuring your overall mental well-being.',
            'Connecting with a mental health professional is crucial based on your responses. They can provide valuable insights and strategies for managing stress.',
            'Taking proactive steps to consult with a mental health professional is advisable. They can offer personalized support to address your specific concerns.'
        ];

        const additionalInfoVariations = [
            'Taking breaks to relax, maintaining strong social connections, and actively seeking professional help are vital for effectively managing elevated stress levels. Building a support network and implementing stress-reducing activities can contribute to a more resilient and balanced mental state.',
            'Building a strong support network, engaging in relaxation techniques, and seeking professional help are essential for managing high stress levels. These practices contribute to a more balanced and resilient mental state.',
            'Effectively managing stress involves taking breaks to relax, maintaining social connections, and seeking professional help. Building a support network and engaging in stress-reducing activities are crucial for overall well-being.'
        ];

        feelings = feelingsVariations[Math.floor(Math.random() * feelingsVariations.length)];
        actions = actionsVariations[Math.floor(Math.random() * actionsVariations.length)];
        additionalInfo = additionalInfoVariations[Math.floor(Math.random() * additionalInfoVariations.length)];
    }
    
    // Displaying the result
    resultTitle.innerText = `Your Mental Health Status: ${mentalHealthStatus}`;
    resultElement.innerText = `Your average score: ${averageScore.toFixed(2)}/5\n\n`;

    // Displaying personalized advice based on feelings, actions, and additional information
    feelingsElement.innerText = `Feelings: ${feelings}`;
    actionsElement.innerText = `Actions: ${actions}`;
    additionalInfoElement.innerHTML = `
        <div class="additional-info">
            <p><strong>Additional Information:</strong> ${additionalInfo}</p>
            <p>For more detailed information and resources on mental health, consider exploring the following topics:</p>
            <ul>
                <li><a href="https://press.rebus.community/introductiontocommunitypsychology/chapter/stress-and-coping/#:~:text=These%20include%20the%20following%3A%20(1,such%20as%20exercising%20or%20practicing" target="_blank">Understanding Stress and Coping Mechanisms</a></li>
                <li><a href="https://www.mayoclinic.org/tests-procedures/resilience-training/in-depth/resilience/art-20046311" target="_blank">Building Resilience: A Key to Mental Well-being</a></li>
                <li><a href="https://www.sleepfoundation.org/mental-health#:~:text=Sleep%20is%20closely%20connected%20to,points%20to%20a%20bidirectional%20relationship." target="_blank">The Importance of Sleep for Mental Health</a></li>
                <li><a href="https://www.mentalhealth.org.uk/explore-mental-health/a-z-topics/diet-and-mental-health" target="_blank">Nutrition and Mental Health: What You Need to Know</a></li>
                <li><a href="https://www.betterhealth.vic.gov.au/health/healthyliving/Strong-relationships-strong-health#:~:text=The%20benefits%20of%20social%20connections,more%20trusting%20and%20cooperative%20relationships." target="_blank">Social Connections and Their Impact on Mental Wellness</a></li>
                <!-- Add more relevant resources based on your research -->
            </ul>
        </div>
    `;

    backBtn.style.display = 'block';
}

function restartTest() {
    // Reset variables and reload the initial question
    currentQuestion = 0;
    answers = [];
    loadQuestion();

    // Hide the result container and show the question container
    document.getElementById('question-container').style.display = 'block';
    document.getElementById('result-container').style.display = 'none';
    // Hide the back button when restarting the test
    document.getElementById('back-btn').style.display = 'none';
}




