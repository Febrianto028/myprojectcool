<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home | Febrianto.Dev</title>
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
        <a href="home.html" class="text-purple-400 font-semibold">Home</a>
        <a href="about.html" class="text-gray-300 hover:text-purple-400 transition">About</a>
        <a href="skills.html" class="text-gray-300 hover:text-purple-400 transition">Skills</a>
      </div>
    </nav>
  </header>

  <section id="home" class="h-screen flex flex-col justify-center items-center text-center px-6 relative z-10">
    <h2 class="text-5xl sm:text-6xl font-extrabold text-purple-400 mb-4 animate-pulse drop-shadow-lg">Hello, I'm Febrianto</h2>
    <p class="text-lg sm:text-2xl text-gray-300 max-w-2xl mb-8 leading-relaxed">
      A <span class="text-purple-300 font-semibold">Software Engineering Student</span> and 
      <span class="text-purple-300 font-semibold">KSR PMI Volunteer</span> passionate about technology, teamwork, and humanitarian service.
    </p>
    <div class="flex gap-4">
      <a href="about.html" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-full font-semibold transition">About Me</a>
      <a href="skills.html" class="border border-purple-400 text-purple-300 hover:bg-purple-500/20 px-6 py-3 rounded-full font-semibold transition">My Skills</a>
    </div>
  </section>

  <footer class="text-center py-6 text-gray-400 text-sm bg-[#050011]/90 border-t border-purple-500/10">
    © 2025 Febrianto | Software Engineering Student & KSR PMI Volunteer
  </footer>
</body>
</html>
      