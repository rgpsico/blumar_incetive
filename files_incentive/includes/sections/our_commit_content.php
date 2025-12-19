<?php 
// Inicia sessão (caso ainda não tenha sido iniciada no topo do arquivo)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<section id="we_believe" class="our_commit">
    <div class="content_believe01">
        <div class="line"></div>
        <h2>Our Commitment</h2>
        <h3>For a better World</h3>
        <p>We believe travel should make the world better, for nature, wildlife, and people. At Blumar, we integrate sustainability, conservation, and community support into everything we do.<br><br>

By carefully choosing partners and experiences that respect the environment and uplift local communities, we ensure tourism becomes a force for good.<br><br>

Our "For a Better World " initiatives are at the heart of this mission, a collection of projects and actions that protect Brazil's treasures and create lasting, positive impact.<br><br>

<strong>Travel with us, and be part of the change</strong></p>
    </div>

    <div id="content_believe02">
        <div id="container_drag">

            <!-- IBITI PROJECT -->
            <div class="box_believe">
                <img src="<?php echo BASE_URL; ?>/files_incentive/img/ibiti-project-01.jpg" alt="Ibiti Project">
                <div class="line"></div>
                <h3><span>Hotels</span><br>Sustainable Architecture</h3>
                <h4>Ibiti Project</h4>
                <p>The Ibiti Project is an experimental socio-environmental initiative. It began in 1984 with the acquisition of land near the Ibitipoca reserve with the intention of creating a green belt surrounding...</p>
                
                <button class="btn-read-more" 
                        data-url="https://www.blumar.com.br/client_area_2021/forabetter_world-ibiti-project.php">
                    Read More
                </button>
            </div>

            <!-- INSTITUTO VIDA LIVRE -->
            <div class="box_believe">
                <img src="<?php echo BASE_URL; ?>/files_incentive/img/vidalivre.jpg" alt="Instituto Vida Livre">
                <div class="line"></div>
                <h3><span>Sustainable and Social Projects</span><br>Sustainability/Conservation projects</h3>
                <h4>Instituto Vida Livre</h4>
                <p>Instituto Vida Livre is a Brazilian non-governmental organization dedicated to the rehabilitation and release of animals in distress in Rio de Janeiro. The institute...</p>
                
                <button class="btn-read-more" 
                        data-url="https://www.blumar.com.br/client_area_2021/forabetter_vida_livre.php">
                    Read More
                </button>
            </div>

            <!-- FAVELA ORGÂNICA -->
            <div class="box_believe">
                <img src="<?php echo BASE_URL; ?>/files_incentive/img/favelaorg.jpg" alt="Favela Orgânica">
                <div class="line"></div>
                <h3><span>More Projects</span><br>Sustainability</h3>
                <h4>Favela Orgânica</h4>
                <p>Favela Orgânica is a pioneering initiative that began in the Babilônia and Chapéu Mangueira communities in the southern zone of Rio de Janeiro. Founded in September 2011 with ...</p>
                
                <button class="btn-read-more" 
                        data-url="https://www.blumar.com.br/client_area_2021/forabetter_favela_organica.php">
                    Read More
                </button>
            </div>

            <!-- THINK TWICE BRASIL -->
            <div class="box_believe">
                <img src="<?php echo BASE_URL; ?>/files_incentive/img/think.webp" alt="Think Twice Brasil">
                <div class="line"></div>
                <h3><span>More Projects</span><br>Transformation</h3>
                <h4>Think Twice Brasil</h4>
                <p>Think Twice Brasil TTB is a social impact organization founded in 2013 with the mission to promote Education for Peace and Human Rights to break cycles of violence and ...</p>
                
                <button class="btn-read-more" 
                        data-url="https://www.blumar.com.br/client_area_2021/forabetter_think_twice.php">
                    Read More
                </button>
            </div>

            <!-- BOX FINAL -->
            <div class="box_believe02">
                <div class="line"></div>
                <h3>to learn more<br>about projects,<br>visit our<br>exclusive<br>area</h3>
            </div>

        </div>
    </div>
</section>

<!-- ===================================
     MODAL DE LOGIN (aparece só se não logado)
     =================================== -->
<div id="modalOverlay" class="modal-overlay"></div>

<div id="modalLogin" class="modal-login">
    <div class="modal-content">
        <span class="close-modal">×</span>
        <h3>Access Restricted Area</h3>
        <p>Please log in to continue</p>

        <?php if (isset($_SESSION['erro_login_modal'])): ?>
            <div style="color:#d00b3; background:#fff0f0; padding:10px; border-radius:5px; margin:15px 0;">
                <?php echo $_SESSION['erro_login_modal']; unset($_SESSION['erro_login_modal']); ?>
            </div>
        <?php endif; ?>

        <form id="formLoginModal" action="<?php echo BASE_URL; ?>/files_incentive/autenticar.php" method="POST">
            <input type="hidden" name="redirect_url" id="redirectUrl" value="">
            <input type="hidden" name="our_commit" id="our_commit" value="1">
            <label>Login</label>
            <input type="text" name="login" required autocomplete="username" placeholder="Your login">

            <label>Password</label>
            <input type="password" name="pass" required autocomplete="current-password" placeholder="Your password">

            <button type="submit" class="">Enter</button>
        </form>
    </div>
</div>

<!-- ===================================
     CSS DO MODAL (pode colocar no seu CSS principal se preferir)
     =================================== -->
<style>
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.75);
        z-index: 1001;
    }

    .modal-login {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #fff;
        width: 90%;
        max-width: 420px;
        border-radius: 12px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.4);
        z-index: 1002;
        padding: 40px 30px;
        text-align: center;
    }

    .modal-login h3 {
        margin: 0 0 10px 0;
        color: #003087;
    }

    .modal-login p {
        margin-bottom: 25px;
        color: #666;
    }

    .close-modal {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 32px;
        color: #aaa;
        cursor: pointer;
        line-height: 1;
    }

    .close-modal:hover { color: #000; }

    .modal-login input[type="text"],
    .modal-login input[type="password"] {
        width: 100%;
        padding: 14px;
        margin: 12px 0;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 16px;
    }

    .modal-login button {
        background: #003087;
        color: white;
        border: none;
        padding: 14px 40px;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        margin-top: 10px;
        width: 100%;
    }

    .modal-login button:hover {
        background: #00255e;
    }

    .btn-read-more {
        background: transparent;
        border: 2px solid #003087;
        color: #003087;
        padding: 10px 25px;
        border-radius: 30px;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s;
    }

    .btn-read-more:hover {
        background: #003087;
        color: white;
    }
</style>

<!-- ===================================
     JAVASCRIPT DO COMPORTAMENTO
     =================================== -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Todos os botões Read More
    const buttons = document.querySelectorAll('.btn-read-more');

    buttons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('data-url');

            <?php if (isset($_SESSION['user']) && $_SESSION['user']): ?>
                // Usuário já está logado → vai direto
                window.location.href = url;
            <?php else: ?>
                // Não logado → abre modal e guarda a URL
                document.getElementById('redirectUrl').value = url;
                document.getElementById('modalLogin').style.display = 'block';
                document.getElementById('modalOverlay').style.display = 'block';
                document.body.style.overflow = 'hidden'; // impede scroll
            <?php endif; ?>
        });
    });

    // Fechar modal
    document.querySelector('.close-modal').onclick = closeModal;
    document.getElementById('modalOverlay').onclick = closeModal;

    function closeModal() {
        document.getElementById('modalLogin').style.display = 'none';
        document.getElementById('modalOverlay').style.display = 'none';
        document.body.style.overflow = 'auto';
    }
});
</script>