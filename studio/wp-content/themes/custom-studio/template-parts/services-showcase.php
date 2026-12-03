<?php
$theme_uri = get_template_directory_uri();
?>
<section class="work-section" id="work">
  <div class="work-container">
    <header class="work-header">
      <span class="label">( Servicios & Especialización )</span>
      <h2 class="section-title">Soluciones de Próxima Generación</h2>
    </header>

    <div class="services-list" id="servicesList">
      <!-- Item 01 -->
      <article class="service-item" data-index="0">
        <a href="#web-ui" class="service-link">
          <div class="service-content-wrap">
            <div class="service-title-wrap">
              <span class="service-num">01</span>
              <h3 class="service-name">Desarrollo Web & UI/UX</h3>
            </div>
            <span class="service-category">GSAP / Lenis / Custom Themes</span>
          </div>
          <div class="service-arrow" aria-hidden="true">↗</div>
        </a>
      </article>

      <!-- Item 02 -->
      <article class="service-item" data-index="1">
        <a href="#ai-automation" class="service-link">
          <div class="service-content-wrap">
            <div class="service-title-wrap">
              <span class="service-num">02</span>
              <h3 class="service-name">Agentes IA & Flujos Autónomos</h3>
            </div>
            <span class="service-category">LLMs / APIs / n8n / Python</span>
          </div>
          <div class="service-arrow" aria-hidden="true">↗</div>
        </a>
      </article>

      <!-- Item 03 -->
      <article class="service-item" data-index="2">
        <a href="#performance" class="service-link">
          <div class="service-content-wrap">
            <div class="service-title-wrap">
              <span class="service-num">03</span>
              <h3 class="service-name">Rendimiento & SEO Técnico</h3>
            </div>
            <span class="service-category">Core Web Vitals 100 / Arquitectura Jamstack</span>
          </div>
          <div class="service-arrow" aria-hidden="true">↗</div>
        </a>
      </article>
    </div>

    <!-- Modal flotante que sigue al cursor en Desktop -->
    <div class="modal-preview-wrapper" id="previewModal" aria-hidden="true">
      <div class="modal-preview-slider" id="previewSlider">
        <div class="modal-media-item">
          <video src="<?php echo esc_url($theme_uri); ?>/assets/videos/web-design.webm" muted loop playsinline></video>
        </div>
        <div class="modal-media-item">
          <video src="<?php echo esc_url($theme_uri); ?>/assets/videos/ai-agents.webm" muted loop playsinline></video>
        </div>
        <div class="modal-media-item">
          <video src="<?php echo esc_url($theme_uri); ?>/assets/videos/performance.webm" muted loop playsinline></video>
        </div>
      </div>
    </div>
  </div>
</section>