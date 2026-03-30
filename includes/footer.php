    </main>

    <footer>
        <div class="header-container" style="padding-top: 4rem; padding-bottom: 4rem;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 4rem; width: 100%;">
                <div>
                    <h3 class="logo" style="margin-bottom: 1.5rem;">PremiumShop</h3>
                    <p style="color: var(--text-light);">Exclusive high-tech essentials curated for the modern minimalist. Quality redefined.</p>
                </div>
                <div>
                    <h4 style="margin-bottom: 1.5rem;">Navigation</h4>
                    <ul style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="products.php">Shop</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="margin-bottom: 1.5rem;">Follow Us</h4>
                    <div style="display: flex; gap: 1rem; font-size: 1.5rem;">
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#"><i class="fa-brands fa-discord"></i></a>
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid var(--border); width: 100%; text-align: center; color: var(--text-light); font-size: 0.9rem;">
                &copy; <?php echo date('Y'); ?> PremiumShop Master Collective. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Quick View Modal (Namespaced) -->
    <div id="quick-view-modal" class="modal-overlay">
        <div class="modal-content">
            <button class="close-modal" id="close-modal" title="Close"><i class="fa-solid fa-xmark"></i></button>
            <div id="modal-body" class="row g-0" style="width: 100%;">
                <!-- Dynamically Populated via script.js -->
            </div>
        </div>
    </div>

    <!-- Scroll to Top -->
    <div id="scroll-top" class="icon-btn">
        <i class="fa-solid fa-arrow-up"></i>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Main Logic Script -->
    <script src="js/script.js"></script>
</body>
</html>
