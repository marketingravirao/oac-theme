<?php
defined( 'ABSPATH' ) || exit;

$path = $args['path'] ?? oac_learning_path();
$total_lessons = array_sum( array_map( 'intval', array_column( $path, 'lessons' ) ) );
$shishumara = get_theme_file_uri( '/assets/images/shishumara.webp' );
?>
<section class="home-hero" aria-labelledby="home-hero-title">
  <div class="home-hero__inner">
    <div class="home-hero__copy">
      <div class="home-hero__eyebrow"><i class="home-hero__eyebrow-rule"></i><span class="home-deva home-hero__eyebrow-deva" lang="sa">ज्योतिष</span><span>ONLINE VEDIC ASTROLOGY EDUCATION</span></div>
      <h1 class="home-hero__title" id="home-hero-title">Study Vedic Astrology (<em class="home-hero__title-accent">Jyotisha</em>): From Foundations to Professional Practice</h1>
      <p class="home-hero__lead">Structured online courses with Dr. Ravi Rao. Study Jyotisha for personal and family use, or prepare for practice as an astrologer.</p>
      <ul class="home-hero__marks"><li class="home-hero__mark">4 Levels</li><li class="home-hero__mark"><?php echo (int) $total_lessons; ?> Video Lessons</li><li class="home-hero__mark">Multilingual</li><li class="home-hero__mark">AI-Powered Learning</li></ul>
      <div class="home-hero__actions">
        <img class="home-hero__shishumara home-hero__shishumara--compact" src="<?php echo esc_url( $shishumara ); ?>" width="520" height="782" alt="" aria-hidden="true">
        <a class="home-hero__cta" href="#path">Explore Courses<span class="home-hero__cta-arrow" aria-hidden="true">→</span></a>
        <a class="home-hero__secondary" href="#tradition">Explore the Tradition ↓</a>
      </div>
    </div>
    <div class="home-hero__art" role="img" aria-label="The Kundli, a map of the sky: North and South Indian birth chart diagrams">
      <img class="home-hero__shishumara home-hero__shishumara--wide" src="<?php echo esc_url( $shishumara ); ?>" width="520" height="782" alt="Shishumara, the celestial dolphin of the Puranas, with Dhruva, the Pole Star, at the tip of its tail">
      <div class="home-hero__arch">
        <div style="position:absolute;left:-28px;top:-28px;width:520px;height:668px;border:1.2px solid #B83F2A;border-bottom:0;border-radius:260px 260px 0 0"></div>
        <div style="position:absolute;inset:0;border-radius:260px 260px 0 0;overflow:hidden;background:radial-gradient(ellipse 70% 45% at 78% 14%,rgba(110,130,215,.38),transparent 70%),radial-gradient(ellipse 55% 35% at 10% 72%,rgba(184,63,42,.24),transparent 70%),linear-gradient(118deg,transparent 26%,rgba(185,198,255,.15) 40%,rgba(246,208,178,.17) 50%,rgba(185,198,255,.12) 60%,transparent 74%),linear-gradient(180deg,#141F47 0%,#1F2D5C 50%,#27224A 100%)">
          <img class="home-motion home-motion--drift" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hero-sky2.jpg' ) ); ?>" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:50% 50%">
          <div style="position:absolute;inset:0;background:#1F2D5C;mix-blend-mode:color;opacity:.6"></div>
          <div style="position:absolute;inset:0;background:radial-gradient(ellipse 55% 35% at 10% 72%,rgba(184,63,42,.3),transparent 70%),radial-gradient(ellipse 80% 50% at 50% 45%,rgba(20,31,71,.35),transparent 80%)"></div>
          <div class="home-motion home-motion--twinkle" style="position:absolute;inset:0;background:radial-gradient(1.6px 1.6px at 12% 16%,#fff,transparent),radial-gradient(1.2px 1.2px at 24% 8%,#fff,transparent),radial-gradient(1.8px 1.8px at 83% 12%,#fff,transparent),radial-gradient(1.2px 1.2px at 68% 27%,#fff,transparent),radial-gradient(1.4px 1.4px at 8% 41%,#fff,transparent),radial-gradient(1.2px 1.2px at 91% 46%,#fff,transparent),radial-gradient(1.6px 1.6px at 19% 63%,#fff,transparent),radial-gradient(1.2px 1.2px at 77% 69%,#fff,transparent),radial-gradient(1.8px 1.8px at 52% 88%,#fff,transparent),radial-gradient(1.2px 1.2px at 35% 94%,#fff,transparent),radial-gradient(1.4px 1.4px at 93% 84%,#fff,transparent),radial-gradient(1.2px 1.2px at 6% 82%,#fff,transparent)"></div>
          <div style="position:absolute;inset:0;background:linear-gradient(0deg,rgba(20,31,71,.9),transparent 34%)"></div>
          <svg viewBox="0 0 520 640" width="520" height="640" style="position:absolute;inset:0;max-width:none" aria-hidden="true">
            <g fill="none" stroke="#F5EDE2">
              <g class="home-motion home-motion--spin"><circle cx="260" cy="260" r="238" stroke-width="7" stroke-dasharray="1.6 53.79" transform="rotate(-90 260 260)" opacity=".7"></circle></g>
              <circle cx="260" cy="260" r="226" stroke-width=".8" opacity=".35"></circle>
              <circle cx="260" cy="260" r="250" stroke-width=".8" opacity=".25"></circle>
              <ellipse cx="260" cy="260" rx="255" ry="75" transform="rotate(-24 260 260)" stroke-width=".9" stroke-dasharray="2 5" opacity=".45"></ellipse>
            </g>
            <circle cx="36" cy="334" r="4.5" fill="#E0614A"></circle><circle cx="36" cy="334" r="10" fill="none" stroke="#E0614A" stroke-width="1"></circle>
            <g fill="#F5EDE2"><circle cx="250" cy="68" r="2.2"></circle><circle cx="259" cy="62" r="1.6"></circle><circle cx="266" cy="66" r="2"></circle><circle cx="272" cy="73" r="1.5"></circle><circle cx="264" cy="78" r="1.8"></circle><circle cx="255" cy="80" r="1.4"></circle><circle cx="245" cy="74" r="1.5"></circle></g>
            <text x="260" y="99" text-anchor="middle" font-size="8" letter-spacing="2.4" fill="#C9CFE6" style="font-family:'Hanken Grotesk',sans-serif">KRITTIKA · PLEIADES</text>
            <g fill="#F5EDE2" opacity=".9"><path d="M60,150 l1.4,-6 6,-1.4 -6,-1.4 -1.4,-6 -1.4,6 -6,1.4 6,1.4z"></path><path d="M470,330 l1.2,-5 5,-1.2 -5,-1.2 -1.2,-5 -1.2,5 -5,1.2 5,1.2z"></path><path d="M455,60 l1.2,-5 5,-1.2 -5,-1.2 -1.2,-5 -1.2,5 -5,1.2 5,1.2z"></path></g>
            <g stroke="#F5EDE2" stroke-width="1.2" fill="rgba(31,45,92,.55)" stroke-linejoin="round">
              <rect class="home-motion home-motion--draw" pathLength="1" style="animation-delay:.3s;animation-duration:2s" x="110" y="110" width="300" height="300"></rect>
              <polygon class="home-motion home-motion--glow" points="335,185 410,260 335,335 260,260" fill="#B83F2A"></polygon>
            </g>
            <g stroke="#F5EDE2" stroke-width="1.2" fill="none"><path class="home-motion home-motion--draw" pathLength="1" style="animation-delay:1s" d="M260,110 L410,260 L260,410 L110,260 Z"></path><path class="home-motion home-motion--draw" pathLength="1" style="animation-delay:1.7s" d="M110,110 L410,410"></path><path class="home-motion home-motion--draw" pathLength="1" style="animation-delay:2s" d="M410,110 L110,410"></path></g>
            <g class="home-motion home-motion--numbers" fill="#F5EDE2" text-anchor="middle" font-size="19" font-style="italic" style="font-family:'Instrument Serif',serif">
              <text x="260" y="191">1</text><text x="185" y="162">2</text><text x="156" y="191">3</text><text x="185" y="266">4</text><text x="156" y="339">5</text><text x="185" y="370">6</text><text x="260" y="339">7</text><text x="335" y="370">8</text><text x="364" y="339">9</text><text x="335" y="266">10</text><text x="364" y="191">11</text><text x="335" y="162">12</text>
            </g>
          </svg>
          <div style="position:absolute;right:34px;bottom:46px;width:260px;text-align:right">
            <div style="width:36px;height:2px;background:#E0614A;margin:0 0 14px auto"></div>
            <div style="font:italic 400 30px/1.05 'Instrument Serif',serif;color:#F5EDE2">The Kundli, a map of the sky</div>
            <div style="margin-top:10px;font-size:11px;letter-spacing:.18em;color:#C9CFE6">FIG. 1–2 · NORTH &amp; SOUTH INDIAN</div>
          </div>
        </div>
        <div style="position:absolute;left:-56px;bottom:34px;width:220px;height:220px;background:#141F47;box-shadow:10px 10px 0 #B83F2A;outline:1px solid rgba(245,237,226,.7);outline-offset:-6px;overflow:hidden">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/card-sky.jpg' ) ); ?>" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:18% 22%">
          <div style="position:absolute;inset:0;background:#1F2D5C;mix-blend-mode:color;opacity:.55"></div>
          <div style="position:absolute;inset:0;background:rgba(20,31,71,.45)"></div>
          <svg viewBox="0 0 220 220" width="220" height="220" aria-hidden="true" style="position:relative">
            <g stroke="#F5EDE2" stroke-width="1.1" fill="none"><rect class="home-motion home-motion--draw" pathLength="1" style="animation-delay:1s;animation-duration:2s" x="10" y="10" width="200" height="200"></rect><path class="home-motion home-motion--draw" pathLength="1" style="animation-delay:1.8s;animation-duration:2.4s" d="M10,60H210M10,160H210M60,10V210M160,10V210M10,110H60M160,110H210M110,10V60M110,160V210"></path></g>
            <line class="home-motion home-motion--draw" pathLength="1" style="animation-delay:3.6s;animation-duration:.6s" x1="60" y1="10" x2="78" y2="28" stroke="#E0614A" stroke-width="1.8"></line>
            <g class="home-motion home-motion--fade home-motion--late" fill="#F5EDE2" text-anchor="middle" font-size="14" font-style="italic" style="font-family:'Instrument Serif',serif">
              <text x="35" y="40">Pi</text><text x="88" y="42">Ar</text><text x="135" y="40">Ta</text><text x="185" y="40">Ge</text><text x="35" y="90">Aq</text><text x="185" y="90">Cn</text><text x="35" y="140">Cp</text><text x="185" y="140">Le</text><text x="35" y="190">Sg</text><text x="85" y="190">Sc</text><text x="135" y="190">Li</text><text x="185" y="190">Vi</text>
            </g>
            <text class="home-motion home-motion--fade home-motion--late" x="110" y="106" text-anchor="middle" font-size="26" font-style="italic" fill="#F5EDE2" style="font-family:'Instrument Serif',serif">Kundli</text>
            <text class="home-motion home-motion--fade home-motion--late" x="110" y="126" text-anchor="middle" font-size="8" letter-spacing="2" fill="#C9CFE6" style="font-family:'Hanken Grotesk',sans-serif">SOUTH INDIAN</text>
          </svg>
        </div>
      </div>
    </div>
  </div>
  <div class="home-hero__band home-band-nav">
    <nav aria-label="On this page">
      <ul>
        <li><a href="#path">Courses</a></li>
        <li><a href="#tradition">Disciplines</a></li>
        <li><a href="#library">Library</a></li>
        <li><a href="#teacher">Teacher</a></li>
        <li><a href="#videos">Videos</a></li>
        <li><a href="#how">How It Works</a></li>
        <li><a href="#certificate">Certificates</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </div>
</section>
