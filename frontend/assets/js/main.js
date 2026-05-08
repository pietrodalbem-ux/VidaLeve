document.addEventListener('DOMContentLoaded', function() {
    // Sidebar Toggle for Mobile
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickInsideToggle = sidebarToggle && sidebarToggle.contains(event.target);

        if (!isClickInsideSidebar && !isClickInsideToggle && sidebar.classList.contains('show')) {
            sidebar.classList.remove('show');
        }
    });

    // Example Login Logic Placeholder (Would integrate with PocketBase or PHP Backend)
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            // Simulation of loading
            const btn = loginForm.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Entrando...';
            btn.disabled = true;

            setTimeout(() => {
                window.location.href = 'dashboard.php';
            }, 1000);
        });
    }

    // Example Training Registration Logic
    const trainingForm = document.getElementById('trainingForm');
    if (trainingForm) {
        trainingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const duracao = parseInt(document.getElementById('duracao_minutos').value);
            const intensidade = document.getElementById('intensidade').value;
            let calorias = document.getElementById('calorias').value;

            // Business Rule: Calculate calories if empty
            if (!calorias) {
                let multiplier = 4; // Baixa
                if (intensidade === 'media') multiplier = 7;
                if (intensidade === 'alta') multiplier = 10;
                calorias = duracao * multiplier;
            }

            console.log('Dados do treino:', {
                tipo: document.getElementById('tipo_exercicio').value,
                data: document.getElementById('data_treino').value,
                duracao,
                intensidade,
                calorias
            });

            alert('Treino registrado com sucesso! (Simulação)');
            window.location.href = 'dashboard.php';
        });
    }

    // --- Feed Social Interactions ---
    
    // Toggle Like (Bicep)
    window.toggleLike = function(btn) {
        btn.classList.toggle('liked');
        const countSpan = btn.closest('.post-content').querySelector('.like-count');
        let count = parseInt(countSpan.textContent);
        
        if (btn.classList.contains('liked')) {
            count++;
        } else {
            count--;
        }
        countSpan.textContent = count + ' curtidas';
    };

    // Toggle Comments Section
    window.toggleComments = function(btn) {
        const postContent = btn.closest('.post-content');
        const commentsSection = postContent.querySelector('.comments-section');
        const isVisible = window.getComputedStyle(commentsSection).display !== 'none';
        
        commentsSection.style.display = isVisible ? 'none' : 'block';
    };

    // Check if comment input has text to enable 'Post' button
    window.checkCommentInput = function(input) {
        const postBtn = input.nextElementSibling;
        if (input.value.trim().length > 0) {
            postBtn.classList.add('active');
        } else {
            postBtn.classList.remove('active');
        }
    };

    // Post a real comment
    window.postComment = function(btn) {
        const input = btn.previousElementSibling;
        const commentText = input.value.trim();
        if (commentText === "") return;

        const commentsList = btn.closest('.comments-section').querySelector('.comments-list');
        
        // Create new comment element
        const commentItem = document.createElement('div');
        commentItem.className = 'comment-item';
        commentItem.innerHTML = `
            <img src="https://ui-avatars.com/api/?name=Pietro&background=22c55e&color=000" alt="Avatar">
            <div class="comment-bubble">
                <span class="fw-bold small">pietro_dalbem_</span>
                <p class="mb-0 small">${commentText}</p>
            </div>
        `;
        
        commentsList.appendChild(commentItem);
        
        // Clear input
        input.value = "";
        btn.classList.remove('active');
        
        // Scroll to bottom of comments
        commentsList.scrollTop = commentsList.scrollHeight;
    };
});

