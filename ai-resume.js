// AI Resume Builder JavaScript

let conversationHistory = [];
let uploadedFile = null;

// Quick action templates
const templates = {
  create: "I want to create a professional resume. I'm a [your profession/field] with [X years] of experience in [key skills/areas]. Can you help me create a compelling resume?",
  optimize: "I have an existing resume that I'd like you to review and optimize. Please analyze it and suggest improvements for impact, clarity, and ATS compatibility.",
  tailor: "I want to tailor my resume for a specific job. The position is [job title] at [company]. Here are the key requirements: [paste job description]. Can you help me customize my resume?",
  career: "I need career counseling. I'm currently [your situation] and considering [your goals]. What advice do you have for my career path?"
};

// Use quick action template
function useTemplate(type) {
  const template = templates[type];
  document.getElementById('userInput').value = template;
  document.getElementById('userInput').focus();
  
  // Auto-select the placeholder parts for easy editing
  setTimeout(() => {
    const input = document.getElementById('userInput');
    input.setSelectionRange(0, input.value.length);
  }, 100);
}

// Handle file upload
function handleFileUpload(event) {
  const file = event.target.files[0];
  if (!file) return;
  
  // Check file size (max 5MB)
  if (file.size > 5 * 1024 * 1024) {
    alert('File too large! Maximum size is 5MB.');
    return;
  }
  
  uploadedFile = file;
  
  // Show file preview
  const preview = document.getElementById('filePreview');
  preview.style.display = 'flex';
  preview.innerHTML = `
    <span><i class="fas fa-file"></i> ${file.name} (${(file.size / 1024).toFixed(1)} KB)</span>
    <button onclick="removeFile()"><i class="fas fa-times"></i> Remove</button>
  `;
  
  // Auto-fill suggestion
  const input = document.getElementById('userInput');
  if (!input.value.trim()) {
    input.value = "Please review my resume and provide detailed feedback on how I can improve it.";
  }
}

// Remove uploaded file
function removeFile() {
  uploadedFile = null;
  document.getElementById('filePreview').style.display = 'none';
  document.getElementById('fileUpload').value = '';
}

// Send message to AI
async function sendMessage() {
  const input = document.getElementById('userInput');
  const message = input.value.trim();
  
  if (!message && !uploadedFile) {
    alert('Please type a message or upload a file!');
    return;
  }
  
  // Disable send button
  const sendBtn = document.getElementById('sendBtn');
  sendBtn.disabled = true;
  sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
  
  // Add user message to chat
  if (message) {
    addMessageToChat(message, 'user');
    input.value = '';
  }
  
  // Show typing indicator
  showTypingIndicator();
  
  try {
    // Prepare message content
    let userContent = message;
    
    // If file uploaded, read it
    if (uploadedFile) {
      const fileContent = await readFileAsText(uploadedFile);
      userContent += `\n\nHere is my resume:\n\n${fileContent}`;
      removeFile();
    }
    
    // Add to conversation history
    conversationHistory.push({
      role: 'user',
      content: userContent
    });
    
    // Call AI API
    const response = await callClaudeAPI(conversationHistory);
    
    // Add AI response to chat
    hideTypingIndicator();
    addMessageToChat(response, 'ai');
    
    // Add to conversation history
    conversationHistory.push({
      role: 'assistant',
      content: response
    });
    
  } catch (error) {
    hideTypingIndicator();
    addMessageToChat('Sorry, I encountered an error. Please try again. Error: ' + error.message, 'error');
    console.error('Error:', error);
  } finally {
    // Re-enable send button
    sendBtn.disabled = false;
    sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send';
  }
}

// Call Claude API
async function callClaudeAPI(messages) {
  // Add system message for resume expertise
  const systemMessage = {
    role: 'user',
    content: `You are an expert resume writer, career counselor, and HR professional with 15+ years of experience. You help job seekers create outstanding resumes, optimize their career documents, and provide career guidance.

Your expertise includes:
- Writing compelling resume summaries and bullet points
- Tailoring resumes for specific jobs and industries
- Ensuring ATS (Applicant Tracking System) compatibility
- Providing career counseling and job search strategies
- Interview preparation and professional development advice

Always be helpful, encouraging, and provide specific, actionable advice. Format your responses clearly with headings and bullet points when appropriate.

The user's name is ${userName} and their email is ${userEmail}.`
  };
  
  // Combine system message with conversation
  const fullMessages = [systemMessage, ...messages];
  
  const response = await fetch('ai_chat.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      messages: fullMessages
    })
  });
  
  if (!response.ok) {
    throw new Error('API request failed');
  }
  
  const data = await response.json();
  
  if (!data.success) {
    throw new Error(data.error || 'Unknown error');
  }
  
  return data.message;
}

// Read file as text
function readFileAsText(file) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    
    reader.onload = (e) => {
      resolve(e.target.result);
    };
    
    reader.onerror = (e) => {
      reject(new Error('Failed to read file'));
    };
    
    reader.readAsText(file);
  });
}

// Add message to chat
function addMessageToChat(message, type) {
  const chatContainer = document.getElementById('chatContainer');
  
  if (type === 'error') {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    chatContainer.appendChild(errorDiv);
  } else {
    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${type}`;
    
    if (type === 'user') {
      messageDiv.innerHTML = `
        <div class="message-bubble user">${escapeHtml(message)}</div>
        <div class="user-avatar">
          <i class="fas fa-user"></i>
        </div>
      `;
    } else {
      messageDiv.innerHTML = `
        <div class="ai-avatar">
          <i class="fas fa-robot"></i>
        </div>
        <div class="message-bubble ai">${formatMessage(message)}</div>
      `;
    }
    
    chatContainer.appendChild(messageDiv);
  }
  
  // Scroll to bottom
  chatContainer.scrollTop = chatContainer.scrollHeight;
}

// Format AI message (markdown-like)
function formatMessage(text) {
  // Convert markdown-style formatting
  let formatted = escapeHtml(text);
  
  // Bold text
  formatted = formatted.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
  
  // Convert line breaks
  formatted = formatted.replace(/\n/g, '<br>');
  
  // Convert bullet points
  formatted = formatted.replace(/^[•\-\*]\s(.+)$/gm, '<li>$1</li>');
  formatted = formatted.replace(/(<li>.*<\/li>)/s, '<ul>$1</ul>');
  
  return formatted;
}

// Show typing indicator
function showTypingIndicator() {
  const chatContainer = document.getElementById('chatContainer');
  const typingDiv = document.createElement('div');
  typingDiv.className = 'typing-indicator';
  typingDiv.id = 'typingIndicator';
  typingDiv.innerHTML = `
    <div class="ai-avatar">
      <i class="fas fa-robot"></i>
    </div>
    <div class="typing-dots">
      <span></span>
      <span></span>
      <span></span>
    </div>
  `;
  chatContainer.appendChild(typingDiv);
  chatContainer.scrollTop = chatContainer.scrollHeight;
}

// Hide typing indicator
function hideTypingIndicator() {
  const indicator = document.getElementById('typingIndicator');
  if (indicator) {
    indicator.remove();
  }
}

// Escape HTML
function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

// Allow Enter to send (Shift+Enter for new line)
document.addEventListener('DOMContentLoaded', function() {
  const input = document.getElementById('userInput');
  
  input.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      sendMessage();
    }
  });
});
