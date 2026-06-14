<?php
require 'config.php'; 
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php'); 
    exit; 
}

$myId = (int)$_SESSION['user_id'];
$myName = $_SESSION['user_name'];
$myAvatar = $_SESSION['user_avatar'] ?? '../imagens/default_avatar.png';
if (strpos($myAvatar, '../') === false && strpos($myAvatar, 'http') === false) {
    $myAvatar = '../' . $myAvatar;
}

$profileId = isset($_GET['id']) ? (int)$_GET['id'] : $myId;
$isOwnProfile = ($profileId === $myId);

$pName = ''; $pAvatar = ''; $pCapa = ''; $pBio = ''; $pLoc = ''; $pSobre = '';

if ($isOwnProfile) {
    $pName = $myName;
    $pAvatar = $myAvatar;
    $pCapa = $_SESSION['user_capa'] ?? 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?q=80&w=1200&h=300&auto=format&fit=crop';
    if (strpos($pCapa, 'imagens/') === 0) $pCapa = '../' . $pCapa;
    $pBio = $_SESSION['user_bio'] ?? 'Atleta em busca de novos desafios.';
    $pLoc = $_SESSION['user_localizacao'] ?? 'Brasil';
    $pSobre = $_SESSION['user_sobre'] ?? '';
} else {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$profileId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $pName = $user['nome'];
        $pAvatar = $user['avatar'] ? '../' . $user['avatar'] : '../imagens/default_avatar.png';
        $pCapa = $user['capa'] ? '../' . $user['capa'] : 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?q=80&w=1200&h=300&auto=format&fit=crop';
        $pBio = $user['bio'] ?? 'Atleta em busca de novos desafios.';
        $pLoc = $user['localizacao'] ?? 'Brasil';
        $pSobre = $user['sobre'];
    } else {
        header('Location: feed.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de <?php echo htmlspecialchars($pName); ?> - Peneirada</title>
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
            <div class="flex items-center gap-4">
                <a href="feed.php" class="text-gray-500 hover:text-green-600 transition"><i class="fas fa-home text-xl"></i></a>
                <img src="<?php echo htmlspecialchars($myAvatar); ?>" class="w-8 h-8 rounded-full object-cover border border-green-500" onerror="this.src='../imagens/default_avatar.png'">
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto pt-0 md:pt-6 px-0 md:px-4">
        
        <!-- Perfil Card -->
        <div class="bg-white md:rounded-3xl shadow-sm border-b md:border border-gray-100 overflow-hidden">
            <!-- Capa -->
            <div class="h-48 md:h-64 bg-cover bg-center relative" style="background-image: url('<?php echo htmlspecialchars($pCapa); ?>');">
                <div class="absolute inset-0 bg-black/20"></div>
                <?php if ($isOwnProfile): ?>
                    <button id="openEditModalBtn" class="absolute top-4 right-4 bg-white/20 backdrop-blur-md text-white border border-white/50 px-4 py-2 rounded-full text-xs font-bold hover:bg-white/30 transition">
                        <i class="fas fa-edit mr-1"></i> EDITAR CAPA
                    </button>
                <?php endif; ?>
            </div>

            <!-- Info -->
            <div class="px-6 pb-8 relative">
                <div class="flex flex-col md:flex-row items-center md:items-end gap-4 -mt-12 md:-mt-16 mb-6">
                    <div class="relative group">
                        <img src="<?php echo htmlspecialchars($pAvatar); ?>" 
                            class="w-32 h-32 md:w-40 md:h-40 rounded-3xl object-cover border-4 border-white shadow-xl"
                            onerror="this.src='../imagens/default_avatar.png'">
                        <?php if ($isOwnProfile): ?>
                            <label for="newAvatarInput" class="absolute inset-0 flex items-center justify-center bg-black/40 rounded-3xl opacity-0 group-hover:opacity-100 transition cursor-pointer">
                                <i class="fas fa-camera text-white text-2xl"></i>
                                <form id="avatarUploadForm" enctype="multipart/form-data" class="hidden">
                                    <input type="file" name="avatar" id="newAvatarInput" accept="image/*">
                                </form>
                            </label>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex-grow text-center md:text-left pb-2">
                        <h1 class="text-2xl md:text-3xl font-black text-gray-900"><?php echo htmlspecialchars($pName); ?></h1>
                        <p class="text-green-600 font-bold flex items-center justify-center md:justify-start gap-1">
                            <i class="fas fa-map-marker-alt text-sm"></i> <?php echo htmlspecialchars($pLoc); ?>
                        </p>
                    </div>

                    <div class="flex gap-2">
                        <button onclick="openConnectionsModal()" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-2xl font-bold hover:bg-gray-200 transition text-sm">
                            <span id="connectionsCount">0</span> CONEXÕES
                        </button>
                        <?php if (!$isOwnProfile): ?>
                            <button class="bg-green-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-100 transition text-sm">
                                CONECTAR
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div class="md:col-span-2 space-y-6">
                        <div class="bg-green-50 rounded-2xl p-6 border border-green-100">
                            <h3 class="text-green-800 font-black text-sm uppercase tracking-wider mb-3">Bio do Atleta</h3>
                            <p class="text-gray-700 leading-relaxed"><?php echo htmlspecialchars($pBio); ?></p>
                        </div>

                        <div class="space-y-4">
                            <h3 class="font-black text-gray-900 text-lg border-l-4 border-green-600 pl-3">Sobre Mim</h3>
                            <div class="bg-white border border-gray-100 rounded-2xl p-6 text-gray-600 leading-relaxed">
                                <?php echo !empty($pSobre) ? nl2br(htmlspecialchars($pSobre)) : 'Nenhuma informação adicional cadastrada.'; ?>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="font-black text-gray-900 text-lg border-l-4 border-green-600 pl-3">Publicações</h3>
                            <div id="profilePostsContainer" class="space-y-6">
                                <!-- Posts via JS -->
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
                            <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <i class="fas fa-chart-line text-green-600"></i> Estatísticas
                            </h4>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500 text-sm">Visualizações</span>
                                    <span class="font-bold text-gray-900">1.2k</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500 text-sm">Interessados</span>
                                    <span class="font-bold text-gray-900">12</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Editar (Tailwind) -->
    <div id="editProfileModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl">
            <div class="bg-green-600 p-6 text-white flex justify-between items-center">
                <h2 class="text-xl font-bold">Editar Perfil</h2>
                <button class="close-modal text-white/80 hover:text-white"><i class="fas fa-times text-xl"></i></button>
            </div>
            <form id="editProfileForm" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Capa do Perfil</label>
                    <input type="file" name="capa" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Localização</label>
                    <input type="text" name="localizacao" value="<?php echo htmlspecialchars($pLoc); ?>" class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Bio Curta</label>
                    <input type="text" name="bio" value="<?php echo htmlspecialchars($pBio); ?>" class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Sobre</label>
                    <textarea name="sobre" rows="4" class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 outline-none resize-none"><?php echo htmlspecialchars($pSobre); ?></textarea>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" class="close-modal flex-1 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold hover:bg-gray-200 transition">Cancelar</button>
                    <button type="submit" class="flex-1 py-3 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 shadow-lg shadow-green-100 transition">Salvar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Navegação Mobile -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center z-50">
        <a href="feed.php" class="text-gray-400 flex flex-col items-center gap-1">
            <i class="fas fa-home text-xl"></i>
            <span class="text-[10px] font-bold">Início</span>
        </a>
        <a href="search.php" class="text-gray-400 flex flex-col items-center gap-1">
            <i class="fas fa-search text-xl"></i>
            <span class="text-[10px] font-bold">Busca</span>
        </a>
        <a href="profile.php" class="text-green-600 flex flex-col items-center gap-1">
            <i class="fas fa-user text-xl"></i>
            <span class="text-[10px] font-bold">Perfil</span>
        </a>
    </nav>

    <script>
        const PROFILE_ID = <?php echo $profileId; ?>;
        const IS_OWN_PROFILE = <?php echo $isOwnProfile ? 'true' : 'false'; ?>;

        // Modais
        const editModal = document.getElementById('editProfileModal');
        const openEditBtn = document.getElementById('openEditModalBtn');
        const closeBtns = document.querySelectorAll('.close-modal');

        if (openEditBtn) {
            openEditBtn.addEventListener('click', () => editModal.classList.remove('hidden'));
        }
        closeBtns.forEach(btn => btn.addEventListener('click', () => editModal.classList.add('hidden')));

        // Upload Avatar
        const avatarInput = document.getElementById('newAvatarInput');
        if (avatarInput) {
            avatarInput.addEventListener('change', async function() {
                if (this.files.length > 0) {
                    const fd = new FormData(document.getElementById('avatarUploadForm'));
                    const res = await fetch('api.php?action=update_avatar', { method: 'POST', body: fd });
                    const j = await res.json();
                    if (j.status === 'ok') location.reload();
                    else alert(j.msg);
                }
            });
        }

        // Editar Perfil
        const editForm = document.getElementById('editProfileForm');
        if (editForm) {
            editForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const fd = new FormData(this);
                const res = await fetch('api.php?action=update_profile', { method: 'POST', body: fd });
                const j = await res.json();
                if (j.status === 'ok') location.reload();
                else alert(j.msg);
            });
        }

        async function loadProfilePosts() {
            const container = document.getElementById('profilePostsContainer');
            const fd = new FormData();
            fd.append('user_id', PROFILE_ID);
            const res = await fetch('api.php?action=list_posts', { method: 'POST', body: fd });
            const j = await res.json();
            
            container.innerHTML = '';
            if (j.status === 'ok' && j.posts.length > 0) {
                j.posts.forEach(p => {
                    const div = document.createElement('div');
                    div.className = 'bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm';
                    div.innerHTML = `
                        <div class="p-4 flex items-center gap-3">
                            <img src="${p.avatar}" class="w-8 h-8 rounded-lg object-cover" onerror="this.src='../imagens/default_avatar.png'">
                            <span class="font-bold text-sm">${p.nome}</span>
                        </div>
                        <div class="px-4 pb-3 text-sm text-gray-700">${p.content}</div>
                        ${p.image ? `<img src="${p.image}" class="w-full h-auto">` : ''}
                    `;
                    container.appendChild(div);
                });
            } else {
                container.innerHTML = '<p class="text-center text-gray-400 py-8">Nenhuma publicação ainda.</p>';
            }
        }

        async function loadConnections() {
            const fd = new FormData();
            fd.append('user_id', PROFILE_ID);
            const res = await fetch('api.php?action=list_friends', { method: 'POST', body: fd });
            const j = await res.json();
            if (j.status === 'ok') {
                document.getElementById('connectionsCount').innerText = j.friends.length;
            }
        }

        loadProfilePosts();
        loadConnections();
    </script>
<?php include "vlibras.php"; ?>
</body>
</html>
