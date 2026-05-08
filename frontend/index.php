<?php include 'includes/header.php'; ?>

<div class="main-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    
    <main class="main-content-flex">
        <!-- Coluna do Feed -->
        <div class="feed-column">
            
            <!-- Stories Area Carousel -->
            <div class="stories-wrapper">
                <button class="story-btn story-btn-prev" onclick="scrollStories(-300)"><i class="bi bi-chevron-left"></i></button>
                <div class="stories-container" id="storiesContainer">
                    <div class="story-item">
                        <div class="story-circle"><img src="https://ui-avatars.com/api/?name=User+1&background=random" alt="Story"></div>
                        <span class="story-name">user_fitness_1</span>
                    </div>
                    <div class="story-item">
                        <div class="story-circle"><img src="https://ui-avatars.com/api/?name=User+2&background=random" alt="Story"></div>
                        <span class="story-name">body_builder</span>
                    </div>
                    <div class="story-item">
                        <div class="story-circle"><img src="https://ui-avatars.com/api/?name=User+3&background=random" alt="Story"></div>
                        <span class="story-name">healthy_life</span>
                    </div>
                    <div class="story-item">
                        <div class="story-circle"><img src="https://ui-avatars.com/api/?name=User+4&background=random" alt="Story"></div>
                        <span class="story-name">maromba_pro</span>
                    </div>
                    <div class="story-item">
                        <div class="story-circle"><img src="https://ui-avatars.com/api/?name=User+5&background=random" alt="Story"></div>
                        <span class="story-name">fit_girl_22</span>
                    </div>
                    <div class="story-item">
                        <div class="story-circle"><img src="https://ui-avatars.com/api/?name=User+6&background=random" alt="Story"></div>
                        <span class="story-name">coach_tiago</span>
                    </div>
                    <div class="story-item">
                        <div class="story-circle"><img src="https://ui-avatars.com/api/?name=User+7&background=random" alt="Story"></div>
                        <span class="story-name">nutri_ana</span>
                    </div>
                    <div class="story-item">
                        <div class="story-circle"><img src="https://ui-avatars.com/api/?name=User+8&background=random" alt="Story"></div>
                        <span class="story-name">gym_shark</span>
                    </div>
                </div>
                <button class="story-btn story-btn-next" onclick="scrollStories(300)"><i class="bi bi-chevron-right"></i></button>
            </div>

            <script>
            function scrollStories(amount) {
                const container = document.getElementById('storiesContainer');
                container.scrollBy({ left: amount, behavior: 'smooth' });
                
                // Show/hide buttons based on scroll position (simple version)
                setTimeout(() => {
                    document.querySelector('.story-btn-prev').style.display = container.scrollLeft > 0 ? 'flex' : 'none';
                    document.querySelector('.story-btn-next').style.display = 
                        (container.scrollLeft + container.clientWidth < container.scrollWidth) ? 'flex' : 'none';
                }, 400);
            }
            </script>


            <!-- Feed Posts -->
            <div class="posts-stream">
                <!-- Post 1 -->
                <div class="post-card">
                    <div class="post-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <img src="https://ui-avatars.com/api/?name=Gleison+Filho&background=333&color=fff" class="post-user-img" alt="User">
                            <span class="post-username">gleisonfilh0</span>
                            <span class="text-muted">• 43 min</span>
                        </div>
                        <i class="bi bi-three-dots"></i>
                    </div>
                    
                    <div class="post-content">
                        <img src="assets/images/back-workout.png" class="post-image" alt="Workout Photo">
                        
                        <div class="post-actions d-flex align-items-center gap-3">
                            <button class="action-btn like-btn" onclick="toggleLike(this)">
                                <i class="icon-bicep"></i>
                            </button>
                            <button class="action-btn comment-toggle-btn" onclick="toggleComments(this)">
                                <i class="bi bi-chat fs-4"></i>
                            </button>
                        </div>
                        
                        <div class="mt-2">
                            <span class="fw-bold like-count">24 curtidas</span>
                            <p class="mt-1 mb-0"><span class="fw-bold">gleisonfilh0</span> Foco total no treino de hoje! Itapipoca, CE 📍</p>
                            
                            <!-- Comments Section -->
                            <div class="comments-section">
                                <div class="comments-list">
                                    <div class="comment-item">
                                        <img src="https://ui-avatars.com/api/?name=Lucas&background=random" alt="Avatar">
                                        <div class="comment-bubble">
                                            <span class="fw-bold small">lucas_fit</span>
                                            <p class="mb-0 small">Belo treino mano! Inspiração pura.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="comment-input-area">
                                    <input type="text" placeholder="Adicione um comentário..." oninput="checkCommentInput(this)">
                                    <a href="javascript:void(0)" class="btn-post-comment" onclick="postComment(this)">Publicar</a>
                                </div>
                            </div>
                            
                            <span class="text-muted small cursor-pointer view-comments-btn" onclick="toggleComments(this)">Ver todos os 5 comentários</span>
                        </div>
                    </div>
                </div>

                <!-- Post 2 -->
                <div class="post-card">
                    <div class="post-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <img src="https://ui-avatars.com/api/?name=Matheus+Shimizo&background=d946ef&color=fff" class="post-user-img" alt="User">
                            <span class="post-username">trainedbymms</span>
                            <span class="text-muted">• 1 h</span>
                        </div>
                        <i class="bi bi-three-dots"></i>
                    </div>
                    
                    <div class="post-content">
                        <img src="assets/images/healthy-meal.png" class="post-image" alt="Healthy Meal">
                        
                        <div class="post-actions d-flex align-items-center gap-3">
                            <button class="action-btn like-btn" onclick="toggleLike(this)">
                                <i class="icon-bicep"></i>
                            </button>
                            <button class="action-btn comment-toggle-btn" onclick="toggleComments(this)">
                                <i class="bi bi-chat fs-4"></i>
                            </button>
                        </div>
                        
                        <div class="mt-2">
                            <span class="fw-bold like-count">42 curtidas</span>
                            <p class="mt-1 mb-0"><span class="fw-bold">trainedbymms</span> Alimentação limpa, mente limpa. 🥗🐟</p>
                            
                            <!-- Comments Section -->
                            <div class="comments-section">
                                <div class="comments-list">
                                    <div class="comment-item">
                                        <img src="https://ui-avatars.com/api/?name=Ana&background=random" alt="Avatar">
                                        <div class="comment-bubble">
                                            <span class="fw-bold small">ana_nutrition</span>
                                            <p class="mb-0 small">Prato perfeito! A batata doce está com uma cara ótima.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="comment-input-area">
                                    <input type="text" placeholder="Adicione um comentário..." oninput="checkCommentInput(this)">
                                    <a href="javascript:void(0)" class="btn-post-comment" onclick="postComment(this)">Publicar</a>
                                </div>
                            </div>
                            
                            <span class="text-muted small cursor-pointer view-comments-btn" onclick="toggleComments(this)">Ver todos os 12 comentários</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Coluna de Sugestões -->
        <div class="suggestions-column d-none d-xl-block">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name=Pietro&background=22c55e&color=000" class="rounded-circle" width="50" height="50" alt="Me">
                    <div>
                        <span class="fw-bold d-block">pietro_dalbem_</span>
                        <span class="text-muted">Pietro</span>
                    </div>
                </div>
                <a href="#" class="text-primary fw-bold small text-decoration-none">Mudar</a>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted fw-bold small">Sugestões para você</span>
                <a href="#" class="text-white fw-bold small text-decoration-none">Ver tudo</a>
            </div>

            <div class="suggestion-list">
                <!-- Sugestão 1 -->
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <img src="https://ui-avatars.com/api/?name=Bella&background=random" class="rounded-circle" width="32" height="32" alt="Sugg">
                        <div>
                            <span class="fw-bold d-block small">bellaa</span>
                            <span class="text-muted" style="font-size: 0.7rem;">Seguido(a) por...</span>
                        </div>
                    </div>
                    <a href="#" class="text-primary fw-bold small text-decoration-none">Seguir</a>
                </div>
                <!-- Sugestão 2 -->
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <img src="https://ui-avatars.com/api/?name=Soy&background=random" class="rounded-circle" width="32" height="32" alt="Sugg">
                        <div>
                            <span class="fw-bold d-block small">soy_fraineli</span>
                            <span class="text-muted" style="font-size: 0.7rem;">Seguido(a) por...</span>
                        </div>
                    </div>
                    <a href="#" class="text-primary fw-bold small text-decoration-none">Seguir</a>
                </div>
            </div>

            <div class="mt-5 text-muted" style="font-size: 0.7rem;">
                <p>Sobre • Ajuda • Imprensa • API • Carreiras • Privacidade • Termos • Localizações • Idioma • Meta Verified</p>
                <p class="mt-3">© 2026 VIDALEVE FROM PIETRO</p>
            </div>
        </div>
    </main>

    <!-- Bottom Navigation (Mobile Only) -->
    <nav class="bottom-nav">
        <a href="index.php" class="bottom-nav-link active"><i class="bi bi-house-door-fill"></i></a>
        <a href="#" class="bottom-nav-link"><i class="bi bi-search"></i></a>
        <a href="novo-treino.php" class="bottom-nav-link"><i class="bi bi-plus-square"></i></a>
        <a href="treinos.php" class="bottom-nav-link"><i class="bi bi-play-btn"></i></a>
        <a href="perfil.php" class="bottom-nav-link">
            <img src="https://ui-avatars.com/api/?name=Pietro&background=22c55e&color=000" class="rounded-circle" width="26" height="26" style="border: 1px solid #fff;" alt="Me">
        </a>
    </nav>

</div>

<?php include 'includes/footer.php'; ?>


