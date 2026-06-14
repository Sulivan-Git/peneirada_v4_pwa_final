<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastro - Peneirada</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Inter:wght@400;700&display=swap');
    .font-soccer { font-family: 'Bangers', cursive; }
  </style>
</head>
<body class="bg-[#4CD5C5] font-['Inter'] min-h-screen flex flex-col items-center justify-center p-4">

  <div class="w-full max-w-2xl">
    <!-- Logo -->
    <div class="text-center mb-8">
      <a href="index.php" class="inline-block">
        <div class="bg-white p-3 rounded-2xl shadow-xl transform rotate-3 hover:rotate-0 transition">
          <img src="../imagens/logo.png" alt="Logo Peneirada" class="h-16 mx-auto" onerror="this.src='https://cdn-icons-png.flaticon.com/512/33/33736.png';">
        </div>
      </a>
      <h1 class="text-3xl font-soccer text-white mt-4 drop-shadow-md">CADASTRO DE ATLETA</h1>
    </div>

    <!-- Card de Cadastro -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
      <div class="bg-green-600 p-6 text-white text-center">
        <h2 class="text-2xl font-bold">Crie seu perfil!</h2>
        <p class="text-green-100 opacity-90">Sua jornada rumo ao profissionalismo começa aqui.</p>
      </div>
      
      <form id="registerForm" class="p-8 grid md:grid-cols-2 gap-6">
        <div class="space-y-4">
          <div>
            <label for="name" class="block text-sm font-bold text-gray-700 mb-1">Nome Completo</label>
            <input type="text" id="name" name="name" required 
              class="w-full px-4 py-3 border-2 border-gray-100 rounded-xl focus:border-green-500 focus:outline-none transition"
              placeholder="Ex: Neymar Jr">
          </div>

          <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-1">E-mail</label>
            <input type="email" id="email" name="email" required 
              class="w-full px-4 py-3 border-2 border-gray-100 rounded-xl focus:border-green-500 focus:outline-none transition"
              placeholder="seu@email.com">
          </div>

          <div>
            <label for="password" class="block text-sm font-bold text-gray-700 mb-1">Senha</label>
            <input type="password" id="password" name="password" required 
              class="w-full px-4 py-3 border-2 border-gray-100 rounded-xl focus:border-green-500 focus:outline-none transition"
              placeholder="••••••••">
          </div>
        </div>

        <div class="space-y-4">
          <div>
            <label for="nascimento" class="block text-sm font-bold text-gray-700 mb-1">Data de Nascimento</label>
            <input type="date" id="nascimento" name="nascimento" required 
              class="w-full px-4 py-3 border-2 border-gray-100 rounded-xl focus:border-green-500 focus:outline-none transition">
          </div>

          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Foto de Perfil</label>
            <div class="flex items-center justify-center w-full">
              <label class="flex flex-col w-full h-32 border-2 border-dashed border-gray-200 rounded-xl hover:bg-gray-50 hover:border-green-500 transition cursor-pointer">
                <div class="flex flex-col items-center justify-center pt-7">
                  <i class="fas fa-cloud-upload-alt text-2xl text-gray-400"></i>
                  <p class="pt-1 text-sm tracking-wider text-gray-400" id="fileName">Clique para enviar</p>
                </div>
                <input type="file" id="avatar" name="avatar" class="hidden" accept="image/*" onchange="document.getElementById('fileName').innerText = this.files[0].name">
              </label>
            </div>
          </div>
        </div>

        <div class="md:col-span-2 mt-4">
          <button type="submit" 
            class="w-full bg-green-600 text-white font-black py-4 rounded-xl shadow-lg hover:bg-green-700 transform hover:scale-[1.02] transition flex items-center justify-center gap-2">
            CONVOCAR PARA O TIME <i class="fas fa-check-circle"></i>
          </button>
          <p class="text-center text-xs text-gray-400 mt-4">Ao se cadastrar, você concorda que tem pelo menos 16 anos.</p>
        </div>
      </form>

      <div class="p-6 bg-gray-50 border-t border-gray-100 text-center">
        <p class="text-gray-600">Já faz parte do time? 
          <a href="login.php" class="text-green-600 font-bold hover:underline">Faça login</a>
        </p>
      </div>
    </div>
  </div>

  <script>
  document.getElementById('registerForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const fd = new FormData(this);
    const btn = this.querySelector('button[type="submit"]');
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner animate-spin"></i> CADASTRANDO...';

    try {
      const res = await fetch('api.php?action=register', {
        method: 'POST',
        body: fd
      });
      const j = await res.json();
      
      alert(j.msg);
      if(j.status === 'ok') {
        location.href='login.php';
      } else {
        btn.disabled = false;
        btn.innerHTML = 'CONVOCAR PARA O TIME <i class="fas fa-check-circle"></i>';
      }
    } catch (error) {
      alert('Erro ao conectar com o servidor.');
      btn.disabled = false;
      btn.innerHTML = 'CONVOCAR PARA O TIME <i class="fas fa-check-circle"></i>';
    }
  });
  </script>
<?php include "vlibras.php"; ?>
</body>
</html>
