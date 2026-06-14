<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php'); 
    exit; 
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feed - Peneirada</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Inter:wght@400;600;700&display=swap');
        .font-soccer { font-family: 'Bangers', cursive; }
        body { font-family: 'Inter', sans-serif; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-100 pb-20 md:pb-0">

    <!-- Header Desktop/Mobile -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <a href="feed.php" class="flex items-center gap-2">
                    <div class="bg-green-600 p-1.5 rounded-lg">
                        <i class="fas fa-futbol text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-soccer text-green-700 hidden sm:block">PENEIRADA</span>
                </a>
            </div>

            <div class="flex-grow max-w-md mx-4">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" placeholder="Buscar atletas ou clubes..." 
                        class="search-input w-full pl-10 pr-4 py-2 bg-gray-100 border-none rounded-full focus:ring-2 focus:ring-green-500 transition text-sm">
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button class="text-gray-500 hover:text-green-600 transition p-2"><i class="fas fa-bell text-xl"></i></button>
                <div class="relative group" id="userProfile">
                    <img src="<?php echo htmlspecialchars($_SESSION['user_avatar'] ?? '../imagens/default_avatar.png'); ?>" 
                        class="w-10 h-10 rounded-full object-cover border-2 border-green-500 cursor-pointer"
                        onerror="this.src='../imagens/default_avatar.png'">
                    <div id="dropdownMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                        <a href="profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 font-medium">Meu Perfil</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 font-medium">Configurações</a>
                        <hr class="my-1 border-gray-100">
                        <a href="#" id="logoutLink" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-bold">Sair</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-6 grid md:grid-cols-12 gap-6">
        
        <!-- Sidebar Esquerda (Desktop) -->
        <aside class="hidden md:block md:col-span-3 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
                <img src="<?php echo htmlspecialchars($_SESSION['user_avatar'] ?? '../imagens/default_avatar.png'); ?>" 
                    class="w-20 h-20 rounded-2xl mx-auto object-cover mb-4 border-4 border-green-50"
                    onerror="this.src='../imagens/default_avatar.png'">
                <h3 class="font-bold text-gray-900"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Atleta'); ?></h3>
                <p class="text-sm text-gray-500 mb-4">@<?php echo htmlspecialchars($_SESSION['user_handle'] ?? 'atleta'); ?></p>
                <a href="profile.php" class="block w-full py-2 bg-green-50 text-green-700 rounded-xl text-sm font-bold hover:bg-green-100 transition">Ver Perfil</a>
            </div>

            <nav class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <p class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest bg-gray-50">Painel</p>
                <a href="feed.php" class="flex items-center gap-3 px-6 py-4 text-green-700 bg-green-50 border-r-4 border-green-600 font-bold">
                    <i class="fas fa-home"></i> Feed Principal
                </a>
                <a href="search.php" class="flex items-center gap-3 px-6 py-4 text-gray-600 hover:bg-gray-50 transition font-medium">
                    <i class="fas fa-users"></i> Buscar Usuários
                </a>
                <a href="profile.php" class="flex items-center gap-3 px-6 py-4 text-gray-600 hover:bg-gray-50 transition font-medium">
                    <i class="fas fa-star"></i> Minhas Conexões
                </a>
            </nav>
        </aside>

        <!-- Feed Central -->
        <section class="md:col-span-6 space-y-6">
            <!-- Criar Post -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                <form id="postForm" class="space-y-4">
                    <div class="flex gap-4">
                        <img src="<?php echo htmlspecialchars($_SESSION['user_avatar'] ?? '../imagens/default_avatar.png'); ?>" 
                            class="w-12 h-12 rounded-xl object-cover"
                            onerror="this.src='../imagens/default_avatar.png'">
                        <textarea name="text" id="text" rows="2" 
                            class="flex-grow bg-gray-50 border-none rounded-xl p-4 focus:ring-2 focus:ring-green-500 transition text-gray-700 resize-none"
                            placeholder="O que está rolando no campo?"></textarea>
                    </div>
                    
                    <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                        <label for="image" id="imageLabel" class="flex items-center gap-2 text-sm font-bold text-gray-500 hover:text-green-600 cursor-pointer transition p-2">
                            <i class="fas fa-image text-xl"></i> Adicionar Foto
                            <input type="file" name="image" id="image" accept="image/*" class="hidden">
                        </label>
                        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-green-700 shadow-lg shadow-green-200 transition">Publicar</button>
                    </div>
                </form>
            </div>

            <!-- Lista de Posts -->
            <div id="posts" class="space-y-6">
                <!-- Posts carregados via JS -->
            </div>
        </section>

        <!-- Sidebar Direita (Sugestões/Copa) -->
        <aside class="hidden lg:block lg:col-span-3 space-y-6">
            <div class="bg-gradient-to-br from-green-600 to-green-800 rounded-2xl shadow-lg p-6 text-white relative overflow-hidden">
                <div class="relative z-10">
                    <h4 class="font-soccer text-2xl mb-2">CLIMA DE COPA!</h4>
                    <p class="text-green-100 text-sm mb-4">Mantenha seu perfil atualizado para olheiros durante o mundial.</p>
                    <div class="bg-yellow-400 text-green-900 text-xs font-black px-3 py-1 rounded-full inline-block">DICA PRO</div>
                </div>
                <i class="fas fa-trophy absolute -bottom-4 -right-4 text-8xl text-white/10"></i>
            </div>
        </aside>
    </main>

    <!-- Navegação Inferior (Mobile) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center z-50">
        <a href="feed.php" class="text-green-600 flex flex-col items-center gap-1">
            <i class="fas fa-home text-xl"></i>
            <span class="text-[10px] font-bold">Início</span>
        </a>
        <a href="search.php" class="text-gray-400 flex flex-col items-center gap-1">
            <i class="fas fa-search text-xl"></i>
            <span class="text-[10px] font-bold">Busca</span>
        </a>
        <button onclick="document.getElementById('text').focus()" class="bg-green-600 text-white w-12 h-12 rounded-full shadow-lg -mt-8 border-4 border-gray-100 flex items-center justify-center">
            <i class="fas fa-plus"></i>
        </button>
        <a href="profile.php" class="text-gray-400 flex flex-col items-center gap-1">
            <i class="fas fa-user text-xl"></i>
            <span class="text-[10px] font-bold">Perfil</span>
        </a>
        <button id="mobileMenuBtn" class="text-gray-400 flex flex-col items-center gap-1">
            <i class="fas fa-bars text-xl"></i>
            <span class="text-[10px] font-bold">Menu</span>
        </button>
    </nav>

    <script>
        const LOGGED_IN_USER_ID = <?php echo json_encode($_SESSION['user_id']); ?>;
        const userProfile = document.getElementById('userProfile');
        const dropdownMenu = document.getElementById('dropdownMenu');
        const logoutLink = document.getElementById('logoutLink');
        const postForm = document.getElementById('postForm');
        const postsContainer = document.getElementById('posts');
        const imageInput = document.getElementById('image');
        const imageLabel = document.getElementById('imageLabel');

        // Dropdown Toggle
        if (userProfile) {
            userProfile.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdownMenu.classList.toggle('hidden');
            });
        }
        document.addEventListener('click', () => dropdownMenu.classList.add('hidden'));

        // Feedback Imagem
        imageInput.addEventListener('change', function() {
            if (this.files && this.files.length > 0) {
                imageLabel.innerHTML = '<i class="fas fa-check-circle text-green-500"></i> Pronto!';
                imageLabel.classList.add('text-green-600');
            } else {
                imageLabel.innerHTML = '<i class="fas fa-image"></i> Adicionar Foto';
                imageLabel.classList.remove('text-green-600');
            }
        });

        function escapeHtml(text) { 
            if (!text) return ''; 
            return text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); 
        }

        async function toggleFriend(btn, amigoId, isAdding) {
            btn.disabled = true;
            const action = isAdding ? 'add_friend' : 'remove_friend';
            const fd = new FormData();
            fd.append('amigo_id', amigoId);
            try {
                const res = await fetch(`api.php?action=${action}`, { method: 'POST', body: fd });
                const j = await res.json();
                if (j.status === 'ok') loadFeed(); 
                else btn.disabled = false;
            } catch (error) { btn.disabled = false; }
        }

        async function loadFeed() {
            if (!postsContainer) return;
            try {
                const res = await fetch('api.php?action=list_posts');
                const j = await res.json();
                postsContainer.innerHTML = '';

                if (j.status === 'ok' && Array.isArray(j.posts)) {
                    j.posts.forEach(function(p) {
                        const div = document.createElement('div');
                        div.className = 'bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden';
                        
                        const isFriend = p.is_friend > 0;
                        const isMyPost = p.user_id === LOGGED_IN_USER_ID;
                        const isLiked = p.user_liked > 0;
                        
                        let friendBtn = '';
                        if (!isMyPost) {
                            friendBtn = isFriend 
                                ? `<button onclick="toggleFriend(this, ${p.user_id}, false)" class="text-xs font-bold text-red-500 hover:bg-red-50 px-3 py-1 rounded-full border border-red-100 transition">Remover</button>`
                                : `<button onclick="toggleFriend(this, ${p.user_id}, true)" class="text-xs font-bold text-green-600 hover:bg-green-50 px-3 py-1 rounded-full border border-green-100 transition">Conectar</button>`;
                        }

                        div.innerHTML = `
                            <div class="p-4 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img src="${p.avatar}" class="w-10 h-10 rounded-xl object-cover border border-gray-100" onerror="this.src='../imagens/default_avatar.png'">
                                    <div>
                                        <h4 class="font-bold text-sm text-gray-900">${escapeHtml(p.nome)}</h4>
                                        <p class="text-[10px] text-gray-400 font-medium uppercase tracking-tighter">Atleta em Destaque</p>
                                    </div>
                                </div>
                                ${friendBtn}
                            </div>
                            <div class="px-4 pb-3">
                                <p class="text-gray-700 text-sm leading-relaxed">${escapeHtml(p.content)}</p>
                            </div>
                            ${p.image ? `<div class="bg-gray-50"><img src="${p.image}" class="w-full h-auto max-h-[500px] object-contain"></div>` : ''}
                            <div class="p-4 flex items-center gap-6 border-t border-gray-50">
                                <button class="flex items-center gap-2 text-sm ${isLiked ? 'text-red-500' : 'text-gray-400'} font-bold transition hover:scale-110">
                                    <i class="${isLiked ? 'fas' : 'far'} fa-heart text-lg"></i> ${p.like_count || 0}
                                </button>
                                <button class="flex items-center gap-2 text-sm text-gray-400 font-bold transition hover:text-blue-500">
                                    <i class="far fa-comment text-lg"></i> Comentar
                                </button>
                            </div>
                        `;
                        postsContainer.appendChild(div);
                    });
                } else {
                    postsContainer.innerHTML = '<div class="text-center py-10 text-gray-400 font-medium">Nenhum post no momento.</div>';
                }
            } catch (error) { console.error(error); }
        }

        // Postar
        postForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const fd = new FormData(this);
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner animate-spin"></i>';

            try {
                const res = await fetch('api.php?action=create_post', { method: 'POST', body: fd });
                const j = await res.json();
                if (j.status === 'ok') {
                    this.reset();
                    imageLabel.innerHTML = '<i class="fas fa-image"></i> Adicionar Foto';
                    loadFeed();
                } else { alert(j.msg); }
            } catch (error) { alert('Erro de conexão'); }
            btn.disabled = false;
            btn.innerHTML = 'Publicar';
        });

        if (logoutLink) {
            logoutLink.addEventListener('click', async (e) => {
                e.preventDefault();
                await fetch('api.php?action=logout');
                location.href = 'index.php';
            });
        }

        // Busca
        const searchInput = document.querySelector('.search-input');
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && searchInput.value.trim()) {
                location.href = `search.php?q=${encodeURIComponent(searchInput.value.trim())}`;
            }
        });

        loadFeed();
    </script>
<?php include "vlibras.php"; ?>
</body>
</html>
