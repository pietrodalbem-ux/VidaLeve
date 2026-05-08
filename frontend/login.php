<?php include 'includes/header.php'; ?>

<div class="login-container">
    <div class="login-card">
        <div class="brand-logo">
            <i class="bi bi-shield-check"></i>
            <span>VidaLeve</span>
        </div>
        
        <h1 class="h3 mb-2 fw-bold">Bem-vindo</h1>
        <p class="text-muted mb-4">Acesse sua conta para continuar sua jornada.</p>
        
        <form id="loginForm">
            <div class="mb-3">
                <label for="email" class="form-label text-muted small fw-bold">E-MAIL</label>
                <input type="email" class="form-control" id="email" placeholder="nome@exemplo.com" required>
            </div>
            
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label text-muted small fw-bold mb-0">SENHA</label>
                    <a href="#" class="small text-decoration-none fw-semibold text-primary">Esqueceu?</a>
                </div>
                <input type="password" class="form-control" id="password" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 mb-4">
                Entrar na Conta
            </button>
            
            <div class="text-center">
                <p class="mb-0 small text-muted">
                    Não tem uma conta? <a href="register.php" class="fw-bold text-decoration-none text-primary">Cadastre-se</a>
                </p>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
