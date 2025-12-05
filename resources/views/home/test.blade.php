<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TTS Français</title>
</head>
<body>

<h2>🔊 النطق بالفرنسية</h2>

<input type="text" id="text" placeholder="Écris une phrase..." style="width:300px; padding:8px;">
<button onclick="speak()" style="padding:8px 15px;">Parler 🇫🇷</button>

<script>
    function speak() {
        let msg = new SpeechSynthesisUtterance();
        msg.text = document.getElementById("text").value;

        // اختيار صوت فرنسي
        const voices = speechSynthesis.getVoices();
        msg.voice = voices.find(v => v.lang === "fr-FR") || voices[0];

        msg.rate = 1;   // السرعة
        msg.pitch = 1;  // الحدة

        speechSynthesis.speak(msg);
    }

    // تحميل الأصوات
    window.speechSynthesis.onvoiceschanged = () => {};
</script>

</body>
</html>
