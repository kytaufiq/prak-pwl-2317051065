<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #f5576c);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      overflow: hidden;
      position: relative;
    }
    
    /* Animated background particles */
    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"><animate attributeName="cy" values="20;80;20" dur="3s" repeatCount="indefinite"/></circle><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.2)"><animate attributeName="cy" values="50;10;50" dur="4s" repeatCount="indefinite"/></circle><circle cx="80" cy="30" r="1.5" fill="rgba(255,255,255,0.15)"><animate attributeName="cy" values="30;90;30" dur="5s" repeatCount="indefinite"/></circle></svg>');
    }
    
    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    
    .card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      padding: 40px 30px;
      border-radius: 25px;
      box-shadow: 
        0px 15px 35px rgba(0,0,0,0.1),
        0px 5px 15px rgba(0,0,0,0.07),
        inset 0px 1px 0px rgba(255,255,255,0.9);
      text-align: center;
      width: 380px;
      position: relative;
      overflow: hidden;
      transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
      border: 1px solid rgba(255,255,255,0.2);
    }
    
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.6s;
    }
    
    .card:hover::before {
      left: 100%;
    }
    
    .card:hover {
      transform: translateY(-12px) rotateX(5deg);
      box-shadow: 
        0px 25px 50px rgba(0,0,0,0.15),
        0px 10px 25px rgba(0,0,0,0.1),
        inset 0px 1px 0px rgba(255,255,255,0.9);
    }
    
    .profile-section {
      position: relative;
      margin-bottom: 30px;
    }
    
    .profile-img {
      width: 130px;
      height: 130px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid transparent;
      background: linear-gradient(45deg, #667eea, #764ba2) padding-box,
                  linear-gradient(45deg, #f093fb, #f5576c) border-box;
      position: relative;
      transition: all 0.4s ease;
      box-shadow: 0px 8px 25px rgba(0,0,0,0.15);
    }
    
    .profile-img:hover {
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0px 15px 35px rgba(0,0,0,0.2);
    }
    
    .profile-section::after {
      content: '';
      position: absolute;
      top: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 150px;
      height: 150px;
      border-radius: 50%;
      background: linear-gradient(45deg, rgba(102, 126, 234, 0.1), rgba(245, 87, 108, 0.1));
      z-index: -1;
      animation: pulse 3s ease-in-out infinite;
    }
    
    @keyframes pulse {
      0%, 100% { transform: translateX(-50%) scale(1); opacity: 0.7; }
      50% { transform: translateX(-50%) scale(1.1); opacity: 0.4; }
    }
    
    .info {
      margin: 16px 0;
      padding: 18px 20px;
      border-radius: 15px;
      font-size: 16px;
      font-weight: 500;
      color: #2c3e50;
      position: relative;
      transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
      overflow: hidden;
      cursor: pointer;
    }
    
    .info::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
      transition: all 0.3s ease;
    }
    
    .info:nth-child(2) {
      background: linear-gradient(135deg, #ff9a9e, #fecfef);
      border-left: 4px solid #ff6b8a;
    }
    
    .info:nth-child(2)::before {
      background: linear-gradient(135deg, rgba(255, 107, 138, 0.2), rgba(254, 207, 239, 0.2));
    }
    
    .info:nth-child(3) {
      background: linear-gradient(135deg, #a8edea, #fed6e3);
      border-left: 4px solid #54d5cb;
    }
    
    .info:nth-child(3)::before {
      background: linear-gradient(135deg, rgba(84, 213, 203, 0.2), rgba(254, 214, 227, 0.2));
    }
    
    .info:nth-child(4) {
      background: linear-gradient(135deg, #d299c2, #fef9d7);
      border-left: 4px solid #b368a3;
    }
    
    .info:nth-child(4)::before {
      background: linear-gradient(135deg, rgba(179, 104, 163, 0.2), rgba(254, 249, 215, 0.2));
    }
    
    .info:hover {
      transform: translateX(8px) scale(1.02);
      box-shadow: 0px 8px 25px rgba(0,0,0,0.1);
    }
    
    .info:hover::before {
      opacity: 0.8;
    }
    
    .info span {
      position: relative;
      z-index: 1;
      color: #2c3e50;
      font-weight: 600;
    }
    
    .info-label {
      position: relative;
      z-index: 1;
      opacity: 0.8;
      font-weight: 400;
    }
    
    /* Decorative elements */
    .card::after {
      content: '✨';
      position: absolute;
      top: 20px;
      right: 25px;
      font-size: 20px;
      animation: sparkle 2s ease-in-out infinite;
    }
    
    @keyframes sparkle {
      0%, 100% { transform: rotate(0deg) scale(1); opacity: 0.7; }
      50% { transform: rotate(180deg) scale(1.2); opacity: 1; }
    }
    
    /* Mobile responsiveness */
    @media (max-width: 480px) {
      .card {
        width: 340px;
        margin: 20px;
      }
      
      .profile-img {
        width: 110px;
        height: 110px;
      }
    }
  </style>
</head>
<body>

  <div class="card">
    <div class="profile-section">
      <img src="https://i.pinimg.com/1200x/f9/7d/cc/f97dcc1f4c7d2e4ceb47b57dc13060c1.jpg" alt="Profile" class="profile-img">
    </div>
    
    <div class="info">
      <span class="info-label">Nama: </span>
      <span>{{ $nama }}</span>
    </div>
    <div class="info">
      <span class="info-label">Kelas: </span>
      <span>{{ $kelas }}</span>
    </div>
    <div class="info">
      <span class="info-label">NPM: </span>
      <span>{{ $npm }}</span>
    </div>
  </div>

</body>
</html>