<?php
require_once 'session.php';
require_once 'config.php';
requireLogin();

$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AI Resume Builder - Job Seekers</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="ai-resume.css">
</head>
<body>
  <header>
    <h1>J*b Seekers</h1>
    <nav>
      <a href="home.php" title="Home"><i class="fas fa-house"></i></a>
      <a href="ai-resume.php" title="AI Resume Builder"><i class="fas fa-robot"></i></a>
      <a href="profile.php" title="Profile"><i class="fas fa-user"></i></a>
      <a href="logout.php" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
    </nav>
  </header>

  <div class="ai-container">
    <div class="ai-sidebar">
      <h2><i class="fas fa-robot"></i> AI Resume Assistant</h2>
      <p class="ai-tagline">Powered by Claude AI</p>
      
      <div class="feature-list">
        <h3>What I Can Help With:</h3>
        <ul>
          <li><i class="fas fa-check"></i> Create resume from scratch</li>
          <li><i class="fas fa-check"></i> Optimize existing resume</li>
          <li><i class="fas fa-check"></i> Tailor resume for specific jobs</li>
          <li><i class="fas fa-check"></i> Write compelling summaries</li>
          <li><i class="fas fa-check"></i> Improve bullet points</li>
          <li><i class="fas fa-check"></i> Career counseling advice</li>
          <li><i class="fas fa-check"></i> Interview preparation</li>
        </ul>
      </div>

      <div class="quick-actions">
        <h3>Quick Actions:</h3>
        <button onclick="useTemplate('create')" class="action-btn">
          <i class="fas fa-file-alt"></i> Create New Resume
        </button>
        <button onclick="useTemplate('optimize')" class="action-btn">
          <i class="fas fa-magic"></i> Optimize My Resume
        </button>
        <button onclick="useTemplate('tailor')" class="action-btn">
          <i class="fas fa-bullseye"></i> Tailor for Job
        </button>
        <button onclick="useTemplate('career')" class="action-btn">
          <i class="fas fa-compass"></i> Career Counseling
        </button>
      </div>

      <div class="tips-box">
        <h3><i class="fas fa-lightbulb"></i> Tips</h3>
        <p>Be specific about your experience, skills, and career goals for the best results!</p>
      </div>
    </div>

    <div class="ai-main">
      <div class="chat-container" id="chatContainer">
        <div class="welcome-message">
          <div class="ai-avatar">
            <i class="fas fa-robot"></i>
          </div>
          <div class="message-content">
            <h3>Hi <?php echo htmlspecialchars($user['name']); ?>! 👋</h3>
            <p>I'm your AI Resume Assistant, powered by Claude. I'm here to help you create an outstanding resume that gets you noticed!</p>
            <p>You can ask me to:</p>
            <ul>
              <li>Write a professional resume from your work history</li>
              <li>Review and improve your existing resume</li>
              <li>Tailor your resume for specific job positions</li>
              <li>Get career advice and counseling</li>
              <li>Practice interview questions</li>
            </ul>
            <p><strong>How would you like to get started?</strong></p>
          </div>
        </div>
      </div>

      <div class="chat-input-container">
        <div class="input-wrapper">
          <textarea 
            id="userInput" 
            placeholder="Type your message here... (e.g., 'Help me create a resume for a software developer position')"
            rows="3"
          ></textarea>
          <div class="input-actions">
            <label for="fileUpload" class="upload-btn" title="Upload your resume for review">
              <i class="fas fa-paperclip"></i>
              <input type="file" id="fileUpload" accept=".pdf,.doc,.docx,.txt" style="display:none;" onchange="handleFileUpload(event)">
            </label>
            <button id="sendBtn" onclick="sendMessage()" class="send-btn">
              <i class="fas fa-paper-plane"></i> Send
            </button>
          </div>
        </div>
        <div id="filePreview" class="file-preview" style="display:none;"></div>
      </div>
    </div>
  </div>

  <script>
    const userName = '<?php echo addslashes($user['name']); ?>';
    const userEmail = '<?php echo addslashes($user['email']); ?>';
  </script>
  <script src="ai-resume.js"></script>
</body>
</html>
