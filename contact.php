<?php 
require_once 'includes/functions.php';
include 'includes/header.php';
?>

<section class="container animate-fade" style="padding: 120px 0;">
    <div style="max-width: 700px; margin: 0 auto;">
        <h2 style="font-size: 3.5rem; font-weight: 900; text-align: center; margin-bottom: 1rem;">Direct Access</h2>
        <p style="text-align: center; margin-bottom: 4rem; color: var(--text-light); font-size: 1.1rem;">
            Have questions about our collective or your specific order? Our agents are standing by.
        </p>
        
        <form style="background: var(--bg-card); padding: 4rem; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow-lg);">
            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 1rem; font-weight: 800; font-size: 0.9rem; text-transform: uppercase;">Full Name</label>
                <input type="text" placeholder="Identity" style="width: 100%; padding: 1.25rem; border: 1px solid var(--border); border-radius: 12px; background: var(--bg-main); color: var(--text-main);">
            </div>
            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 1rem; font-weight: 800; font-size: 0.9rem; text-transform: uppercase;">Email Address</label>
                <input type="email" placeholder="Coordinates" style="width: 100%; padding: 1.25rem; border: 1px solid var(--border); border-radius: 12px; background: var(--bg-main); color: var(--text-main);">
            </div>
            <div style="margin-bottom: 3rem;">
                <label style="display: block; margin-bottom: 1rem; font-weight: 800; font-size: 0.9rem; text-transform: uppercase;">Message</label>
                <textarea placeholder="Transmission details..." style="width: 100%; padding: 1.25rem; border: 1px solid var(--border); border-radius: 12px; background: var(--bg-main); color: var(--text-main); min-height: 150px;"></textarea>
            </div>
            <button type="button" class="btn-icon" style="width: 100%; background: var(--primary); color: white; padding: 1.5rem; font-size: 1.1rem;" onclick="showToast('Transmission successful.', 'fa-paper-plane')">
                Transmit Message
            </button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
