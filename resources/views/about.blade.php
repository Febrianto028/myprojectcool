<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About | Febrianto.Dev</title>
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
        <a href="about.html" class="text-purple-400 font-semibold">About</a>
        <a href="skills.html" class="text-gray-300 hover:text-purple-400 transition">Skills</a>
      </div>
    </nav>
  </header>

  <section id="about" class="py-28 bg-[#1a0033]/60 px-6 text-center backdrop-blur-lg relative z-10">
    <h2 class="text-4xl font-bold text-purple-400 mb-8">About Me</h2>
    <div class="max-w-4xl mx-auto text-gray-300 text-lg leading-relaxed space-y-4">
      <p>
        Hello! My name is <span class="text-purple-300 font-semibold">Febrianto</span>, an undergraduate student majoring in
        <span class="text-purple-300 font-semibold">Electrical Engineering with a concentration in Software Engineering</span> at
        <span class="text-purple-300 font-semibold">Universitas Negeri Makassar (UNM)</span>.
      </p>
      <p>
        I’m deeply passionate about exploring how software can be used to solve real-world problems. My interests span across web development, user experience, and digital innovation — creating impactful solutions that not only work but also connect with people.
      </p>
      <p>
        Beyond academics, I proudly serve as a member of <span class="text-purple-300 font-semibold">KSR PMI Unit UNM</span>, where I’ve learned invaluable lessons about leadership, empathy, teamwork, and resilience. From organizing social missions to providing first aid and emergency response, I’ve discovered how technology and humanity can complement each other in meaningful ways.
      </p>
      <p>
        My goal is to merge my passion for software development and humanitarian work — to build systems that empower communities and make a difference. For me, every line of code should serve a purpose, and every project should leave a positive impact.
      </p>
    </div>
  </section>

  <footer class="text-center py-6 text-gray-400 text-sm bg-[#050011]/90 border-t border-purple-500/10">
    © 2025 Febrianto | Software Engineering Student & KSR PMI Volunteer
  </footer>
</body>
</html>
