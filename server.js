/**
 * Simple AI-driven chatbot backend server using Express.
 * Handles chat messages and responses with rudimentary intent detection.
 */

const express = require('express');
const bodyParser = require('body-parser');
const path = require('path');
const app = express();
const port = 3000;

// Middleware
app.use(bodyParser.json());
app.use(express.static(path.join(__dirname, 'public')));

const mysql = require('mysql2');

const db = mysql.createConnection({
  host: 'localhost',
  user: 'your_mysql_username', // 👈 change this!
  password: 'your_mysql_password', // 👈 and this!
  database: 'project_db'
});

db.connect((err) => {
  if (err) {
    console.error('❌ DB connection failed:', err.stack);
    return;
  }
  console.log('✅ Connected to MySQL!');
});

// Simple intent-based responses
function getBotResponse(msg) {
    msg = msg.toLowerCase();
  
    if (/latest meter reading/.test(msg)) {
      return new Promise((resolve, reject) => {
        db.query('SELECT * FROM meter_readings ORDER BY reading_time DESC LIMIT 1', (err, results) => {
          if (err) return resolve("⚠️ Error fetching meter data.");
          if (results.length === 0) return resolve("📭 No meter readings found.");
          const r = results[0];
          resolve(`📈 Latest reading: ${r.reading_value} kWh on ${r.reading_time}`);
        });
      });
    }
  
    return Promise.resolve("🤖 I'm still learning. Try asking about your latest meter reading!");
  }
  

// Chat API endpoint
app.post('/chat', async (req, res) => {
    try {
      const { message } = req.body;
      if (!message) return res.status(400).json({ error: 'Message is required' });
  
      const reply = await getBotResponse(message);
      res.json({ reply });
    } catch (err) {
      console.error('Error in /chat:', err);
      res.status(500).json({ error: 'Internal server error' });
    }
  });
  
// Serve frontend chat UI for convenience
app.get('/', (req, res) => {
  res.sendFile(path.join(__dirname, 'public/chat.html'));
});

// Start server
app.listen(port, () => {
  console.log(`Chatbot backend listening at http://localhost:${port}`);
});
</content>
</create_file>

Now, here is the complete `chat.html` code you can put inside a folder named `public`:

<create_file>
<path>public/chat.html</path>
<content>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
<title>AI Customer Support Chatbot</title>
<style>
  /* Reset and base */
  * {
    box-sizing: border-box;
  }
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #6b73ff 0%, #000dff 100%);
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }

  #chat-container {
    background: #fff;
    width: 100%;
    max-width: 400px;
    height: 600px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.25);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  #chat-header {
    padding: 1em;
    background: linear-gradient(45deg, #6b73ff, #000dff);
    color: white;
    font-weight: bold;
    text-align: center;
    font-size: 1.25em;
  }

  #messages {
    flex: 1 1 auto;
    padding: 10px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
  }

  .message {
    max-width: 80%;
    margin-bottom: 15px;
    padding: 12px 15px;
    border-radius: 18px;
    font-size: 1em;
    line-height: 1.4;
    display: inline-block;
    word-wrap: break-word;
  }

  .user-message {
    background: #007bff;
    color: white;
    align-self: flex-end;
    border-bottom-right-radius: 2px;
  }

  .bot-message {
    background: #e5e5ea;
    color: #000;
    align-self: flex-start;
    border-bottom-left-radius: 2px;
  }

  #input-area {
    display: flex;
    padding: 10px;
    background: #f4f4f8;
  }

  #input-area input[type="text"] {
    flex: 1 1 auto;
    padding: 10px 15px;
    border: none;
    border-radius: 25px;
    font-size: 1em;
    outline: none;
    box-shadow: inset 2px 2px 5px rgba(0,0,0,0.1);
  }

  #input-area button {
    margin-left: 10px;
    background: #0069d9;
    color: white;
    border: none;
    border-radius: 25px;
    padding: 10px 20px;
    font-size: 1em;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  #input-area button:hover {
    background: #0053ba;
  }

  /* Scrollbar styling */
  #messages::-webkit-scrollbar {
    width: 8px;
  }

  #messages::-webkit-scrollbar-track {
    background: #f1f1f1;
  }

  #messages::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
  }

  #messages::-webkit-scrollbar-thumb:hover {
    background: #555;
  }

  /* Mobile responsiveness */
  @media (max-width: 400px) {
    #chat-container {
      height: 100vh;
      border-radius: 0;
    }
  }
</style>
</head>
<body>
<div id="chat-container" role="main" aria-label="Customer Support Chatbot">
  <div id="chat-header" tabindex="0">Customer Support Chatbot</div>
  <div id="messages" aria-live="polite" aria-relevant="additions"></div>
  <form id="input-area" autocomplete="off" aria-label="Chat input form">
    <input type="text" id="message-input" aria-label="Type your message here" placeholder="Type your message..." required />
    <button type="submit" aria-label="Send message">Send</button>
  </form>
</div>

<script>
  (() => {
    const messagesEl = document.getElementById('messages');
    const formEl = document.getElementById('input-area');
    const inputEl = document.getElementById('message-input');

    // Utility: Append message element
    function appendMessage(text, isUser) {
      const messageEl = document.createElement('div');
      messageEl.className = 'message ' + (isUser ? 'user-message' : 'bot-message');
      messageEl.textContent = text;
      messagesEl.appendChild(messageEl);
      messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    // Show bot welcome message on load
    function showWelcomeMessage() {
      appendMessage('Hello! I am your customer support assistant. How can I help you today?', false);
    }

    // Send message to backend
    async function sendMessage(message) {
      try {
        const response = await fetch('/chat', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ message }),
        });
        if (!response.ok) {
          throw new Error('Network response was not ok');
        }
        const data = await response.json();
        return data.reply || 'Sorry, I did not get a response.';
      } catch (error) {
        return 'Sorry, there was an error connecting to the server.';
      }
    }

    // Handle form submit
    formEl.addEventListener('submit', async (e) => {
      e.preventDefault();
      const userMessage = inputEl.value.trim();
      if (!userMessage) return;
      appendMessage(userMessage, true);
      inputEl.value = '';
      inputEl.focus();

      // Get bot reply
      const botReply = await sendMessage(userMessage);
      appendMessage(botReply, false);
    });

    // Initialize chatbot
    showWelcomeMessage();
    inputEl.focus();
  }
)();
</script>
</body>
</html>
</content>
</create_file>
