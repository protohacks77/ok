<!-- gutu-hospital/index.php -->
<?php include 'templates/header.php'; ?>

<!-- Hero Section -->
<section class="hero modern-hero">
    <div class="hero-content">
        <h1>Advanced Care, Community Focus</h1>
        <p>Welcome to Gutu Rural Hospital. Your health is our priority. Experience compassionate care combined with cutting-edge technology.</p>
        <button onclick="document.getElementById('login-modal-btn').click();" class="btn btn-primary">Book an Appointment</button>
    </div>
</section>

<!-- Animated Stats Section -->
<section id="stats" class="landing-section modern-stats">
    <div class="stat-item">
        <i class="fas fa-users"></i>
        <h3 class="stat-number" data-count="10000">0+</h3>
        <p>Happy Patients</p>
    </div>
    <div class="stat-item">
        <i class="fas fa-user-md"></i>
        <h3 class="stat-number" data-count="50">0+</h3>
        <p>Specialist Doctors</p>
    </div>
    <div class="stat-item">
        <i class="fas fa-procedures"></i>
        <h3 class="stat-number" data-count="500">0+</h3>
        <p>Successful Surgeries</p>
    </div>
    <div class="stat-item">
        <i class="fas fa-award"></i>
        <h3 class="stat-number" data-count="20">0+</h3>
        <p>Years of Experience</p>
    </div>
</section>

<!-- About Us Section -->
<section id="about" class="landing-section">
    <h2>About Us</h2>
    <p>Gutu Rural Hospital has been a cornerstone of community health for over 50 years. Our mission is to provide accessible, high-quality healthcare to every individual, fostering a healthier future for our community through dedication, innovation, and compassion.</p>
    <div class="card-grid">
        <div class="info-card">
            <i class="fas fa-hospital-user"></i>
            <h3>Our Mission</h3>
            <p>To deliver patient-centered healthcare with excellence in quality, service, and access. We are committed to being the region's premier healthcare provider.</p>
        </div>
        <div class="info-card">
            <i class="fas fa-eye"></i>
            <h3>Our Vision</h3>
            <p>To create a healthier tomorrow for our community by providing a comprehensive and integrated healthcare system, renowned for its clinical excellence and compassionate care.</p>
        </div>
        <div class="info-card">
            <i class="fas fa-hand-holding-heart"></i>
            <h3>Our Values</h3>
            <p>Compassion, Integrity, Teamwork, and Excellence are the core values that guide every decision we make and every action we take.</p>
        </div>
    </div>
</section>

<!-- Departments Section -->
<section id="departments" class="landing-section section-dark">
    <h2>Our Departments</h2>
    <p>We offer a wide range of specialized medical services to meet all your healthcare needs, from routine check-ups to advanced surgical procedures.</p>
    <div class="card-grid">
        <div class="info-card">
            <i class="fas fa-heartbeat"></i>
            <h3>Cardiology</h3>
            <p>State-of-the-art diagnostics and treatment for heart-related conditions.</p>
        </div>
        <div class="info-card">
            <i class="fas fa-bone"></i>
            <h3>Orthopedics</h3>
            <p>Comprehensive care for bone, joint, and muscle injuries and disorders.</p>
        </div>
        <div class="info-card">
            <i class="fas fa-baby"></i>
            <h3>Pediatrics</h3>
            <p>Specialized, gentle care for infants, children, and adolescents.</p>
        </div>
        <div class="info-card">
            <i class="fas fa-brain"></i>
            <h3>Neurology</h3>
            <p>Advanced diagnosis and treatment for disorders of the nervous system.</p>
        </div>
    </div>
</section>

<section id="contact" class="landing-section">
    <h2>Contact Us</h2>
    <p>We are here to help. Reach out to us through any of the following methods, or visit us at our location.</p>
    <div class="card-grid">
        <div class="info-card">
            <i class="fas fa-map-marker-alt"></i>
            <h3>Our Address</h3>
            <p>123 Health St, Gutu, Masvingo Province, Zimbabwe</p>
        </div>
        <div class="info-card">
            <i class="fas fa-phone"></i>
            <h3>Phone</h3>
            <p>General: +263 4 123 4567<br>Emergency: 999</p>
        </div>
        <div class="info-card">
            <i class="fas fa-envelope"></i>
            <h3>Email</h3>
            <p>info@gutururalhospital.org<br>appointments@gutururalhospital.org</p>
        </div>
    </div>
</section>

<!-- Login Modal HTML -->
<div class="modal-overlay" id="login-modal">
    <div class="modal-container">
        <div class="modal-header">
            <h2>Hospital Portal Login</h2>
            <p>Please select your role to continue</p>
        </div>

        <div class="role-selection">
            <button class="role-btn" data-role="patient">I am a Patient</button>
            <button class="role-btn" data-role="doctor">I am a Doctor</button>
            <button class="role-btn" data-role="receptionist">I am a Receptionist</button>
        </div>

        <!-- Login Form - Initially Hidden -->
        <form id="login-form" action="backend/auth.php" method="POST" style="display: none;">
            <input type="hidden" name="role" id="login-role">
            <input type="hidden" name="action" value="login">
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            
            <div class="modal-footer">
                <a href="/gutu-hospital/signup.php" id="signup-link">Don't have an account? Sign Up</a>
            </div>
        </form>
    </div>
</div>


<?php include 'templates/footer.php'; ?>
