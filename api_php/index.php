<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#009739">
  <script>
    if ("serviceWorker" in navigator) {
      window.addEventListener("load", () => {
        navigator.serviceWorker.register("sw.js");
      });
    }
  </script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Peneirada - Seu Olheiro Digital na Copa</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Inter:wght@400;700&display=swap');
    .font-soccer { font-family: 'Bangers', cursive; letter-spacing: 0.05em; }
    .bg-copa {
      background: linear-gradient(135deg, #009739 0%, #009739 40%, #FEDD00 40%, #FEDD00 60%, #012169 60%, #012169 100%);
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
    }
    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    .hero-pattern {
      background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
      background-color: #009739;
    }
  </style>
</head>
<body class="bg-gray-50 font-['Inter'] min-h-screen flex flex-col">
  
  <!-- Header Moderno -->
  <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="flex items-center gap-2">
          <div class="bg-yellow-400 p-2 rounded-lg shadow-sm">
            <i class="fas fa-futbol text-green-700 text-xl animate-bounce"></i>
          </div>
          <span class="text-2xl font-soccer text-green-700">PENEIRADA</span>
        </div>
        <nav class="hidden md:flex space-x-8">
          <a href="sobre.php" class="text-gray-600 hover:text-green-600 font-medium transition">Sobre</a>
          <?php if(!empty($_SESSION['user_id'])): ?>
            <a href="feed.php" class="text-gray-600 hover:text-green-600 font-medium transition">Feed</a>
            <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold hover:bg-red-600 transition shadow-lg">Sair</a>
          <?php else: ?>
            <a href="login.php" class="text-gray-600 hover:text-green-600 font-medium transition">Entrar</a>
            <a href="cadastro.php" class="bg-green-600 text-white px-6 py-2 rounded-full text-sm font-bold hover:bg-green-700 transition shadow-lg">Cadastrar</a>
          <?php endif; ?>
        </nav>
        <!-- Mobile Menu Button -->
        <div class="md:hidden flex items-center">
          <button class="text-gray-600 focus:outline-none">
            <i class="fas fa-bars text-2xl"></i>
          </button>
        </div>
      </div>
    </div>
  </header>

  <main class="flex-grow">
    <!-- Hero Section com Tema Copa -->
    <section class="relative py-20 overflow-hidden hero-pattern text-white">
      <div class="absolute inset-0 bg-black/30"></div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid md:grid-cols-2 gap-12 items-center">
          <div class="text-center md:text-left">
            <div class="inline-block bg-yellow-400 text-green-900 px-4 py-1 rounded-full text-sm font-black mb-6 animate-pulse">
              EDICÃO ESPECIAL COPA 2026
            </div>
            <h1 class="text-5xl md:text-7xl font-soccer mb-6 leading-tight drop-shadow-lg">
              O CAMINHO PARA O <span class="text-yellow-400 underline decoration-wavy">ESTRELATO</span> COMEÇA AQUI!
            </h1>
            <p class="text-xl mb-8 text-gray-100 max-w-xl">
              Conectamos talentos às maiores peneiras do Brasil. Mostre seu futebol para olheiros e clubes de todo o país na maior rede social de atletas.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
              <a href="cadastro.php" class="bg-yellow-400 text-green-900 px-8 py-4 rounded-xl font-black text-lg hover:bg-yellow-300 transform hover:scale-105 transition shadow-2xl flex items-center justify-center gap-2">
                <i class="fas fa-user-plus"></i> CRIAR MEU PERFIL
              </a>
              <a href="login.php" class="bg-white/20 backdrop-blur-md text-white border-2 border-white/50 px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/30 transition flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i> JÁ TENHO CONTA
              </a>
            </div>
          </div>
          <div class="hidden md:block relative">
            <div class="absolute -top-10 -left-10 w-64 h-64 bg-yellow-400/20 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-10 -right-10 w-64 h-64 bg-blue-600/20 rounded-full blur-3xl"></div>
            <img src="../imagens/logo.png" alt="Logo Peneirada" class="relative z-10 w-full max-w-md mx-auto drop-shadow-[0_35px_35px_rgba(0,0,0,0.5)] transform -rotate-6 hover:rotate-0 transition duration-500" onerror="this.src='https://cdn-icons-png.flaticon.com/512/33/33736.png';">
          </div>
        </div>
      </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
          <div>
            <div class="text-4xl font-soccer text-green-600">+10k</div>
            <div class="text-gray-500 font-medium">Atletas</div>
          </div>
          <div>
            <div class="text-4xl font-soccer text-green-600">+50</div>
            <div class="text-gray-500 font-medium">Clubes</div>
          </div>
          <div>
            <div class="text-4xl font-soccer text-green-600">+200</div>
            <div class="text-gray-500 font-medium">Olheiros</div>
          </div>
          <div>
            <div class="text-4xl font-soccer text-green-600">100%</div>
            <div class="text-gray-500 font-medium">Digital</div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="bg-gray-900 text-gray-400 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <div class="flex items-center justify-center gap-2 mb-6">
        <i class="fas fa-futbol text-green-500 text-2xl"></i>
        <span class="text-2xl font-soccer text-white">PENEIRADA FC</span>
      </div>
      <p class="mb-6">© 2025-2026 Peneirada - O futuro do futebol brasileiro.</p>
      <div class="flex justify-center gap-6">
        <a href="#" class="hover:text-white transition"><i class="fab fa-instagram text-xl"></i></a>
        <a href="#" class="hover:text-white transition"><i class="fab fa-facebook text-xl"></i></a>
        <a href="#" class="hover:text-white transition"><i class="fab fa-twitter text-xl"></i></a>
      </div>
    </div>
  </footer>

<?php include "vlibras.php"; ?>
</body>
</html>
