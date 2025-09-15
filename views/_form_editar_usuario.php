<?php
// Si no existe $usuario_data, lo obtengo de la sesión
if (!isset($usuario_data)) {
    $usuario_data = isset($_SESSION['usuario_data']) ? $_SESSION['usuario_data'] : [];
}
?>
<!-- Formulario para editar los datos del usuario -->
<form action="/controllers/UsuariosController.php" method="POST" enctype="multipart/form-data" id="formEditarUsuario" autocomplete="off">
    <input type="hidden" name="action" value="editar">
    <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($usuario_data['id_usuario']); ?>">
    <div class="mb-3 text-center">
        <!-- Foto de perfil actual o imagen por defecto -->
        <?php if (!empty($usuario_data['imagen_usuario'])): ?>
            <img src="/<?php echo htmlspecialchars($usuario_data['imagen_usuario']); ?>" class="rounded-circle mb-2" style="width:80px; height:80px; object-fit:cover; border:2px solid #825ee4;">
        <?php else: ?>
            <span class="user-image rounded-circle bg-secondary d-inline-block mb-2" style="width:80px; height:80px; border:2px solid #825ee4; display:inline-block;"></span>
        <?php endif; ?>
        <div>
            <!-- Campo para cambiar la foto de perfil -->
            <label class="form-label mt-2">Cambiar foto de perfil</label>
            <input type="file" class="form-control" name="imagen_usuario" accept="image/*">
        </div>
    </div>
    <div class="mb-3">
        <!-- Campo para editar el nombre -->
        <label class="form-label" for="nombre_usuario">Nombre</label>
        <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" value="<?php echo htmlspecialchars($usuario_data['nombre_usuario']); ?>" required>
    </div>
    <div class="mb-3">
        <!-- Campo para editar el correo electrónico -->
        <label class="form-label" for="correo_usuario">Correo electrónico</label>
        <input type="email" class="form-control" id="correo_usuario" name="correo_usuario" value="<?php echo htmlspecialchars($usuario_data['correo_usuario']); ?>" required>
    </div>
    <div class="mb-3">
        <!-- Campo para cambiar la contraseña (opcional) -->
        <label class="form-label" for="contrasena_usuario">Nueva contraseña <span class="text-muted">(opcional)</span></label>
        <input type="password" class="form-control" id="contrasena_usuario" name="contrasena_usuario" placeholder="Dejar en blanco para no cambiar">
    </div>
    <div class="mb-3">
        <!-- Campo solo lectura para mostrar el rol del usuario -->
        <label class="form-label" for="rol">Rol</label>
        <input type="text" class="form-control" id="rol" name="rol" value="<?php echo htmlspecialchars($usuario_data['rol']); ?>" readonly>
    </div>
    <div class="d-grid gap-2">
        <!-- Botón para guardar los cambios -->
        <button type="submit" class="btn dashboard-btn-primary">
            <i class="fas fa-save me-1"></i> Guardar cambios
        </button>
    </div>
</form>