<?php
defined( 'ABSPATH' ) || exit;
?>
<section class="home-section home-section--dark home-mission" id="mission">
  <div class="home-mission__stars home-motion home-motion--twinkle" aria-hidden="true"></div>
  <svg class="home-mission__sky" viewBox="0 0 1440 760" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <g fill="none" stroke="#F5EDE2" stroke-linecap="round">
      <g class="home-mission__pole home-mission__pole--first"><circle cx="1180" cy="60" r="140" stroke-width="2" stroke-dasharray="1 16" opacity=".5"></circle><circle cx="1180" cy="60" r="290" stroke-width="2" stroke-dasharray="1 20" opacity=".4"></circle><circle cx="1180" cy="60" r="480" stroke-width="2" stroke-dasharray="1 24" opacity=".32"></circle></g>
      <g class="home-mission__pole home-mission__pole--second"><circle cx="1180" cy="60" r="210" stroke-width="1.4" stroke-dasharray="190 3000" opacity=".5"></circle><circle cx="1180" cy="60" r="385" stroke-width="1.4" stroke-dasharray="260 3000" opacity=".4"></circle><circle cx="1180" cy="60" r="590" stroke-width="1.4" stroke-dasharray="320 4000" opacity=".3"></circle></g>
      <g class="home-mission__pole home-mission__pole--third"><circle cx="1180" cy="60" r="700" stroke-width="2" stroke-dasharray="1 28" opacity=".25"></circle><circle cx="1180" cy="60" r="820" stroke-width="1.2" stroke-dasharray="240 5000" opacity=".25"></circle></g>
    </g>
    <path d="M1180,46 l2,12 12,2 -12,2 -2,12 -2,-12 -12,-2 12,-2z" fill="#fff"></path>
    <text x="1198" y="38" font-size="9" letter-spacing="2.4" fill="#C9CFE6" style="font-family:'Hanken Grotesk',sans-serif">DHRUVA · THE POLE STAR</text>
  </svg>
  <div class="home-mission__shoot" aria-hidden="true"></div>

  <div class="home-container home-mission__inner">
    <div class="home-mission__art">
      <div class="home-mission__figure">
        <div class="home-mission__line"></div>
        <div class="home-mission__window">
          <img loading="lazy" class="home-mission__photo home-motion home-motion--drift" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/mission-sky.jpg' ) ); ?>" alt="">
          <div class="home-mission__tint"></div>
          <div class="home-mission__shade"></div>
          <svg class="home-mission__diagram" viewBox="0 0 520 460" width="520" height="460" role="img" aria-label="Constellation of students in six cities connected to the teacher's star">
            <polygon points="96,112 262,64 430,118 452,280 330,386 68,278" fill="none" stroke="#F5EDE2" stroke-width=".8" stroke-dasharray="2 5" opacity=".5"></polygon>
            <g class="home-mission__flow" stroke="#F5EDE2" stroke-width="1.1" fill="none" opacity=".75"><path d="M260,215 L96,112"></path><path d="M260,215 L262,64"></path><path d="M260,215 L430,118"></path><path d="M260,215 L68,278"></path><path d="M260,215 L452,280"></path><path d="M260,215 L330,386"></path></g>
            <circle class="home-mission__pulse" cx="260" cy="215" r="12" fill="none" stroke="#E0614A" stroke-width="1.4"></circle>
            <circle class="home-mission__pulse" cx="260" cy="215" r="12" fill="none" stroke="#E0614A" stroke-width="1.4" style="animation-delay:1.8s"></circle>
            <circle cx="260" cy="215" r="18" fill="#E0614A" opacity=".25"></circle><circle cx="260" cy="215" r="7" fill="#fff"></circle>
            <g fill="#F5EDE2"><circle class="home-motion home-motion--twinkle" cx="96" cy="112" r="4"></circle><circle class="home-motion home-motion--twinkle" cx="262" cy="64" r="4" style="animation-delay:1s"></circle><circle class="home-motion home-motion--twinkle" cx="430" cy="118" r="4" style="animation-delay:2s"></circle><circle class="home-motion home-motion--twinkle" cx="68" cy="278" r="4" style="animation-delay:3s"></circle><circle class="home-motion home-motion--twinkle" cx="452" cy="280" r="4" style="animation-delay:4s"></circle><circle class="home-motion home-motion--twinkle" cx="330" cy="386" r="4" style="animation-delay:5s"></circle></g>
            <g font-size="9.5" letter-spacing="1.8" fill="#F5EDE2" style="font-family:'Hanken Grotesk',sans-serif;font-weight:500">
              <text x="108" y="108">MUMBAI</text><text x="262" y="48" text-anchor="middle">LONDON</text><text x="418" y="102" text-anchor="end">MOSCOW</text><text x="82" y="300">AHMEDABAD</text><text x="440" y="304" text-anchor="end">MADRID</text><text x="342" y="390">PARIS</text>
              <text x="260" y="248" text-anchor="middle" fill="#fff">DR. RAVI RAO</text>
            </g>
            <defs>
              <clipPath id="home-mission-flag-clip"><rect width="15" height="10" rx="1.6"></rect></clipPath>
              <symbol id="home-mission-flag-in" viewBox="0 0 15 10"><g clip-path="url(#home-mission-flag-clip)"><rect width="15" height="3.34" fill="#FF9933"></rect><rect y="3.33" width="15" height="3.34" fill="#fff"></rect><rect y="6.66" width="15" height="3.34" fill="#138808"></rect><circle cx="7.5" cy="5" r="1.25" fill="none" stroke="#000080" stroke-width=".45"></circle></g></symbol>
              <symbol id="home-mission-flag-gb" viewBox="0 0 15 10"><g clip-path="url(#home-mission-flag-clip)"><rect width="15" height="10" fill="#012169"></rect><path d="M0,0 L15,10 M15,0 L0,10" stroke="#fff" stroke-width="2"></path><path d="M0,0 L15,10 M15,0 L0,10" stroke="#C8102E" stroke-width=".7"></path><path d="M7.5,0 V10 M0,5 H15" stroke="#fff" stroke-width="3"></path><path d="M7.5,0 V10 M0,5 H15" stroke="#C8102E" stroke-width="1.6"></path></g></symbol>
              <symbol id="home-mission-flag-ru" viewBox="0 0 15 10"><g clip-path="url(#home-mission-flag-clip)"><rect width="15" height="3.34" fill="#fff"></rect><rect y="3.33" width="15" height="3.34" fill="#0039A6"></rect><rect y="6.66" width="15" height="3.34" fill="#D52B1E"></rect></g></symbol>
              <symbol id="home-mission-flag-es" viewBox="0 0 15 10"><g clip-path="url(#home-mission-flag-clip)"><rect width="15" height="10" fill="#AA151B"></rect><rect y="2.5" width="15" height="5" fill="#F1BF00"></rect></g></symbol>
              <symbol id="home-mission-flag-fr" viewBox="0 0 15 10"><g clip-path="url(#home-mission-flag-clip)"><rect width="5" height="10" fill="#002395"></rect><rect x="5" width="5" height="10" fill="#fff"></rect><rect x="10" width="5" height="10" fill="#ED2939"></rect></g></symbol>
            </defs>
            <!-- Flags above each city name, on the side the name is aligned to. -->
            <g class="home-mission__flags">
              <use href="#home-mission-flag-in" x="108" y="88" width="15" height="10"></use>
              <use href="#home-mission-flag-gb" x="254.5" y="28" width="15" height="10"></use>
              <use href="#home-mission-flag-ru" x="403" y="82" width="15" height="10"></use>
              <use href="#home-mission-flag-in" x="82" y="280" width="15" height="10"></use>
              <use href="#home-mission-flag-es" x="425" y="284" width="15" height="10"></use>
              <use href="#home-mission-flag-fr" x="342" y="370" width="15" height="10"></use>
            </g>
          </svg>
          <div class="home-mission__badge"><span class="home-mission__badge-dot home-motion home-motion--twinkle"></span>ONLINE CLASSES</div>
          <div class="home-mission__caption"><b class="home-mission__caption-title">A class, as the sky sees it</b><small class="home-mission__caption-meta">FIG. 3 · ONE SKY, MANY LANGUAGES</small></div>
        </div>
        <div class="home-mission__sill"></div>
      </div>
    </div>

    <div class="home-mission__text">
      <div class="home-mission__eyebrow"><span class="home-deva home-mission__eyebrow-deva" lang="sa">ध्येय</span><em class="home-mission__eyebrow-label">Our mission</em></div>
      <h2 class="home-section__title home-mission__title">The stars have always spoken. Our mission is to teach the world to <em class="home-mission__title-accent">listen.</em></h2>
      <p class="home-mission__lead">Classical Jyotisha, taught with precision and applied to real charts. Drawing on Dr. Ravi Rao’s 35 years of teaching and practice, we do not simply pass on the knowledge of Jyotisha. We teach our students to understand it and apply it in their own lives, within their families and in professional astrological practice.</p>
      <p class="home-mission__languages-label">Course languages</p>
      <ul class="home-mission__languages"><li class="home-mission__language">English</li><li class="home-mission__language home-mission__language--soon">Hindi</li><li class="home-mission__language home-mission__language--soon">Gujarati</li><li class="home-mission__language home-mission__language--soon">Telugu</li><li class="home-mission__language home-mission__language--soon">Sanskrit</li><li class="home-mission__language home-mission__language--note">coming soon</li></ul>
      <a class="home-link home-mission__link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Learn more about us</a>
    </div>
  </div>
</section>
