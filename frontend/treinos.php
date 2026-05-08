<?php include 'includes/header.php'; ?>

<div class="main-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="content-area">
        <header class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1 text-white">Histórico de Treinos</h2>
                <p class="text-muted mb-0">Acompanhe sua evolução ao longo do tempo.</p>
            </div>
            <a href="novo-treino.php" class="btn btn-primary px-4 py-2">
                <i class="bi bi-plus-lg me-2"></i> Adicionar
            </a>
        </header>

        <!-- Premium Filters -->
        <div class="stat-card border-0 bg-surface-dark mb-4 p-4 shadow-sm">
            <form class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-muted mb-2">BUSCAR ATIVIDADE</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary border-opacity-25 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control bg-dark border-secondary border-opacity-25 text-white" placeholder="Ex: Musculação">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-muted mb-2">PERÍODO</label>
                    <select class="form-select bg-dark border-secondary border-opacity-25 text-white">
                        <option value="">Todos os tempos</option>
                        <option value="today">Hoje</option>
                        <option value="week">Esta semana</option>
                        <option value="month" selected>Este mês</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <button type="submit" class="btn btn-dark border-secondary border-opacity-25 w-100 py-2">
                        <i class="bi bi-sliders me-2"></i> Aplicar Filtros
                    </button>
                </div>
            </form>
        </div>

        <div class="stat-card border-0 p-0 overflow-hidden shadow-lg">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-muted small">
                            <th class="ps-4 border-0 py-3">ATIVIDADE</th>
                            <th class="border-0 py-3">DURAÇÃO</th>
                            <th class="border-0 py-3">INTENSIDADE</th>
                            <th class="border-0 py-3">CALORIAS</th>
                            <th class="border-0 py-3">DATA</th>
                            <th class="pe-4 text-end border-0 py-3">AÇÕES</th>
                        </tr>
                    </thead>
                    <tbody class="border-top border-secondary border-opacity-10">
                        <?php
                        $treinos = [
                            ['tipo' => 'Musculação', 'icon' => '🏋️', 'duracao' => 45, 'intensidade' => 'Alta', 'badge' => 'danger', 'calorias' => 450, 'data' => 'Hoje, 10:30'],
                            ['tipo' => 'Corrida', 'icon' => '🏃', 'duracao' => 30, 'intensidade' => 'Média', 'badge' => 'warning', 'calorias' => 210, 'data' => 'Ontem, 18:15'],
                            ['tipo' => 'Yoga', 'icon' => '🧘', 'duracao' => 60, 'intensidade' => 'Baixa', 'badge' => 'success', 'calorias' => 120, 'data' => '04 Mai, 07:00'],
                            ['tipo' => 'Ciclismo', 'icon' => '🚴', 'duracao' => 90, 'intensidade' => 'Alta', 'badge' => 'danger', 'calorias' => 800, 'data' => '02 Mai, 16:30'],
                            ['tipo' => 'Caminhada', 'icon' => '🚶', 'duracao' => 40, 'intensidade' => 'Baixa', 'badge' => 'success', 'calorias' => 160, 'data' => '01 Mai, 19:00'],
                        ];

                        foreach ($treinos as $t):
                        ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="p-2 rounded-3 bg-secondary bg-opacity-10"><?php echo $t['icon']; ?></div>
                                    <span class="fw-semibold text-white"><?php echo $t['tipo']; ?></span>
                                </div>
                            </td>
                            <td class="py-3 text-muted"><?php echo $t['duracao']; ?> min</td>
                            <td class="py-3"><span class="badge bg-<?php echo $t['badge']; ?> bg-opacity-10 text-<?php echo $t['badge']; ?> border border-<?php echo $t['badge']; ?> border-opacity-25"><?php echo strtoupper($t['intensidade']); ?></span></td>
                            <td class="py-3 fw-bold text-white"><?php echo $t['calorias']; ?> kcal</td>
                            <td class="py-3 text-muted small"><?php echo $t['data']; ?></td>
                            <td class="pe-4 py-3 text-end">
                                <button class="btn btn-icon-sm btn-dark border-secondary border-opacity-25 me-1"><i class="bi bi-pencil-square"></i></button>
                                <button class="btn btn-icon-sm btn-dark border-secondary border-opacity-25 text-danger"><i class="bi bi-trash3-fill"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 bg-dark bg-opacity-50 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
                <span class="small text-muted">Mostrando 5 de 42 registros</span>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><a class="page-link bg-dark border-secondary border-opacity-25 text-muted" href="#">Anterior</a></li>
                        <li class="page-item active"><a class="page-link bg-primary border-primary text-black fw-bold" href="#">1</a></li>
                        <li class="page-item"><a class="page-link bg-dark border-secondary border-opacity-25 text-muted" href="#">2</a></li>
                        <li class="page-item"><a class="page-link bg-dark border-secondary border-opacity-25 text-muted" href="#">Próximo</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
</div>

<style>
.btn-icon-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    border-radius: 8px;
}
</style>

<?php include 'includes/footer.php'; ?>
