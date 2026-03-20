<?php
/**
 * Beautiful & Modernized About Page - GoldWorku
 */
$page_title = "About Worku Fikadu";
include 'header.php';
?>

<style>
/* Exclusive About Me Styles */
.about-hero {
    padding: 180px 0 100px;
    background: radial-gradient(circle at 10% 20%, rgba(99, 102, 241, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(168, 85, 247, 0.05) 0%, transparent 50%);
}

.about-badge {
    padding: 10px 20px;
    background: var(--primary-light);
    color: white;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
    display: inline-block;
}

.large-title {
    font-size: 4.5rem;
    line-height: 1.1;
    margin-bottom: 30px;
    background: var(--gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.profile-container {
    position: relative;
    z-index: 1;
}

.profile-container::before {
    content: '';
    position: absolute;
    top: -20px;
    right: -20px;
    width: 100%;
    height: 100%;
    border: 2px solid var(--primary);
    border-radius: 40px;
    z-index: -1;
    opacity: 0.3;
}

/* Timeline */
.timeline {
    position: relative;
    padding: 40px 0;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 20px;
    top: 0;
    width: 2px;
    height: 100%;
    background: #e2e8f0;
}

.timeline-item {
    position: relative;
    padding-left: 60px;
    margin-bottom: 50px;
}

.timeline-dot {
    position: absolute;
    left: 9px;
    top: 0;
    width: 24px;
    height: 24px;
    background: var(--white);
    border: 4px solid var(--primary);
    border-radius: 50%;
    z-index: 1;
}

/* Skill Progress */
.skill-bar-container {
    margin-bottom: 30px;
}

.skill-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-weight: 700;
    color: var(--dark);
}

.skill-progress {
    height: 12px;
    background: #f1f5f9;
    border-radius: 10px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: var(--gradient);
    border-radius: 10px;
    transition: width 1.5s ease-in-out;
}
</style>

<!-- Hero Section -->
<section class="about-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="about-badge">The Developer</span>
                <h1 class="large-title">Designing the <br>Digital Future.</h1>
                <p class="lead text-muted mb-5" style="font-size: 1.2rem;">
                    I'm Worku Fikadu, a Full-Stack Developer based in <span class="text-primary fw-bold">Jimma, Ethiopia</span>. 
                    I bridge the gap between complex backend systems and beautiful, high-performance frontends.
                </p>
                <div class="d-flex gap-4 align-items-center">
                    <a href="contact.php" class="btn btn-primary shadow-lg">Work With Me</a>
                    <div class="d-flex gap-2">
                        <a href="#" class="social-btn"><i class="fab fa-github"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <div class="profile-container">
                    <img src="Image/photo_2026-01-28_21-28-26.jpg" alt="Worku" class="img-fluid" style="border-radius: 40px; box-shadow: 0 40px 80px rgba(0,0,0,0.15);">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Story & Skills -->
<section class="story-section py-5 bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6" data-aos="fade-up">
                <h2 class="h3 fw-bold mb-4">My Story & Vision</h2>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h4 class="h6 fw-bold mb-1">2021 - Present</h4>
                        <p class="fw-bold text-primary small mb-2">CS Student @ Jimma University</p>
                        <p class="text-muted small">Deepening knowledge in data structures, algorithms, and advanced software engineering principles.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h4 class="h6 fw-bold mb-1">2022 - 2023</h4>
                        <p class="fw-bold text-primary small mb-2">Freelance Web Developer</p>
                        <p class="text-muted small">Started building custom websites for local businesses in Ethiopia, focusing on SEO and performance.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h4 class="h6 fw-bold mb-1">2024 - Future</h4>
                        <p class="fw-bold text-primary small mb-2">Expanding Into AI & SaaS</p>
                        <p class="text-muted small">Focusing on high-scale web systems and AI-integrated applications to solve local challenges.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <h2 class="h3 fw-bold mb-4">Technical Expertise</h2>
                <div class="skill-bars pt-3">
                    <div class="skill-bar-container">
                        <div class="skill-info"><span>Frontend (React/Vue)</span><span>95%</span></div>
                        <div class="skill-progress"><div class="progress-fill" style="width: 95%;"></div></div>
                    </div>
                    <div class="skill-bar-container">
                        <div class="skill-info"><span>Backend (Node/PHP)</span><span>90%</span></div>
                        <div class="skill-progress"><div class="progress-fill" style="width: 90%;"></div></div>
                    </div>
                    <div class="skill-bar-container">
                        <div class="skill-info"><span>Database Design</span><span>85%</span></div>
                        <div class="skill-progress"><div class="progress-fill" style="width: 85%;"></div></div>
                    </div>
                    <div class="skill-bar-container">
                        <div class="skill-info"><span>UI/UX Interface Design</span><span>88%</span></div>
                        <div class="skill-progress"><div class="progress-fill" style="width: 88%;"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="values-section py-5">
    <div class="container">
        <div class="row g-4 pt-5">
            <div class="col-md-4" data-aos="zoom-in">
                <div class="stats-card p-5 border-0 shadow-sm h-100 bg-white" style="border-radius: 40px;">
                    <div class="stats-icon bg-primary text-white mb-4"><i class="fas fa-rocket"></i></div>
                    <h4 class="h5 fw-bold mb-3">Innovation first</h4>
                    <p class="text-muted small">I always push for the latest standards to make sure my clients stay ahead of the curve.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="stats-card p-5 border-0 shadow-sm h-100 bg-white" style="border-radius: 40px;">
                    <div class="stats-icon bg-success text-white mb-4"><i class="fas fa-shield-alt"></i></div>
                    <h4 class="h5 fw-bold mb-3">Secure by Design</h4>
                    <p class="text-muted small">Building secure, hack-proof systems is my top priority for every deployment.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="stats-card p-5 border-0 shadow-sm h-100 bg-white" style="border-radius: 40px;">
                    <div class="stats-icon bg-warning text-white mb-4"><i class="fas fa-headset"></i></div>
                    <h4 class="h5 fw-bold mb-3">Transparent Support</h4>
                    <p class="text-muted small">You'll always know what's happening. Clear communication is my promise.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta py-5">
    <div class="container text-center py-5">
        <div class="bg-primary bg-opacity-10 p-5 rounded-pill shadow-lg border-0" data-aos="flip-up">
            <h2 class="h2 fw-bold mb-4">Wanna see what we can build?</h2>
            <div class="d-flex justify-content-center gap-3">
                <a href="services.php" class="btn btn-primary btn-lg px-5">Explore Services</a>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
