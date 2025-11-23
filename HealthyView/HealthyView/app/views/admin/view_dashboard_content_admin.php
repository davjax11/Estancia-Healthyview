<?php
/**
 * Vista Dashboard Admin
 * Variables: $stats (array)
 */
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Panel de Control</h1>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Pacientes Activos</h6>
                        <h2 class="mt-2 mb-0"><?php echo $stats['pacientes']; ?></h2>
                    </div>
                    <i class="bi bi-people-fill fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="index.php?action=managePacientes" class="text-white text-decoration-none small">Gestionar <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Médicos Activos</h6>
                        <h2 class="mt-2 mb-0"><?php echo $stats['medicos']; ?></h2>
                    </div>
                    <i class="bi bi-person-badge-fill fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="index.php?action=manageMedicos" class="text-white text-decoration-none small">Gestionar <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Total Citas</h6>
                        <h2 class="mt-2 mb-0"><?php echo $stats['citas']; ?></h2>
                    </div>
                    <i class="bi bi-calendar-check fs-1 opacity-50"></i>
                </div>
            </div>
             <div class="card-footer bg-transparent border-0">
                <a href="index.php?action=manageReportes" class="text-white text-decoration-none small">Ver Reportes <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Actividad Foro</h6>
                        <h2 class="mt-2 mb-0"><?php echo $stats['posts']; ?></h2>
                    </div>
                    <i class="bi bi-chat-quote-fill fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<h4 class="mt-4 mb-3">Gestión del Sistema</h4>
<div class="row">
    <div class="col-md-4">
        <div class="list-group shadow-sm">
            <a href="index.php?action=manageReportes" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div><i class="bi bi-graph-up me-2 text-primary"></i> Ver Reportes Estadísticos</div>
                <i class="bi bi-chevron-right text-muted"></i>
            </a>
            <a href="index.php?action=manageAdmins" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div><i class="bi bi-shield-lock me-2 text-danger"></i> Gestionar Administradores</div>
                <i class="bi bi-chevron-right text-muted"></i>
            </a>
             <a href="index.php?action=manageActividades" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div><i class="bi bi-list-check me-2 text-success"></i> Catálogo de Actividades</div>
                <i class="bi bi-chevron-right text-muted"></i>
            </a>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <h5 class="card-title text-muted">Seguridad de Datos</h5>
                <p class="card-text mb-1">Realiza una copia de seguridad de la base de datos actual.</p>
                
                <p class="small text-success mb-3">
                    <i class="bi bi-clock-history"></i> Último: <strong><?php echo $ultimoRespaldo; ?></strong>
                </p>
                <a href="index.php?action=manageBackups" class="btn btn-dark">
                    <i class="bi bi-database-down me-2"></i> Ir a Respaldos
                </a>
            </div>
        </div>
    </div>
</div>

<h4 class="mt-4 mb-3 text-secondary">Actividad Reciente del Sistema</h4>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Fecha y Hora</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>IP</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listaSesiones)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">No hay registros de sesión recientes.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($listaSesiones as $sesion): ?>
                            <tr>
                                <td class="ps-4 small"><?php echo date("d/m/Y h:i A", strtotime($sesion['fechaInicio'])); ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($sesion['nombreUsuario']); ?></td>
                                <td>
                                    <?php 
                                        // Colores según el rol
                                        $badge = 'bg-secondary';
                                        if ($sesion['tipoUsuario'] == 'Administrador') $badge = 'bg-dark';
                                        if ($sesion['tipoUsuario'] == 'Medico') $badge = 'bg-success';
                                        if ($sesion['tipoUsuario'] == 'Paciente') $badge = 'bg-primary';
                                    ?>
                                    <span class="badge <?php echo $badge; ?>"><?php echo htmlspecialchars($sesion['tipoUsuario']); ?></span>
                                </td>
                                <td class="small text-muted"><?php echo htmlspecialchars($sesion['ipAcceso']); ?></td>
                                <td>
                                    <?php if ($sesion['estado'] == 'Activa'): ?>
                                        <span class="badge bg-success rounded-pill">En línea</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark border">Cerrada</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>