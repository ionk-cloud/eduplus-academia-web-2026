</div><!-- /container -->
</main>

<!-- ================= PIE DE PÁGINA ================= -->
<footer class="pie-pagina">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-5">
                <h5><i class="bi bi-mortarboard-fill"></i> <?= NOMBRE_ACADEMIA ?></h5>
                <p class="small mb-1">Academia virtual de formación técnica y profesional. Aprende a tu ritmo, presenta tus exámenes y obtén tu certificado.</p>
                <p class="small mb-0"><i class="bi bi-geo-alt"></i> Santo Domingo, República Dominicana</p>
                <p class="small mb-0"><i class="bi bi-envelope"></i> info@eduplus.edu.do &nbsp; <i class="bi bi-telephone"></i> 809-555-0000</p>
            </div>
            <div class="col-md-3">
                <h6>Enlaces</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?= BASE_URL ?>index.php">Inicio</a></li>
                    <li><a href="<?= BASE_URL ?>index.php#catalogo">Cursos</a></li>
                    <li><a href="<?= BASE_URL ?>login.php">Iniciar sesión</a></li>
                    <li><a href="<?= BASE_URL ?>registro.php">Registrarse</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6>Síguenos</h6>
                <div class="redes">
                    <a href="https://www.instagram.com" target="_blank" title="Instagram"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
        </div>
        <hr>
        <p class="text-center small mb-0">&copy; <?= date('Y') ?> <?= NOMBRE_ACADEMIA ?>. Todos los derechos reservados. Proyecto final.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/app.js"></script>
</body>
</html>
