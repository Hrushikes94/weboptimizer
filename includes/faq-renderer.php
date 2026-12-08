<?php
/**
 * Web Optimizer - Universal Luxury FAQ Accordion Renderer (SEO + AEO)
 * Renders visible, crawlable, mobile-responsive Bootstrap 5 FAQ Accordions
 * matched 1:1 with FAQPage JSON-LD schema emitted by includes/security-and-seo.php.
 */

if (!function_exists('wo_render_faq_section')) {
    function wo_render_faq_section(array $faqs, array $opts = []): void {
        if (empty($faqs)) {
            return;
        }

        $section_id = $opts['id'] ?? 'pageFaqs';
        $acc_id     = $opts['accordion_id'] ?? ('woFaqAcc_' . preg_replace('/[^a-zA-Z0-9_]/', '', $section_id));
        $badge      = $opts['badge'] ?? 'Frequently Asked Questions';
        $title      = $opts['title'] ?? 'Common Questions &amp; Clear Answers';
        $subtitle   = $opts['subtitle'] ?? 'Straightforward answers to help you evaluate scope, timelines, and expected ROI.';
        $compact    = !empty($opts['compact']);
        $pad_style  = $compact ? 'padding: 36px 0 44px;' : 'padding: 54px 0 60px;';
        ?>
  <!-- PAGE-SPECIFIC SEO & AEO FAQ ACCORDION SECTION -->
  <section id="<?php echo htmlspecialchars($section_id); ?>" class="section-wrap wo-faq-universal-section" style="<?php echo $pad_style; ?>" aria-label="<?php echo htmlspecialchars(strip_tags($title)); ?>">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="text-center mb-4">
            <span class="section-tag"><i class="fa-solid fa-circle-question"></i> <?php echo htmlspecialchars($badge); ?></span>
            <h2 class="mt-2" style="font-family:var(--font-display); font-size:clamp(1.55rem, 2.8vw, 2.15rem); color:#fff; font-weight:700;">
              <?php echo $title; ?>
            </h2>
            <p class="mt-2 mx-auto" style="max-width:740px; font-size:14px; color:var(--text-muted); line-height:1.7;">
              <?php echo htmlspecialchars($subtitle); ?>
            </p>
          </div>

          <div class="accordion luxury-accordion" id="<?php echo htmlspecialchars($acc_id); ?>">
            <?php foreach ($faqs as $idx => $faqItem):
              $qText = trim((string)($faqItem['q'] ?? ''));
              $aText = trim((string)($faqItem['a'] ?? ''));
              if ($qText === '' || $aText === '') continue;
              $itemId = $acc_id . '_item_' . $idx;
              $headId = $acc_id . '_head_' . $idx;
              $isFirst = ($idx === 0);
            ?>
              <div class="accordion-item" style="background:rgba(15,22,41,0.78); border:1px solid rgba(212,175,55,0.22); border-radius:14px; margin-bottom:12px; overflow:hidden;">
                <h3 class="accordion-header" id="<?php echo htmlspecialchars($headId); ?>">
                  <button class="accordion-button <?php echo $isFirst ? '' : 'collapsed'; ?>"
                          type="button"
                          data-bs-toggle="collapse"
                          data-bs-target="#<?php echo htmlspecialchars($itemId); ?>"
                          aria-expanded="<?php echo $isFirst ? 'true' : 'false'; ?>"
                          aria-controls="<?php echo htmlspecialchars($itemId); ?>"
                          style="background:rgba(15,22,41,0.92); color:#f8fafc; font-weight:700; font-size:15px; padding:16px 20px; box-shadow:none;">
                    <span style="color:var(--gold-primary); font-family:var(--font-mono); font-size:12px; margin-right:10px; flex-shrink:0;">
                      Q<?php echo str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT); ?>.
                    </span>
                    <span><?php echo htmlspecialchars($qText); ?></span>
                  </button>
                </h3>
                <div id="<?php echo htmlspecialchars($itemId); ?>"
                     class="accordion-collapse collapse <?php echo $isFirst ? 'show' : ''; ?>"
                     aria-labelledby="<?php echo htmlspecialchars($headId); ?>"
                     data-bs-parent="#<?php echo htmlspecialchars($acc_id); ?>">
                  <div class="accordion-body" style="background:rgba(8,13,26,0.72); color:#cbd5e1; font-size:14px; line-height:1.78; padding:16px 22px 20px; border-top:1px solid rgba(148,163,184,0.12);">
                    <?php echo htmlspecialchars($aText); ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
        <?php
    }
}
