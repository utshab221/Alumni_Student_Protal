<?php
include 'db.php'; // database connection

$sql = "SELECT * FROM event ORDER BY event_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Events</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(120, 219, 255, 0.3) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .shape {
            position: absolute;
            opacity: 0.08;
            animation: float 25s infinite linear;
        }
        
        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            border-radius: 50%;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }
        
        .shape:nth-child(2) {
            width: 120px;
            height: 120px;
            background: linear-gradient(45deg, #feca57, #ff9ff3);
            border-radius: 30%;
            top: 70%;
            left: 85%;
            animation-delay: -8s;
        }
        
        .shape:nth-child(3) {
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, #54a0ff, #5f27cd);
            border-radius: 20%;
            top: 50%;
            left: 15%;
            animation-delay: -15s;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            25% {
                transform: translateY(-30px) rotate(90deg);
            }
            50% {
                transform: translateY(0px) rotate(180deg);
            }
            75% {
                transform: translateY(-15px) rotate(270deg);
            }
        }

        .header {
            text-align: center;
            padding: 60px 20px 40px;
            position: relative;
        }

        h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            background: linear-gradient(135deg, #fff 0%, #f8f9ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
            text-shadow: 0 4px 20px rgba(255, 255, 255, 0.3);
            animation: slideDown 1s ease-out;
        }

        .subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.2rem;
            font-weight: 300;
            animation: fadeIn 1.5s ease-out;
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

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px 60px;
        }

        .back-button {
            position: fixed;
            top: 30px;
            left: 30px;
            z-index: 1000;
            background: rgba(241, 15, 185, 0.74);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            padding: 12px 24px;
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .back-button:hover {
            transform: translateX(-5px);
            background: rgba(8, 167, 80, 0.52);
        }

        .event-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .event-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            position: relative;
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .event-card:nth-child(odd) { animation-delay: 0.1s; }
        .event-card:nth-child(even) { animation-delay: 0.2s; }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .event-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.1) 0%, 
                rgba(255, 255, 255, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 24px;
        }

        .event-card:hover::before {
            opacity: 1;
        }

        .event-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.2),
                0 0 0 1px rgba(255, 255, 255, 0.3);
        }

        .event-image {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: transform 0.4s ease;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .event-card:hover .event-image {
            transform: scale(1.05);
        }

        .event-details {
            padding: 30px;
            position: relative;
        }

        .event-details h2 {
            margin: 0 0 16px 0;
            font-size: 1.4rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.95);
            line-height: 1.3;
        }

        .event-details p {
            margin: 0 0 20px 0;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-meta {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
        }

        .meta-icon {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .no-events {
            grid-column: 1 / -1;
            text-align: center;
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.8);
            margin-top: 100px;
            padding: 60px 20px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 24px;
            animation: fadeIn 1s ease-out;
        }

        .no-events::before {
            content: '🎭';
            font-size: 4rem;
            display: block;
            margin-bottom: 20px;
            opacity: 0.6;
        }

        /* Status badges */
        .event-status {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }

        .status-upcoming {
            background: rgba(46, 204, 113, 0.9);
            color: white;
        }

        .status-past {
            background: rgba(155, 89, 182, 0.9);
            color: white;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .event-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .header {
                padding: 40px 15px 30px;
            }
            
            .container {
                padding: 0 15px 40px;
            }
            
            .back-button {
                top: 20px;
                left: 20px;
                padding: 10px 18px;
                font-size: 0.9rem;
            }
            
            .event-details {
                padding: 25px;
            }
        }

        @media (max-width: 480px) {
            .event-container {
                grid-template-columns: 1fr;
            }
            
            .event-card {
                border-radius: 20px;
            }
            
            .event-image {
                height: 180px;
            }
        }

        /* Loading animation */
        .loading {
            opacity: 0;
            animation: loadIn 0.8s ease-out forwards;
        }

        @keyframes loadIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="loading">
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <a href="javascript:history.back()" class="back-button">
        ← Back
    </a>

    <div class="header">
        <h1>🎉 Events & Programs</h1>
        <p class="subtitle">Discover amazing opportunities and connect with fellow alumni</p>
    </div>

    <div class="container">
        <div class="event-container">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php 
                $currentDate = date('Y-m-d');
                $cardIndex = 0;
                while ($row = mysqli_fetch_assoc($result)): 
                    $cardIndex++;
                    $isUpcoming = $row['event_date'] >= $currentDate;
                ?>
                    <div class="event-card" style="animation-delay: <?= $cardIndex * 0.1 ?>s;">
                        <div class="event-status <?= $isUpcoming ? 'status-upcoming' : 'status-past' ?>">
                            <?= $isUpcoming ? 'Upcoming' : 'Past Event' ?>
                        </div>
                        
                        <?php if (!empty($row['image'])): ?>
                            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" 
                                 alt="<?= htmlspecialchars($row['title']) ?>" 
                                 class="event-image"
                                 loading="lazy">
                        <?php else: ?>
                            <div class="event-image" style="display: flex; align-items: center; justify-content: center; font-size: 3rem; color: rgba(255,255,255,0.6);">
                                🎪
                            </div>
                        <?php endif; ?>
                        
                        <div class="event-details">
                            <h2><?= htmlspecialchars($row['title']) ?></h2>
                            <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
                            
                            <div class="event-meta">
                                <div class="meta-item">
                                    <span class="meta-icon">📅</span>
                                    <span><?= date('F j, Y', strtotime($row['event_date'])) ?></span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-icon">📍</span>
                                    <span><?= htmlspecialchars($row['location']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-events">
                    <strong>No events available</strong><br>
                    <span style="font-weight: 300; font-size: 1rem; opacity: 0.8;">
                        Check back soon for exciting upcoming events!
                    </span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Initialize animations
        document.addEventListener('DOMContentLoaded', function() {
            // Remove loading class to trigger entrance animation
            setTimeout(() => {
                document.body.classList.remove('loading');
            }, 100);

            // Add parallax effect to floating shapes
            window.addEventListener('mousemove', function(e) {
                const shapes = document.querySelectorAll('.shape');
                const x = (e.clientX / window.innerWidth) * 100;
                const y = (e.clientY / window.innerHeight) * 100;
                
                shapes.forEach((shape, index) => {
                    const speed = (index + 1) * 0.03;
                    const xMove = (x - 50) * speed;
                    const yMove = (y - 50) * speed;
                    
                    shape.style.transform += ` translate(${xMove}px, ${yMove}px)`;
                });
            });

            // Add click animation to event cards
            document.querySelectorAll('.event-card').forEach(card => {
                card.addEventListener('click', function(e) {
                    // Create ripple effect
                    const ripple = document.createElement('div');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        width: ${size}px;
                        height: ${size}px;
                        left: ${x}px;
                        top: ${y}px;
                        background: rgba(255, 255, 255, 0.2);
                        border-radius: 50%;
                        transform: scale(0);
                        animation: ripple 0.6s ease-out;
                        pointer-events: none;
                        z-index: 100;
                    `;
                    
                    this.style.position = 'relative';
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Dynamic background animation
            let colorShift = 0;
            setInterval(() => {
                colorShift += 0.3;
                document.body.style.background = `linear-gradient(${135 + colorShift}deg, #667eea 0%, #764ba2 100%)`;
            }, 100);
        });

        // Add ripple animation keyframes
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(2);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        // Smooth scroll for back button if it's an anchor
        document.querySelector('.back-button').addEventListener('click', function(e) {
            if (this.getAttribute('href').startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });

        // Add intersection observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.event-card').forEach(card => {
            observer.observe(card);
        });
    </script>
</body>
</html>