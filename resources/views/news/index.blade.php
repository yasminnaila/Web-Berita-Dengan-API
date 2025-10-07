<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal Berita Indonesia Terkini - Berita terbaru dari berbagai sumber media terpercaya">
    <title>Berita Indonesia - Portal Berita Terkini</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.18); }
        .dark .glass { background: rgba(31, 41, 55, 0.92); border: 1px solid rgba(75, 85, 99, 0.3); }
        .card-hover { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .card-hover:hover { transform: translateY(-12px) scale(1.02); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
        .shimmer { background: linear-gradient(90deg, #f0f0f0 0%, #e0e0e0 50%, #f0f0f0 100%); background-size: 200% 100%; animation: shimmer 1.5s infinite; }
        .dark .shimmer { background: linear-gradient(90deg, #374151 0%, #4b5563 50%, #374151 100%); background-size: 200% 100%; }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
        .gradient-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .gradient-text { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .scroll-hide::-webkit-scrollbar { display: none; }
        .scroll-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-gray-950 dark:via-slate-900 dark:to-gray-900 min-h-screen transition-all duration-300">

    <!-- Premium Header -->
    <header class="glass sticky top-0 z-50 shadow-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Top Navigation -->
            <div class="flex items-center justify-between h-20">
                <!-- Brand -->
                <div class="flex items-center space-x-4">
                    <div class="relative group">
                        <div class="absolute inset-0 gradient-primary rounded-2xl blur-md opacity-75 group-hover:opacity-100 transition duration-300"></div>
                        <div class="relative gradient-primary p-3.5 rounded-2xl shadow-xl">
                            <i class="fas fa-newspaper text-2xl text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-3xl font-black gradient-text tracking-tight">Berita Indonesia</h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400 font-medium tracking-wide">Portal Berita Terpercaya</p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center space-x-3">
                    <button id="theme-toggle" class="p-3.5 rounded-xl bg-gray-100 dark:bg-gray-800 hover:scale-110 transition-all duration-300 group shadow-lg">
                        <i class="fas fa-moon text-gray-700 dark:text-yellow-400 dark:hidden group-hover:rotate-12 transition-transform"></i>
                        <i class="fas fa-sun text-yellow-400 hidden dark:block group-hover:rotate-45 transition-transform"></i>
                    </button>

                    <button id="show-bookmarks" class="relative p-3.5 rounded-xl gradient-primary hover:scale-110 text-white transition-all duration-300 shadow-xl">
                        <i class="fas fa-bookmark text-lg"></i>
                        <span id="bookmark-count" class="absolute -top-1 -right-1 bg-rose-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold animate-pulse shadow-lg" style="display: none;">0</span>
                    </button>
                </div>
            </div>

            <!-- Search -->
            <div class="pb-6">
                <div class="relative max-w-3xl mx-auto group">
                    <div class="absolute inset-0 gradient-primary rounded-2xl blur opacity-25 group-hover:opacity-40 transition duration-300"></div>
                    <input type="text" id="search-input" placeholder="Temukan berita yang Anda cari..." class="relative w-full px-7 py-5 pr-16 rounded-2xl border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-4 focus:ring-purple-500/30 focus:border-purple-500 transition-all duration-300 shadow-xl text-lg font-medium">
                    <div class="absolute right-5 top-1/2 -translate-y-1/2">
                        <i class="fas fa-search text-gray-400 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Source Pills -->
            <div class="pb-6 overflow-hidden">
                <div class="flex items-center space-x-3 overflow-x-auto scroll-hide pb-2">
                    <button class="source-btn active flex-shrink-0 px-7 py-3.5 rounded-2xl gradient-primary text-white hover:shadow-2xl transition-all duration-300 text-sm font-bold tracking-wide shadow-xl" data-source="cnn-news">
                        <i class="fas fa-star mr-2"></i>CNN Indonesia
                    </button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="cnbc-news">CNBC</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="republika-news">Republika</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="tempo-news">Tempo</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="antara-news">Antara</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="kumparan-news">Kumparan</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="okezone-news">Okezone</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="liputan6-news">Liputan6</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="bbc-news">BBC</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="tribun-news">Tribun</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="jawa-pos">Jawa Pos</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="vice">Vice</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="suara">Suara</button>
                    <button class="source-btn flex-shrink-0 px-7 py-3.5 rounded-2xl bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:shadow-xl hover:scale-105 transition-all duration-300 text-sm font-semibold border border-gray-200 dark:border-gray-700" data-source="voa">VOA</button>
                </div>
            </div>
        </div>
    </header>

    <!-- Stats Dashboard -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="glass p-7 rounded-3xl shadow-2xl group hover:scale-105 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-semibold mb-2">Sumber Aktif</p>
                        <p id="active-source" class="text-3xl font-black text-gray-900 dark:text-white">CNN Indonesia</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl group-hover:scale-110 transition-transform duration-300 shadow-xl">
                        <i class="fas fa-broadcast-tower text-white text-3xl"></i>
                    </div>
                </div>
            </div>
            <div class="glass p-7 rounded-3xl shadow-2xl group hover:scale-105 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-semibold mb-2">Total Berita</p>
                        <p id="news-count" class="text-3xl font-black text-gray-900 dark:text-white">0</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl group-hover:scale-110 transition-transform duration-300 shadow-xl">
                        <i class="fas fa-newspaper text-white text-3xl"></i>
                    </div>
                </div>
            </div>
            <div class="glass p-7 rounded-3xl shadow-2xl group hover:scale-105 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-semibold mb-2">Favorit</p>
                        <p id="bookmark-stat" class="text-3xl font-black text-gray-900 dark:text-white">0</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl group-hover:scale-110 transition-transform duration-300 shadow-xl">
                        <i class="fas fa-bookmark text-white text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <!-- Loading -->
        <div id="loading" class="hidden text-center py-32">
            <div class="inline-block relative">
                <div class="w-24 h-24 border-8 border-gray-200 dark:border-gray-700 border-t-purple-600 rounded-full animate-spin shadow-2xl"></div>
            </div>
            <p class="mt-8 text-gray-600 dark:text-gray-300 text-xl font-bold">Memuat berita terkini...</p>
        </div>

        <!-- Error -->
        <div id="error-message" class="hidden glass border-l-8 border-red-500 p-8 rounded-2xl mb-8 shadow-2xl">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-red-500 text-4xl mr-5"></i>
                <div>
                    <p class="font-black text-red-800 dark:text-red-200 text-2xl mb-2">Oops!</p>
                    <p id="error-text" class="text-red-700 dark:text-red-300 text-lg"></p>
                </div>
            </div>
        </div>

        <!-- News Grid -->
        <div id="news-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"></div>

        <!-- Empty -->
        <div id="empty-state" class="hidden text-center py-32">
            <div class="inline-block p-12 glass rounded-full mb-8 shadow-2xl">
                <i class="fas fa-inbox text-8xl text-gray-400 dark:text-gray-600"></i>
            </div>
            <h3 class="text-4xl font-black text-gray-800 dark:text-white mb-4">Tidak Ada Berita</h3>
            <p class="text-gray-600 dark:text-gray-400 text-xl">Coba pilih sumber lain atau ubah pencarian</p>
        </div>
    </main>

    <!-- Bookmark Modal -->
    <div id="bookmark-modal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-md z-50 p-4" style="display: none;">
        <div class="max-w-5xl mx-auto mt-16">
            <div class="glass rounded-3xl shadow-2xl max-h-[85vh] overflow-hidden border-2 border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between p-8 border-b-2 border-gray-200 dark:border-gray-700 bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-gray-800 dark:to-gray-800">
                    <div class="flex items-center space-x-4">
                        <div class="p-4 bg-yellow-500 rounded-2xl shadow-xl">
                            <i class="fas fa-bookmark text-white text-3xl"></i>
                        </div>
                        <h2 class="text-4xl font-black text-gray-900 dark:text-white">Berita Favorit</h2>
                    </div>
                    <button id="close-bookmarks" class="p-4 hover:bg-white dark:hover:bg-gray-700 rounded-2xl transition-all duration-300 group">
                        <i class="fas fa-times text-gray-500 dark:text-gray-400 text-3xl group-hover:rotate-90 transition-transform"></i>
                    </button>
                </div>
                <div id="bookmarks-container" class="p-8 overflow-y-auto max-h-[65vh] scroll-hide"></div>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div id="news-modal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-md z-50 p-4" style="display: none;">
        <div class="max-w-5xl mx-auto mt-16">
            <div class="glass rounded-3xl shadow-2xl max-h-[88vh] overflow-hidden border-2 border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between p-8 border-b-2 border-gray-200 dark:border-gray-700">
                    <h2 class="text-3xl font-black text-gray-900 dark:text-white pr-8 line-clamp-2" id="modal-title"></h2>
                    <button id="close-modal" class="p-4 hover:bg-white dark:hover:bg-gray-700 rounded-2xl transition-all duration-300 group flex-shrink-0">
                        <i class="fas fa-times text-gray-500 dark:text-gray-400 text-3xl group-hover:rotate-90 transition-transform"></i>
                    </button>
                </div>
                <div class="p-8 overflow-y-auto max-h-[70vh] scroll-hide" id="modal-content"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        let currentSource = 'cnn-news';
        let newsData = [];
        let bookmarks = JSON.parse(localStorage.getItem('bookmarks')) || [];
        let searchTimeout;

        document.addEventListener('DOMContentLoaded', function() {
            initTheme();
            updateBookmarkCount();
            fetchNews();
            attachEventListeners();
        });

        function initTheme() {
            const theme = localStorage.getItem('theme') || 'light';
            if (theme === 'dark') document.documentElement.classList.add('dark');
        }

        document.getElementById('theme-toggle').addEventListener('click', function() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        });

        function attachEventListeners() {
            document.querySelectorAll('.source-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.source-btn').forEach(b => {
                        b.classList.remove('active', 'gradient-primary', 'text-white', 'shadow-xl');
                        b.classList.add('bg-white', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-200');
                    });
                    this.classList.add('active', 'gradient-primary', 'text-white', 'shadow-xl');
                    this.classList.remove('bg-white', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-200');
                    currentSource = this.dataset.source;
                    document.getElementById('active-source').textContent = this.textContent.trim();
                    fetchNews();
                });
            });

            document.getElementById('search-input').addEventListener('input', function(e) {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => searchNews(e.target.value), 500);
            });

            document.getElementById('show-bookmarks').addEventListener('click', showBookmarks);
            document.getElementById('close-bookmarks').addEventListener('click', hideBookmarks);
            document.getElementById('close-modal').addEventListener('click', hideModal);

            document.getElementById('bookmark-modal').addEventListener('click', function(e) {
                if (e.target === this) hideBookmarks();
            });
            document.getElementById('news-modal').addEventListener('click', function(e) {
                if (e.target === this) hideModal();
            });
        }

        async function fetchNews() {
            showLoading();
            hideError();

            try {
                const response = await axios.get('/api/news', { params: { source: currentSource } });

                if (response.data.success) {
                    newsData = response.data.data;
                    displayNews(newsData);
                    updateNewsCount(newsData.length);
                } else {
                    showError('Gagal memuat berita. Silakan coba lagi.');
                }
            } catch (error) {
                showError('Terjadi kesalahan. Periksa koneksi internet Anda.');
                console.error('Error:', error);
            } finally {
                hideLoading();
            }
        }

        function searchNews(query) {
            if (!query.trim()) {
                displayNews(newsData);
                updateNewsCount(newsData.length);
                return;
            }

            const filtered = newsData.filter(item =>
                item.title.toLowerCase().includes(query.toLowerCase()) ||
                (item.description && item.description.toLowerCase().includes(query.toLowerCase()))
            );

            displayNews(filtered);
            updateNewsCount(filtered.length);
        }

        function displayNews(news) {
            const container = document.getElementById('news-container');
            const emptyState = document.getElementById('empty-state');

            if (!news || news.length === 0) {
                container.innerHTML = '';
                emptyState.classList.remove('hidden');
                return;
            }

            emptyState.classList.add('hidden');

            container.innerHTML = news.map(item => {
                const imageUrl = getImageUrl(item.image);
                return `
                <article class="card-hover glass rounded-3xl overflow-hidden shadow-2xl group cursor-pointer">
                    <div class="relative h-64 overflow-hidden bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-800">
                        ${imageUrl ? `
                            <img src="${imageUrl}" alt="${escapeHtml(item.title)}" class="w-full h-full object-cover group-hover:scale-125 transition-transform duration-700" loading="lazy" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\\'flex items-center justify-center h-full bg-gradient-to-br from-blue-500 to-purple-600\\'><i class=\\'fas fa-image text-white text-6xl opacity-30\\'></i></div>';">
                        ` : `
                            <div class="flex items-center justify-center h-full bg-gradient-to-br from-blue-500 to-purple-600">
                                <i class="fas fa-newspaper text-white text-7xl opacity-30"></i>
                            </div>
                        `}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute top-4 right-4">
                            <span class="px-4 py-2 bg-white/20 backdrop-blur-md text-white rounded-full text-xs font-bold border border-white/30 shadow-xl">
                                ${getSourceName(currentSource)}
                            </span>
                        </div>
                    </div>

                    <div class="p-7">
                        <div class="flex items-center gap-2 mb-4">
                            <i class="far fa-clock text-gray-400 text-sm"></i>
                            <span class="text-gray-500 dark:text-gray-400 text-sm font-medium">${formatDate(item.isoDate || item.pubDate)}</span>
                        </div>

                        <h3 class="text-2xl font-black mb-4 text-gray-900 dark:text-white line-clamp-2 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors duration-300" onclick='openNewsDetail(${JSON.stringify(item).replace(/'/g, "&#39;")})'>
                            ${escapeHtml(item.title)}
                        </h3>

                        ${item.description ? `
                            <p class="text-gray-600 dark:text-gray-300 mb-6 line-clamp-3 text-base leading-relaxed">${escapeHtml(item.description)}</p>
                        ` : ''}

                        <div class="flex gap-3 pt-5 border-t-2 border-gray-100 dark:border-gray-700">
                            <a href="${item.link}" target="_blank" class="flex-1 gradient-primary hover:shadow-2xl text-white px-5 py-4 rounded-xl transition-all duration-300 text-center text-sm font-bold hover:scale-105 shadow-lg">
                                <i class="fas fa-external-link-alt mr-2"></i>Baca Selengkapnya
                            </a>
                            <button onclick='toggleBookmark(${JSON.stringify(item).replace(/'/g, "&#39;")})' class="p-4 rounded-xl ${isBookmarked(item.link) ? 'bg-yellow-500 hover:bg-yellow-600 text-white' : 'bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-white'} transition-all duration-300 shadow-lg hover:scale-110">
                                <i class="fas fa-bookmark text-lg"></i>
                            </button>
                            <button onclick='shareNews(${JSON.stringify(item).replace(/'/g, "&#39;")})' class="p-4 rounded-xl bg-green-500 hover:bg-green-600 text-white transition-all duration-300 shadow-lg hover:scale-110">
                                <i class="fas fa-share-alt text-lg"></i>
                            </button>
                        </div>
                    </div>
                </article>
            `;
            }).join('');
        }

        function isBookmarked(link) {
            return bookmarks.some(item => item.link === link);
        }

        function toggleBookmark(item) {
            const index = bookmarks.findIndex(b => b.link === item.link);

            if (index > -1) {
                bookmarks.splice(index, 1);
            } else {
                bookmarks.push({...item, source: currentSource});
            }

            localStorage.setItem('bookmarks', JSON.stringify(bookmarks));
            updateBookmarkCount();
            displayNews(newsData);
        }

        function updateBookmarkCount() {
            const count = bookmarks.length;
            document.getElementById('bookmark-stat').textContent = count;
            const badge = document.getElementById('bookmark-count');

            if (count > 0) {
                badge.textContent = count;
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        }

        function updateNewsCount(count) {
            document.getElementById('news-count').textContent = count;
        }

        function showBookmarks() {
            const container = document.getElementById('bookmarks-container');
            const modal = document.getElementById('bookmark-modal');

            if (bookmarks.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-20">
                        <div class="inline-block p-12 glass rounded-full mb-8 shadow-2xl">
                            <i class="fas fa-bookmark text-8xl text-gray-400 dark:text-gray-600"></i>
                        </div>
                        <h3 class="text-4xl font-black text-gray-800 dark:text-white mb-4">Belum Ada Favorit</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-xl">Mulai simpan berita favorit Anda</p>
                    </div>
                `;
            } else {
                container.innerHTML = `
                    <div class="grid grid-cols-1 gap-5">
                        ${bookmarks.map(item => {
                            const imageUrl = getImageUrl(item.image);
                            return `
                            <div class="glass rounded-2xl p-6 flex gap-6 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-[1.02]">
                                ${imageUrl ? `
                                    <img src="${imageUrl}" alt="${escapeHtml(item.title)}" class="w-36 h-28 object-cover rounded-xl flex-shrink-0 shadow-lg" onerror="this.style.display='none'">
                                ` : ''}
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-black text-gray-900 dark:text-white mb-3 line-clamp-2 text-xl">${escapeHtml(item.title)}</h4>
                                    <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400 mb-4">
                                        <span><i class="far fa-clock mr-1"></i>${formatDate(item.isoDate || item.pubDate)}</span>
                                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 rounded-full text-xs font-bold">
                                            ${getSourceName(item.source)}
                                        </span>
                                    </div>
                                    <div class="flex gap-3">
                                        <a href="${item.link}" target="_blank" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-bold">
                                            <i class="fas fa-external-link-alt mr-1"></i>Buka Artikel
                                        </a>
                                        <button onclick='toggleBookmark(${JSON.stringify(item).replace(/'/g, "&#39;")}); showBookmarks();' class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 text-sm font-bold ml-auto">
                                            <i class="fas fa-trash mr-1"></i>Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                        }).join('')}
                    </div>
                `;
            }

            modal.classList.remove('hidden');
            modal.style.display = 'flex';
        }

        function hideBookmarks() {
            const modal = document.getElementById('bookmark-modal');
            modal.classList.add('hidden');
            modal.style.display = 'none';
        }

        function shareNews(item) {
            if (navigator.share) {
                navigator.share({
                    title: item.title,
                    text: item.description || item.title,
                    url: item.link
                }).catch(err => console.log('Share error:', err));
            } else {
                const text = `${item.title}\n${item.link}`;
                navigator.clipboard.writeText(text).then(() => {
                    alert('✓ Link berita disalin ke clipboard!');
                });
            }
        }

        function openNewsDetail(item) {
            const modal = document.getElementById('news-modal');
            const imageUrl = getImageUrl(item.image);
            document.getElementById('modal-title').textContent = item.title;
            document.getElementById('modal-content').innerHTML = `
                ${imageUrl ? `
                    <img src="${imageUrl}" alt="${escapeHtml(item.title)}" class="w-full h-96 object-cover rounded-2xl mb-8 shadow-2xl" onerror="this.style.display='none'">
                ` : ''}
                <div class="prose dark:prose-invert prose-lg max-w-none mb-8">
                    ${item.description ? `<p class="text-gray-700 dark:text-gray-300 leading-relaxed text-xl font-medium">${escapeHtml(item.description)}</p>` : ''}
                    ${item.contentSnippet ? `<p class="text-gray-600 dark:text-gray-400 leading-relaxed text-lg mt-6">${escapeHtml(item.contentSnippet)}</p>` : ''}
                </div>
                <div class="flex gap-4">
                    <a href="${item.link}" target="_blank" class="flex-1 gradient-primary hover:shadow-2xl text-white px-8 py-5 rounded-2xl transition-all duration-300 text-center font-black text-lg shadow-xl hover:scale-105">
                        <i class="fas fa-external-link-alt mr-2"></i>Baca Artikel Lengkap
                    </a>
                    <button onclick='shareNews(${JSON.stringify(item).replace(/'/g, "&#39;")})' class="px-8 py-5 rounded-2xl bg-green-500 hover:bg-green-600 text-white transition-all duration-300 font-black shadow-xl hover:scale-105">
                        <i class="fas fa-share-alt mr-2"></i>Share
                    </button>
                </div>
            `;
            modal.classList.remove('hidden');
            modal.style.display = 'flex';
        }

        function hideModal() {
            const modal = document.getElementById('news-modal');
            modal.classList.add('hidden');
            modal.style.display = 'none';
        }

        function formatDate(dateString) {
            if (!dateString) return 'Baru saja';

            const date = new Date(dateString);
            const now = new Date();
            const diff = now - date;
            const hours = Math.floor(diff / 3600000);
            const days = Math.floor(diff / 86400000);

            if (hours < 1) return 'Baru saja';
            if (hours < 24) return `${hours} jam lalu`;
            if (days < 7) return `${days} hari lalu`;

            return date.toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
        }

        function getSourceName(source) {
            const sources = {
                'cnn-news': 'CNN Indonesia',
                'cnbc-news': 'CNBC Indonesia',
                'republika-news': 'Republika',
                'tempo-news': 'Tempo',
                'antara-news': 'Antara News',
                'kumparan-news': 'Kumparan',
                'okezone-news': 'Okezone',
                'liputan6-news': 'Liputan 6',
                'bbc-news': 'BBC Indonesia',
                'tribun-news': 'Tribun News',
                'jawa-pos': 'Jawa Pos',
                'vice': 'Vice Indonesia',
                'suara': 'Suara',
                'voa': 'VOA Indonesia'
            };
            return sources[source] || source;
        }

        function getImageUrl(image) {
            if (!image) return null;
            if (typeof image === 'string') return image;
            if (typeof image === 'object') {
                return image.large || image.small || null;
            }
            return null;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function showLoading() {
            document.getElementById('loading').classList.remove('hidden');
            document.getElementById('news-container').classList.add('hidden');
        }

        function hideLoading() {
            document.getElementById('loading').classList.add('hidden');
            document.getElementById('news-container').classList.remove('hidden');
        }

        function showError(message) {
            document.getElementById('error-text').textContent = message;
            document.getElementById('error-message').classList.remove('hidden');
            setTimeout(() => document.getElementById('error-message').classList.add('hidden'), 5000);
        }

        function hideError() {
            document.getElementById('error-message').classList.add('hidden');
        }
    </script>
</body>
</html>
