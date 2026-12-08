<?php
/**
 * Web Optimizer - Reusable Bangalore Silo Navigation Bar & KR Puram Office Trust Strip
 * Included across all /bangalore/... pages for clean UX and strong silo internal linking
 */
$blore_sub_active = $blore_sub_active ?? 'hub';
?>
<div class="blore-subnav-bar" style="background: rgba(8, 13, 26, 0.94); border-bottom: 1px solid var(--border-gold); padding: 10px 0;">
  <div class="container">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="badge" style="background: rgba(212,175,55,0.16); color: var(--gold-light); border: 1px solid var(--border-gold); padding: 6px 10px; font-size: 11px;">
          <i class="fa-solid fa-location-dot me-1"></i> BENGALURU, KARNATAKA (40 KM BELT)
        </span>
        <nav class="d-flex flex-wrap gap-2" aria-label="Bangalore Section Navigation">
          <a href="<?php echo $base_path; ?>bangalore" class="btn-luxury-outline" style="padding: 5px 12px; font-size: 12px; <?php echo $blore_sub_active === 'hub' ? 'background:rgba(212,175,55,0.18); border-color:var(--gold-primary); color:#fff;' : ''; ?>">
            <i class="fa-solid fa-city"></i> Bangalore Hub
          </a>
          <a href="<?php echo $base_path; ?>bangalore/services" class="btn-luxury-outline" style="padding: 5px 12px; font-size: 12px; <?php echo $blore_sub_active === 'services' ? 'background:rgba(212,175,55,0.18); border-color:var(--gold-primary); color:#fff;' : ''; ?>">
            <i class="fa-solid fa-layer-group"></i> 30 Services
          </a>
          <a href="<?php echo $base_path; ?>bangalore#bangalore-areas" class="btn-luxury-outline" style="padding: 5px 12px; font-size: 12px; <?php echo $blore_sub_active === 'locations' ? 'background:rgba(212,175,55,0.18); border-color:var(--gold-primary); color:#fff;' : ''; ?>">
            <i class="fa-solid fa-map-location-dot"></i> 50 Areas
          </a>
          <a href="<?php echo $base_path; ?>bangalore/blog" class="btn-luxury-outline" style="padding: 5px 12px; font-size: 12px; <?php echo $blore_sub_active === 'blog' ? 'background:rgba(212,175,55,0.18); border-color:var(--gold-primary); color:#fff;' : ''; ?>">
            <i class="fa-solid fa-book-open"></i> 48 Bangalore Blogs
          </a>
          <a href="<?php echo $base_path; ?>bangalore/contact" class="btn-luxury-outline" style="padding: 5px 12px; font-size: 12px; <?php echo $blore_sub_active === 'contact' ? 'background:rgba(212,175,55,0.18); border-color:var(--gold-primary); color:#fff;' : ''; ?>">
            <i class="fa-solid fa-building"></i> Bangalore Office
          </a>
        </nav>
      </div>
      <div style="font-size: 12px; color: var(--text-muted);">
        <i class="fa-solid fa-map-pin text-gold me-1"></i> Kodigehalli, KR Puram, Bengaluru 560067
      </div>
    </div>
  </div>
</div>
