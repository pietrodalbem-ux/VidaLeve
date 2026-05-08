<?php include 'includes/header.php'; ?>

<div class="main-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="content-area">
        <header class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h3 fw-bold mb-1">Boa noite, Pietro! 🌙</h1>
                <p class="text-muted mb-0">Prepare-se para o treino de amanhã ou registre o de hoje.</p>
            </div>
            <div class="d-flex gap-3">
                <button class="btn btn-outline-secondary d-lg-none border-0 bg-surface-dark" id="sidebarToggle">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <div class="dropdown">
                    <div class="stat-card p-2 px-3 d-flex align-items-center gap-3" role="button" data-bs-toggle="dropdown" style="border-radius: 12px; cursor: pointer;">
                        <img src="https://ui-avatars.com/api/?name=Pietro&background=22c55e&color=000" class="rounded-circle" width="32" alt="Avatar">
                        <div class="d-none d-md-block">
                            <p class="mb-0 small fw-bold leading-none">Pietro</p>
                            <p class="mb-0 text-muted" style="font-size: 10px;">PRO MEMBER</p>
                        </div>
                        <i class="bi bi-chevron-down small text-muted"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-secondary border-opacity-25 mt-2">
                        <li><a class="dropdown-item py-2" href="perfil.php"><i class="bi bi-person me-2"></i> Perfil</a></li>
                        <li><a class="dropdown-item py-2" href="config.php"><i class="bi bi-gear me-2"></i> Configurações</a></li>
                        <li><hr class="dropdown-divider opacity-10"></li>
                        <li><a class="dropdown-item py-2 text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Sair</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Premium Stats Grid -->
        <div class="row g-4 mb-5">
            <div class="col-12 col-md-4">
                <div class="stat-card border-0 bg-surface-dark" style="background: linear-gradient(145deg, #18181b, #09090b);">
                    <div class="stat-icon icon-green">
                        <i class="bi bi-fire"></i>
                    </div>
                    <span class="text-muted small fw-bold tracking-wider">FREQUÊNCIA SEMANAL</span>
                    <h2 class="fw-black mb-0 mt-1">4 <small class="text-muted h6 fw-normal">treinos</small></h2>
                    <div class="mt-3 progress bg-dark" style="height: 6px;">
                        <div class="progress-bar" style="width: 80%; background-color: var(--primary-color);"></div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card border-0 bg-surface-dark" style="background: linear-gradient(145deg, #18181b, #09090b);">
                    <div class="stat-icon icon-blue">
                        <i class="bi bi-stopwatch-fill"></i>
                    </div>
                    <span class="text-muted small fw-bold tracking-wider">TEMPO TOTAL</span>
                    <h2 class="fw-black mb-0 mt-1">180 <small class="text-muted h6 fw-normal">minutos</small></h2>
                    <p class="text-info small mb-0 mt-2">
                        <i class="bi bi-lightning-fill"></i> 20% acima da meta
                    </p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card border-0 bg-surface-dark" style="background: linear-gradient(145deg, #18181b, #09090b);">
                    <div class="stat-icon icon-orange">
                        <i class="bi bi-droplet-fill"></i>
                    </div>
                    <span class="text-muted small fw-bold tracking-wider">CALORIAS ESTIMADAS</span>
                    <h2 class="fw-black mb-0 mt-1">1.250 <small class="text-muted h6 fw-normal">kcal</small></h2>
                    <p class="text-warning small mb-0 mt-2">
                        Meta: 1.500 kcal
                    </p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="stat-card border-0 bg-surface-dark p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Últimas Atividades</h5>
                        <a href="treinos.php" class="btn btn-sm btn-dark border-secondary border-opacity-25 px-3">Ver tudo</a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle border-0">
                            <thead>
                                <tr class="text-muted small">
                                    <th class="border-0">ATIVIDADE</th>
                                    <th class="border-0">DURAÇÃO</th>
                                    <th class="border-0">INTENSIDADE</th>
                                    <th class="border-0">GASTO</th>
                                    <th class="border-0">DATA</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="border-0">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="p-2 rounded-3 bg-secondary bg-opacity-10 text-primary">🏋️</div>
                                            <span class="fw-semibold">Musculação</span>
                                        </div>
                                    </td>
                                    <td class="border-0 text-muted">45 min</td>
                                    <td class="border-0"><span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">ALTA</span></td>
                                    <td class="border-0 fw-bold">450 kcal</td>
                                    <td class="border-0 text-muted small">Hoje, 10:30</td>
                                </tr>
                                <tr>
                                    <td class="border-0">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="p-2 rounded-3 bg-secondary bg-opacity-10 text-info">🏃</div>
                                            <span class="fw-semibold">Corrida</span>
                                        </div>
                                    </td>
                                    <td class="border-0 text-muted">30 min</td>
                                    <td class="border-0"><span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">MÉDIA</span></td>
                                    <td class="border-0 fw-bold">210 kcal</td>
                                    <td class="border-0 text-muted small">Ontem, 18:15</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-lg-4">
                <div class="stat-card border-0 bg-primary bg-opacity-10 h-100 p-4" style="border: 1px solid rgba(34, 197, 94, 0.1) !important;">
                    <h5 class="fw-bold mb-4">Meta do Mês</h5>
                    <div class="text-center py-4">
                        <div class="position-relative d-inline-block">
                            <svg width="120" height="120" viewBox="0 0 120 120">
                                <circle cx="60" cy="60" r="54" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="12"></circle>
                                <circle cx="60" cy="60" r="54" fill="none" stroke="var(--primary-color)" stroke-width="12" stroke-dasharray="339.292" stroke-dashoffset="101.787" stroke-linecap="round"></circle>
                            </svg>
                            <div class="position-absolute top-50 left-50 translate-middle">
                                <h3 class="mb-0 fw-bold">70%</h3>
                            </div>
                        </div>
                        <p class="mt-4 text-muted small px-3">Você está indo muito bem! Mais 6 treinos para atingir seu objetivo mensal.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>
