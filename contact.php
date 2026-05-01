<?php
include 'includes/db.php';
include 'includes/header.php';
?>

<div class="container">
    <h2 class="section-title">Contact Us</h2>
    
    <div style="display: flex; flex-wrap: wrap; gap: 50px; margin-bottom: 50px;">
        <div style="flex: 1; min-width: 300px;">
            <h3>Get in Touch</h3>
            <p style="margin-bottom: 20px;">Have questions or special orders? Send us a message!</p>
            <form action="#" class="form-container" style="margin: 0; max-width: 100%;">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea rows="5" required></textarea>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Send Message</button>
            </form>
        </div>

        <div style="flex: 1; min-width: 300px;">
            <h3>Our Location</h3>
            <p style="margin-bottom: 20px;"><i class="fas fa-map-marker-alt" style="color: var(--accent-color);"></i> Binalonan, Pangasinan</p>
            <div style="border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <img src="images/location.jpg" alt="Our Location" style="width: 100%; display: block;">
            </div>
            
            <div style="margin-top: 30px;">
                <h3>Our Team (Credits)</h3>
                <ul style="list-style: none; margin-top: 10px;">
                    <li><i class="fas fa-user" style="color: var(--primary-color);"></i> Nicole Avery Caidas</li>
                    <li><i class="fas fa-user" style="color: var(--primary-color);"></i> Rey John Cabaddu</li>
                    <li><i class="fas fa-user" style="color: var(--primary-color);"></i> Elaine Grace De Leon</li>
                    <li><i class="fas fa-user" style="color: var(--primary-color);"></i> Reiden Illana</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
