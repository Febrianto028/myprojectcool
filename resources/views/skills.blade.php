<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Skills | Febrianto.Dev</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: radial-gradient(circle at 20% 20%, #2b004f, #10002b, #0a001a);
      color: white;
      overflow-x: hidden;
      position: relative;
      min-height: 100vh;
    }
    .stars, .stars2, .stars3 {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0; left: 0;
      background-repeat: repeat;
      background-size: contain;
      animation: animStar 100s linear infinite;
      z-index: 0;
    }
    .stars { background-image: url('https://www.transparenttextures.com/patterns/stardust.png'); opacity: 0.6; }
    .stars2 { background-image: url('https://www.transparenttextures.com/patterns/stardust.png'); animation-duration: 160s; opacity: 0.4; }
    .stars3 { background-image: url('https://www.transparenttextures.com/patterns/stardust.png'); animation-duration: 220s; opacity: 0.2; }
    @keyframes animStar { from {background-position: 0 0;} to {background-position: 10000px 10000px;} }
  </style>
</head>

<body>
  <div class="stars"></div><div class="stars2"></div><div class="stars3"></div>

  <header class="fixed inset-x-0 top-0 z-50 bg-[#0d0228]/60 backdrop-blur-md border-b border-purple-500/20">
    <nav class="flex items-center justify-between p-5 lg:px-12">
      <h1 class="text-2xl font-bold text-purple-400 tracking-wider">Febrianto<span class="text-white">.Dev</span></h1>
      <div class="hidden lg:flex space-x-8">
        <a href="home.html" class="text-gray-300 hover:text-purple-400 transition">Home</a>
        <a href="about.html" class="text-gray-300 hover:text-purple-400 transition">About</a>
        <a href="skills.html" class="text-purple-400 font-semibold">Skills</a>
      </div>
    </nav>
  </header>

  <section id="skills" class="py-28 px-6 bg-[#100020]/70 text-center relative z-10">
    <h2 class="text-4xl font-bold text-purple-400 mb-12">My Skills</h2>
    <p class="text-gray-400 mb-12 max-w-2xl mx-auto">
      My skill set combines technical ability with humanitarian values — balancing logic, creativity, and compassion.
    </p>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-8 max-w-5xl mx-auto">
      <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl hover:scale-105 transition shadow-lg">
        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" class="w-12 mx-auto mb-4" />
        <p>HTML5</p>
      </div>
      <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl hover:scale-105 transition shadow-lg">
        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg" class="w-12 mx-auto mb-4" />
        <p>CSS3</p>
      </div>
      <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl hover:scale-105 transition shadow-lg">
        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" class="w-12 mx-auto mb-4" />
        <p>JavaScript</p>
      </div>
      <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl hover:scale-105 transition shadow-lg">
        <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png" class="w-12 mx-auto mb-4" />
        <p>Leadership & Teamwork</p>
      </div>
      <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl hover:scale-105 transition shadow-lg">
        <img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" class="w-12 mx-auto mb-4" />
        <p>Communication & Empathy</p>
      </div>
      <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl hover:scale-105 transition shadow-lg">
        <img src="https://cdn-icons-png.flaticon.com/512/3239/3239953.png" class="w-12 mx-auto mb-4" />
        <p>Emergency Response</p>
      </div>
      <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl hover:scale-105 transition shadow-lg">
        <img src="https://cdn-icons-png.flaticon.com/512/893/893292.png" class="w-12 mx-auto mb-4" />
        <p>Public Speaking</p>
      </div>
      <div class="bg-white/10 backdrop-blur-md p-6 rounded-2xl hover:scale-105 transition shadow-lg">
        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png" class="w-12 mx-auto mb-4" />
        <p>Discipline & Responsibility</p>
      </div>
    </div>
  </section>

  <footer class="text-center py-6 text-gray-400 text-sm bg-[#050011]/90 border-t border-purple-500/10">
    © 2025 Febrianto | Software Engineering Student & KSR PMI Volunteer
  </footer>
</body>
</html>
