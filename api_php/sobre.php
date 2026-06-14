<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sobre - Peneirada</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Inter:wght@400;700&display=swap');
        .font-soccer { font-family: 'Bangers', cursive; }
    </style>
</head>
<body class="bg-gray-50 font-['Inter'] min-h-screen flex flex-col">
    
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2">
                <div class="bg-green-600 p-1.5 rounded-lg">
                    <i class="fas fa-futbol text-white text-lg"></i>
                </div>
                <span class="text-xl font-soccer text-green-700">PENEIRADA</span>
            </a>
            <a href="index.php" class="text-sm font-bold text-gray-600 hover:text-green-600 transition flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> VOLTAR
            </a>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center p-4 py-12">
        <div class="max-w-2xl w-full bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <div class="bg-green-600 p-8 text-white text-center relative overflow-hidden">
                <div class="relative z-10">
                    <h1 class="text-4xl font-soccer mb-2 tracking-wider">NOSSA MISSÃO</h1>
                    <p class="text-green-100 font-medium">Democratizando o futebol brasileiro.</p>
                </div>
                <i class="fas fa-bullseye absolute -bottom-4 -right-4 text-8xl text-white/10"></i>
            </div>
            
            <div class="p-8 md:p-12 space-y-8">
                <div class="flex gap-6 items-start">
                    <div class="bg-yellow-100 p-4 rounded-2xl text-yellow-600 shrink-0">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Conectando Talentos</h3>
                        <p class="text-gray-600 leading-relaxed">
                            O Peneirada é uma plataforma web desenvolvida para conectar jovens atletas (a partir de 16 anos) diretamente com olheiros e clubes profissionais.
                        </p>
                    </div>
                </div>

                <div class="flex gap-6 items-start">
                    <div class="bg-blue-100 p-4 rounded-2xl text-blue-600 shrink-0">
                        <i class="fas fa-globe-americas text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Visibilidade Nacional</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Nossa ideia é democratizar o acesso às peneiras e avaliações, oferecendo visibilidade para talentos de todas as regiões do Brasil, independente da distância dos grandes centros.
                        </p>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                    <p class="text-center text-gray-500 text-sm font-medium">
                        "Onde houver uma bola e um sonho, o Peneirada estará lá para abrir as portas."
                    </p>
                </div>

                <div class="pt-4">
                    <a href="cadastro.php" class="block w-full bg-green-600 text-white text-center font-black py-4 rounded-xl shadow-lg hover:bg-green-700 transform hover:scale-[1.02] transition">
                        QUERO FAZER PARTE DO TIME
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer class="py-8 text-center text-gray-400 text-sm">
        © 2025 Peneirada FC - O seu olheiro digital.
    </footer>

<?php include "vlibras.php"; ?>
</body>
</html>
