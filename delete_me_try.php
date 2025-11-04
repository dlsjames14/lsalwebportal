<?php
$a = "facebook";
$b = "discord";
$c = "instagram";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>facebook's dad</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      height: 100vh;
      margin: 0;
      background: url('Gigachad.png') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: space-between; /* pushes left & right sides apart */
      align-items: flex-start;
      padding: 50px;
    }

    .facebook, .insta {
      display: flex;
      flex-direction: column;
      gap: 30px;
    }

    button {
      font-size: 60px;
      color: white;
      border: none;
      border-radius: 50px;
      padding: 40px 80px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 20px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
      transition: transform 0.2s ease;
    }

    button:hover {
      transform: scale(1.05);
      background-color: #9aaaabff;
    }

    .facebook-btn {
      background-color: #1877f2;
    }

    .discord-btn {
      background-color: #1e1f35ff;
    }

    .insta-btn {
      background-color: #E1306C;
    }

  </style>
</head>
<body>
  <div class="facebook">
    <a href="https://www.facebook.com/" target="_blank">
      <button class="facebook-btn">
        <i class="fa-brands fa-facebook"></i> <?php echo $a; ?>
      </button>
    </a>
    <a href="https://discord.com/">
      <button class="discord-btn">
        <i class="fa-brands fa-discord"></i> <?php echo $b; ?>
      </button>
    </a>
  </div>

  <div class="insta">
    <a href="https://www.instagram.com/">
      <button class="insta-btn">
        <i class="fa-brands fa-instagram"></i> <?php echo $c; ?>
      </button>
    </a>
  </div>
</body>
</html>
