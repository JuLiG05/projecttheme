
  </div><!-- #content -->

  <footer id="colophon" class="site-footer">
    <div class="footer-content container-lg">
      <div class="footer-branding footer-module-brand-area">
        <a class="footer-module-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">GRAZPBERRY</a>
        <span class="footer-module-social" role="img" aria-label="<?php esc_attr_e( 'Instagram', 'projecttheme' ); ?>">
          <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
            <rect x="3" y="3" width="18" height="18" rx="5"></rect>
            <circle cx="12" cy="12" r="4"></circle>
            <circle class="footer-module-social-dot" cx="17.5" cy="6.5" r="1"></circle>
          </svg>
        </span>
      </div>
      <div class="footer-link-columns">
        <section class="footer-link-column" aria-labelledby="footer-use-cases">
          <h2 id="footer-use-cases">Use cases</h2>
          <ul class="footer-link-list">
            <li>UI design</li>
            <li>UX design</li>
            <li>Wireframing</li>
            <li>Diagramming</li>
            <li>Brainstorming</li>
            <li>Online whiteboard</li>
            <li>Team collaboration</li>
          </ul>
        </section>
        <section class="footer-link-column" aria-labelledby="footer-explore">
          <h2 id="footer-explore">Explore</h2>
          <ul class="footer-link-list">
            <li>Design</li>
            <li>Prototyping</li>
            <li>Development features</li>
            <li>Design systems</li>
            <li>Collaboration features</li>
            <li>Design process</li>
            <li>FigJam</li>
          </ul>
        </section>
        <section class="footer-link-column" aria-labelledby="footer-resources">
          <h2 id="footer-resources">Resources</h2>
          <ul class="footer-link-list">
            <li>Blog</li>
            <li>Best practices</li>
            <li>Colors</li>
            <li>Color wheel</li>
            <li>Support</li>
            <li>Developers</li>
            <li>Resource library</li>
          </ul>
        </section>
        <section class="footer-link-column" aria-labelledby="footer-subpages">
          <h2 id="footer-subpages">Subpages</h2>
          <?php
          wp_nav_menu(
            array(
              'theme_location' => 'menu-main',
              'menu_id'        => 'footer-subpages',
              'menu_class'     => 'footer-link-list',
            )
          );
          wp_nav_menu(
            array(
              'theme_location' => 'menu-footer',
              'menu_id'        => 'menu-footer',
              'menu_class'     => 'footer-link-list footer-legal-menu',
            )
          );
          ?>
        </section>
      </div>
    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
