<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avantgarde - Conduzindo a Excelência</title>
    
    <!-- Import Three.js -->
    <script src="https://cdn.jsdelivr.net/npm/three@0.148.0/build/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.148.0/examples/js/loaders/GLTFLoader.js"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="venda.css">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loading">
        <div class="loading-spinner"></div>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <a href="#" class="logo">Avantgarde</a>
            <nav class="main-nav">
                <ul class="nav-menu">
                    <li><a href="#about">Sobre</a></li>
                    <li><a href="#experience">Experiência AG</a></li>
                    <li><a href="#vehicles">Veículos</a></li>
                    <li><a href="#blog">Blog</a></li>
                    <li><a href="#universe">Universe AG</a></li>
                    <li><a href="#contact">Contato</a></li>
                </ul>
            </nav>
            <a href="carrinho.php" class="cart-button">
                <i class="fas fa-shopping-cart"></i>
            </a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="hero-background"></div>
        <div class="three-container" id="three-container"></div>
        <div class="hero-content">
            <div class="hero-text-content">
                <h1 class="hero-title">Mude suas perspectivas</h1>
                <p class="hero-subtitle">Mova a sua paixão</p>
                <p class="hero-description">
                    Escolha o modelo ideal para o seu estilo de vida
                </p>

                <!-- Hero Search Panel -->
                <div class="hero-search">
                    <div class="search-title">Encontre seu próximo veículo</div>
                    <form class="search-form" action="#vehicles" method="get">
                        <div class="search-group">
                            <label for="search-marca">Marcas</label>
                            <select id="search-marca" name="marca">
                                <option value="">Selecione</option>
                                <option value="Lamborghini">Lamborghini</option>
                                <option value="Ferrari">Ferrari</option>
                                <option value="Porsche">Porsche</option>
                                <option value="Mercedes">Mercedes</option>
                            </select>
                        </div>
                        <div class="search-group">
                            <label for="search-modelo">Modelos</label>
                            <select id="search-modelo" name="modelo">
                                <option value="">Selecione</option>
                                <option value="Revuelto">Revuelto</option>
                                <option value="Huracán">Huracán</option>
                                <option value="SF90">SF90</option>
                                <option value="911 Turbo">911 Turbo</option>
                            </select>
                        </div>
                        <button type="submit" class="search-button">Buscar</button>
                    </form>
                </div>
                <div class="hero-vehicles">
                    <div class="vehicle-showcase">
                        <div class="vehicle-item active">
                            <h3>Lamborghini Revuelto</h3>
                            <p>Expect the Unexpected</p>
                            <span class="vehicle-year">2024/2024</span>
                            <span class="vehicle-km">1.310 km</span>
                            <span class="vehicle-price">R$ 7.900.000</span>
                        </div>
                    </div>
                </div>
                <div class="cta-buttons">
                    <button class="cta-primary">Ver veículo</button>
                    <button class="cta-secondary">Conheça</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title scroll-animate">Por Que Nos Escolher</h2>
            <div class="features-grid">
                <div class="feature-card scroll-animate">
                    <div class="feature-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <h3 class="feature-title">Luxo Premium</h3>
                    <p class="feature-description">Selecionamos apenas os veículos mais exclusivos e sofisticados do mercado.</p>
                </div>
                <div class="feature-card scroll-animate">
                    <div class="feature-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3 class="feature-title">Assistência Especializada</h3>
                    <p class="feature-description">Nossa equipe de especialistas garante a manutenção perfeita do seu veículo.</p>
                </div>
                <div class="feature-card scroll-animate">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">Garantia Total</h3>
                    <p class="feature-description">Tranquilidade total com nossa garantia abrangente e suporte 24/7.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section" id="vehicles">
        <div class="container">
            <h2 class="section-title scroll-animate">Encontre seu próximo veículo</h2>
            <div class="products-grid">
                <?php
                    session_start();
                    include "classes.php";
                    $vendeProduto = new Produto("","","","");
                    $produtos = $vendeProduto->consultaProduto();

                    if($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $id = $_POST['id'];
                        $quantidade = $_POST['quantidade'];
                        if(!isset($_SESSION['carrinho'])) {
                            $_SESSION['carrinho'] = [];
                        }
                        if (isset($_SESSION['carrinho'][$id])) {
                            $_SESSION['carrinho'][$id] += $quantidade;
                        } else {
                            $_SESSION['carrinho'][$id] = $quantidade;
                        }
                        echo "<script>alert('Produto adicionado ao carrinho!');</script>";
                    }

                    if ($produtos && count($produtos) > 0) {
                        foreach ($produtos as $prod) {
                            echo "<div class='product-card scroll-animate'>
                                    <div class='product-image-container'>
                                        <img src='{$prod['caminhoImagem']}' alt='{$prod['produto']}' class='product-image'>
                                        <div class='product-overlay'>
                                            <button class='view-button'>Ver veículo</button>
                                            <button class='know-button'>Conheça</button>
                                        </div>
                                    </div>
                                    <div class='product-info'>
                                        <div class='product-details'>
                                            <h3 class='product-brand'>Marca</h3>
                                            <h4 class='product-name'>{$prod['produto']}</h4>
                                            <p class='product-description'>{$prod['descricao']}</p>
                                        </div>
                                        <div class='product-specs'>
                                            <span class='product-year'>2024/2024</span>
                                            <span class='product-km'>1.000 km</span>
                                        </div>
                                        <div class='product-price-container'>
                                            <span class='product-price'>R$ {$prod['preco']}</span>
                                        </div>
                                        <form method='post' class='add-to-cart-form'>
                                            <input type='hidden' name='id' value='{$prod['id']}'>
                                            <input type='number' name='quantidade' value='1' min='1' class='quantity-input'>
                                            <button type='submit' class='add-to-cart-btn'>
                                                <i class='fas fa-shopping-cart'></i> Adicionar
                                            </button>
                                        </form>
                                    </div>
                                </div>";
                        }
                    } else {
                        echo "<p style='grid-column: 1 / -1; text-align: center; color: var(--text-gray);'>Nenhum produto disponível no momento.</p>";
                    }
                ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about">
        <div class="container">
            <div class="about-content">
                <h2 class="section-title">Conheça a Avantgarde</h2>
                <p class="about-description">
                    A Avantgarde é referência no mercado de automóveis multimarcas premium. 
                    Com foco em veículos superesportivos e exclusivos, destaca-se pela personalidade 
                    nos negócios, qualidade do estoque e fidelidade dos mais de vinte mil clientes 
                    no país, conquistados nessa trajetória.
                </p>
                <div class="about-features">
                    <div class="about-feature">
                        <h3>Experiência Única</h3>
                        <p>Uma experiência imersiva como nunca vista, projetada para você se impressionar.</p>
                    </div>
                    <div class="about-feature">
                        <h3>Qualidade Garantida</h3>
                        <p>Selecionamos apenas os veículos mais exclusivos e sofisticados do mercado.</p>
                    </div>
                    <div class="about-feature">
                        <h3>Atendimento Personalizado</h3>
                        <p>Nossa equipe de especialistas garante a melhor experiência de compra.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="container">
            <h2 class="section-title">Não encontrou o modelo que estava buscando?</h2>
            <p class="contact-description">Deixe agora o seu contato para ser notificado(a) quando chegar o seu modelo</p>
            <form class="contact-form">
                <input type="text" placeholder="Nome" class="form-input">
                <input type="email" placeholder="E-mail" class="form-input">
                <input type="tel" placeholder="Telefone" class="form-input">
                <select class="form-select">
                    <option>Marca de interesse</option>
                    <option>Lamborghini</option>
                    <option>Ferrari</option>
                    <option>Porsche</option>
                    <option>Outros</option>
                </select>
                <button type="submit" class="submit-button">Enviar contato</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">Avantgarde</div>
            <p class="footer-text">Conduzindo a Excelência</p>
            <div class="social-links">
                <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <p class="copyright">© 2025 Avantgarde. Todos os direitos reservados.</p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Three.js Car Model Integration
        let scene, camera, renderer, model, controls;
        let mouseX = 0, mouseY = 0;

        function initThreeJS() {
            const container = document.getElementById('three-container');
            
            // Scene setup
            scene = new THREE.Scene();
            scene.fog = new THREE.Fog(0x0A0A0A, 10, 50);

            // Camera setup
            camera = new THREE.PerspectiveCamera(75, container.offsetWidth / container.offsetHeight, 0.1, 1000);
            camera.position.set(0, 2, 6);

            // Renderer setup
            renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
            renderer.setSize(container.offsetWidth, container.offsetHeight);
            renderer.setClearColor(0x0A0A0A, 0.3);
            renderer.shadowMap.enabled = true;
            renderer.shadowMap.type = THREE.PCFSoftShadowMap;
            container.appendChild(renderer.domElement);

            // Lighting setup
            const ambientLight = new THREE.AmbientLight(0xD4AF37, 0.4);
            scene.add(ambientLight);

            const directionalLight = new THREE.DirectionalLight(0xD4AF37, 1);
            directionalLight.position.set(5, 10, 5);
            directionalLight.castShadow = true;
            directionalLight.shadow.mapSize.width = 2048;
            directionalLight.shadow.mapSize.height = 2048;
            scene.add(directionalLight);

            const spotLight1 = new THREE.SpotLight(0xFFFFFF, 0.8);
            spotLight1.position.set(-5, 5, 5);
            spotLight1.angle = Math.PI / 6;
            spotLight1.penumbra = 0.3;
            scene.add(spotLight1);

            const spotLight2 = new THREE.SpotLight(0xD4AF37, 0.6);
            spotLight2.position.set(5, 5, -5);
            spotLight2.angle = Math.PI / 6;
            spotLight2.penumbra = 0.3;
            scene.add(spotLight2);

            // Load car model
            const loader = new THREE.GLTFLoader();
            loader.load(
                'models/carro.glb',
                function(gltf) {
                    model = gltf.scene;
                    
                    // Center and scale the model
                    const box = new THREE.Box3().setFromObject(model);
                    const center = box.getCenter(new THREE.Vector3());
                    model.position.sub(center);
                    
                    // Scale the model
                    const size = box.getSize(new THREE.Vector3());
                    const maxDim = Math.max(size.x, size.y, size.z);
                    const scale = 2.5 / maxDim;
                    model.scale.setScalar(scale);
                    
                    // Position the model
                    model.position.y = -1;
                    
                    // Enable shadows
                    model.traverse(function(child) {
                        if (child.isMesh) {
                            child.castShadow = true;
                            child.receiveShadow = true;
                            
                            // Add some metallic shine to materials
                            if (child.material) {
                                child.material.metalness = 0.8;
                                child.material.roughness = 0.2;
                            }
                        }
                    });
                    
                    scene.add(model);
                    
                    // Hide loading overlay
                    const loadingOverlay = document.getElementById('loading');
                    if (loadingOverlay) {
                        loadingOverlay.style.opacity = '0';
                        setTimeout(() => {
                            loadingOverlay.style.display = 'none';
                        }, 500);
                    }
                },
                function(progress) {
                    console.log('Loading model:', (progress.loaded / progress.total * 100) + '%');
                },
                function(error) {
                    console.error('Error loading model:', error);
                    // Hide loading even if model fails
                    const loadingOverlay = document.getElementById('loading');
                    if (loadingOverlay) {
                        loadingOverlay.style.display = 'none';
                    }
                }
            );
            
            // Safety timeout to hide loading after 5 seconds regardless
            setTimeout(() => {
                const loadingOverlay = document.getElementById('loading');
                if (loadingOverlay) {
                    loadingOverlay.style.opacity = '0';
                    setTimeout(() => {
                        loadingOverlay.style.display = 'none';
                    }, 500);
                }
            }, 5000);

            // Mouse interaction
            document.addEventListener('mousemove', onMouseMove);
            
            // Handle window resize
            window.addEventListener('resize', onWindowResize);
        }

        function onMouseMove(event) {
            mouseX = (event.clientX / window.innerWidth) * 2 - 1;
            mouseY = -(event.clientY / window.innerHeight) * 2 + 1;
        }

        function onWindowResize() {
            const container = document.getElementById('three-container');
            camera.aspect = container.offsetWidth / container.offsetHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(container.offsetWidth, container.offsetHeight);
        }

        function animate() {
            requestAnimationFrame(animate);
            
            if (model) {
                // Gentle rotation based on mouse position
                model.rotation.y += 0.003;
                model.rotation.x = mouseY * 0.1;
                model.rotation.y += mouseX * 0.002;
                
                // Subtle floating animation
                model.position.y = -1 + Math.sin(Date.now() * 0.001) * 0.1;
            }
            
            // Camera movement based on mouse
            camera.position.x += (mouseX * 0.5 - camera.position.x) * 0.02;
            camera.position.y += (mouseY * 0.5 + 2 - camera.position.y) * 0.02;
            camera.lookAt(scene.position);
            
            renderer.render(scene, camera);
        }

        // Initialize Three.js when page loads
        window.addEventListener('load', () => {
            // Immediate fallback - hide loading after 1 second regardless
            setTimeout(() => {
                const loadingOverlay = document.getElementById('loading');
                if (loadingOverlay && loadingOverlay.style.display !== 'none') {
                    loadingOverlay.style.opacity = '0';
                    setTimeout(() => {
                        loadingOverlay.style.display = 'none';
                    }, 500);
                }
            }, 1000);
            
            initThreeJS();
            animate();
        });

        // Scroll animations
        function handleScrollAnimations() {
            const elements = document.querySelectorAll('.scroll-animate');
            
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('show');
                }
            });
        }

        window.addEventListener('scroll', handleScrollAnimations);
        
        // Initial check for elements in view
        document.addEventListener('DOMContentLoaded', handleScrollAnimations);

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('.header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(10, 10, 10, 0.98)';
                header.style.padding = '15px 0';
            } else {
                header.style.background = 'rgba(10, 10, 10, 0.95)';
                header.style.padding = '20px 0';
            }
        });

        // CTA button interactions
        document.querySelector('.cta-primary').addEventListener('click', () => {
            document.querySelector('#vehicles').scrollIntoView({ behavior: 'smooth' });
        });

        document.querySelector('.cta-secondary').addEventListener('click', () => {
            alert('Em breve: Sistema de agendamento de visitas!');
        });
    </script>

</body>
</html>
