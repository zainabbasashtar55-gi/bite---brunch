@extends('layouts.app')

@section('title', 'Search Recipes')

@section('content')
    <main class="main">

        <section style="background: linear-gradient(135deg, #1a1a2e 0%, #b40000 100%); padding: 80px 0 60px;">
            <div class="container text-center">
                <h1 style="color: white; font-size: 48px; margin-bottom: 10px;">
                    <i class="bi bi-search-heart"></i> Find Your Perfect Recipe
                </h1>
                <p style="color: rgba(255,255,255,0.8); font-size: 18px; margin-bottom: 30px;">
                    Search thousands of recipes with ingredients, instructions & cooking videos
                </p>

                <div class="input-group" style="max-width: 600px; margin: 0 auto;">
                    <input type="text" id="searchQuery" class="form-control form-control-lg"
                        placeholder="Search for any recipe (e.g., Pasta, Biryani, Cake...)"
                        style="border-radius: 50px 0 0 50px; border: none; padding: 15px 25px;"
                        onkeypress="if(event.key==='Enter'){window.doSearch()}">
                    <button type="button" id="micBtn" onclick="toggleVoice()"
                        style="position: absolute; right: 120px; top: 50%; transform: translateY(-50%); 
               background: none; border: none; cursor: pointer; z-index: 10; padding: 8px;">
                        <i class="bi bi-mic-fill" id="micIcon" style="font-size: 20px; color: #b40000;"></i>
                    </button>

                    <button type="button" onclick="window.doSearch()" class="btn btn-light btn-lg"
                        style="border-radius: 0 50px 50px 0; background: white; color: #b40000; font-weight: 600;">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>

                <div id="statusMsg" style="margin-top: 15px; color: #90EE90; min-height: 24px;"></div>
            </div>
        </section>


        <div id="loadingState" class="text-center py-5" style="display: none;">
            <div class="spinner-border text-danger" style="width: 3rem; height: 3rem;"></div>
            <p class="mt-3 text-muted">Fetching recipes...</p>
        </div>

        <section id="resultsSection" style="display: none; padding: 40px 0;">
            <div class="container">
                <div id="recipeResults"></div>
            </div>
        </section>


        <div class="modal fade" id="recipeModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Recipe</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="modalBody"></div>
                </div>
            </div>
        </div>
    </main>

    <style>
        .recipe-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            background: white;
            margin-bottom: 20px;
        }

        .recipe-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .recipe-card .card-body {
            padding: 20px;
        }

        .recipe-card h5 {
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .recipe-meta {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .recipe-meta i {
            color: #b40000;
            margin-right: 5px;
        }

        .btn-recipe {
            background: #b40000;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            width: 100%;
        }

        .btn-recipe:hover {
            background: #900;
            color: white;
        }

        .ingredient-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 6px;
        }

        .ingredient-item img {
            width: 35px;
            height: 35px;
            object-fit: cover;
            border-radius: 6px;
        }

        .step-item {
            display: flex;
            gap: 12px;
            margin-bottom: 15px;
            padding: 15px;
            background: #fff;
            border-radius: 12px;
            border-left: 3px solid #b40000;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .step-num {
            width: 35px;
            height: 35px;
            background: #b40000;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            flex-shrink: 0;
            font-size: 14px;
        }

        .video-box {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 12px;
            background: #000;
        }

        .video-box iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        #micBtn {
            transition: all 0.3s ease;
        }

        #micBtn:hover {
            transform: translateY(-50%) scale(1.1);
        }

        .listening-pulse {
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(180, 0, 0, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(180, 0, 0, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(180, 0, 0, 0);
            }
        }
    </style>

    <script>
        // ========== VOICE SEARCH ==========
        let recognition = null;
        let isListening = false;


        if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            recognition = new SpeechRecognition();

            recognition.continuous = false;
            recognition.interimResults = true;
            recognition.lang = 'en-US';

            recognition.onstart = function() {
                isListening = true;
                updateMicIcon();
                document.getElementById('statusMsg').innerHTML =
                    '<span style="color:#90EE90"><i class="bi bi-mic-fill"></i> Listening...</span>';
            };

            recognition.onend = function() {
                isListening = false;
                updateMicIcon();
                document.getElementById('statusMsg').textContent = '';
            };

            recognition.onresult = function(event) {
                let finalTranscript = '';

                for (let i = event.resultIndex; i < event.results.length; i++) {
                    const transcript = event.results[i][0].transcript;
                    if (event.results[i].isFinal) {
                        finalTranscript += transcript;
                    }
                }

                if (finalTranscript) {
                    document.getElementById('searchQuery').value = finalTranscript;
                    
                    setTimeout(() => window.doSearch(), 500);
                }
            };

            recognition.onerror = function(event) {
                console.error('Voice error:', event.error);
                document.getElementById('statusMsg').innerHTML =
                    '<span style="color:#ff6b6b">Voice error: ' + event.error + '</span>';
                isListening = false;
                updateMicIcon();
            };
        }

        function toggleVoice() {
            if (!recognition) {
                alert('Voice search is not supported in your browser. Please use Chrome or Edge.');
                return;
            }

            if (isListening) {
                recognition.stop();
            } else {
                recognition.start();
            }
        }

        function updateMicIcon() {
            const micIcon = document.getElementById('micIcon');
            const micBtn = document.getElementById('micBtn');

            if (isListening) {

                micIcon.className = 'bi bi-search';
                micIcon.style.color = '#28a745';
                micBtn.style.background = '#e8f5e9';
                micBtn.style.borderRadius = '50%';
            } else {

                micIcon.className = 'bi bi-mic-fill';
                micIcon.style.color = '#b40000';
                micBtn.style.background = 'none';
            }
        }


        window.doSearch = async function() {
            const query = document.getElementById('searchQuery').value.trim();
            const status = document.getElementById('statusMsg');
            const loading = document.getElementById('loadingState');
            const results = document.getElementById('resultsSection');
            const container = document.getElementById('recipeResults');

            if (!query) {
                status.innerHTML = '<span style="color:#ff6b6b">Please enter a recipe name</span>';
                return;
            }

            status.textContent = 'Searching for: ' + query + '...';
            loading.style.display = 'block';
            results.style.display = 'none';
            container.innerHTML = '';

            try {
                const url = '/api/recipes/search?q=' + encodeURIComponent(query);
                console.log('FETCH:', url);

                const res = await fetch(url);
                console.log('STATUS:', res.status);

                const data = await res.json();
                console.log('DATA:', data);

                loading.style.display = 'none';

                if (data.error) {
                    throw new Error(data.error);
                }

                if (!data.results || data.results.length === 0) {
                    status.innerHTML = '<span style="color:#ff6b6b">No recipes found</span>';
                    results.style.display = 'block';
                    container.innerHTML =
                        '<div class="text-center py-5"><h3>No recipes found</h3><p>Try "pasta", "chicken", or "cake"</p></div>';
                    return;
                }

                status.innerHTML = '<span style="color:#90EE90">Found ' + data.results.length + ' recipes!</span>';
                results.style.display = 'block';


                let html = '<div class="row g-4">';

                data.results.forEach(r => {

                    const title = r.title || 'Untitled';
                    const image = r.image || 'https://via.placeholder.com/400x300?text=No+Image';
                    const id = r.id;
                    const mins = r.readyInMinutes || r.cookingMinutes || '?';
                    const servings = r.servings || '?';
                    const likes = r.aggregateLikes || r.likes || 0;

                    html += `
                <div class="col-lg-4 col-md-6">
                    <div class="recipe-card">
                        <img src="${image}" alt="${title}" onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
                        <div class="card-body">
                            <h5>${title}</h5>
                            <div class="recipe-meta">
                                

                            </div>
                            <button class="btn btn-recipe" onclick="viewDetail(${id}, '${title.replace(/'/g, "\\'")}')">
                                <i class="bi bi-eye"></i> View Recipe
                            </button>
                        </div>
                    </div>
                </div>
            `;
                });

                html += '</div>';
                container.innerHTML = html;
                console.log('RENDERED:', data.results.length, 'cards');

            } catch (err) {
                console.error('SEARCH ERROR:', err);
                loading.style.display = 'none';
                status.innerHTML = '<span style="color:#ff6b6b">Error: ' + err.message + '</span>';
                results.style.display = 'block';
                container.innerHTML = `
            <div class="alert alert-danger">
                <strong>Error:</strong> ${err.message}<br>
                <small>Make sure SPOONACULAR_API_KEY is set in .env</small>
            </div>
        `;
            }
        };

        window.viewDetail = async function(id, title) {
            console.log('VIEW:', id, title);

            const modal = new bootstrap.Modal(document.getElementById('recipeModal'));
            const modalTitle = document.getElementById('modalTitle');
            const modalBody = document.getElementById('modalBody');

            modalTitle.textContent = 'Loading...';
            modalBody.innerHTML =
                '<div class="text-center py-4"><div class="spinner-border text-danger"></div><p>Loading...</p></div>';
            modal.show();

            try {
                const url = '/api/recipes/' + id + '/detail?q=' + encodeURIComponent(title);
                console.log('DETAIL URL:', url);

                const res = await fetch(url);
                const data = await res.json();
                console.log('DETAIL DATA:', data);

                if (data.error) throw new Error(data.error);

                const r = data.recipe;
                modalTitle.textContent = r.title || 'Recipe';

               
                let ingHtml = '';
                if (r.extendedIngredients && r.extendedIngredients.length > 0) {
                    r.extendedIngredients.forEach(ing => {
                        const img = ing.image ? 'https://spoonacular.com/cdn/ingredients_100x100/' + ing
                            .image : 'https://via.placeholder.com/35';
                        ingHtml += `
                    <div class="ingredient-item">
                        <img src="${img}" onerror="this.src='https://via.placeholder.com/35'">
                        <div><strong>${ing.name}</strong><br><small>${ing.amount || ''} ${ing.unit || ''}</small></div>
                    </div>
                `;
                    });
                } else {
                    ingHtml = '<p class="text-muted">No ingredients listed</p>';
                }

               
                let stepHtml = '';
                if (r.analyzedInstructions && r.analyzedInstructions[0] && r.analyzedInstructions[0].steps) {
                    r.analyzedInstructions[0].steps.forEach(s => {
                        stepHtml += `
                    <div class="step-item">
                        <div class="step-num">${s.number}</div>
                        <div>${s.step}</div>
                    </div>
                `;
                    });
                } else if (r.instructions) {
                    stepHtml = `<div class="alert alert-info">${r.instructions}</div>`;
                } else {
                    stepHtml = '<div class="alert alert-warning">No instructions available</div>';
                }

                // Video
                let vidHtml = '';
                if (data.youtube && data.youtube.videoId) {
                    vidHtml = `
                <div class="mt-4 mb-3">
                    <h5 style="color:#b40000"><i class="bi bi-youtube"></i> Cooking Video</h5>
                    <div class="video-box">
                        <iframe src="https://www.youtube.com/embed/${data.youtube.videoId}" 
                                frameborder="0" allowfullscreen></iframe>
                    </div>
                    <small class="text-muted">${data.youtube.title} - ${data.youtube.channelTitle}</small>
                </div>
            `;
                } else {
                    vidHtml =
                        '<div class="alert alert-light mt-3"><i class="bi bi-camera-video-off"></i> No video found</div>';
                }

                modalBody.innerHTML = `
            <div class="row">
                <div class="col-12 mb-3">
                    <img src="${r.image || ''}" class="img-fluid rounded" style="width:100%; max-height:300px; object-fit:cover;" 
                         onerror="this.style.display='none'">
                </div>
                <div class="col-md-5">
                    <h5 style="color:#b40000"><i class="bi bi-basket"></i> Ingredients</h5>
                    ${ingHtml}
                </div>
                <div class="col-md-7">
                    <h5 style="color:#b40000"><i class="bi bi-list-ol"></i> Instructions</h5>
                    ${stepHtml}
                </div>
            </div>
            ${vidHtml}
            <div class="mt-3">
                <span class="badge bg-danger"><i class="bi bi-clock"></i> ${r.readyInMinutes || '?'} min</span>
                <span class="badge bg-danger"><i class="bi bi-people"></i> ${r.servings || '?'} servings</span>
                <span class="badge bg-danger"><i class="bi bi-heart"></i> ${r.aggregateLikes || 0}</span>
            </div>
        `;

            } catch (err) {
                console.error('DETAIL ERROR:', err);
                modalBody.innerHTML = `<div class="alert alert-danger">Error: ${err.message}</div>`;
            }
        };
    </script>
@endsection
