<?php
/**
 * Knowmax revamp: shared footer for the new templates (DRAFT for staging).
 * Loaded with get_footer( 'rev' ). Built once; page templates never edit this file.
 */
$km = esc_url( get_template_directory_uri() . '/assets' );
?>
<footer class="fq f9" id="start"><img alt="" class="fc-art" decoding="async" src="<?php echo $km; ?>/svgs/footer-doodles-rev.svg"/><div class="fq-in">
<div class="fc-cta"><h2>See what your knowledge <span class="f9-w">could do.<img alt="" class="f9-o" decoding="async" src="<?php echo $km; ?>/svgs/footer-scribble-1-rev.svg"/></span></h2><p>Bring one of your own procedures. See it become a governed answer, a guided flow &amp; a source your AI agents can trust.</p><span class="f9-bw"><img alt="" class="f9-ar" decoding="async" src="<?php echo $km; ?>/svgs/footer-scribble-2-rev.svg"/><a class="fq-btn" href="#start">Book a demo<img alt="" decoding="async" height="16" src="<?php echo $km; ?>/svgs/icon-arrow-right-rev.svg" width="16"/></a></span></div>
<div class="fq-top">
<div class="fq-brand"><a aria-label="Knowmax home" class="kmx-a" href="#top"><span class="kmx"><img alt="Knowmax" decoding="async" src="<?php echo $km; ?>/svgs/logo-knowmax-footer-rev.svg"/></span></a><p>Governed knowledge for people &amp; AI agents.</p></div>
<nav aria-label="Platform"><h3>Platform</h3><ul><li><a href="#">Federation</a></li><li><a href="#">Knowledge intelligence</a></li><li><a href="#">Flows</a></li><li><a href="#">Visual guides</a></li><li><a href="#">Automation orchestrator</a></li><li><a href="#">Integrations</a></li></ul></nav>
<nav aria-label="Who it serves"><h3>Who it serves</h3><ul><li><a href="#">Human agents</a></li><li><a href="#">AI agents</a></li><li><a href="#">Customer self-service</a></li><li><a href="#">Knowledge teams</a></li></ul></nav>
<nav aria-label="Company"><h3>Company</h3><ul><li><a href="#">Customers</a></li><li><a href="#">Trust center</a></li><li><a href="#">Partners</a></li><li><a href="#">Careers</a></li><li><a href="#">Contact</a></li></ul></nav>
</div>
<div class="fq-base"><span><a href="#">Log in</a><a href="#">Privacy</a><a href="#">Security</a><a href="#">Terms</a><a href="#">Cookie settings</a></span><span>© 2026 Knowmax. All rights reserved.</span></div>
</div></footer>
</div><!-- /.k7 -->
<?php wp_footer(); ?>
</body>
</html>
