<?php include 'includes/header.php'; ?>

<div class="main-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="content-area">
        <header class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1 text-white">Registrar Treino</h2>
                <p class="text-muted mb-0">Transforme suor em progresso.</p>
            </div>
            <a href="dashboard.php" class="btn btn-dark border-secondary border-opacity-25 px-4">
                <i class="bi bi-arrow-left me-2"></i> Voltar
            </a>
        </header>

        <div class="row">
            <div class="col-12 col-xl-8">
                <div class="stat-card border-0 shadow-lg">
                    <form id="trainingForm">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="tipo_exercicio" class="form-label small fw-bold text-muted mb-2">O QUE VOCÊ TREINOU?</label>
                                <select class="form-select bg-dark border-secondary border-opacity-25 text-white py-2" id="tipo_exercicio" required>
                                    <option value="" selected disabled>Escolha o exercício...</option>
                                    <option value="Musculação">Musculação</option>
                                    <option value="Corrida">Corrida</option>
                                    <option value="Ciclismo">Ciclismo</option>
                                    <option value="Natação">Natação</option>
                                    <option value="Yoga">Yoga</option>
                                    <option value="Crossfit">Crossfit</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="data_treino" class="form-label small fw-bold text-muted mb-2">QUANDO?</label>
                                <input type="date" class="form-control bg-dark border-secondary border-opacity-25 text-white py-2" id="data_treino" max="<?php echo date('Y-m-d'); ?>" required>
                            </div>

                            <div class="col-md-4">
                                <label for="duracao_minutos" class="form-label small fw-bold text-muted mb-2">DURAÇÃO (MIN)</label>
                                <div class="input-group">
                                    <input type="number" class="form-control bg-dark border-secondary border-opacity-25 text-white" id="duracao_minutos" placeholder="0" min="1" required>
                                    <span class="input-group-text bg-secondary bg-opacity-10 border-secondary border-opacity-25 text-muted small">min</span>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="intensidade" class="form-label small fw-bold text-muted mb-2">INTENSIDADE</label>
                                <select class="form-select bg-dark border-secondary border-opacity-25 text-white py-2" id="intensidade" required>
                                    <option value="baixa">Baixa</option>
                                    <option value="media" selected>Média</option>
                                    <option value="alta">Alta</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="calorias" class="form-label small fw-bold text-muted mb-2">CALORIAS (OPCIONAL)</label>
                                <input type="number" class="form-control bg-dark border-secondary border-opacity-25 text-white py-2" id="calorias" placeholder="Calculamos pra você">
                            </div>

                            <div class="col-12 mt-5">
                                <div class="d-flex justify-content-end gap-3">
                                    <button type="reset" class="btn btn-link text-muted text-decoration-none px-4">Limpar</button>
                                    <button type="submit" class="btn btn-primary px-5 py-2">Salvar Treino</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-12 col-xl-4 mt-4 mt-xl-0">
                <div class="stat-card border-0 bg-dark text-white shadow-sm h-100 d-flex flex-column justify-content-center p-4">
                    <div class="text-center mb-4">
                        <div class="p-3 bg-primary bg-opacity-10 rounded-circle d-inline-block mb-3">
                            <i class="bi bi-info-circle text-primary fs-3"></i>
                        </div>
                        <h5 class="fw-bold">Dica de Gasto Calórico</h5>
                    </div>
                    <p class="small text-muted mb-4">Nossa estimativa leva em conta a intensidade média mundial para cada nível:</p>
                    
                    <div class="list-group list-group-flush bg-transparent">
                        <div class="list-group-item bg-transparent border-secondary border-opacity-10 px-0 d-flex justify-content-between align-items-center">
                            <span class="small">Intensidade Alta</span>
                            <span class="badge bg-danger bg-opacity-10 text-danger">~10 kcal/min</span>
                        </div>
                        <div class="list-group-item bg-transparent border-secondary border-opacity-10 px-0 d-flex justify-content-between align-items-center">
                            <span class="small">Intensidade Média</span>
                            <span class="badge bg-warning bg-opacity-10 text-warning">~7 kcal/min</span>
                        </div>
                        <div class="list-group-item bg-transparent border-0 px-0 d-flex justify-content-between align-items-center">
                            <span class="small">Intensidade Baixa</span>
                            <span class="badge bg-success bg-opacity-10 text-success">~4 kcal/min</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>
