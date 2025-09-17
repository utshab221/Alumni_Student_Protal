<!DOCTYPE html>
<html>
<head>
    <title>STUDENT DASHBOARD</title>
    <div style="display:flex; justify-content:flex-end; gap:10px; margin-bottom:20px;">
<a href="home.php" style="text-decoration:none;">
  <button 
    style="padding:14px 40px; 
           border:none; 
           border-radius:50px; 
           background:linear-gradient(135deg, #eb0c10ff, #f19515ff); 
           color:#fff; 
           cursor:pointer; 
           font-weight:600; 
           font-size:16px; 
           letter-spacing:0.5px; 
           box-shadow:0 4px 12px rgba(0,0,0,0.2); 
           transition:all 0.3s ease;">
    Logout
  </button>
</a>

<style>
  a button:hover {
    background:linear-gradient(135deg, #ff6b6b, #ff4e50);
    transform:scale(1.08);
    box-shadow:0 6px 18px rgba(0,0,0,0.3);
  }
  a button:active {
    transform:scale(0.96);
  }
</style>
</div>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #ef5f42ff 0%, #3c76f3ff 100%);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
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
            opacity: 0.1;
            animation: float 20s infinite linear;
        }
        
        .shape:nth-child(1) {
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            border-radius: 50%;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .shape:nth-child(2) {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #feca57, #ff9ff3);
            border-radius: 30%;
            top: 60%;
            left: 80%;
            animation-delay: -5s;
        }
        
        .shape:nth-child(3) {
            width: 40px;
            height: 40px;
            background: linear-gradient(45deg, #54a0ff, #5f27cd);
            border-radius: 20%;
            top: 80%;
            left: 20%;
            animation-delay: -10s;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            25% {
                transform: translateY(-20px) rotate(90deg);
            }
            50% {
                transform: translateY(0px) rotate(180deg);
            }
            75% {
                transform: translateY(-10px) rotate(270deg);
            }
        }
        
        .container { 
            width: min(95%, 1200px);
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        h1 {
            text-align: center;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            background: linear-gradient(135deg, #fff 0%, #f8f9ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 50px;
            text-shadow: 0 4px 20px rgba(255, 255, 255, 0.3);
            animation: slideDown 1s ease-out;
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
        
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            padding: 0 10px;
        }
        
        .card {
            background: rgba(241, 104, 104, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 40px 30px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }
        
        .card:nth-child(1) { animation-delay: 0.1s; }
        .card:nth-child(2) { animation-delay: 0.2s; }
        .card:nth-child(3) { animation-delay: 0.3s; }
        .card:nth-child(4) { animation-delay: 0.4s; }
        .card:nth-child(5) { animation-delay: 0.5s; }
        .card:nth-child(6) { animation-delay: 0.6s; }
        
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
        
        .card::before {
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
        
        .card:hover::before {
            opacity: 1;
        }
        
        .card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.3);
        }
        
        .card-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            display: block;
            transition: all 0.3s ease;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
        }
        
        .card:hover .card-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        h2 { 
            color: rgba(255, 255, 255, 0.95);
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 20px;
            line-height: 1.3;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: linear-gradient(135deg, #fa3c3cff 0%, #9b45f1ff 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .btn-icon {
            font-size: 1rem;
            transition: transform 0.3s ease;
        }
        
        .btn:hover .btn-icon {
            transform: translateX(3px);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 20px 15px;
            }
            
            .cards-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .card {
                padding: 30px 25px;
            }
            
            h1 {
                margin-bottom: 30px;
            }
            
            h2 {
                font-size: 1.2rem;
            }
            
        }
        
        /* Special gradient cards */
        .card:nth-child(1) { background: rgba(255, 107, 107, 0.1); }
        .card:nth-child(2) { background: rgba(78, 205, 196, 0.1); }
        .card:nth-child(3) { background: rgba(254, 202, 87, 0.1); }
        .card:nth-child(4) { background: rgba(255, 159, 243, 0.1); }
        .card:nth-child(5) { background: rgba(84, 160, 255, 0.1); }
        .card:nth-child(6) { background: rgba(95, 39, 205, 0.1); }
        
        /* Pulse animation for important cards */
        .card:nth-child(2)::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #4ecdc4, #44a08d);
            border-radius: 26px;
            z-index: -1;
            opacity: 0;
            animation: pulse 3s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 0; transform: scale(1); }
            50% { opacity: 0.3; transform: scale(1.02); }
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="container">
        <h1>Welcome Student</h1>
        <div class="cards-grid">
            <div class="card">
                <span class="card-icon">📅</span>
                <h2>Events & Programs</h2>
                <a href="stdeventview.php" class="btn">
                    View Events
                    <span class="btn-icon">→</span>
                </a>
            </div>

            <div class="card">
                <span class="card-icon">📢</span>
                <h2>Announcements & News</h2>
                <a href="std_announcement_view.php" class="btn">
                    View Announcements
                    <span class="btn-icon">→</span>
                </a>
            </div>

            <div class="card">
                <span class="card-icon">💼</span>
                <h2>Job & Internship Board</h2>
                <a href="std_job_view.php" class="btn">
                    View Jobs
                    <span class="btn-icon">→</span>
                </a>
            </div>

            <div class="card">
                <span class="card-icon">🏆</span>
                <h2>Achievements</h2>
                <a href="std_achievement_view.php" class="btn">
                    View Achievements
                    <span class="btn-icon">→</span>
                </a>
            </div>

            <div class="card">
                <span class="card-icon">🤝</span>
                <h2>Donations & Contributions</h2>
                <a href="std_donation_view.php" class="btn">
                    View Donations
                    <span class="btn-icon">→</span>
                </a>
            </div>

            <div class="card">
                <span class="card-icon">📝</span>
                <h2>Alumni Board</h2>
                <a href="stdnt_alumni_board_view.php" class="btn">
                    View Posts
                    <span class="btn-icon">→</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Add smooth scroll behavior
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add interactive particle effects on card hover
        document.querySelectorAll('.card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.setProperty('--mouse-x', '50%');
                this.style.setProperty('--mouse-y', '50%');
            });

            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                
                this.style.setProperty('--mouse-x', x + '%');
                this.style.setProperty('--mouse-y', y + '%');
            });
        });

        // Add loading animation
        window.addEventListener('load', function() {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease-in-out';
            
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        });

        // Add click ripple effect to buttons
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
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
                    background: rgba(255, 255, 255, 0.3);
                    border-radius: 50%;
                    transform: scale(0);
                    animation: ripple 0.6s ease-out;
                    pointer-events: none;
                `;
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add ripple keyframes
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

        // Dynamic background color shift
        let colorShift = 0;
        setInterval(() => {
            colorShift += 0.5;
            document.body.style.background = `linear-gradient(${135 + colorShift}deg, #667eea 0%, #764ba2 100%)`;
        }, 100);

        // Add parallax effect to floating shapes
        window.addEventListener('mousemove', function(e) {
            const shapes = document.querySelectorAll('.shape');
            const x = (e.clientX / window.innerWidth) * 100;
            const y = (e.clientY / window.innerHeight) * 100;
            
            shapes.forEach((shape, index) => {
                const speed = (index + 1) * 0.05;
                const xMove = (x - 50) * speed;
                const yMove = (y - 50) * speed;
                
                shape.style.transform = `translate(${xMove}px, ${yMove}px) rotate(${colorShift + index * 45}deg)`;
            });
        });
    </script>
</body>
</html>