
 <div class="row justify-content-center w-100 mt">
          <div class="col-md-6 col-lg-6 col-xxl-3 auth-card">
            <div class="card mb-0">
              <div class="card-body">
                <a href="index.php" class="text-nowrap logo-img text-center  d-block mb-2 w-100">
                  <img src="assets/images/logo_buscodoctor.svg" class="dark-logo" alt="Logo-Dark" />
                  <img src="assets/images/logo_buscodoctor.svg" class="light-logo" alt="Logo-light" />
                </a>
         <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <div class="position-relative text-center my-4">
                  <p class="mb-0 fs-4 px-3 d-inline-block bg-body text-dark z-index-5 position-relative">Ingrese sus credenciales para acceder
                  </p>
                  <span class="border-top w-100 position-absolute top-50 start-50 translate-middle"></span>
                </div>
                <form action="index.php?controller=auth&action=authenticate" method="POST">
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Correo Electronico</label>
                    <input type="email" class="form-control"  id= "email" name="email" value="<?= $email ?? '' ?>" required autofocus aria-describedby="emailHelp">
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password">
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox" value="" id="flexCheckChecked" checked>
                      <label class="form-check-label text-dark" for="flexCheckChecked">
                        Recordar mi cuenta
                      </label>
                    </div>
                    <a class="text-primary fw-medium" href="#">Olvidaste tu contraseña?</a>
                  </div>
                  
                 <button type="submit" class="btn btn-primary w-100 py-8 mb-4 rounded-2">Iniciar Sesión</button>
                </form>
              </div>
            </div>
          </div>
        </div>



