<?php
    // Formulario de producto. Lo usan producto_formulario.php y el panel del encargado.
    // Espera el arreglo $p con: modo, codigo, nombre, categoria, precio, existencias, descripcion, imagen_actual
    $editando = ($p["modo"] == "editar");
?>
                    <form id="formProducto" action="producto_confirmar.php" method="post" enctype="multipart/form-data" novalidate>
                        <input type="hidden" name="modo" id="modo" value="<?php echo h($p["modo"]); ?>">
                        <input type="hidden" name="imagen_actual" id="imagen_actual" value="<?php echo h($p["imagen_actual"]); ?>">

                        <div class="mb-3">
                            <label for="codigo" class="form-label">
                                Código del producto <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <input type="text" class="form-control" id="codigo" name="codigo"
                                value="<?php echo h($p["codigo"]); ?>" placeholder="Ej: ESC-017"
                                <?php if ($editando) echo "readonly"; ?> aria-describedby="errorCodigo ayudaCodigo">
                            <div id="ayudaCodigo" class="form-text">Tres letras, un guion y tres dígitos.<?php if ($editando) echo " El código no se puede cambiar."; ?></div>
                            <p class="mensaje-error" id="errorCodigo" role="alert"></p>
                        </div>

                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                Nombre del producto <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <input type="text" class="form-control" id="nombre" name="nombre"
                                value="<?php echo h($p["nombre"]); ?>" placeholder="Ej: Bufanda ESCOM"
                                aria-describedby="errorNombre ayudaNombre">
                            <div id="ayudaNombre" class="form-text">Letras, números y espacios, de 3 a 60 caracteres.</div>
                            <p class="mensaje-error" id="errorNombre" role="alert"></p>
                        </div>

                        <div class="mb-3">
                            <label for="categoria" class="form-label">
                                Categoría <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <select class="form-select" id="categoria" name="categoria" aria-describedby="errorCategoria">
                                <option value="">-- Selecciona una categoría --</option>
<?php foreach ($categorias as $c) { ?>
                                <option value="<?php echo h($c); ?>"<?php if ($p["categoria"] == $c) echo " selected"; ?>><?php echo h($c); ?></option>
<?php } ?>
                            </select>
                            <p class="mensaje-error" id="errorCategoria" role="alert"></p>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="precio" class="form-label">
                                    Precio (MXN) <span class="obligatorio" aria-hidden="true">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="precio" name="precio" step="0.01"
                                        value="<?php echo h($p["precio"]); ?>" placeholder="0.00"
                                        aria-describedby="errorPrecio ayudaPrecio">
                                </div>
                                <div id="ayudaPrecio" class="form-text">Mayor que cero y hasta 50,000.00</div>
                                <p class="mensaje-error" id="errorPrecio" role="alert"></p>
                            </div>

                            <div class="col-12 col-md-6 mb-3">
                                <label for="existencias" class="form-label">
                                    Existencias <span class="obligatorio" aria-hidden="true">*</span>
                                </label>
                                <input type="number" class="form-control" id="existencias" name="existencias" step="1"
                                    value="<?php echo h($p["existencias"]); ?>" placeholder="0"
                                    aria-describedby="errorExistencias ayudaExistencias">
                                <div id="ayudaExistencias" class="form-text">Número entero de 0 a 9,999.</div>
                                <p class="mensaje-error" id="errorExistencias" role="alert"></p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">
                                Descripción <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"
                                placeholder="Describe el material, la talla o el contenido del paquete."
                                aria-describedby="errorDescripcion ayudaDescripcion"><?php echo h($p["descripcion"]); ?></textarea>
                            <div id="ayudaDescripcion" class="form-text">De 10 a 200 caracteres.</div>
                            <p class="mensaje-error" id="errorDescripcion" role="alert"></p>
                        </div>

                        <div class="mb-4">
                            <label for="imagen" class="form-label">
                                Imagen del producto <span class="obligatorio" aria-hidden="true">*</span>
                            </label>
                            <input type="file" class="form-control" id="imagen" name="imagen"
                                accept=".jpg,.jpeg,.png,.svg,.webp" aria-describedby="errorImagen ayudaImagen">
                            <div id="ayudaImagen" class="form-text">
                                Formatos aceptados: JPG, JPEG, PNG, SVG o WEBP.
<?php if ($p["imagen_actual"] != "") { ?>
                                Imagen actual: <strong><?php echo h($p["imagen_actual"]); ?></strong>. Si no eliges otra, se conserva.
<?php } ?>
                            </div>
                            <p class="mensaje-error" id="errorImagen" role="alert"></p>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-guinda px-4">Registrar</button>
                            <button type="button" class="btn btn-outline-secondary px-4" id="btnLimpiar">Limpiar</button>
                        </div>
                    </form>
