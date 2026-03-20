<?php
/**
 * Modernized AI Assistant Page - GoldWorku
 */
$page_title = "AI Portfolio Assistant";
include 'header.php';
?>

<style>
/* Chatbot Specific Modern Style */
.chatbot-page {
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 100px 20px;
    background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.05), transparent);
}

.chatbot-container-full {
    width: 100%;
    max-width: 900px;
    background: var(--white);
    border-radius: 40px;
    box-shadow: 0 30px 60px rgba(0,0,0,0.08);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 700px;
    border: 1px solid var(--glass-border);
}

.chatbot-header-full {
    padding: 30px 40px;
    background: var(--gradient);
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.chatbot-body-full {
    flex: 1;
    overflow-y: auto;
    padding: 40px;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.chatbot-message {
    max-width: 80%;
    padding: 18px 25px;
    border-radius: 25px;
    font-size: 0.95rem;
    line-height: 1.6;
    position: relative;
    animation: fadeInUp 0.4s ease;
}

.chatbot-message.bot {
    align-self: flex-start;
    background: var(--gray-light);
    color: var(--dark);
    border-bottom-left-radius: 5px;
}

.chatbot-message.user {
    align-self: flex-end;
    background: var(--gradient);
    color: white;
    border-bottom-right-radius: 5px;
    box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
}

.chatbot-footer-full {
    padding: 25px 40px;
    background: #fdfdfd;
    border-top: 1px solid #f1f1f1;
    display: flex;
    gap: 15px;
}

.chat-input {
    flex: 1;
    border: none;
    background: #f8fafc;
    padding: 15px 25px;
    border-radius: 50px;
    outline: none;
    font-family: inherit;
    font-size: 0.95rem;
}

.chat-send-btn {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--gradient);
    color: white;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
}

.chat-send-btn:hover { transform: scale(1.1); }

/* Suggestion Chips */
.suggestion-chips {
    display: flex;
    gap: 10px;
    padding: 0 40px 20px;
    flex-wrap: wrap;
    background: #fdfdfd;
}

.chip {
    padding: 8px 18px;
    background: #f1f5f9;
    border-radius: 50px;
    font-size: 0.85rem;
    cursor: pointer;
    transition: var(--transition);
    border: 1px solid transparent;
}

.chip:hover {
    background: var(--white);
    border-color: var(--primary);
    color: var(--primary);
}
</style>

<div class="chatbot-page">
    <div class="chatbot-container-full" data-aos="zoom-in">
        <div class="chatbot-header-full">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white p-2 rounded-circle text-primary" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-robot fa-lg"></i>
                </div>
                <div>
                    <h3 class="h5 mb-0 text-white">Worku's AI Hub</h3>
                    <small class="opacity-75">Online | Powered by Portfolio Intelligence</small>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-link text-white p-0"><i class="fas fa-ellipsis-v"></i></button>
            </div>
        </div>
        
        <div class="chatbot-body-full" id="chatBody">
            <!-- Messages go here -->
        </div>

        <div class="suggestion-chips" id="chips">
            <span class="chip" onclick="handleQuickMessage('What services do you offer?')">Services</span>
            <span class="chip" onclick="handleQuickMessage('How much do you charge?')">Pricing</span>
            <span class="chip" onclick="handleQuickMessage('How long does a project take?')">Timelines</span>
            <span class="chip" onclick="handleQuickMessage('How can I contact you?')">Contact</span>
        </div>

        <div class="chatbot-footer-full">
            <input type="text" id="userInput" class="chat-input" placeholder="Ask me anything about Worku's work..." onkeypress="handleKeyPress(event)">
            <button class="chat-send-btn" onclick="sendMessage()">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<script>
// Ported Chatbot Logic
const chatBody = document.getElementById('chatBody');
const userInput = document.getElementById('userInput');

const responses = {
    'greeting': 'Hello! I am Worku\'s AI assistant. I can help you with services, pricing, timelines, or company info. How can I help today?',
    'services': '<strong>Services Portfolio:</strong><br>• Full-Stack Web App Development<br>• Custom E-commerce Solutions<br>• SaaS & Dashboard Systems<br>• Mobile App Development (React Native)',
    'pricing': '<strong>Pricing Guide:</strong><br>• Basic Sites: $500 - $1,500<br>• Full Dashboards: $1,500 - $5,000<br>• Enterprise Apps: $5,000+',
    'timeline': '<strong>Timeline Estimates:</strong><br>• Standard Web: 2-4 weeks<br>• Custom Systems: 4-8 weeks<br>• High-end Apps: 8-12 weeks',
    'contact': '<strong>Reach Worku directly:</strong><br>• Email: workufikadu643@gmail.com<br>• Location: Jimma, Ethiopia<br>• response time: < 24 Hours',
    'default': 'That is an interesting question! For specific details on that, I recommend contacting Worku directly via the contact page or email.'
};

function addMessage(sender, text) {
    const div = document.createElement('div');
    div.className = `chatbot-message ${sender}`;
    div.innerHTML = text;
    chatBody.appendChild(div);
    chatBody.scrollTop = chatBody.scrollHeight;
}

function handleQuickMessage(msg) {
    userInput.value = msg;
    sendMessage();
}

function sendMessage() {
    const msg = userInput.value.trim();
    if (!msg) return;

    addMessage('user', msg);
    userInput.value = '';

    // Simple Logic
    const lowerMsg = msg.toLowerCase();
    let response = responses.default;

    if (lowerMsg.includes('hello') || lowerMsg.includes('hi')) response = responses.greeting;
    else if (lowerMsg.includes('service')) response = responses.services;
    else if (lowerMsg.includes('price') || lowerMsg.includes('cost')) response = responses.pricing;
    else if (lowerMsg.includes('time') || lowerMsg.includes('long')) response = responses.timeline;
    else if (lowerMsg.includes('contact')) response = responses.contact;

    setTimeout(() => {
        addMessage('bot', response);
    }, 700);
}

function handleKeyPress(e) {
    if (e.key === 'Enter') sendMessage();
}

// Initial Welcome
window.onload = () => {
    setTimeout(() => {
        addMessage('bot', '<strong>Welcome to my digital space!</strong><br>I\'m an AI trained on Worku\'s portfolio details. Feel free to ask about my skills or pricing.');
    }, 500);
};
</script>

<?php include 'footer.php'; ?>
