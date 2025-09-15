<main class="app-main dashboard-bg">
    <div class="container-fluid py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                <!-- Título principal -->
                <div class="col-md-12">
                    <div class="dashboard-card shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="dashboard-hello mb-0 d-flex align-items-center flex-nowrap">
                                <i class="fas fa-tshirt" style="font-size:1.4rem; color:#176B87;"></i>
                                PRENDA
                                <span class="ms-3 dashboard-sub" style="font-size:1.1rem; font-weight:400; color:#888; white-space:nowrap;">Atelier</span>
                            </h2>
                            <a href="../controllers/ProductosController.php?action=list" class="btn dashboard-btn-primary">
                                <i class="fas fa-arrow-left"></i>
                                <span class="d-none d-md-inline">Volver a la lista</span>
                                <span class="d-inline d-md-none">Volver</span>
                            </a>
                        </div>
                        <!-- Nombre del producto debajo del título -->
                        <div class="mt-2 ms-1">
                            <span class="dashboard-sub" style="font-size:1.2rem; font-weight:500; color:#176B87; white-space:nowrap;">
                                <?php echo htmlspecialchars($producto['nombre_producto'] ?? 'Sin producto'); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <!-- Datos básicos del producto -->
                <div class="dashboard-card shadow-sm mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-8 mb-2">
                            <span class="dashboard-label">Descripción:</span>
                            <span class="dashboard-value"><?php echo htmlspecialchars($producto['descripcion'] ?? '-'); ?></span>
                            <br>
                            <span class="dashboard-label">Fecha del entrega:</span>
                            <span class="dashboard-value">
                                <?php echo !empty($producto['fecha_evento']) ? date('d/m/Y', strtotime($producto['fecha_evento'])) : '-'; ?>
                            </span>
                            <br>
                            <span class="dashboard-label">Estado:</span>
                            <span class="dashboard-value">
                                <?php
                                    $estados = [
                                        'pendiente'      => ['Pendiente',      'background:#bfc5ce; color:#555;'],
                                        'patronado'      => ['Patronado',      'background:#a3bffa; color:#234;'],
                                        'cortado'        => ['Cortado',        'background:#5bc0eb; color:#234;'],
                                        'para_probar'    => ['Para probar',    'background:#ffe066; color:#7a5a00;'],
                                        'para_modificar' => ['Para modificar', 'background:#ff922b; color:#fff;'],
                                        'para_entregar'  => ['Para entregar',  'background:#51cf66; color:#234;'],
                                        'entregado'      => ['Entregado',      'background:#099268; color:#fff;'],
                                                                'cancelado'      => ['Cancelado',      'background:#fa5252; color:#fff;']
                                    ];
                                    $estado = strtolower(str_replace(' ', '_', $producto['estado'] ?? ''));
                                    if (isset($estados[$estado])) {
                                        echo '<span style="display:inline-block;width:14px;height:14px;border-radius:50%;margin-right:8px;vertical-align:middle;'.$estados[$estado][1].'"></span>';
                                        echo '<span style="vertical-align:middle;">'.$estados[$estado][0].'</span>';
                                    } else {
                                        echo '<span class="badge bg-light text-dark">No especificado</span>';
                                    }
                                ?>
                            </span>
                              <br>
                            </span>
                                                    
                            <span class="dashboard-label">Tipo de servicio:</span>
                            <span class="dashboard-value">
                                <?php
                                    $servicio = strtolower(trim($producto['tipo_servicio'] ?? ''));
                                    if (strpos($servicio, 'confecci') !== false) {
                                        echo '<span class="badge-servicio badge-servicio-confeccion">Confección</span>';
                                    } elseif (strpos($servicio, 'arreglo') !== false) {
                                        echo '<span class="badge-servicio badge-servicio-arreglo">Arreglo</span>';
                                    } elseif (!empty($servicio)) {
                                        echo '<span class="badge-servicio badge-servicio-default">'.htmlspecialchars(ucfirst($servicio)).'</span>';
                                    } else {
                                        echo '<span class="badge-servicio badge-servicio-default">No especificado</span>';
                                    }
                                ?>
                            </span>
                        </div>
                        <div class="col-md-4 mb-2">
                            <span class="dashboard-label">Precio:</span>
                            <span class="dashboard-value"><?php echo isset($pagos['precio']) ? number_format($pagos['precio'], 2) . ' €' : '-'; ?></span>
                            <br>
                            <span class="dashboard-label">Pagado:</span>
                            <span class="dashboard-value text-success"><?php echo isset($pagos['total_pagado']) ? number_format($pagos['total_pagado'], 2) . ' €' : '0.00 €'; ?></span>
                            <br>
                            <span class="dashboard-label">Pendiente:</span>
                            <span class="dashboard-value text-danger"><?php echo isset($pagos['pendiente']) ? number_format($pagos['pendiente'], 2) . ' €' : '0.00 €'; ?></span>
                        </div>
                    </div>
                    <!-- Botones de acción: Editar y Eliminar -->
                    <div class="d-flex gap-2 justify-content-end mt-3 botones-accion-cita">
                        <a href="#" class="btn dashboard-btn-primary btn-editar-producto"
                           data-id="<?php echo $producto['id_producto']; ?>">
                            <i class="fas fa-pen me-1"></i>
                            Editar
                        </a>
                        <a href="#" class="btn dashboard-btn-primary btn-eliminar-producto"
                           data-href="../controllers/ProductosController.php?action=delete&id_producto=<?php echo $producto['id_producto']; ?>">
                            <i class="fas fa-trash-alt me-1"></i>
                            Eliminar
                        </a>
                    </div>
                </div>

                <!-- Galería de imágenes del producto -->
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="dashboard-card-title mb-2 d-flex align-items-center justify-content-between">
                        <span>
                            <i class="fas fa-images me-2" style="color:#176B87;"></i>
                            Imágenes del producto
                        </span>
                        <button class="btn btn-sm dashboard-btn-primary" data-bs-toggle="modal" data-bs-target="#modalSubirImagen">
                            <i class="fas fa-upload"></i>
                            <span class="d-none d-md-inline">Subir imagen</span>
                            <span class="d-inline d-md-none">Subir</span>
                        </button>
                    </div>
                    <div class="dashboard-card-section">
                        <div class="row g-3" id="galeria-producto">
                            <?php if (!empty($imagenes) && is_array($imagenes)): ?>
                                <?php foreach ($imagenes as $img): ?>
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="card h-100 shadow-sm">
                                            <a href="/<?php echo htmlspecialchars($img['url']); ?>" target="_blank">
                                                <img src="/<?php echo htmlspecialchars($img['url']); ?>" class="card-img-top" style="object-fit:cover; height:180px;">
                                            </a>
                                            <div class="card-body p-2 text-center">
                                                <form method="post" action="../controllers/ProductosController.php" style="display:inline;">
                                                    <input type="hidden" name="accion" value="delete_image">
                                                    <input type="hidden" name="id_imagen" value="<?php echo $img['id_imagen']; ?>">
                                                    <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar imagen">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12 text-muted text-center">No hay imágenes para este producto.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Cliente y Citas (Citas con mismo diseño que en clientes) -->
                <div class="row g-4">
                    <!-- Columna izquierda: Cliente asociado -->
                    <div class="col-md-6">
                        <a href="../controllers/ClientesController.php?action=show&id_cliente=<?php echo $cliente['id_cliente']; ?>" class="caja-secundaria-link">
                            <div class="caja-secundaria mb-4" style="background: #eaf1fb; border: 1.5px solid #bcd0ee;">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icono-caja">
                                        <i class="fas fa-user" style="font-size:1.7rem; color:#176B87;"></i>
                                    </div>
                                    <div>
                                        <div class="titulo-caja">
                                            <strong><?php echo htmlspecialchars($cliente['nombre'] ?? 'Sin cliente'); ?></strong>
                                        </div>
                                        <div style="font-size:13px; color:#888;">
                                            <?php echo !empty($cliente['telefono']) ? $cliente['telefono'] : ''; ?>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="dato-label">Correo</div>
                                    <div class="dato-valor"><?php echo htmlspecialchars($cliente['correo'] ?? '-'); ?></div>
                                    <div class="dato-label">Dirección</div>
                                    <div class="dato-valor"><?php echo htmlspecialchars($cliente['direccion'] ?? '-'); ?></div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- Columna derecha: Citas asociadas a este producto, mismo diseño que en clientes -->
                    <div class="col-md-6">
                        <div class="row g-3">
                            <?php
                            $hoy = date('Y-m-d H:i:s');
                            $citas_futuras = [];
                            if (!empty($citas) && is_array($citas)) {
                                foreach ($citas as $cita) {
                                    if (!empty($cita['fecha_cita']) && $cita['fecha_cita'] >= $hoy) {
                                        $citas_futuras[] = $cita;
                                    }
                                }
                            }
                            ?>
                            <?php if (!empty($citas_futuras)): ?>
                                <?php foreach ($citas_futuras as $cita): ?>
                                    <div class="col-12">
                                        <a href="../controllers/CitasController.php?action=show&id_cita=<?php echo $cita['id_cita']; ?>" class="caja-secundaria-link">
                                            <div class="caja-secundaria mb-2" style="background: #eaf1fb; border: 1.5px solid #bcd0ee;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <div class="icono-caja">
                                                        <i class="fas fa-calendar-check" style="font-size:1.7rem; color:#176B87;"></i>
                                                    </div>
                                                    <div>
                                                        <div class="titulo-caja">
                                                            <strong><?php echo date('d/m/Y H:i', strtotime($cita['fecha_cita'])); ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="dato-label">Tipo</div>
                                                <div class="dato-valor d-flex align-items-center mb-1">
                                                    <?php
                                                        $tipo = $cita['tipo_cita'] ?? '';
                                                        $etiquetas = [
                                                            'primera' => 'Primera',
                                                            'prueba' => 'Prueba',
                                                            'seguimiento' => 'Seguimiento',
                                                            'entrega' => 'Entrega',
                                                            'final' => 'Final'
                                                        ];
                                                        $clases = [
                                                            'primera' => 'badge-tipo badge-tipo-primera',
                                                            'prueba' => 'badge-tipo badge-tipo-prueba',
                                                            'seguimiento' => 'badge-tipo badge-tipo-seguimiento',
                                                            'entrega' => 'badge-tipo badge-tipo-entrega',
                                                            'final' => 'badge-tipo badge-tipo-final'
                                                        ];
                                                        if (isset($etiquetas[$tipo])) {
                                                            echo '<span class="'.$clases[$tipo].'">'.$etiquetas[$tipo].'</span>';
                                                        } else {
                                                            echo '<span class="badge-tipo badge-tipo-default">Sin tipo</span>';
                                                        }
                                                    ?>
                                                </div>
                                                <?php if (!empty($cita['tipo_servicio'])): ?>
                                                    <div class="dato-label">Servicio</div>
                                                    <div class="dato-valor">
                                                        <span style="color:#176B87;"><?php echo htmlspecialchars($cita['tipo_servicio']); ?></span>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (!empty($cita['nombre_producto'])): ?>
                                                    <div class="dato-label">Producto</div>
                                                    <div class="dato-valor">
                                                        <span style="color:#176B87;"><?php echo htmlspecialchars($cita['nombre_producto']); ?></span>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="d-flex gap-2 justify-content-end mt-3">
                                                    <a href="../controllers/CitasController.php?action=edit&id_cita=<?php echo $cita['id_cita']; ?>" class="btn dashboard-btn-primary btn-sm">
                                                        <i class="fas fa-pen me-1"></i> Editar
                                                    </a>
                                                    <a href="../controllers/CitasController.php?action=delete&id_cita=<?php echo $cita['id_cita']; ?>" class="btn dashboard-btn-primary btn-sm btn-eliminar-cita">
                                                        <i class="fas fa-trash-alt me-1"></i> Eliminar
                                                    </a>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="caja-secundaria mb-2" style="background: #eaf1fb; border: 1.5px solid #bcd0ee;">
                                        <div class="dashboard-value text-muted">No hay citas próximas asociadas a este producto.</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                                <!-- Pagos y su historial -->
                <div class="dashboard-card shadow-sm mb-4">
                    <div class="dashboard-card-title mb-2">
                        Pagos
                    </div>
                    <div class="dashboard-card-section">
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span>Precio total</span>
                                <span class="fw-bold"><?php echo number_format($pagos['precio'], 2); ?> €</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span>Pagado</span>
                                <span class="text-success fw-bold"><?php echo number_format($pagos['total_pagado'], 2); ?> €</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span>Pendiente</span>
                                <span class="text-danger fw-bold"><?php echo number_format($pagos['pendiente'], 2); ?> €</span>
                            </li>
                        </ul>
                        <div class="dashboard-label mb-2">Registrar nuevo pago</div>
                        <?php if ($pagos['pendiente'] > 0): ?>
                            <form id="form-pago" action="../controllers/PagosProductosController.php" method="POST" class="mb-3">
                                <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0.01" max="<?php echo $pagos['pendiente']; ?>" name="cantidad" id="input-cantidad" class="form-control" placeholder="Cantidad a pagar" required>
                                    <select name="metodo_pago" class="form-select" required>
                                        <option value="">Método de pago</option>
                                        <option value="efectivo">Efectivo</option>
                                        <option value="tarjeta">Tarjeta</option>
                                        <option value="bizum">Bizum</option>
                                    </select>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-euro-sign"></i> Añadir pago
                                    </button>
                                </div>
                            </form>
                        <?php else: ?>
                            <span class="badge bg-success mb-3" style="font-size:1rem;"><i class="fas fa-check-circle"></i> Pagado</span>
                        <?php endif; ?>
                        <?php if (!empty($historial_pagos)): ?>
                            <div class="dashboard-label mt-3">Historial de pagos</div>
                            <ul class="list-group list-group-flush mb-3">
                                <?php foreach ($historial_pagos as $pago): ?>
                                    <?php if (!isset($pago['id_pago'])) continue; ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <span><?php echo date('d/m/Y', strtotime($pago['fecha_pago'])); ?></span>
                                        <span class="fw-bold"><?php echo number_format($pago['cantidad'], 2); ?> €</span>
                                        <span class="badge bg-info text-dark"><?php echo ucfirst($pago['metodo_pago']); ?></span>
                                        <div class="d-flex align-items-center gap-2">
                                            <!-- Botón editar pago -->
                                            <button type="button"
                                                class="btn btn-outline-primary btn-sm rounded-circle btn-editar-pago"
                                                data-id="<?php echo $pago['id_pago']; ?>"
                                                data-cantidad="<?php echo $pago['cantidad']; ?>"
                                                data-fecha="<?php echo $pago['fecha_pago']; ?>"
                                                data-metodo="<?php echo $pago['metodo_pago']; ?>"
                                                title="Editar pago"
                                                style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <!-- Botón eliminar pago REAL -->
                                            <form method="post" action="../controllers/ProductosController.php" style="display:inline;">
                                                <input type="hidden" name="accion" value="delete">
                                                <input type="hidden" name="id_pago" value="<?php echo $pago['id_pago']; ?>">
                                                <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">
                                                <button type="submit"
                                                    class="btn btn-outline-danger btn-sm rounded-circle"
                                                    title="Eliminar pago"
                                                    style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
</main>
                <!-- Modal para subir imagen -->
                <div class="modal fade" id="modalSubirImagen" tabindex="-1" aria-labelledby="modalSubirImagenLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <form id="form-subir-imagen" class="modal-content" method="post" action="../controllers/ProductosController.php" enctype="multipart/form-data">
                      <input type="hidden" name="accion" value="upload_image">
                      <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">
                      <div class="modal-header">
                        <h5 class="modal-title" id="modalSubirImagenLabel">
                            <i class="fas fa-upload me-2"></i>Subir imagen
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-3">
                            <label for="inputImagen" class="form-label">Selecciona una imagen</label>
                            <input class="form-control" type="file" id="inputImagen" name="imagen" accept="image/*" required>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn dashboard-btn-primary">
                            <i class="fas fa-upload"></i> Subir
                        </button>
                      </div>
                    </form>
                  </div>
                </div>



                <!-- Modal Leyenda de Estados -->
                <div class="modal fade" id="modalLeyendaEstados" tabindex="-1" aria-labelledby="modalLeyendaEstadosLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content shadow-sm" style="border-radius: 14px; border: none;">
                      <div class="modal-header" style="background: #fff; border-bottom: 1px solid #f0f1f6; border-radius: 14px 14px 0 0;">
                        <h5 class="modal-title" id="modalLeyendaEstadosLabel" style="color:#222; font-weight:600;">Leyenda de estados</h5>
                      </div>
                      <div class="modal-body" style="background: #fafbfc;">
                        <table class="table table-sm mb-0" style="font-size: 0.98rem;">
                            <tbody>
                                <tr>
                                    <td style="width:32px;">
                                        <span style="display:inline-block;width:16px;height:16px;border-radius:50%;background:#bfc5ce;"></span>
                                    </td>
                                    <td><strong>Pendiente</strong></td>
                                    <td>No se ha empezado la prenda.</td>
                                </tr>
                                <tr>
                                    <td>
                                        <span style="display:inline-block;width:16px;height:16px;border-radius:50%;background:#a3bffa;"></span>
                                    </td>
                                    <td><strong>Patronado</strong></td>
                                    <td>Preparado y listo para que se corte, patrones hechos.</td>
                                </tr>
                                <tr>
                                    <td>
                                        <span style="display:inline-block;width:16px;height:16px;border-radius:50%;background:#5bc0eb;"></span>
                                    </td>
                                    <td><strong>Cortado</strong></td>
                                    <td>Listo para ser montado y cosido.</td>
                                </tr>
                                <tr>
                                    <td>
                                        <span style="display:inline-block;width:16px;height:16px;border-radius:50%;background:#ffe066;"></span>
                                    </td>
                                    <td><strong>Para probar</strong></td>
                                    <td>Pendiente de prueba con la clienta (en retor o en su tela).</td>
                                </tr>
                                <tr>
                                    <td>
                                        <span style="display:inline-block;width:16px;height:16px;border-radius:50%;background:#ff922b;"></span>
                                    </td>
                                    <td><strong>Para modificar</strong></td>
                                    <td>Hay que retocar algo de la prenda para volver a probarlo.</td>
                                </tr>
                                <tr>
                                    <td>
                                        <span style="display:inline-block;width:16px;height:16px;border-radius:50%;background:#51cf66;"></span>
                                    </td>
                                    <td><strong>Para entregar</strong></td>
                                    <td>Esperando a que la clienta venga a recogerlo.</td>
                                </tr>
                                <tr>
                                    <td>
                                        <span style="display:inline-block;width:16px;height:16px;border-radius:50%;background:#099268;"></span>
                                    </td>
                                    <td><strong>Entregado</strong></td>
                                    <td>La prenda ha sido entregado al cliente.</td>
                                </tr>
                            </tbody>
                        </table>
                      </div>
                      <div class="modal-footer" style="background: #fafbfc; border-top: 1px solid #f0f1f6; border-radius: 0 0 14px 14px;">
                        <button type="button" class="btn dashboard-btn-outline" data-bs-dismiss="modal">Cerrar</button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Modal Editar Producto -->
                <div class="modal fade" id="modalEditarProducto" tabindex="-1" aria-labelledby="modalEditarProductoLabel" aria-hidden="true">
                  <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header">
                          <h5 class="modal-title dashboard-hello mb-0 d-flex align-items-center flex-nowrap" style="color: #176B87;">
                              <span class="icono-caja">
                                  <i class="fas fa-tshirt me-2" style="font-size:1.7rem; color:#176B87;"></i>
                              </span>
                              <span class="ms-2">EDITAR PRENDA ATELIER</span>
                          </h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                      </div>
                      <div class="modal-body"></div>
                    </div>
                  </div>
                </div>

                <!-- Modal Editar Pago -->
                <div class="modal fade" id="modalEditarPago" tabindex="-1" aria-labelledby="modalEditarPagoLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <form id="formEditarPago" method="post" action="../controllers/PagosProductosController.php">
                      <input type="hidden" name="accion" value="editar">
                      <input type="hidden" name="id_pago" id="edit-id-pago">
                      <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">EDITAR PAGO DE PRENDA ATELIER</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <div class="mb-3">
                            <label>Importe</label>
                            <input type="number" step="0.01" name="cantidad" id="edit-cantidad" class="form-control" required>
                          </div>
                          <div class="mb-3">
                            <label>Fecha</label>
                            <input type="date" name="fecha_pago" id="edit-fecha" class="form-control" required>
                          </div>
                          <div class="mb-3">
                            <label>Método de pago</label>
                            <select name="metodo_pago" id="edit-metodo" class="form-control" required>
                                <option value="">Método de pago</option>
                                <option value="efectivo">Efectivo</option>
                                <option value="tarjeta">Tarjeta</option>
                                <option value="bizum">Bizum</option>
                            </select>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
            </div>
        </div>
    </div>

<script>
<?php if ($pagos['pendiente'] > 0): ?>
// Confirmación directa al agregar un pago
document.getElementById('form-pago').addEventListener('submit', function(e) {
    e.preventDefault();
    var max = parseFloat(document.getElementById('input-cantidad').max);
    var min = parseFloat(document.getElementById('input-cantidad').min);
    var valor = parseFloat(document.getElementById('input-cantidad').value);

    if (isNaN(valor) || valor < min) {
        Swal.fire({
            icon: 'warning',
            title: 'Cantidad inválida',
            text: 'El pago debe ser mayor que 0 y no negativo.'
        });
        return false;
    }
    if (valor > max) {
        Swal.fire({
            icon: 'warning',
            title: 'Pago demasiado alto',
            text: 'El pago no puede superar el pendiente.'
        });
        return false;
    }

    var form = e.target;
    var formData = new FormData(form);
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        Swal.fire({
            icon: 'success',
            title: 'Pago registrado',
            text: 'El pago se ha añadido correctamente.',
            timer: 1500,
            showConfirmButton: false
        });
        setTimeout(function() {
            location.reload();
        }, 1500);
    });
});
<?php endif; ?>

document.addEventListener('DOMContentLoaded', function() {
    // Confirmación directa al editar un pago
    document.getElementById('formEditarPago').addEventListener('submit', function(e) {
        e.preventDefault();
        var form = e.target;
        var formData = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            Swal.fire({
                icon: 'success',
                title: 'Pago editado',
                text: 'El pago se ha editado correctamente.',
                timer: 1500,
                showConfirmButton: false
            });
            setTimeout(function() {
                var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarPago'));
                if (modal) modal.hide();
                location.reload();
            }, 1500);
        });
    });

    // --- Eliminar pago con confirmación y mensaje ---
    document.querySelectorAll('form[action="../controllers/ProductosController.php"]').forEach(function(form) {
        if (form.querySelector('input[name="accion"][value="delete"]')) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Eliminar pago?',
                    text: 'Esta acción no se puede deshacer. ¿Seguro que quieres eliminar este pago?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var formData = new FormData(form);
                        fetch(form.action, {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.text())
                        .then(data => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Pago eliminado',
                                text: 'El pago ha sido eliminado correctamente.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        });
                    }
                });
            });
        }
    });

    // Botón editar producto (AJAX)
    document.querySelectorAll('.btn-editar-producto').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idProducto = this.getAttribute('data-id');
            fetch('../controllers/ProductosController.php?action=edit&id_producto=' + idProducto + '&modal=1')
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#modalEditarProducto .modal-body').innerHTML = html;
                    var modal = new bootstrap.Modal(document.getElementById('modalEditarProducto'));
                    modal.show();
                });
        });
    });

    // Botón eliminar producto (SweetAlert2)
    document.querySelectorAll('.btn-eliminar-producto').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var href = this.getAttribute('data-href');
            Swal.fire({
                title: '¿Eliminar producto?',
                text: 'Esta acción no se puede deshacer. ¿Seguro que quieres eliminar este producto?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });

    // Enviar el formulario de edición por AJAX y mostrar alerta igual que en index
    document.body.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'formEditarProducto') {
            e.preventDefault();
            var form = e.target;
            var formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim().toLowerCase() === 'ok') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Producto editado!',
                        text: 'El producto se ha editado correctamente.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditarProducto'));
                        if (modal) modal.hide();
                        // Recarga la página de detalles
                        location.reload();
                    }, 1500);
                } else {
                    document.querySelector('#modalEditarProducto .modal-body').innerHTML = data;
                }
            });
        }
    });

    // --- Editar pago (abrir modal con datos) ---
    document.querySelectorAll('.btn-editar-pago').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('edit-id-pago').value = this.dataset.id;
            document.getElementById('edit-cantidad').value = this.dataset.cantidad;
            document.getElementById('edit-fecha').value = this.dataset.fecha;
            document.getElementById('edit-metodo').value = this.dataset.metodo || '';
            var modal = new bootstrap.Modal(document.getElementById('modalEditarPago'));
            modal.show();
        });
    });

    // Subida de imagen por AJAX y mensaje de confirmación
    var formSubirImagen = document.getElementById('form-subir-imagen');
    if (formSubirImagen) {
        formSubirImagen.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                Swal.fire({
                    icon: 'success',
                    title: 'Imagen subida',
                    text: 'La imagen se ha subido correctamente.',
                    timer: 1500,
                    showConfirmButton: false
                });
                setTimeout(function() {
                    location.reload();
                }, 1500);
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo subir la imagen.'
                });
            });
        });
    }

    // Eliminar imagen con confirmación SweetAlert2
    document.querySelectorAll('form[action="../controllers/ProductosController.php"]').forEach(function(form) {
        if (form.querySelector('input[name="accion"][value="delete_image"]')) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Eliminar imagen?',
                    text: 'Esta acción eliminará la imagen de forma permanente. ¿Deseas continuar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var formData = new FormData(form);
                        fetch(form.action, {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.text())
                        .then(data => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Imagen eliminada',
                                text: 'La imagen ha sido eliminada correctamente.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        });
                    }
                });
            });
        }
    });

    // Confirmar eliminación de cita con SweetAlert2
    document.querySelectorAll('.btn-eliminar-cita').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var href = this.getAttribute('href');
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
});
</script>