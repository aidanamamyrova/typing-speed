<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Тренажёр скоропечатания</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f8; padding:40px; }
        .container { max-width:700px; margin:auto; background:#fff; padding:30px; border-radius:12px; }
        textarea { width:100%; height:120px; font-size:16px; }
        .stats { margin-top:15px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Тренажёр скоропечатания</h1>

    <p><strong>Текст для набора:</strong></p>
    <p id="text">{{ $text }}</p>

    <textarea id="input" placeholder="Начните печатать..."></textarea>

    <div class="stats">
        ⏱ Время: <span id="time">0</span> сек<br>
        ✍ Символы: <span id="chars">0</span>
    </div>
</div>

<script>
let startTime = null;
let timer = null;

const input = document.getElementById('input');
const timeEl = document.getElementById('time');
const charsEl = document.getElementById('chars');

input.addEventListener('input', () => {
    if (!startTime) {
        startTime = new Date();
        timer = setInterval(() => {
            timeEl.textContent = Math.floor((new Date() - startTime) / 1000);
        }, 1000);
    }
    charsEl.textContent = input.value.length;
});
</script>

</body>
</html>
