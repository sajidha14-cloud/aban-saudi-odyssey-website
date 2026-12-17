<style>
   #saudiChatToggle {
      position: fixed;
      bottom: 2.2rem;
      right: 2.2rem;
      z-index: 9998;
      background: #8e44ad;
      color: #fff;
      border: .2rem solid #222;
      border-radius: 5rem;
      padding: 1.2rem 2rem;
      font-family: 'Poppins', sans-serif;
      font-size: 1.5rem;
      font-weight: 500;
      cursor: pointer;
      box-shadow: 0 .6rem 1.8rem rgba(0, 0, 0, .25);
      display: flex;
      align-items: center;
      gap: .8rem;
      transition: .2s linear;
   }

   #saudiChatToggle:hover {
      background: #222;
   }

   #saudiChatWindow {
      display: none;
      position: fixed;
      bottom: 8.2rem;
      right: 2.2rem;
      z-index: 9999;
      width: 37rem;
      max-width: calc(100vw - 3rem);
      height: 50rem;
      max-height: calc(100vh - 11rem);
      background: #fff;
      border: .2rem solid #222;
      box-shadow: 0 1rem 2.5rem rgba(0, 0, 0, .3);
      font-family: 'Poppins', sans-serif;
      flex-direction: column;
      overflow: hidden;
   }

   #saudiChatWindow.open {
      display: flex;
   }

   .saudi-chat-header {
      background: #222;
      color: #fff;
      padding: 1.3rem 1.6rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
   }

   .saudi-chat-header h4 {
      font-size: 1.5rem;
      font-weight: 500;
      margin: 0;
   }

   .saudi-chat-header span {
      font-size: 1.1rem;
      color: #d7bde2;
      display: block;
   }

   .saudi-chat-close {
      background: none;
      border: none;
      color: #fff;
      font-size: 2rem;
      cursor: pointer;
      line-height: 1;
   }

   .saudi-chat-messages {
      flex: 1;
      padding: 1.4rem;
      overflow-y: auto;
      background: #f7f4ec;
      display: flex;
      flex-direction: column;
      gap: 1rem;
   }

   .chat-msg {
      max-width: 84%;
      padding: 1rem 1.3rem;
      font-size: 1.35rem;
      line-height: 1.5;
      white-space: pre-wrap;
      word-wrap: break-word;
   }

   .chat-msg.bot {
      align-self: flex-start;
      background: #fff;
      color: #222;
      border: .1rem solid #222;
   }

   .chat-msg.user {
      align-self: flex-end;
      background: #8e44ad;
      color: #fff;
   }

   .saudi-chat-chips {
      display: flex;
      gap: .6rem;
      padding: .8rem 1.2rem;
      background: #fff;
      border-top: .1rem solid #eee;
      overflow-x: auto;
   }

   .saudi-chip {
      background: #f3e8fa;
      color: #222;
      border: .1rem solid #8e44ad;
      padding: .4rem .9rem;
      font-size: 1.15rem;
      cursor: pointer;
      white-space: nowrap;
      transition: .15s linear;
   }

   .saudi-chip:hover {
      background: #8e44ad;
      color: #fff;
   }

   .saudi-chat-form {
      display: flex;
      border-top: .1rem solid #222;
      background: #fff;
   }

   .saudi-chat-form input {
      flex: 1;
      border: none;
      padding: 1.2rem;
      font-size: 1.35rem;
      font-family: 'Poppins', sans-serif;
      outline: none;
      text-transform: none;
   }

   .saudi-chat-form button {
      background: #222;
      color: #fff;
      border: none;
      padding: 0 1.8rem;
      font-size: 1.4rem;
      cursor: pointer;
      transition: .2s linear;
   }

   .saudi-chat-form button:hover {
      background: #8e44ad;
   }

   .ai-chat-list {
  margin: 8px 0 10px 0;
  padding-left: 20px;
  list-style-type: disc;
}

.ai-chat-list li {
  margin-bottom: 6px;
  line-height: 1.45;
}

.ai-chat-bubble p {
  margin: 0 0 8px 0;
  line-height: 1.45;
}

.ai-chat-bubble p:last-child,
.ai-chat-list:last-child {
  margin-bottom: 0;
}
</style>

<button type="button" id="saudiChatToggle" aria-label="Open Saudi Travel Chatbot">
   <i class="fas fa-robot"></i>
   <span>Ask Saudi AI</span>
</button>

<div id="saudiChatWindow">
   <div class="saudi-chat-header">
      <div>
         <h4>Saudi Odyssey AI Guide</h4>
         <span>Ask about KSA trips, packages &amp; flights</span>
      </div>
      <button type="button" class="saudi-chat-close" id="saudiChatClose">&times;</button>
   </div>

   <div class="saudi-chat-messages" id="saudiChatMessages">
      <div class="chat-msg bot">Assalamu Alaikum! I’m your Aban’s Saudi Odyssey AI guide. Ask me about AlUla, Riyadh, Red Sea packages, prices, or which airlines fly from your airport!</div>
   </div>

   <div class="saudi-chat-chips">
      <button type="button" class="saudi-chip" data-q="Which package is best for a first-time visitor to Saudi Arabia?">Best 1st trip</button>
      <button type="button" class="saudi-chip" data-q="Which airlines fly from Dubai or London Heathrow?">Flights from DXB/LHR</button>
      <button type="button" class="saudi-chip" data-q="Compare AlUla, Diriyah, and Abha packages.">Compare destinations</button>
   </div>

   <form class="saudi-chat-form" id="saudiChatForm">
      <input type="text" id="saudiChatInput" placeholder="Ask about Saudi Arabia..." autocomplete="off" required>
      <button type="submit"><i class="fas fa-paper-plane"></i></button>
   </form>
</div>

<script>
   (function () {
      const toggleBtn = document.getElementById('saudiChatToggle');
      const closeBtn = document.getElementById('saudiChatClose');
      const chatWin = document.getElementById('saudiChatWindow');
      const chatForm = document.getElementById('saudiChatForm');
      const chatInput = document.getElementById('saudiChatInput');
      const messagesBox = document.getElementById('saudiChatMessages');
      const chips = document.querySelectorAll('.saudi-chip');
      const chatHistory = [];

      toggleBtn.addEventListener('click', () => {
         chatWin.classList.toggle('open');
         if (chatWin.classList.contains('open')) chatInput.focus();
      });

      closeBtn.addEventListener('click', () => {
         chatWin.classList.remove('open');
      });

      function appendMessage(text, sender) {
         const div = document.createElement('div');
         div.className = `chat-msg ${sender}`;
         div.textContent = text;
         messagesBox.appendChild(div);
         messagesBox.scrollTop = messagesBox.scrollHeight;
         return div;
      }

      async function sendChatMessage(text) {
         const clean = text.trim();
         if (!clean) return;

         appendMessage(clean, 'user');
         chatInput.value = '';
         const typingBubble = appendMessage('Thinking...', 'bot');

         try {
            const res = await fetch('ai_chat_api.php', {
               method: 'POST',
               headers: { 'Content-Type': 'application/json' },
               body: JSON.stringify({
                  message: clean,
                  history: chatHistory
               })
            });
            const data = await res.json();
            if (!res.ok || data.error) {
               typingBubble.textContent = data.error || 'Could not reach AI service.';
               return;
            }

            typingBubble.textContent = data.reply;
            chatHistory.push({ role: 'user', text: clean });
            chatHistory.push({ role: 'model', text: data.reply });
         } catch (err) {
            typingBubble.textContent = 'Connection error. Please check your internet connection.';
         }
      }

      chatForm.addEventListener('submit', (e) => {
         e.preventDefault();
         sendChatMessage(chatInput.value);
      });

      chips.forEach((chip) => {
         chip.addEventListener('click', () => {
            sendChatMessage(chip.getAttribute('data-q'));
         });
      });
   })();

   function escapeHtml(str) {
  return String(str)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function formatInlineText(escapedText) {
  return escapedText.replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
}

function formatBotReply(rawText) {
  const lines = String(rawText || "").replace(/\r\n?/g, "\n").split("\n");
  let html = "";
  let inList = false;

  for (const line of lines) {
    const trimmed = line.trim();
    const bulletMatch = trimmed.match(/^(?:[-*•])\s+(.+)$/);

    if (bulletMatch) {
      if (!inList) {
        html += '<ul class="ai-chat-list">';
        inList = true;
      }
      html += `<li>${formatInlineText(escapeHtml(bulletMatch[1].trim()))}</li>`;
    } else {
      if (inList) {
        html += "</ul>";
        inList = false;
      }
      if (trimmed !== "") {
        html += `<p>${formatInlineText(escapeHtml(trimmed))}</p>`;
      }
    }
  }

  if (inList) {
    html += "</ul>";
  }

  return html || "<p>No response received from AI.</p>";
}

const text = data.reply || data.error || "No response received from AI.";
bubbleElement.innerHTML = formatBotReply(text);
</script>