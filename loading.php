<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Loading...</title>
  <style>
    /* Your provided CSS for the book loader (same as before) */
    .book {
      --color: #fff;
      --duration: 6.8s;
      width: 32px;
      height: 12px;
      position: relative;
      margin: 32px 0 0 0;
      zoom: 1.5;
    }
    .book .inner {
      width: 32px;
      height: 12px;
      position: relative;
      transform-origin: 2px 2px;
      transform: rotateZ(-90deg);
      animation: book var(--duration) ease infinite;
    }
    .book .inner .left,
    .book .inner .right {
      width: 60px;
      height: 4px;
      top: 0;
      border-radius: 2px;
      background: var(--color);
      position: absolute;
    }
    .book .inner .left:before,
    .book .inner .right:before {
      content: '';
      width: 48px;
      height: 4px;
      border-radius: 2px;
      background: inherit;
      position: absolute;
      top: -10px;
      left: 6px;
    }
    .book .inner .left {
      right: 28px;
      transform-origin: 58px 2px;
      transform: rotateZ(90deg);
      animation: left var(--duration) ease infinite;
    }
    .book .inner .right {
      left: 28px;
      transform-origin: 2px 2px;
      transform: rotateZ(-90deg);
      animation: right var(--duration) ease infinite;
    }
    .book .inner .middle {
      width: 32px;
      height: 12px;
      border: 4px solid var(--color);
      border-top: 0;
      border-radius: 0 0 9px 9px;
      transform: translateY(2px);
    }
    .book ul {
      margin: 0;
      padding: 0;
      list-style: none;
      position: absolute;
      left: 50%;
      top: 0;
    }
    .book ul li {
      height: 4px;
      border-radius: 2px;
      transform-origin: 100% 2px;
      width: 48px;
      right: 0;
      top: -10px;
      position: absolute;
      background: var(--color);
      transform: rotateZ(0deg) translateX(-18px);
      animation-duration: var(--duration);
      animation-timing-function: ease;
      animation-iteration-count: infinite;
    }
    <?php for ($i = 0; $i < 18; $i++): ?>
    .book ul li:nth-child(<?php echo $i + 1; ?>) {
      animation-name: page-<?php echo $i; ?>;
    }
    <?php endfor; ?>

    <?php for ($i = 0; $i < 18; $i++): ?>
    @keyframes page-<?php echo $i; ?> {
      <?php $delay = $i * 1.86; $delay_after = $i * 1.74; ?>
      <?php echo 4 + $delay; ?>% {
        transform: rotateZ(0deg) translateX(-18px);
      }
      <?php echo 13 + $delay_after; ?>%,
      <?php echo 54 + $delay; ?>% {
        transform: rotateZ(180deg) translateX(-18px);
      }
      <?php echo 63 + $delay_after; ?>% {
        transform: rotateZ(0deg) translateX(-18px);
      }
    }
    <?php endfor; ?>

    @keyframes left {
      4% {
        transform: rotateZ(90deg);
      }
      10%,
      40% {
        transform: rotateZ(0deg);
      }
      46%,
      54% {
        transform: rotateZ(90deg);
      }
      60%,
      90% {
        transform: rotateZ(0deg);
      }
      96% {
        transform: rotateZ(90deg);
      }
    }

    @keyframes right {
      4% {
        transform: rotateZ(-90deg);
      }
      10%,
      40% {
        transform: rotateZ(0deg);
      }
      46%,
      54% {
        transform: rotateZ(-90deg);
      }
      60%,
      90% {
        transform: rotateZ(0deg);
      }
      96% {
        transform: rotateZ(-90deg);
      }
    }

    @keyframes book {
      4% {
        transform: rotateZ(-90deg);
      }
      10%,
      40% {
        transform: rotateZ(0deg);
        transform-origin: 2px 2px;
      }
      40.01%,
      59.99% {
        transform-origin: 30px 2px;
      }
      46%,
      54% {
        transform: rotateZ(90deg);
      }
      60%,
      90% {
        transform: rotateZ(0deg);
        transform-origin: 2px 2px;
      }
      96% {
        transform: rotateZ(-90deg);
      }
    }

    html {
      box-sizing: border-box;
      -webkit-font-smoothing: antialiased;
    }

    *,
    *:before,
    *:after {
      box-sizing: inherit;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: #00a699;
      margin: 0; /* Reset default body margin */
    }
    .dribbble {
      position: fixed;
      display: block;
      right: 24px;
      bottom: 24px;
    }
    .dribbble img {
      display: block;
      width: 76px;
    }
  </style>
</head>
<body>
  <div class="book">
    <div class="inner">
      <div class="left"></div>
      <div class="middle"></div>
      <div class="right"></div>
    </div>
    <ul>
      <?php for ($i = 0; $i < 18; $i++): ?>
      <li></li>
      <?php endfor; ?>
    </ul>
    
  </div>

  <script>
    // Get the redirect destination from the query parameter
    const destination = new URLSearchParams(window.location.search).get('redirect');

    // Set the desired duration for the loading page to be displayed (in milliseconds)
    const loadingDuration = 2000; // Example: 3 seconds

    if (destination) {
      setTimeout(function() {
        window.location.href = destination;
      }, loadingDuration);
    } else {
      console.error("No redirect URL specified.");
    }
  </script>
</body>
</html>