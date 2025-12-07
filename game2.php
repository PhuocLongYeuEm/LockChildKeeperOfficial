<!DOCTYPE html>
<html lang="vi" class="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🎮 Game Scratch - Lock Child Keeper</title>
   <link rel="icon" type="png" href="../assets/lolicon.png"/>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/styles.css">
  <style>
    main {
      padding-top: 140px;
      text-align: center;
    }
    iframe {
      border: 4px solid var(--primary);
      border-radius: 1rem;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
      margin-top: 2rem;
    }
    .back-btn {
      display: inline-block;
      margin-top: 2rem;
      padding: 0.75rem 1.5rem;
      border-radius: 0.75rem;
      background: var(--primary);
      color: white;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.3s ease;
    }
    .back-btn:hover {
      background: var(--primary-hover, #2563eb);
    }
	  
	  
 /* === ẨN MENU TRÊN ĐIỆN THOẠI === */
@media (max-width: 768px) {
  /* Ẩn menu chính */
  nav .flex.items-center.gap-8 {
    display: none !important;
  }
	  
	  
  </style>
</head>
<body>
	<?php include 'navTra.php'; ?>

  <main class="bg-background">
    <h1 class="text-3xl md:text-4xl font-bold text-primary mb-4 pt-24">🎮 Trò Chơi Tương Tác Scratch</h1>
    <p class="text-muted-foreground text-lg max-w-2xl mx-auto">
      Chơi ngay trong trình duyệt — học cách bảo vệ bản thân qua trò chơi sinh động!
    </p>

    <iframe 
      src="https://scratch.mit.edu/projects/1240211778/embed" 
      allowtransparency="true" 
      width="1455" 
      height="905" 
      frameborder="0" 
      scrolling="no" 
      allowfullscreen>
    </iframe>

    <br>
    <a href="ChonGame.php" class="shadcn-card text-foreground transition-colors btn-ol">⬅️ Quay lại chọn game</a>
  </main>
</body>
</html>
