<!-- gutu-hospital/signup.php -->
<?php include 'templates/header.php'; ?>

<div class="modern-container">
    <div class="modern-form-container">
        <h2 class="modern-form-title">Create Patient Account</h2>
        <p class="modern-form-subtitle">Please fill out this form to register.</p>

        <form action="backend/auth.php" method="POST" class="modern-form">
            <input type="hidden" name="action" value="signup">

            <div class="modern-form-grid">
                <div class="modern-form-group">
                    <label for="fullName"><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" name="fullName" id="fullName" required>
                </div>

                <div class="modern-form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" name="email" id="email" required>
                </div>

                <div class="modern-form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" id="password" minlength="8" required>
                </div>

                <div class="modern-form-group">
                    <label for="confirmPassword"><i class="fas fa-lock"></i> Confirm Password</label>
                    <input type="password" name="confirmPassword" id="confirmPassword" required>
                </div>

                <div class="modern-form-group">
                    <label for="dateOfBirth"><i class="fas fa-calendar-alt"></i> Date of Birth</label>
                    <input type="date" name="dateOfBirth" id="dateOfBirth" required>
                </div>

                <div class="modern-form-group">
                    <label for="phoneNumber"><i class="fas fa-phone"></i> Phone Number</label>
                    <input type="tel" name="phoneNumber" id="phoneNumber" required>
                </div>

                <div class="modern-form-group full-width">
                    <label for="address"><i class="fas fa-map-marker-alt"></i> Address</label>
                    <textarea name="address" id="address" rows="3" required></textarea>
                </div>

                <div class="modern-form-group">
                    <label for="gender"><i class="fas fa-venus-mars"></i> Gender</label>
                    <select name="gender" id="gender" required>
                        <option value="">--Please choose an option--</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Prefer not to say">Prefer not to say</option>
                    </select>
                </div>

                <div class="modern-form-group">
                    <label for="emergencyContactName"><i class="fas fa-user-shield"></i> Emergency Contact Name</label>
                    <input type="text" name="emergencyContactName" id="emergencyContactName" required>
                </div>

                 <div class="modern-form-group full-width">
                    <label for="emergencyContactPhone"><i class="fas fa-phone-alt"></i> Emergency Contact Phone</label>
                    <input type="tel" name="emergencyContactPhone" id="emergencyContactPhone" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary modern-btn">Register</button>
            <p class="modern-form-footer">Already have an account? <a href="index.php">Login here</a>.</p>
        </form>
    </div>
</div>

<?php include 'templates/footer.php'; ?>