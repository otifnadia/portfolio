<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Malik Nadia Nazar - Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#home">Malik Nadia Nazar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#education">Education</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#experience">Experience</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#projects">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#skills">Skills</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center justify-content-center min-vh-100">
                <div class="col-lg-8 text-center">
                    <h1 class="hero-name">Malik Nadia Nazar</h1>
                    <h2 class="hero-title">
                        I'm <span class="typing-text">Web Developer</span><span class="cursor">|</span>
                    </h2>
                    
                    <!-- Navigation Menu in Hero -->
                    <div class="hero-navigation">
                        <ul class="nav hero-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="#home">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#about">About</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#education">Education</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#experience">Experience</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#projects">Projects</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#skills">Skills</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#contact">Contact</a>
                            </li>
                        </ul>
                    </div>
                    

                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title">ABOUT</h2>
                </div>
            </div>
            <div class="row align-items-start">
                <!-- Left Side - Image -->
                <div class="col-lg-5 mb-4">
                    <div class="about-image-container">
                        <img src="{{ asset('images/WhatsApp Image 2025-03-16 at 12.25.47 PM.jpeg') }}" 
                             alt="Professional Portrait - Hijab Lady" 
                             class="about-profile-image">
                    </div>
                </div>
                
                <!-- Right Side - Content -->
                <div class="col-lg-7">
                    <div class="about-content">
                        <div class="about-description">
                            <p class="lead">Hi! I'm Nadia Nazar, a passionate and dedicated web developer specializing in Laravel and modern PHP development.

                                I love turning complex problems into clean, user-friendly solutions. My journey with Laravel started 12 2023/11 ago, and since then, I've built multiple projects including e-commerce websites, admin dashboards, and APIs using Laravel, Livewire, and MySQL.
                                
                                I enjoy working with clean code, RESTful APIs, and building responsive, dynamic web applications. I'm always learning — currently exploring advanced Laravel features and improving my frontend skills with Tailwind CSS and Vue.js.
                                
                                Let’s build something amazing together!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Education Section -->
    <section id="education" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title">Education</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><em>BSCS – Bachelor of Science in Computer Science</em></h5>
                            <h6 class="card-subtitle mb-2 text-muted">2023 – 2024</h6>
                            <p class="card-text">Relevant Coursework</p>
                            <ul class="card-text">
                                <li>Data Structures & Algorithms</li>
                                <li>Web Development</li>
                                <li>Software Engineering</li>
                                <li>Database Systems</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><em>ADP – Associate Degree in Computer Science</em></h5>
                            <h6 class="card-subtitle mb-2 text-muted">2021 – 2022</h6>
                            <p class="card-text">Relevant Coursework</p>
                            <ul class="card-text">
                                <li>Fundamentals of Programming</li>
                                <li>Object-Oriented Programming (OOP)</li>
                                <li>Database Management Systems</li>
                                <li>HTML, CSS & JavaScript Basics</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section id="experience" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title">Experience</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="timeline">
                        <div class="timeline-item mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">PASCO</h5>
                                    <h6 class="card-subtitle mb-2 text-muted">2024 – 2025</h6>
                                    <p class="card-text"><em>Web Developer</em></p>
                                    <ul class="card-text">
                                        <li>Handled in-house web applications using <strong>Laravel and Livewire</strong>.</li>
                                        <li>Implemented <strong>CRUD functionalities, authentication systems, and reporting tools</strong>.</li>
                                        <li>Improved <strong>UI/UX of existing systems</strong> and resolved bugs efficiently.</li>
                                        <li>Worked with <strong>Git for version control</strong> and team collaboration.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-item mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">OtifSolutions</h5>
                                    <h6 class="card-subtitle mb-2 text-muted">2023 – 2024</h6>
                                    <p class="card-text"><em>Web Developer</em></p>
                                    <ul class="card-text">
                                        <li>Worked as a <strong>Laravel Developer</strong> on various client-based projects.</li>
                                        <li>Developed modules using <strong>Laravel, Blade, and MySQL</strong>.</li>
                                        <li>Participated in <strong>API integrations and database schema design</strong>.</li>
                                        <li>Collaborated with the frontend team using <strong>JavaScript and Bootstrap</strong>.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-item mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">PASCO</h5>
                                    <h6 class="card-subtitle mb-2 text-muted">2023 (6 Months)</h6>
                                    <p class="card-text"><em>Intern – Web Developer</em></p>
                                    <ul class="card-text">
                                        <li>Assisted senior developers in building <strong>internal tools using Laravel</strong>.</li>
                                        <li>Practiced real-world <strong>version control using GitHub</strong>.</li>
                                        <li>Learned <strong>deployment basics and teamwork</strong> in an agile environment.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title">Projects</h2>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card project-card">
                        <div class="card-body">
                            <h5 class="card-title">Laravel CRUD System</h5>
                            <p class="card-text">Web-based application to manage create, read, update, and delete operations</p>
                            <div class="tech-stack">
                                <span class="badge bg-primary me-1">Laravel</span>
                                <span class="badge bg-secondary me-1">MySQL</span>
                                <span class="badge bg-info">Bootstrap</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card project-card">
                        <div class="card-body">
                            <h5 class="card-title">Personal Blog Website</h5>
                            <p class="card-text">Designed and developed a fully functional blog site with admin panel, category management, and post editor</p>
                            <div class="tech-stack">
                                <span class="badge bg-primary me-1">Laravel</span>
                                <span class="badge bg-secondary me-1">Blade</span>
                                <span class="badge bg-info">MySQL</span>
                                <span class="badge bg-warning">CSS</span>
                                <span class="badge bg-success">Bootstrap</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card project-card">
                        <div class="card-body">
                            <h5 class="card-title">Hotel Management System</h5>
                            <p class="card-text">Web application to manage room bookings, guest records, and billing for hotel operations</p>
                            <div class="tech-stack">
                                <span class="badge bg-primary me-1">Laravel</span>
                                <span class="badge bg-secondary me-1">MySQL</span>
                                <span class="badge bg-info">Bootstrap</span>
                                <span class="badge bg-warning">JavaScript</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card project-card">
                        <div class="card-body">
                            <h5 class="card-title">School Management System</h5>
                            <p class="card-text">Built for managing students, teachers, classes, attendance, and reports</p>
                            <div class="tech-stack">
                                <span class="badge bg-primary me-1">Laravel</span>
                                <span class="badge bg-secondary me-1">MySQL</span>
                                <span class="badge bg-info">Livewire</span>
                                <span class="badge bg-warning">Tailwind CSS</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card project-card">
                        <div class="card-body">
                            <h5 class="card-title">E-commerce Website</h5>
                            <p class="card-text">Online shopping website with product listings, cart, checkout, and order management system</p>
                            <div class="tech-stack">
                                <span class="badge bg-primary me-1">Laravel</span>
                                <span class="badge bg-secondary me-1">Bootstrap</span>
                                <span class="badge bg-info">MySQL</span>
                                <span class="badge bg-warning">Stripe API</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title skills-title"><em>SKILLS</em></h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">

                        <div class="skills-grid">
                            <div class="skill-item">
                                <div class="skill-logo php-logo">
                                    <i class="fab fa-php"></i>
                                </div>
                                <div class="skill-name">PHP</div>
                            </div>

                            <div class="skill-item">
                                <div class="skill-logo java-logo">
                                    <i class="fab fa-java"></i>
                                </div>
                                <div class="skill-name">Java</div>
                            </div>
                            <div class="skill-item">
                                <div class="skill-logo html5-logo">
                                    <i class="fab fa-html5"></i>
                                </div>
                                <div class="skill-name">HTML5</div>
                            </div>
                            <div class="skill-item">
                                <div class="skill-logo css-logo">
                                    <i class="fab fa-css3-alt"></i>
                                </div>
                                <div class="skill-name">CSS</div>
                            </div>
                            <div class="skill-item">
                                <div class="skill-logo mysql-logo">
                                    <i class="fas fa-database"></i>
                                </div>
                                <div class="skill-name">MySQL</div>
                            </div>
                            <div class="skill-item">
                                <div class="skill-logo laravel-logo">
                                    <i class="fas fa-code"></i>
                                </div>
                                <div class="skill-name">Laravel</div>
                            </div>


                            <div class="skill-item">
                                <div class="skill-logo nodejs-logo">
                                    <i class="fab fa-node-js"></i>
                                </div>
                                <div class="skill-name">Node.js</div>
                            </div>
                            <div class="skill-item">
                                <div class="skill-logo bootstrap-logo">
                                    <i class="fab fa-bootstrap"></i>
                                </div>
                                <div class="skill-name">Bootstrap</div>
                            </div>

                            <div class="skill-item">
                                <div class="skill-logo tailwind-logo">
                                    <i class="fas fa-wind"></i>
                                </div>
                                <div class="skill-name">Tailwind CSS</div>
                            </div>
                            <div class="skill-item">
                                <div class="skill-logo javascript-logo">
                                    <i class="fab fa-js-square"></i>
                                </div>
                                <div class="skill-name">JavaScript</div>
                            </div>
                            <div class="skill-item">
                                <div class="skill-logo git-logo">
                                    <i class="fab fa-git-alt"></i>
                                </div>
                                <div class="skill-name">Git</div>
                            </div>
                            <div class="skill-item">
                                <div class="skill-logo docker-logo">
                                    <i class="fab fa-docker"></i>
                                </div>
                                <div class="skill-name">Docker</div>
                            </div>
                            <div class="skill-item">
                                <div class="skill-logo github-logo">
                                    <i class="fab fa-github"></i>
                                </div>
                                <div class="skill-name">GitHub</div>
                            </div>
                            <div class="skill-item">
                                <div class="skill-logo postman-logo">
                                    <i class="fas fa-paper-plane"></i>
                                </div>
                                <div class="skill-name">Postman</div>
                            </div>

                        </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title">Contact</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h4>My Address</h4>
                    <p>Lahore</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h4>Email</h4>
                    <p>nadianazar2422@gmail.com</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h4>Contact</h4>
                    <p>03367462422</p>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p>&copy; 2024 Malik Nadia Nazar. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
