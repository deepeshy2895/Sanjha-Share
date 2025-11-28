<!-- chatbot.php -->
<style>
/* Floating Chat Button */
#chatbot-btn {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: #27ae60;
    border-radius: 50%;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    color: #fff;
    font-size: 28px;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    transition: transform 0.3s;
}
#chatbot-btn:hover {
    transform: scale(1.1);
}

/* Chat Window */
#chatbot-window {
    position: fixed;
    bottom: 100px;
    right: 30px;
    width: 400px;
    max-height: 600px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    display: none;
    flex-direction: column;
    overflow: hidden;
    z-index: 999;
    animation: fadeIn 0.5s ease;
}

/* Animation */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}

/* Chat Header */
#chatbot-header {
    background: #27ae60;
    color: #fff;
    padding: 15px;
    font-weight: bold;
    text-align: center;
}

/* Messages Area */
#chatbot-messages {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
    background: #f5f5f5;
    display: flex;
    flex-direction: column;
}

/* Message Bubbles */
.chat-msg {
    margin: 10px 0;
    padding: 12px 15px;
    border-radius: 20px;
    max-width: 80%;
    display: inline-block;
    animation: slideIn 0.3s ease;
}

.chat-msg.user {
    background: #27ae60;
    color: #fff;
    align-self: flex-end;
    border-bottom-right-radius: 0;
    animation: slideRight 0.3s ease;
}

.chat-msg.bot {
    background: #e0e0e0;
    color: #333;
    align-self: flex-start;
    border-bottom-left-radius: 0;
    animation: slideLeft 0.3s ease;
}

@keyframes slideIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
@keyframes slideRight {
    from {opacity: 0; transform: translateX(50px);}
    to {opacity: 1; transform: translateX(0);}
}
@keyframes slideLeft {
    from {opacity: 0; transform: translateX(-50px);}
    to {opacity: 1; transform: translateX(0);}
}

/* Input Area */
#chatbot-input {
    display: flex;
    border-top: 1px solid #ddd;
}
#chatbot-input input {
    flex: 1;
    padding: 12px 15px;
    border: none;
    outline: none;
    font-size: 14px;
}
#chatbot-input button {
    background: #27ae60;
    border: none;
    color: #fff;
    padding: 0 20px;
    cursor: pointer;
    transition: background 0.3s;
}
#chatbot-input button:hover {
    background: #219150;
}
</style>

<div id="chatbot-btn">💬</div>

<div id="chatbot-window">
    <div id="chatbot-header">Chat with SanjhaShare</div>
    <div id="chatbot-messages"></div>
    <form id="chatbot-input" autocomplete="off">
        <input type="text" placeholder="Type your message..." required>
        <button type="submit">Send</button>
    </form>
</div>

<script>
const chatbotBtn = document.getElementById('chatbot-btn');
const chatbotWindow = document.getElementById('chatbot-window');
const messages = document.getElementById('chatbot-messages');
const form = document.getElementById('chatbot-input');
const input = form.querySelector('input');

// Toggle chat window
chatbotBtn.addEventListener('click', () => {
    chatbotWindow.style.display = chatbotWindow.style.display === 'flex' ? 'none' : 'flex';
});

// Bot reply logic
function botReply(userMsg) {
    const botDiv = document.createElement('div');
    botDiv.className = 'chat-msg bot';

    if (/login|sign in/i.test(userMsg)) {
        botDiv.innerHTML = "If you're a registered user, please click the <a href='login.php'>Login</a> button at the top right.";
    } else if (/donate|item/i.test(userMsg)) {
        botDiv.innerHTML = "To donate an item, click <a href='add.php'>Donate Item</a> from the menu and fill the form.";
    } else if (/help|support/i.test(userMsg)) {
        botDiv.innerText = "Please contact us at +977 9816217614";
    } else {
        botDiv.innerText = "I'm sorry, I didn't understand that. Please try asking about login, donating items, or support.";
    }

    messages.appendChild(botDiv);
    messages.scrollTop = messages.scrollHeight;
}

// Handle user message
form.addEventListener('submit', e => {
    e.preventDefault();
    const userText = input.value.trim();
    if (!userText) return;

    // Add user message
    const userMsgDiv = document.createElement('div');
    userMsgDiv.className = 'chat-msg user';
    userMsgDiv.textContent = userText;
    messages.appendChild(userMsgDiv);
    messages.scrollTop = messages.scrollHeight;
    input.value = '';

    // Bot reply with slight delay
    setTimeout(() => {
        botReply(userText);
    }, 600);
});
</script>
