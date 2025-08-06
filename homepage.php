<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bangladesh Chronicle - Latest News from Bangladesh</title>
    <style>
      :root {
        --primary: #2a4365;
        --secondary: #3182ce;
        --accent: #e53e3e;
        --light: #ebf8ff;
        --dark: #1a365d;
        --text: #2d3748;
        --text-light: #718096;
        --border-radius: 8px;
        --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        --transition: all 0.3s ease;
      }

      body {
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f7fafc;
        color: var(--text);
        line-height: 1.6;
      }

      @font-face {
        font-family: 'Inter';
        font-style: normal;
        font-weight: 400;
        src: url(https://fonts.gstatic.com/s/inter/v12/UcCO3FwrK3iLTeHuS_fvQtMwCp50KnMw2boKoduKmMEVuLyfAZ9hiA.woff2) format('woff2');
      }

      .top-bar {
        background-color: var(--dark);
        color: white;
        padding: 8px 0;
        font-size: 14px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
      }

      .container {
        width: 1200px;
        max-width: 100%;
        margin: 0 auto;
        padding: 0 15px;
      }

      .flex-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
      }

      .date-time {
        display: flex;
        gap: 20px;
      }

      .social-icons {
        display: flex;
        gap: 15px;
      }

      .social-icons a {
        color: white;
        text-decoration: none;
        font-size: 16px;
        transition: var(--transition);
      }

      .social-icons a:hover {
        color: var(--secondary);
      }

      header {
        background-color: white;
        box-shadow: var(--shadow);
        padding: 20px 0;
        position: sticky;
        top: 0;
        z-index: 100;
      }

      .logo {
        font-size: 32px;
        font-weight: 800;
        color: var(--primary);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
      }

      .logo span {
        color: var(--accent);
      }

      .search-bar {
        display: flex;
        width: 300px;
      }

      .search-bar input {
        flex: 1;
        padding: 10px 15px;
        border: 1px solid #cbd5e0;
        border-radius: var(--border-radius) 0 0 var(--border-radius);
        font-size: 14px;
      }

      .search-bar button {
        background-color: var(--primary);
        color: white;
        border: none;
        padding: 0 15px;
        border-radius: 0 var(--border-radius) var(--border-radius) 0;
        cursor: pointer;
        transition: var(--transition);
      }

      .search-bar button:hover {
        background-color: var(--dark);
      }

      nav {
        background-color: var(--primary);
      }

      .nav-menu {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        overflow-x: auto;
      }

      .nav-item {
        position: relative;
      }

      .nav-link {
        color: white;
        text-decoration: none;
        padding: 15px 20px;
        display: block;
        font-weight: 500;
        transition: var(--transition);
        white-space: nowrap;
      }

      .nav-link:hover {
        background-color: var(--dark);
      }

      .nav-item.active .nav-link {
        background-color: var(--secondary);
      }

      .hero {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
          url("https://media.millichronicle.com/2023/11/29140908/Supporters-of-Bangladesh-Nationalist-Party-BNP-join-in-a-rally-at-Naya-Paltan-area-in-Dhaka-Bangladesh.jpg") center/cover no-repeat;
        height: 500px;
        display: flex;
        align-items: flex-end;
        margin-bottom: 40px;
      }

      .hero-content {
        padding: 40px;
        color: white;
        max-width: 800px;
      }

      .hero-category {
        background-color: var(--accent);
        color: white;
        padding: 6px 16px;
        display: inline-block;
        font-size: 14px;
        margin-bottom: 15px;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.5px;
        border-radius: 4px;
      }

      .hero-headline {
        font-size: 42px;
        margin: 0 0 20px 0;
        line-height: 1.2;
        font-weight: 700;
      }

      .hero-excerpt {
        font-size: 18px;
        margin-bottom: 25px;
        line-height: 1.5;
      }

      .read-more {
        background-color: var(--secondary);
        color: white;
        padding: 12px 28px;
        text-decoration: none;
        display: inline-block;
        border-radius: var(--border-radius);
        transition: var(--transition);
        font-weight: 500;
      }

      .read-more:hover {
        background-color: #2c5282;
        transform: translateY(-2px);
      }

      .main-content {
        display: flex;
        gap: 30px;
        margin-bottom: 50px;
      }

      .content-left {
        flex: 2;
      }

      .content-right {
        flex: 1;
      }

      .section-title {
        font-size: 24px;
        color: var(--primary);
        padding-bottom: 10px;
        margin-bottom: 25px;
        position: relative;
        font-weight: 700;
      }

      .section-title:after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 60px;
        height: 3px;
        background: linear-gradient(to right, var(--secondary), var(--accent));
        border-radius: 3px;
      }

      .news-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
      }

      .news-card {
        background-color: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: transform 0.3s, box-shadow 0.3s;
      }

      .news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      }

      .news-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
      }

      .news-content {
        padding: 20px;
      }

      .news-category {
        color: var(--accent);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 10px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }

      .news-title {
        font-size: 20px;
        margin: 0 0 12px 0;
        font-weight: 600;
        line-height: 1.3;
      }

      .news-title a {
        color: var(--text);
        text-decoration: none;
        transition: color 0.3s;
      }

      .news-title a:hover {
        color: var(--secondary);
      }

      .news-excerpt {
        color: var(--text-light);
        margin-bottom: 15px;
        font-size: 15px;
        line-height: 1.5;
      }

      .news-meta {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: var(--text-light);
      }

      .sidebar-widget {
        background-color: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        margin-bottom: 30px;
      }

      .widget-title {
        background-color: var(--primary);
        color: white;
        padding: 15px 20px;
        margin: 0;
        font-size: 18px;
        font-weight: 600;
      }

      .news-list {
        list-style: none;
        padding: 0;
        margin: 0;
      }

      .news-item {
        padding: 15px 20px;
        border-bottom: 1px solid #edf2f7;
        transition: var(--transition);
      }

      .news-item:hover {
        background-color: var(--light);
      }

      .news-item:last-child {
        border-bottom: none;
      }

      .news-item a {
        color: var(--text);
        text-decoration: none;
        transition: color 0.3s;
        display: block;
        font-weight: 500;
      }

      .news-item a:hover {
        color: var(--secondary);
      }

      .trending-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding: 20px;
      }

      .tag {
        background-color: #edf2f7;
        color: var(--text);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        text-decoration: none;
        transition: var(--transition);
        font-weight: 500;
      }

      .tag:hover {
        background-color: var(--secondary);
        color: white;
      }

      .breaking-news {
        background-color: var(--accent);
        color: white;
        padding: 12px 0;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
      }

      .breaking-news:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent 0%, rgba(0,0,0,0.1) 50%, transparent 100%);
        animation: shine 2s infinite;
      }

      @keyframes shine {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
      }

      .breaking-container {
        display: flex;
        align-items: center;
      }

      .breaking-label {
        background-color: white;
        color: var(--accent);
        padding: 5px 15px;
        font-weight: 700;
        margin-right: 20px;
        text-transform: uppercase;
        font-size: 14px;
        border-radius: 4px;
        white-space: nowrap;
      }

      .breaking-text {
        font-weight: 500;
        font-size: 16px;
        white-space: nowrap;
        animation: scrollText 20s linear infinite;
      }

      @keyframes scrollText {
        0% { transform: translateX(100%); }
        100% { transform: translateX(-100%); }
      }

      footer {
        background-color: var(--dark);
        color: white;
        padding: 50px 0 20px;
      }

      .footer-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        margin-bottom: 30px;
      }

      .footer-column h3 {
        color: var(--secondary);
        font-size: 18px;
        margin-bottom: 20px;
        font-weight: 600;
        position: relative;
        padding-bottom: 10px;
      }

      .footer-column h3:after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 40px;
        height: 2px;
        background-color: var(--accent);
      }

      .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
      }

      .footer-link {
        margin-bottom: 12px;
      }

      .footer-link a {
        color: #cbd5e0;
        text-decoration: none;
        transition: var(--transition);
        display: block;
        padding: 5px 0;
      }

      .footer-link a:hover {
        color: white;
        padding-left: 5px;
      }

      .copyright {
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 14px;
        color: #a0aec0;
      }

      /* Responsive Styles */
      @media (max-width: 992px) {
        .main-content {
          flex-direction: column;
        }
        
        .news-grid {
          grid-template-columns: 1fr;
        }
        
        .footer-grid {
          grid-template-columns: repeat(2, 1fr);
        }
      }

      @media (max-width: 768px) {
        .hero {
          height: 400px;
        }
        
        .hero-headline {
          font-size: 32px;
        }
        
        .nav-menu {
          justify-content: center;
        }
        
        .breaking-container {
          flex-direction: column;
          text-align: center;
        }
        
        .breaking-label {
          margin-right: 0;
          margin-bottom: 10px;
        }
        
        .breaking-text {
          white-space: normal;
          animation: none;
          text-align: center;
        }
      }

      @media (max-width: 576px) {
        .hero {
          height: 350px;
          margin-bottom: 30px;
        }
        
        .hero-content {
          padding: 20px;
        }
        
        .hero-headline {
          font-size: 28px;
        }
        
        .footer-grid {
          grid-template-columns: 1fr;
        }
        
        .flex-container {
          flex-direction: column;
          align-items: flex-start;
        }
        
        .search-bar {
          width: 100%;
          margin-top: 15px;
        }
      }
    </style>
  </head>
  <body>
    <div class="top-bar">
      <div class="container flex-container">
        <div class="date-time">
          <span>Friday, May 24, 2025</span>
          <span>Last Updated: 10:15 AM</span>
        </div>
        <div class="social-icons">
          <a href="#"><i class="fab fa-facebook-f"></i> Facebook</a>
          <a href="#"><i class="fab fa-twitter"></i> Twitter</a>
          <a href="#"><i class="fab fa-youtube"></i> YouTube</a>
          <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
        </div>
      </div>
    </div>

    <header>
      <div class="container flex-container">
        <a href="#" class="logo">
          <i class="fas fa-newspaper"></i> Bangladesh<span>Chronicle</span>
        </a>
        <div class="search-bar">
          <input type="text" placeholder="Search news..." />
          <button><i class="fas fa-search"></i></button>
        </div>
      </div>
    </header>

    <nav>
      <div class="container">
        <ul class="nav-menu">
          <li class="nav-item active"><a href="#" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="#" class="nav-link">National</a></li>
          <li class="nav-item"><a href="#" class="nav-link">International</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Business</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Sports</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Entertainment</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Technology</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Lifestyle</a></li>
        </ul>
      </div>
    </nav>

    <div class="hero">
      <div class="hero-content">
        <span class="hero-category">Politics</span>
        <h1 class="hero-headline">
          Government Announces New Economic Package to Boost Growth
        </h1>
        <p class="hero-excerpt">
          The finance minister unveiled a comprehensive stimulus package aimed
          at reviving the economy post-pandemic with focus on SMEs and
          agriculture sectors.
        </p>
        <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
      </div>
    </div>

    <div class="breaking-news">
      <div class="container breaking-container">
        <span class="breaking-label">Breaking</span>
        <span class="breaking-text"
          >Dhaka Metro Rail Phase 2 construction to begin next month, says
          transport minister | Bangladesh exports grow by 18% in Q1 | National Cricket Team departs for World Cup | Heavy rainfall alert for coastal districts</span
        >
      </div>
    </div>

    <div class="container main-content">
      <div class="content-left">
        <h2 class="section-title">Latest News</h2>

        <div class="news-grid">
          <article class="news-card">
            <img
              src="https://cf.ltkcdn.net/womens-fashion/images/std/263155-800x515r1-professional-business-attire-women.webp"
              alt="Export Earnings"
              class="news-image"
            />
            <div class="news-content">
              <span class="news-category">Business</span>
              <h3 class="news-title">
                <a href="#">Export Earnings Reach Record High in April</a>
              </h3>
              <p class="news-excerpt">
                Bangladesh's export earnings grew by 32% year-on-year in April,
                reaching $4.5 billion, according to EPB data.
              </p>
              <div class="news-meta">
                <span>Business Desk</span>
                <span>2 hours ago</span>
              </div>
            </div>
          </article>

          <article class="news-card">
            <img
              src="https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
              alt="Cricket Team"
              class="news-image"
            />
            <div class="news-content">
              <span class="news-category">Sports</span>
              <h3 class="news-title">
                <a href="#">Bangladesh Cricket Team Announces Squad for World Cup</a>
              </h3>
              <p class="news-excerpt">
                The BCB has announced a 15-member squad for the upcoming ICC
                World Cup with two new faces in the team.
              </p>
              <div class="news-meta">
                <span>Sports Reporter</span>
                <span>Today, 11:30 AM</span>
              </div>
            </div>
          </article>

          <article class="news-card">
            <img
              src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
              alt="Startup Funding"
              class="news-image"
            />
            <div class="news-content">
              <span class="news-category">Technology</span>
              <h3 class="news-title">
                <a href="#">Local Startup Raises $10 Million in Funding</a>
              </h3>
              <p class="news-excerpt">
                A Dhaka-based fintech startup has secured Series A funding from
                international investors to expand operations.
              </p>
              <div class="news-meta">
                <span>Tech Correspondent</span>
                <span>Today, 9:45 AM</span>
              </div>
            </div>
          </article>

          <article class="news-card">
            <img
              src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
              alt="New Hospital"
              class="news-image"
            />
            <div class="news-content">
              <span class="news-category">Health</span>
              <h3 class="news-title">
                <a href="#">New Hospital to Open in Chattogram Next Month</a>
              </h3>
              <p class="news-excerpt">
                The 500-bed specialized hospital will provide advanced cardiac
                and neuro treatment facilities in the region.
              </p>
              <div class="news-meta">
                <span>Health Reporter</span>
                <span>Yesterday, 5:20 PM</span>
              </div>
            </div>
          </article>
        </div>
      </div>

      <div class="content-right">
        <div class="sidebar-widget">
          <h3 class="widget-title">Most Read</h3>
          <ul class="news-list">
            <li class="news-item">
              <a href="#">Fuel prices may increase again next week</a>
            </li>
            <li class="news-item">
              <a href="#">Dhaka's air quality worsens to 'unhealthy' level</a>
            </li>
            <li class="news-item">
              <a href="#"
                >New education policy to be implemented from next year</a
              >
            </li>
            <li class="news-item">
              <a href="#">Stock market gains for third consecutive day</a>
            </li>
            <li class="news-item">
              <a href="#">Flood warning issued for northern districts</a>
            </li>
          </ul>
        </div>

        <div class="sidebar-widget">
          <h3 class="widget-title">Trending Topics</h3>
          <div class="trending-tags">
            <a href="#" class="tag">#Election2025</a>
            <a href="#" class="tag">#Budget</a>
            <a href="#" class="tag">#MetroRail</a>
            <a href="#" class="tag">#Cricket</a>
            <a href="#" class="tag">#Startup</a>
            <a href="#" class="tag">#Environment</a>
            <a href="#" class="tag">#DigitalBangladesh</a>
            <a href="#" class="tag">#Rohingya</a>
          </div>
        </div>

        <div class="sidebar-widget">
          <h3 class="widget-title">Editor's Pick</h3>
          <ul class="news-list">
            <li class="news-item">
              <a href="#"
                >Analysis: The challenges of Bangladesh's growing economy</a
              >
            </li>
            <li class="news-item">
              <a href="#">Feature: The changing face of rural Bangladesh</a>
            </li>
            <li class="news-item">
              <a href="#">Opinion: Digital transformation in education</a>
            </li>
            <li class="news-item">
              <a href="#">Special Report: Climate change impacts on coastal areas</a>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <footer>
      <div class="container">
        <div class="footer-grid">
          <div class="footer-column">
            <h3>Bangladesh Chronicle</h3>
            <ul class="footer-links">
              <li class="footer-link"><a href="#">About Us</a></li>
              <li class="footer-link"><a href="#">Contact</a></li>
              <li class="footer-link"><a href="#">Careers</a></li>
              <li class="footer-link"><a href="#">Advertise</a></li>
              <li class="footer-link"><a href="#">Privacy Policy</a></li>
            </ul>
          </div>

          <div class="footer-column">
            <h3>Services</h3>
            <ul class="footer-links">
              <li class="footer-link"><a href="#">e-Paper</a></li>
              <li class="footer-link"><a href="#">Archives</a></li>
              <li class="footer-link"><a href="#">Mobile App</a></li>
              <li class="footer-link"><a href="#">Newsletter</a></li>
              <li class="footer-link"><a href="#">RSS Feeds</a></li>
            </ul>
          </div>

          <div class="footer-column">
            <h3>Categories</h3>
            <ul class="footer-links">
              <li class="footer-link"><a href="#">National</a></li>
              <li class="footer-link"><a href="#">International</a></li>
              <li class="footer-link"><a href="#">Business</a></li>
              <li class="footer-link"><a href="#">Sports</a></li>
              <li class="footer-link"><a href="#">Technology</a></li>
            </ul>
          </div>

          <div class="footer-column">
            <h3>Connect With Us</h3>
            <ul class="footer-links">
              <li class="footer-link"><a href="#"><i class="fab fa-facebook"></i> Facebook</a></li>
              <li class="footer-link"><a href="#"><i class="fab fa-twitter"></i> Twitter</a></li>
              <li class="footer-link"><a href="#"><i class="fab fa-instagram"></i> Instagram</a></li>
              <li class="footer-link"><a href="#"><i class="fab fa-youtube"></i> YouTube</a></li>
              <li class="footer-link"><a href="#"><i class="fab fa-linkedin"></i> LinkedIn</a></li>
            </ul>
          </div>
        </div>

        <div class="copyright">
          &copy; 2025 Bangladesh Chronicle. All Rights Reserved.
        </div>
      </div>
    </footer>

    <!-- Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  </body>
</html>