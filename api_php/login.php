<?php 
session_start(); 
if(!empty($_SESSION['user_id'])) header('Location: feed.php'); 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Peneirada</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Inter:wght@400;700&display=swap');
    .font-soccer { font-family: 'Bangers', cursive; }
  </style>
</head>
<body class="bg-[#4CD5C5] font-['Inter'] min-h-screen flex flex-col items-center justify-center p-4">

  <div class="w-full max-w-md">
    <!-- Logo -->
    <div class="text-center mb-8">
      <a href="index.php" class="inline-block">
        <div class="bg-white p-4 rounded-2xl shadow-xl transform -rotate-3 hover:rotate-0 transition">
          <img src="../imagens/logo.png" alt="Logo Peneirada" class="h-24 mx-auto" onerror="this.src='https://cdn-icons-png.flaticon.com/512/33/33736.png';">
        </div>
      </a>
      <h1 class="text-3xl font-soccer text-white mt-4 drop-shadow-md">PENEIRADA FC</h1>
    </div>

    <!-- Card de Login -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
      <div class="bg-green-600 p-6 text-white text-center">
        <h2 class="text-2xl font-bold">Seja bem-vindo!</h2>
        <p class="text-green-100 opacity-90">Entre e mostre seu talento para o mundo.</p>
      </div>
      
      <form id="loginForm" class="p-8 space-y-6">
        <div>
          <label for="email" class="block text-sm font-bold text-gray-700 mb-2">E-mail</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
              <i class="fas fa-envelope"></i>
            </span>
            <input type="email" id="email" required 
              class="w-full pl-10 pr-4 py-3 border-2 border-gray-100 rounded-xl focus:border-green-500 focus:outline-none transition"
              placeholder="seu@email.com">
          </div>
        </div>

        <div>
          <label for="password" class="block text-sm font-bold text-gray-700 mb-2">Senha</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
              <i class="fas fa-lock"></i>
            </span>
            <input type="password" id="password" required 
              class="w-full pl-10 pr-4 py-3 border-2 border-gray-100 rounded-xl focus:border-green-500 focus:outline-none transition"
              placeholder="••••••••">
          </div>
        </div>

        <button type="submit" id="botaoLogin"
          class="w-full bg-green-600 text-white font-black py-4 rounded-xl shadow-lg hover:bg-green-700 transform hover:scale-[1.02] transition flex items-center justify-center gap-2">
          ENTRAR NO CAMPO <i class="fas fa-arrow-right"></i>
        </button>
      </form>

      <div class="p-6 bg-gray-50 border-t border-gray-100 text-center">
        <p class="text-gray-600">Ainda não tem conta? 
          <a href="cadastro.php" class="text-green-600 font-bold hover:underline">Cadastre-se agora</a>
        </p>
      </div>
    </div>

    <p class="text-center text-white/80 mt-8 text-sm">© 2025 Peneirada FC - Versão Copa 2026</p>
  </div>

  <script src="main.js"></script>
  <script>
  document.getElementById('loginForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const btn = document.getElementById('botaoLogin');
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner animate-spin"></i> ENTRANDO...';

    try {
      const res = await fetch('api.php?action=login', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({email,password})
      });
      const j = await res.json();
      
      if(j.status === 'ok') {
        location.href='feed.php';
      } else {
        alert(j.msg);
        btn.disabled = false;
        btn.innerHTML = 'ENTRAR NO CAMPO <i class="fas fa-arrow-right"></i>';
      }
    } catch (error) {
      alert('Erro ao conectar com o servidor.');
      btn.disabled = false;
      btn.innerHTML = 'ENTRAR NO CAMPO <i class="fas fa-arrow-right"></i>';
    }
  });
  </script>
<?php include "vlibras.php"; ?>
</body>
</html>
