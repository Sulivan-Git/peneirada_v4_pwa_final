<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userAvatar = $_SESSION['user_avatar'] ?? '../imagens/default_avatar.png';
if (strpos($userAvatar, '../') === false && strpos($userAvatar, 'http') === false) {
    $userAvatar = '../' . $userAvatar;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busca de Atletas - Peneirada</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Inter:wght@400;600;700&display=swap');
        .font-soccer { font-family: 'Bangers', cursive; }
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 pb-20 md:pb-0">

    <!-- Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="feed.php" class="flex items-center gap-2">
                <div class="bg-green-600 p-1.5 rounded-lg">
                    <i class="fas fa-futbol text-white text-lg"></i>
                </div>
                <span class="text-xl font-soccer text-green-700 hidden sm:block">PENEIRADA</span>
            </a>
            
            <div class="flex-grow max-w-md mx-4">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" id="topSearchInput" placeholder="Buscar atletas..." 
                        class="w-full pl-10 pr-4 py-2 bg-gray-100 border-none rounded-full focus:ring-2 focus:ring-green-500 transition text-sm">
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="feed.php" class="text-gray-500 hover:text-green-600 transition"><i class="fas fa-home text-xl"></i></a>
                <img src="<?php echo htmlspecialchars($userAvatar); ?>" class="w-8 h-8 rounded-full object-cover border border-green-500" onerror="this.src='../imagens/default_avatar.png'">
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto py-6 px-4">
        <div class="mb-8">
            <h1 class="text-2xl font-black text-gray-900 flex items-center gap-3">
                <i class="fas fa-search text-green-600"></i> RESULTADOS DA BUSCA
            </h1>
            <p class="text-gray-500 text-sm mt-1" id="searchMeta">Encontre novos talentos para sua rede.</p>
        </div>

        <div id="searchResults" class="grid gap-4">
            <!-- Cards via JS -->
            <div class="text-center py-20">
                <i class="fas fa-circle-notch animate-spin text-3xl text-green-600 mb-4"></i>
                <p class="text-gray-500 font-medium">Buscando no campo...</p>
            </div>
        </div>
    </main>

    <!-- Navegação Mobile -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center z-50">
        <a href="feed.php" class="text-gray-400 flex flex-col items-center gap-1">
            <i class="fas fa-home text-xl"></i>
            <span class="text-[10px] font-bold">Início</span>
        </a>
        <a href="search.php" class="text-green-600 flex flex-col items-center gap-1">
            <i class="fas fa-search text-xl"></i>
            <span class="text-[10px] font-bold">Busca</span>
        </a>
        <a href="profile.php" class="text-gray-400 flex flex-col items-center gap-1">
            <i class="fas fa-user text-xl"></i>
            <span class="text-[10px] font-bold">Perfil</span>
        </a>
    </nav>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const searchTerm = urlParams.get('q');
        const resultsContainer = document.getElementById('searchResults');
        const topSearchInput = document.getElementById('topSearchInput');

        if (searchTerm) topSearchInput.value = searchTerm;

        topSearchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && topSearchInput.value.trim()) {
                window.location.href = `search.php?q=${encodeURIComponent(topSearchInput.value.trim())}`;
            }
        });

        async function performSearch() {
            if (!searchTerm) {
                resultsContainer.innerHTML = `
                    <div class="bg-white rounded-3xl p-12 text-center border border-dashed border-gray-200">
                        <i class="fas fa-search text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500 font-bold">Digite um nome acima para começar a busca.</p>
                    </div>
                `;
                return;
            }

            const fd = new FormData();
            fd.append('term', searchTerm);

            try {
                const res = await fetch('api.php?action=search_users', { method: 'POST', body: fd });
                const j = await res.json();

                if (j.status === 'ok') {
                    if (j.users.length === 0) {
                        resultsContainer.innerHTML = `
                            <div class="bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-sm">
                                <p class="text-gray-500 font-bold">Nenhum atleta encontrado com este nome.</p>
                            </div>
                        `;
                        return;
                    }

                    resultsContainer.innerHTML = j.users.map(u => {
                        const isFriend = u.is_friend > 0;
                        return `
                            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between hover:border-green-200 transition">
                                <a href="profile.php?id=${u.id}" class="flex items-center gap-4 flex-grow">
                                    <img src="${u.avatar}" class="w-14 h-14 rounded-xl object-cover border border-gray-100" onerror="this.src='../imagens/default_avatar.png'">
                                    <div>
                                        <h3 class="font-bold text-gray-900">${u.nome}</h3>
                                        <p class="text-xs text-green-600 font-bold flex items-center gap-1">
                                            <i class="fas fa-map-marker-alt"></i> ${u.localizacao || 'Brasil'}
                                        </p>
                                    </div>
                                </a>
                                <button onclick="toggleFriend(this, ${u.id}, ${!isFriend})" 
                                    class="px-4 py-2 rounded-xl text-xs font-black transition ${isFriend ? 'bg-red-50 text-red-500 border border-red-100' : 'bg-green-600 text-white shadow-lg shadow-green-100'}">
                                    ${isFriend ? 'REMOVER' : 'CONECTAR'}
                                </button>
                            </div>
                        `;
                    }).join('');
                }
            } catch (error) {
                resultsContainer.innerHTML = '<p class="text-center text-red-500 font-bold">Erro ao conectar com o servidor.</p>';
            }
        }

        async function toggleFriend(btn, amigoId, isAdding) {
            btn.disabled = true;
            const action = isAdding ? 'add_friend' : 'remove_friend';
            const fd = new FormData();
            fd.append('amigo_id', amigoId);

            try {
                const res = await fetch(`api.php?action=${action}`, { method: 'POST', body: fd });
                const j = await res.json();
                if (j.status === 'ok') {
                    const newIsAdding = !isAdding;
                    btn.className = `px-4 py-2 rounded-xl text-xs font-black transition ${!isAdding ? 'bg-green-600 text-white shadow-lg shadow-green-100' : 'bg-red-50 text-red-500 border border-red-100'}`;
                    btn.innerHTML = !isAdding ? 'CONECTAR' : 'REMOVER';
                    btn.onclick = () => toggleFriend(btn, amigoId, newIsAdding);
                }
                btn.disabled = false;
            } catch (error) {
                btn.disabled = false;
            }
        }

        performSearch();
    </script>
<?php include "vlibras.php"; ?>
</body>
</html>
