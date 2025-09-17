<?php
include 'db.php';

// Fetch Alumni
$result = $conn->query("SELECT * FROM alumni_board2 ORDER BY graduation_year DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Board - Photo Cards</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f73447ff 0%, #5a55f0ff 100%);
            min-height: 100vh;
            padding: 20px 0;
            line-height: 1.6;
        }

        .container {
            max-width: 1400px;
            margin: auto;
            padding: 0 20px;
        }

        .header {
            background: rgba(115, 219, 238, 0.95);
            backdrop-filter: blur(20px);
            color: #2f52bcff;
            padding: 30px;
            text-align: center;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            animation: slideDown 0.8s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(52,152,219,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .header h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #171beeff, #fb4967ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            z-index: 1;
        }

        .header p {
            font-size: 1.2rem;
            color: #1f2ecdff;
            position: relative;
            z-index: 1;
        }

        .nav-buttons {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 15px;
            z-index: 2;
        }

        .nav-btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #fa2c19ff, #f5ea54ff);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.4s ease;
            box-shadow: 0 5px 15px rgba(52,152,219,0.3);
            border: none;
        }

        .nav-btn:hover {
            background: linear-gradient(135deg, #3c29b9ff, #c53176ff);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(52,152,219,0.4);
        }

        .nav-btn i {
            margin-right: 8px;
        }

        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .stats-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .stats-card {
            display: inline-block;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 30px 50px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            animation: fadeInScale 0.8s ease-out 0.3s both;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .stats-number {
            font-size: 3rem;
            font-weight: 150;
            background: linear-gradient(135deg, #fe1616ff, #462ef8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .stats-label {
            color: #ee0fabff;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .alumni-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            animation: fadeInUp 0.6s ease-out;
            animation-fill-mode: both;
        }

        .alumni-card:nth-child(even) {
            animation-delay: 0.1s;
        }

        .alumni-card:nth-child(odd) {
            animation-delay: 0.2s;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alumni-card:hover {
            transform: translateY(-10px) rotateX(5deg);
            box-shadow: 0 30px 60px rgba(0,0,0,0.2);
        }

        .card-image-container {
            position: relative;
            height: 250px;
            overflow: hidden;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        }

        .card-image {
            width: 100%;
            height: 180%;
            object-fit: cover;
            transition: all 0.4s ease;
        }

        .alumni-card:hover .card-image {
            transform: scale(1.05);
        }

        .card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.7) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .alumni-card:hover .card-overlay {
            opacity: 1;
        }

        .card-actions {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            gap: 10px;
            opacity: 0;
            transform: translateY(-20px);
            transition: all 0.3s ease;
        }

        .alumni-card:hover .card-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .graduation-year {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(17, 8, 195, 0.9);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .card-content {
            padding: 25px;
        }

        .alumni-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
            text-align: center;
        }

        .alumni-id {
            text-align: center;
            color: #95a5a6;
            font-size: 0.9rem;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .info-grid {
            display: grid;
            gap: 12px;
        }

        .info-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 16px;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-size: 0.8rem;
            color: #7f8c8d;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .info-value {
            font-size: 1rem;
            color: #2c3e50;
            font-weight: 500;
            margin-top: 2px;
        }

        .info-value a {
            color: #3498db;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .info-value a:hover {
            color: #2980b9;
        }

        .card-actions-bottom {
            padding: 20px 25px;
            background: rgba(248,249,250,0.8);
            border-top: 1px solid rgba(0,0,0,0.05);
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            backdrop-filter: blur(10px);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 90%;
            max-height: 90%;
            animation: zoomIn 0.3s ease;
        }

        .modal-image {
            width: 100%;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }

        .modal-close {
            position: absolute;
            top: -50px;
            right: 0;
            color: white;
            font-size: 40px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            color: #e74c3c;
            transform: scale(1.1);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.5);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .cards-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .header h1 {
                font-size: 2rem;
            }

            .nav-buttons {
                position: static;
                justify-content: center;
                margin-top: 20px;
                flex-wrap: wrap;
            }

            .card-actions-bottom {
                flex-direction: column;
            }

            .btn {
                justify-content: center;
            }

            .stats-card {
                padding: 20px 30px;
            }

            .stats-number {
                font-size: 2rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 10px;
            }

            .header {
                padding: 20px;
            }

            .alumni-card {
                margin: 0 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="nav-buttons">
                <a href="student_view.php" class="nav-btn">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <a href="home.php" class="nav-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
            <h1><i class="fas fa-graduation-cap"></i> Alumni Board</h1>
            <p>Meet our distinguished graduates making an impact worldwide</p>
        </div>

        <div class="stats-section">
            <div class="stats-card">
                <div class="stats-number"><?php echo $result->num_rows; ?></div>
                <div class="stats-label">Distinguished Alumni</div>
            </div>
        </div>

        <div class="cards-grid">
            <?php 
            // Reset result pointer
            $result->data_seek(0);
            while($row = $result->fetch_assoc()): 
            ?>
                <!-- Alumni Display Card -->
                <div class="alumni-card" data-alumni-id="<?php echo $row['alumni_id']; ?>">
                    <div class="card-image-container">
                        <img src="<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="card-image" onclick="previewImage(this)">
                        <div class="card-overlay"></div>
                        <div class="graduation-year"><?php echo $row['graduation_year']; ?></div>
                    </div>
                    
                    <div class="card-content">
                        <h3 class="alumni-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                        <div class="alumni-id">ID: <?php echo $row['alumni_id']; ?></div>
                        
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Workplace</div>
                                    <div class="info-value"><?php echo htmlspecialchars($row['current_workplace']) ?: 'Not specified'; ?></div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Position</div>
                                    <div class="info-value"><?php echo htmlspecialchars($row['position']) ?: 'Not specified'; ?></div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Email</div>
                                    <div class="info-value">
                                        <a href="mailto:<?php echo $row['email']; ?>"><?php echo htmlspecialchars($row['email']); ?></a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Hometown</div>
                                    <div class="info-value"><?php echo htmlspecialchars($row['hometown']) ?: 'Not specified'; ?></div>
                                </div>
                            </div>
                            
                            <?php if($row['social_link']): ?>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-link"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Social Profile</div>
                                    <div class="info-value">
                                        <a href="<?php echo htmlspecialchars($row['social_link']); ?>" target="_blank">
                                            <i class="fas fa-external-link-alt"></i> Visit Profile
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Image Preview Modal -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeImageModal()">&times;</span>
            <img id="modalImage" class="modal-image" alt="Preview">
        </div>
    </div>

    <script>
        // Image preview functionality
        function previewImage(img) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            modal.style.display = 'block';
            modalImg.src = img.src;
            document.body.style.overflow = 'hidden';
        }

        function closeImageModal() {
            const modal = document.getElementById('imageModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeImageModal();
            }
        });

        // Enhanced delete confirmation
        function confirmDelete(name) {
            return confirm(`⚠️ Are you sure you want to delete ${name} from the alumni board?\n\nThis action cannot be undone and will permanently remove all their information.`);
        }

        // Loading animation for form submission
        function showLoading(button) {
            const originalText = button.innerHTML;
            button.innerHTML = '<span class="loading"></span> Updating...';
            button.disabled = true;
            
            // Re-enable after 5 seconds as fallback
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 5000);
        }

        // File upload preview
        function handleFileSelect(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const card = input.closest('.alumni-card');
                    const img = card.querySelector('.card-image');
                    img.src = e.target.result;
                    
                    // Add a subtle animation
                    img.style.transition = 'all 0.3s ease';
                    img.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        img.style.transform = 'scale(1)';
                    }, 150);
                };
                reader.readAsDataURL(input.files[0]);
                
                // Update label text
                const label = input.nextElementSibling;
                label.innerHTML = '<i class="fas fa-check"></i> Photo Selected';
                label.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
            }
        }

        // Smooth scrolling for edit mode
        if (window.location.search.includes('edit=')) {
            setTimeout(() => {
                const editCard = document.querySelector('.edit-card');
                if (editCard) {
                    editCard.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center',
                        inline: 'nearest'
                    });
                    
                    // Add a gentle shake animation to draw attention
                    editCard.style.animation = 'gentleShake 0.5s ease-in-out';
                }
            }, 500);
        }

        // Add gentle shake animation
        const shakeKeyframes = `
            @keyframes gentleShake {
                0%, 100% { transform: translateX(0) scale(1.02); }
                25% { transform: translateX(-2px) scale(1.02); }
                75% { transform: translateX(2px) scale(1.02); }
            }
        `;
        const style = document.createElement('style');
        style.textContent = shakeKeyframes;
        document.head.appendChild(style);

        // Auto-hide alerts with smooth animation
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                // Add click to dismiss functionality
                alert.style.cursor = 'pointer';
                alert.onclick = function() {
                    this.style.opacity = '0';
                    this.style.transform = 'translateY(-20px)';
                    setTimeout(() => this.remove(), 300);
                };
                
                // Auto dismiss after 6 seconds
                setTimeout(() => {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-20px)';
                    setTimeout(() => {
                        if (alert.parentNode) alert.remove();
                    }, 300);
                }, 6000);
            });
        });

        // Add staggered animation to cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.alumni-card:not(.edit-card)');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
            }
        });

        // Add parallax effect to header background
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const header = document.querySelector('.header');
            if (header) {
                header.style.transform = `translateY(${scrolled * 0.2}px)`;
            }
        });

        // Add hover sound effect simulation (visual feedback)
        document.querySelectorAll('.btn, .alumni-card').forEach(element => {
            element.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.2s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            });
            
            element.addEventListener('mouseleave', function() {
                this.style.transition = 'all 0.3s ease';
            });
        });

        // Form validation enhancement
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('input[required]');
                let allValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.style.borderColor = '#e74c3c';
                        field.style.boxShadow = '0 0 0 3px rgba(231, 76, 60, 0.1)';
                        allValid = false;
                        
                        // Reset border after user starts typing
                        field.addEventListener('input', function() {
                            this.style.borderColor = '#3498db';
                            this.style.boxShadow = '0 0 0 3px rgba(52, 152, 219, 0.1)';
                        }, { once: true });
                    }
                });
                
                if (!allValid) {
                    e.preventDefault();
                    alert('📝 Please fill in all required fields.');
                }
            });
        });

        // Add loading state to page transitions
        document.querySelectorAll('a:not([onclick])').forEach(link => {
            link.addEventListener('click', function() {
                if (!this.href.includes('#') && !this.href.includes('mailto:')) {
                    document.body.style.opacity = '0.7';
                    document.body.style.transition = 'opacity 0.3s ease';
                }
            });
        });

        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all cards for scroll animations
        document.querySelectorAll('.alumni-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });

        // Add search functionality (if needed in future)
        function initializeSearch() {
            const searchInput = document.createElement('input');
            searchInput.type = 'text';
            searchInput.placeholder = '🔍 Search alumni...';
            searchInput.style.cssText = `
                width: 300px;
                padding: 12px 20px;
                border: 2px solid rgba(255,255,255,0.3);
                border-radius: 25px;
                background: rgba(255,255,255,0.1);
                color: white;
                font-size: 14px;
                backdrop-filter: blur(10px);
                margin: 0 auto 20px auto;
                display: block;
            `;
            
        }

        // Initialize all features
        document.addEventListener('DOMContentLoaded', function() {
            // Add subtle entrance animation to stats
            setTimeout(() => {
                const statsCard = document.querySelector('.stats-card');
                if (statsCard) {
                    statsCard.style.transform = 'translateY(0) rotateX(0)';
                }
            }, 200);
            
            // Add performance optimization
            if ('loading' in HTMLImageElement.prototype) {
                document.querySelectorAll('img').forEach(img => {
                    img.loading = 'lazy';
                });
            }
        });

        console.log('🎓 Alumni Board loaded successfully!');
    </script>
</body>
</html>