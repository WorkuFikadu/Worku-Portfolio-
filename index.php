<?php
/**
 * Modernized Home Page - GoldWorku
 */
require_once 'config/models/Project.php';

// Get all projects and categories
try {
    $projects = Project::getAll();
    $categories = Project::getCategories();
} catch (Exception $e) {
    $projects = [];
    $categories = [];
}

$page_title = "Creative Full-Stack Developer";
include 'header.php';
?>

<!-- Hero Section -->
<section id="home" class="hero" data-aos="zoom-in">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-5">
        <div class="hero-text" style="flex: 1; min-width: 300px;">
            <h1 class="hero-title" style="font-size: 4rem; margin-bottom: 20px;">
                <span data-translate="greeting">Hi, I'm</span> 
                <span class="highlight">Worku Fikadu</span>
            </h1>
            <h2 class="hero-subtitle mb-4">Building Digital Excellence in <span class="text-primary">Ethiopia</span></h2>
            <p class="hero-description text-muted mb-5" style="font-size: 1.1rem; max-width: 600px;">
                I craft high-performance web applications and digital experiences that help businesses lead in the modern age.
            </p>
            <div class="hero-buttons d-flex gap-3">
                <a href="services.php" class="btn btn-primary shadow-lg">View Projects</a>
                <a href="contact.php" class="btn btn-outline-dark rounded-pill px-4">Let's Talk</a>
            </div>
        </div>
        <div class="hero-image position-relative" style="flex: 1; min-width: 300px; text-align: center;">
            <img src="Image/photo_2026-01-28_21-28-26.jpg" alt="Worku" class="profile-img" style="width: 350px; height: 350px; object-fit: cover;">
            <div class="floating-elements">
                <div class="floating-element" style="position: absolute; top: 0; left: 0;" data-aos="fade-up" data-aos-delay="100">
                    <i class="fab fa-react"></i> React
                </div>
                <div class="floating-element" style="position: absolute; bottom: 10%; right: 0;" data-aos="fade-up" data-aos-delay="300">
                    <i class="fab fa-php"></i> PHP
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="skills mt-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Technical Expertise</h2>
            <p class="text-muted">Mastering the technologies that power the web.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="stats-card text-center" data-aos="fade-up">
                    <div class="stats-icon mx-auto bg-primary text-white"><i class="fas fa-laptop-code"></i></div>
                    <h3 class="h5 mt-3">Frontend</h3>
                    <p class="small text-muted">React, Vue, Tailwind, Bootstrap</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="stats-icon mx-auto bg-success text-white"><i class="fas fa-server"></i></div>
                    <h3 class="h5 mt-3">Backend</h3>
                    <p class="small text-muted">Node.js, PHP, Express</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="stats-icon mx-auto bg-warning text-white"><i class="fas fa-database"></i></div>
                    <h3 class="h5 mt-3">Databases</h3>
                    <p class="small text-muted">MySQL, MongoDB, PostgreSQL</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="stats-icon mx-auto bg-info text-white"><i class="fas fa-mobile-alt"></i></div>
                    <h3 class="h5 mt-3">Mobile</h3>
                    <p class="small text-muted">React Native, Flutter</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects -->
<section class="projects-grid-section py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">Featured Projects</h2>
        <div class="row g-4">
            <?php if (!empty($projects)): ?>
                <?php foreach ($projects as $index => $project): ?>
                <div class="col-md-4">
                    <div class="project-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 50; ?>">
                        <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                            <img src="<?php echo htmlspecialchars($project['image_url'] ?: 'Image/imagesr.jpg'); ?>" class="card-img-top" alt="...">
                            <div class="card-body p-4">
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2"><?php echo htmlspecialchars($project['category_name']); ?></span>
                                <h5 class="card-title fw-bold"><?php echo htmlspecialchars($project['title']); ?></h5>
                                <p class="card-text text-muted small"><?php echo htmlspecialchars($project['description']); ?></p>
                                <a href="#" class="btn btn-link text-primary p-0 text-decoration-none fw-bold">View Detail <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No projects found. Check back later!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
