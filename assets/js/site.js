/* Web Optimizer - Universal Contact Engine, Live Location, Navigation & Security Script */

// =========================================================================
    // 1. CLIENT-SIDE MALWARE & XSS INPUT SANITIZER
    // =========================================================================
    function woEscapeHtml(str) {
      return String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function woSanitizeText(val) {
      if (!val || typeof val !== 'string') return '';
      return val
        .replace(/<\s*script[^>]*>[\s\S]*?<\s*\/\s*script\s*>/gi, '')
        .replace(/<\/?[a-z][^>]*>/gi, '')
        .replace(/(javascript|vbscript|data)\s*:/gi, '')
        .replace(/on(load|error|click|mouseover|focus|submit)\s*=/gi, '')
        .replace(/\b(union\s+select|information_schema|base64_decode|eval\()\b/gi, '')
        .trim();
    }

    // Generate Reference ID
    function woGenerateRefId() {
      const d = new Date();
      const ymd = d.getFullYear().toString() + String(d.getMonth() + 1).padStart(2, '0') + String(d.getDate()).padStart(2, '0');
      const rnd = Math.random().toString(36).substring(2, 7).toUpperCase();
      return 'WO-' + ymd + '-' + rnd;
    }

    // Render feedback alert box inside form
    function woRenderFormAlert(containerEl, type, htmlContent) {
      if (!containerEl) return;
      containerEl.style.display = 'block';
      if (type === 'success') {
        containerEl.innerHTML = `
          <div style="background:rgba(16,185,129,0.14); border:1px solid #10b981; color:#ecfdf5; padding:16px 20px; border-radius:14px; font-size:13.5px; line-height:1.6;">
            ${htmlContent}
          </div>`;
      } else {
        containerEl.innerHTML = `
          <div style="background:rgba(244,63,94,0.14); border:1px solid #f43f5e; color:#ffe4e6; padding:14px 18px; border-radius:12px; font-size:13px; font-weight:600; display:flex; align-items:center; gap:10px;">
            <i class="fa-solid fa-triangle-exclamation" style="color:#f43f5e; font-size:18px;"></i>
            <span>${htmlContent}</span>
          </div>`;
      }
    }

    // Smart Gmail Auto-Complete & Auto-Fix Helper (Google Form Style)
    function woAutoFixGmail(rawVal) {
      let v = woSanitizeText(rawVal || '').toLowerCase().replace(/\s+/g, '');
      if (!v) return '';
      if (v.indexOf('@') === -1) {
        return v + '@gmail.com';
      }
      const parts = v.split('@');
      const user = parts[0];
      const domain = parts.slice(1).join('');
      if (!user) return v;
      const gmailTypos = ['', 'g', 'gm', 'gma', 'gmai', 'gmail', 'gmail.', 'gmail.c', 'gmail.co', 'gmail.con', 'gamil.com', 'gmai.com', 'gmial.com', 'gmail.comm', 'gmal.com'];
      if (gmailTypos.indexOf(domain) !== -1) {
        return user + '@gmail.com';
      }
      return user + '@' + domain;
    }

    // Smart 10-Digit Phone Auto-Fix Helper (Strips +91/0 prefix on paste/autofill & enforces 10 digits)
    function woExtractTenDigitPhone(rawVal) {
      let digits = String(rawVal || '').replace(/\D+/g, '');
      if (digits.length === 12 && digits.indexOf('91') === 0) {
        digits = digits.substring(2);
      } else if (digits.length === 11 && digits.indexOf('0') === 0) {
        digits = digits.substring(1);
      } else if (digits.length > 10) {
        digits = digits.slice(-10);
      }
      return digits.substring(0, 10);
    }

    // Google reCAPTCHA v2 Explicit Multi-Widget Controller (Supports Modal + Page Forms on Same Page)
    window.WO_RECAPTCHA_SITE_KEY = '6Lezl0IuAAAAANKV7DKrswsp7Du1_xXCqdpRUl51';
    // Live Hostinger PHP + MySQL Server API Base URL
    window.WO_SERVER_API_BASE_URL = 'https://api.weboptimizer.in';
    // Optional Google Sheets Apps Script URL (Alternative serverless cloud sync if no PHP+MySQL server is used)
    window.WO_LEADS_CLOUD_API_URL = '';
    window.woRecaptchaWidgetIds = window.woRecaptchaWidgetIds || {};

    window.woInitRecaptchaWidgets = function() {
      if (typeof grecaptcha === 'undefined' || typeof grecaptcha.render !== 'function') return;
      const slots = [
        { key: 'modal', id: 'modalRecaptchaWidget' },
        { key: 'lead', id: 'leadRecaptchaWidget' }
      ];
      slots.forEach(function(slot) {
        const el = document.getElementById(slot.id);
        if (!el || el.dataset.woRendered === '1') return;
        try {
          window.woRecaptchaWidgetIds[slot.key] = grecaptcha.render(el, {
            sitekey: window.WO_RECAPTCHA_SITE_KEY,
            theme: 'dark'
          });
          el.dataset.woRendered = '1';
        } catch (err) {
          // Ignore if already rendered
        }
      });
    };

    // Unified Multi-Channel Submission (Works on PHP+MySQL Servers AND Static GitHub Pages)
    async function woProcessFormSubmission(opts) {
      const name = woSanitizeText(opts.name);
      const email = woAutoFixGmail(opts.email);
      const phoneCode = woSanitizeText(opts.phoneCode || '+91');
      const phone10 = woExtractTenDigitPhone(opts.phone);
      const phone = phone10 ? (phoneCode + ' ' + phone10) : '';
      const location = woSanitizeText(opts.location || '').slice(0, 80);
      const service = woSanitizeText(opts.service || 'General Digital Consultation');
      const message = woSanitizeText(opts.message || '');
      const honeypot = opts.honeypot || '';
      const recaptchaKey = opts.recaptchaKey || '';
      const feedbackEl = opts.feedbackEl;
      const submitBtn = opts.submitBtn;
      const formEl = opts.formEl;

      if (honeypot !== '') return;

      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!name || name.length < 2) {
        woRenderFormAlert(feedbackEl, 'error', 'Please enter your name.');
        return;
      }
      if (!phone10 || phone10.length !== 10 || (phoneCode === '+91' && !/^[6-9][0-9]{9}$/.test(phone10))) {
        woRenderFormAlert(feedbackEl, 'error', 'Please enter a valid 10-digit Phone / WhatsApp number.');
        return;
      }
      if (!email || !emailRegex.test(email)) {
        woRenderFormAlert(feedbackEl, 'error', 'Please enter your Email ID (e.g. yourname@gmail.com).');
        return;
      }

      // Verify Google reCAPTCHA v2 Checkbox
      let recaptchaToken = '';
      if (recaptchaKey) {
        if (typeof grecaptcha === 'undefined' || typeof grecaptcha.getResponse !== 'function') {
          woRenderFormAlert(feedbackEl, 'error', 'Security verification (reCAPTCHA) is loading. Please wait a second and check "I\'m not a robot".');
          return;
        }
        window.woInitRecaptchaWidgets();
        const widgetId = window.woRecaptchaWidgetIds[recaptchaKey];
        recaptchaToken = (widgetId !== undefined) ? grecaptcha.getResponse(widgetId) : '';
        if (!recaptchaToken) {
          woRenderFormAlert(feedbackEl, 'error', 'Please complete the "I\'m not a robot" verification before submitting.');
          return;
        }
      }

      const origBtnHtml = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Sending Enquiry...';
      }

      // Pack clean source URL + optional user-entered Area so Hostinger MySQL stores exact location (<= 245 chars)
      const cleanPageHref = window.location.origin + window.location.pathname;
      const sourceWithArea = location
        ? (cleanPageHref.slice(0, 236 - location.length) + ' | Area: ' + location)
        : window.location.href.slice(0, 245);

      let refId = woGenerateRefId();
      const waText = `Hello Web Optimizer (Ref: ${refId}),\n\nName: ${name}\nPhone: ${phone}${email ? '\nEmail: ' + email : ''}${location ? '\nLocation / Area: ' + location : ''}\nService: ${service}\n\nRequirement:\n${message || 'Please call or WhatsApp me regarding this service.'}`;
      let waUrl = `https://wa.me/917735973818?text=${encodeURIComponent(waText)}`;
      const mailSubject = `[${refId}] New Service Enquiry - ${service}${location ? ' (' + location + ')' : ''} - ${name}`;
      const mailUrl = `mailto:info@weboptimizer.in,weboptimizer.in@gmail.com?subject=${encodeURIComponent(mailSubject)}&body=${encodeURIComponent(waText)}`;

      // Channel 1: PHP + MySQL Server Backend (contact-submit.php -> saves into MySQL wo_leads + sends emails)
      let channel1Ok = false;
      try {
        const fd = new FormData();
        fd.append('lead_name', name);
        fd.append('lead_email', email);
        fd.append('lead_phone_code', phoneCode);
        fd.append('lead_phone', phone10);
        fd.append('lead_location', location);
        fd.append('lead_service', service);
        fd.append('lead_message', message);
        fd.append('page_url', sourceWithArea);
        fd.append('website_url_hp', honeypot);
        if (recaptchaToken) {
          fd.append('g-recaptcha-response', recaptchaToken);
        }

        const customApiBase = (window.WO_SERVER_API_BASE_URL || localStorage.getItem('wo_server_api_base') || '').trim();
        const submitEndpoint = customApiBase
          ? (customApiBase.replace(/\/+$/, '') + '/contact-submit.php')
          : ((window.WO_BASE_PATH || '/') + 'contact-submit.php');

        const res = await fetch(submitEndpoint, {
          method: 'POST',
          body: fd
        });
        const ct = (res.headers.get('content-type') || '').toLowerCase();
        if (res.ok && ct.includes('application/json')) {
          const data = await res.json();
          if (data && data.status === 'success') {
            channel1Ok = true;
            if (data.ref_id) refId = data.ref_id;
            if (data.whatsapp_url) waUrl = data.whatsapp_url;
          }
        } else if ((res.status === 400 || res.status === 429) && ct.includes('application/json')) {
          const errData = await res.json().catch(() => ({}));
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = origBtnHtml;
          }
          woRenderFormAlert(feedbackEl, 'error', woEscapeHtml(errData.message || 'Please check your details and try again.'));
          return;
        }
      } catch (err) {
        // Static host fallback handled below
      }

      // Channel 2: Serverless Cloud Email Relay Fallback (ONLY when Channel 1 server backend is unavailable)
      if (!channel1Ok) {
        const relayPayload = {
          _subject: mailSubject,
          _cc: 'weboptimizer.in@gmail.com',
          _captcha: 'false',
          Reference_ID: refId,
          Name: name,
          Phone: phone,
          Email: email || 'Not provided',
          Area_Location: location || 'Auto-detected from Source URL',
          Service: service,
          Requirement: message || 'Requested callback / consultation',
          Source_URL: sourceWithArea
        };
        try {
          fetch('https://formsubmit.co/ajax/info@weboptimizer.in', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(relayPayload)
          }).catch(() => {});
        } catch (e) {}
      }

      // Channel 3: Lead Dashboard Live Cloud Sync (Google Sheets Apps Script) + Local Browser Backup
      const leadRecord = {
        ref_id: refId,
        created_at: new Date().toISOString(),
        updated_at: new Date().toISOString(),
        name: name,
        phone: phone,
        email: email || 'Not provided',
        service: service,
        requirement: message || 'Requested callback / consultation',
        source_url: sourceWithArea,
        status: 'New',
        notes: '',
        deal_value: ''
      };
      try {
        const localRaw = localStorage.getItem('wo_leads_local_v1');
        const localArr = localRaw ? JSON.parse(localRaw) : [];
        if (Array.isArray(localArr)) {
          localArr.unshift(leadRecord);
          localStorage.setItem('wo_leads_local_v1', JSON.stringify(localArr.slice(0, 500)));
        }
      } catch (e) {}

      try {
        const cloudUrl = (window.WO_LEADS_CLOUD_API_URL || localStorage.getItem('wo_leads_cloud_url') || '').trim();
        if (cloudUrl) {
          fetch(cloudUrl, {
            method: 'POST',
            mode: 'no-cors',
            headers: { 'Content-Type': 'text/plain;charset=utf-8' },
            body: JSON.stringify({ action: 'capture', lead: leadRecord })
          }).catch(() => {});
        }
      } catch (e) {}

      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa-solid fa-check"></i> Enquiry Sent!';
        setTimeout(() => { submitBtn.innerHTML = origBtnHtml; }, 5000);
      }

      try { sessionStorage.setItem('wo_enquiry_submitted', '1'); } catch (e) {}
      try {
        if (typeof gtag === 'function') {
          gtag('event', 'generate_lead', {
            event_category: 'enquiry_form',
            event_label: service,
            service_name: service,
            lead_location: location || window.location.pathname,
            lead_ref: refId
          });
        }
      } catch (e) {}

      woRenderFormAlert(feedbackEl, 'success', `
        <div class="d-flex align-items-start gap-3">
          <i class="fa-solid fa-circle-check" style="color:#10b981; font-size:22px; margin-top:3px;"></i>
          <div class="w-100">
            <div style="font-weight:700; font-size:14.5px; color:#fff; margin-bottom:4px;">
              Thank You, ${woEscapeHtml(name)}! Your Enquiry Has Been Sent.
            </div>
            <p style="color:#d1fae5; font-size:13px; margin-bottom:10px;">
              Our team will call or WhatsApp you shortly regarding <strong>${woEscapeHtml(service)}</strong>. You can also connect with us right now on WhatsApp:
            </p>
            <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="btn-gold" style="padding:8px 16px; font-size:12.5px; background:#25d366; color:#04070e; border:none;">
              <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp Now (+91 7735973818)
            </a>
          </div>
        </div>
      `);

      if (formEl) {
        formEl.reset();
        if (typeof window.woApplyLiveLocationToForms === 'function') {
          window.woApplyLiveLocationToForms(true);
        }
      }
      if (recaptchaKey && typeof grecaptcha !== 'undefined' && typeof grecaptcha.reset === 'function') {
        const widgetId = window.woRecaptchaWidgetIds[recaptchaKey];
        if (widgetId !== undefined) {
          try { grecaptcha.reset(widgetId); } catch (e) {}
        }
      }
    }

    // Homepage / Contact Lead Form Submit Handler
    function handleLeadSubmit(e) {
      if (e) e.preventDefault();
      woProcessFormSubmission({
        name: (document.getElementById('leadName') || {}).value || '',
        email: (document.getElementById('leadEmail') || {}).value || '',
        phoneCode: (document.getElementById('leadPhoneCode') || {}).value || '+91',
        phone: (document.getElementById('leadPhone') || {}).value || '',
        location: (document.getElementById('leadLocation') || {}).value || '',
        service: (document.getElementById('leadService') || {}).value || '',
        message: (document.getElementById('leadMessage') || {}).value || '',
        honeypot: (document.getElementById('leadWebsiteHp') || {}).value || '',
        recaptchaKey: 'lead',
        feedbackEl: document.getElementById('leadFormFeedback'),
        submitBtn: document.getElementById('leadSubmitBtn'),
        formEl: document.getElementById('leadContactForm')
      });
    }

    // Send Homepage Lead Form directly via WhatsApp
    function sendLeadViaWhatsApp() {
      const name = woSanitizeText((document.getElementById('leadName') || {}).value) || 'Client';
      const email = woSanitizeText((document.getElementById('leadEmail') || {}).value) || 'Not specified';
      const phoneCode = woSanitizeText((document.getElementById('leadPhoneCode') || {}).value || '+91');
      const phone = phoneCode + ' ' + woExtractTenDigitPhone((document.getElementById('leadPhone') || {}).value || '');
      const location = woSanitizeText((document.getElementById('leadLocation') || {}).value);
      const service = woSanitizeText((document.getElementById('leadService') || {}).value) || 'Digital Engineering';
      const message = woSanitizeText((document.getElementById('leadMessage') || {}).value);

      const text = `Hello Web Optimizer,\n\nName: ${name}\nEmail: ${email}\nPhone: ${phone}${location ? '\nLocation / Area: ' + location : ''}\nService: ${service}\n\nProject Details:\n${message || 'Requesting architecture proposal'}`;
      window.open(`https://wa.me/917735973818?text=${encodeURIComponent(text)}`, '_blank');
    }

    // Modal Proposal Form Submit Handler
    function handleModalSubmit(e) {
      if (e) e.preventDefault();
      woProcessFormSubmission({
        name: (document.getElementById('modalName') || {}).value || '',
        email: (document.getElementById('modalEmail') || {}).value || '',
        phoneCode: (document.getElementById('modalPhoneCode') || {}).value || '+91',
        phone: (document.getElementById('modalPhone') || {}).value || '',
        location: (document.getElementById('modalLocation') || {}).value || '',
        service: (document.getElementById('modalService') || {}).value || '',
        message: (document.getElementById('modalMessage') || {}).value || '',
        honeypot: (document.getElementById('modalWebsiteHp') || {}).value || '',
        recaptchaKey: 'modal',
        feedbackEl: document.getElementById('modalFormFeedback'),
        submitBtn: document.getElementById('modalSubmitBtn'),
        formEl: document.getElementById('modalInquiryForm')
      });
    }

    // Send Modal Info directly via WhatsApp
    function sendModalViaWhatsApp() {
      const name = woSanitizeText((document.getElementById('modalName') || {}).value) || 'Client';
      const email = woSanitizeText((document.getElementById('modalEmail') || {}).value) || 'Not specified';
      const phoneCode = woSanitizeText((document.getElementById('modalPhoneCode') || {}).value || '+91');
      const phone = phoneCode + ' ' + woExtractTenDigitPhone((document.getElementById('modalPhone') || {}).value || '');
      const location = woSanitizeText((document.getElementById('modalLocation') || {}).value);
      const service = woSanitizeText((document.getElementById('modalService') || {}).value) || 'Digital Proposal';
      const message = woSanitizeText((document.getElementById('modalMessage') || {}).value);

      const text = `Hello Web Optimizer,\n\nName: ${name}\nEmail: ${email}\nPhone: ${phone}${location ? '\nLocation / Area: ' + location : ''}\nService: ${service}\n\nProject Scope:\n${message || 'Requesting architecture proposal'}`;
      window.open(`https://wa.me/917735973818?text=${encodeURIComponent(text)}`, '_blank');
    }

    // =========================================================================
    // 2. CONTENT & IMAGE ANTI-THEFT DRM PROTECTION ENGINE
    // =========================================================================
    (function() {
      let toastTimer = null;
      function showDrmNotice() {
        const toast = document.getElementById('woDrmToast');
        if (!toast) return;
        toast.classList.add('active');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
          toast.classList.remove('active');
        }, 2400);
      }

      function isEditableInput(el) {
        if (!el) return false;
        const tag = (el.tagName || '').toUpperCase();
        return tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || el.isContentEditable;
      }

      // Block Right-Click Context Menu on Images & Page Content
      document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        showDrmNotice();
        return false;
      }, false);

      // Block Dragging of Images & Links
      document.addEventListener('dragstart', function(e) {
        e.preventDefault();
        return false;
      }, false);

      // Block Copy & Cut Outside Form Inputs
      ['copy', 'cut'].forEach(function(evtName) {
        document.addEventListener(evtName, function(e) {
          if (!isEditableInput(e.target)) {
            e.preventDefault();
            showDrmNotice();
            return false;
          }
        }, false);
      });

      // Block Keyboard Shortcuts (Ctrl+C, Ctrl+U, Ctrl+S, Ctrl+P, Ctrl+A, F12, Ctrl+Shift+I/J/C)
      document.addEventListener('keydown', function(e) {
        const key = (e.key || '').toLowerCase();
        const ctrlOrCmd = e.ctrlKey || e.metaKey;

        // F12 or PrintScreen
        if (e.key === 'F12' || e.keyCode === 123 || e.key === 'PrintScreen' || e.keyCode === 44) {
          e.preventDefault();
          showDrmNotice();
          return false;
        }

        // Ctrl+Shift+I / J / C (DevTools Inspector)
        if (ctrlOrCmd && e.shiftKey && (key === 'i' || key === 'j' || key === 'c')) {
          e.preventDefault();
          showDrmNotice();
          return false;
        }

        // Ctrl+U (View Source), Ctrl+S (Save Page), Ctrl+P (Print Page)
        if (ctrlOrCmd && (key === 'u' || key === 's' || key === 'p')) {
          e.preventDefault();
          showDrmNotice();
          return false;
        }

        // Ctrl+C, Ctrl+X, Ctrl+A outside form fields
        if (ctrlOrCmd && (key === 'c' || key === 'x' || key === 'a') && !isEditableInput(e.target)) {
          e.preventDefault();
          showDrmNotice();
          return false;
        }
      }, false);

      // Ensure every <img> in DOM has non-empty alt, title, and anti-drag attributes
      document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('img').forEach(function(img) {
          img.setAttribute('draggable', 'false');
          const alt = (img.getAttribute('alt') || '').trim();
          const title = (img.getAttribute('title') || '').trim();
          if (!alt) {
            img.setAttribute('alt', title || 'Web Optimizer Digital Engineering Showcase Odisha');
          }
          if (!title) {
            img.setAttribute('title', (img.getAttribute('alt') || 'Web Optimizer') + ' | Web Optimizer');
          }
        });

        // Interactive Desktop/Tablet Mega Menu & Dropdown Controller
        const dropItems = document.querySelectorAll('.nav-mega-item, .nav-dropdown');
        dropItems.forEach(function(item) {
          let closeTimeout = null;
          const trigger = item.querySelector('.js-dropdown-trigger');

          item.addEventListener('mouseenter', function() {
            clearTimeout(closeTimeout);
            dropItems.forEach(function(other) {
              if (other !== item) other.classList.remove('is-open');
            });
            item.classList.add('is-open');
            if (trigger) trigger.setAttribute('aria-expanded', 'true');
          });

          item.addEventListener('mouseleave', function() {
            closeTimeout = setTimeout(function() {
              item.classList.remove('is-open');
              if (trigger) trigger.setAttribute('aria-expanded', 'false');
            }, 140);
          });

          if (trigger) {
            trigger.addEventListener('click', function(e) {
              // On touch screens or if menu is not yet open, toggle open first
              if (!item.classList.contains('is-open') || ('ontouchstart' in window && !item.dataset.clickedOnce)) {
                e.preventDefault();
                dropItems.forEach(function(other) {
                  if (other !== item) {
                    other.classList.remove('is-open');
                    delete other.dataset.clickedOnce;
                  }
                });
                item.classList.add('is-open');
                item.dataset.clickedOnce = '1';
                trigger.setAttribute('aria-expanded', 'true');
              }
            });
          }
        });

        document.addEventListener('click', function(e) {
          if (!e.target.closest('.nav-mega-item, .nav-dropdown')) {
            dropItems.forEach(function(item) {
              item.classList.remove('is-open');
              delete item.dataset.clickedOnce;
              const trig = item.querySelector('.js-dropdown-trigger');
              if (trig) trig.setAttribute('aria-expanded', 'false');
            });
          }
        });

        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape') {
            dropItems.forEach(function(item) {
              item.classList.remove('is-open');
              delete item.dataset.clickedOnce;
            });
          }
        });
      });
    })();

    // Back to top
    const backToTopBtn = document.getElementById('backToTopBtn');
    if (backToTopBtn) {
      window.addEventListener('scroll', () => {
        if (window.scrollY > 400) {
          backToTopBtn.classList.add('visible');
        } else {
          backToTopBtn.classList.remove('visible');
        }
      }, { passive: true });

      backToTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }

    // Bind Smart Gmail Auto-Suggestion & Auto-Fix to all Email Inputs
    document.addEventListener('DOMContentLoaded', function() {
      const datalist = document.getElementById('woGmailSuggestions');
      const emailInputs = document.querySelectorAll('.js-smart-gmail-input, #modalEmail, #leadEmail');
      emailInputs.forEach(function(input) {
        input.addEventListener('input', function() {
          const val = (input.value || '').trim().toLowerCase().replace(/\s+/g, '');
          if (!datalist) return;
          const atIdx = val.indexOf('@');
          const prefix = atIdx === -1 ? val : val.substring(0, atIdx);
          const safePrefix = prefix.replace(/[^a-z0-9._+\-]/g, '');
          if (safePrefix.length >= 2) {
            datalist.textContent = '';
            ['@gmail.com', '@yahoo.com', '@outlook.com'].forEach(function(domain) {
              const opt = document.createElement('option');
              opt.value = safePrefix + domain;
              datalist.appendChild(opt);
            });
          } else {
            datalist.textContent = '';
          }
        });
        input.addEventListener('blur', function() {
          if (input.value && input.value.trim() !== '') {
            input.value = woAutoFixGmail(input.value);
          }
        });
      });

      // Also auto-suggest Gmail username from Name field if Email is empty when focused
      function linkNameToEmail(nameId, emailId) {
        const nameEl = document.getElementById(nameId);
        const emailEl = document.getElementById(emailId);
        if (!nameEl || !emailEl || !datalist) return;
        emailEl.addEventListener('focus', function() {
          if (!emailEl.value && nameEl.value) {
            const slug = nameEl.value.trim().toLowerCase().replace(/[^a-z0-9]/g, '');
            if (slug.length >= 2) {
              datalist.innerHTML = '<option value="' + slug + '@gmail.com"></option>';
            }
          }
        });
      }
      linkNameToEmail('modalName', 'modalEmail');
      linkNameToEmail('leadName', 'leadEmail');

      // Bind Strict 10-Digit Phone Auto-Fix & Country-Code Stripper to all Phone Inputs
      const phoneInputs = document.querySelectorAll('.js-phone-10digit, #modalPhone, #leadPhone');
      phoneInputs.forEach(function(pInput) {
        pInput.addEventListener('input', function() {
          const cleaned = woExtractTenDigitPhone(pInput.value);
          if (pInput.value !== cleaned) {
            pInput.value = cleaned;
          }
        });
        pInput.addEventListener('blur', function() {
          pInput.value = woExtractTenDigitPhone(pInput.value);
        });
      });

      // Lazy-load heavy third-party helpers (Google reCAPTCHA + Live Area Geo) on first interaction or modal open
      // Keeps initial Lighthouse/PageSpeed FCP, LCP & TBT near-zero while remaining instant for real visitors
      window.woEnsureRecaptchaLoaded = function() {
        if (window._woRecaptchaLoading) {
          if (typeof window.woInitRecaptchaWidgets === 'function') window.woInitRecaptchaWidgets();
          return;
        }
        window._woRecaptchaLoading = true;
        const sc = document.createElement('script');
        sc.src = 'https://www.google.com/recaptcha/api.js?onload=woInitRecaptchaWidgets&render=explicit';
        sc.async = true;
        sc.defer = true;
        document.body.appendChild(sc);
      };

      let woInteractiveBooted = false;
      function woBootInteractiveHelpers() {
        if (woInteractiveBooted) return;
        woInteractiveBooted = true;
        window.woEnsureRecaptchaLoaded();
        if (typeof window.woInitLiveLocationAutoFill === 'function') {
          window.woInitLiveLocationAutoFill();
        }
      }

      ['pointerdown', 'keydown', 'touchstart', 'scroll', 'focusin'].forEach(function(evt) {
        window.addEventListener(evt, woBootInteractiveHelpers, { once: true, passive: true });
      });

      const inquiryModalEl = document.getElementById('inquiryModal');
      if (inquiryModalEl) {
        inquiryModalEl.addEventListener('shown.bs.modal', function() {
          woBootInteractiveHelpers();
          if (typeof window.woInitRecaptchaWidgets === 'function') {
            window.woInitRecaptchaWidgets();
          }
          if (typeof window.woApplyLiveLocationToForms === 'function') {
            window.woApplyLiveLocationToForms();
          }
        });
        inquiryModalEl.addEventListener('hidden.bs.modal', function() {
          try { sessionStorage.setItem('wo_modal_dismissed', '1'); } catch (e) {}
        });
      }
    });

    // =========================================================================
    // LIVE VISITOR AREA AUTO-FILL ENGINE (SILENT IP GEO + OPTIONAL EXACT GPS)
    // =========================================================================
    window.WO_DETECTED_LIVE_AREA = '';

    window.woApplyLiveLocationToForms = function(force) {
      const area = (window.WO_DETECTED_LIVE_AREA || '').trim();
      const inputs = document.querySelectorAll('.js-auto-live-location, #modalLocation, #leadLocation');
      inputs.forEach(function(inp) {
        if (!force && inp.dataset.woUserEdited === '1') return;
        if (area) {
          inp.value = area;
        } else if (!inp.value && inp.dataset.pageFallback) {
          inp.value = inp.dataset.pageFallback;
        }
        inp.placeholder = 'Enter your area / city';
      });
    };

    window.woInitLiveLocationAutoFill = async function() {
      const inputs = document.querySelectorAll('.js-auto-live-location, #modalLocation, #leadLocation');
      inputs.forEach(function(inp) {
        if (inp.dataset.woBoundLoc === '1') return;
        inp.dataset.woBoundLoc = '1';
        inp.addEventListener('input', function() {
          inp.dataset.woUserEdited = '1';
        });
      });

      // 1. Check sessionStorage cache first for instant zero-latency fill
      try {
        const cached = sessionStorage.getItem('wo_live_visitor_area');
        if (cached && cached.length >= 3) {
          window.WO_DETECTED_LIVE_AREA = cached;
          window.woApplyLiveLocationToForms(false);
          return;
        }
      } catch (e) {}

      // 2. Fast, free HTTPS IP-Geolocation cascade (no intrusive browser prompt)
      const providers = [
        async function() {
          const r = await fetch('https://ipwho.is/', { cache: 'no-store' });
          if (!r.ok) return '';
          const d = await r.json();
          if (!d || d.success === false) return '';
          const parts = [d.city, d.region].filter(Boolean);
          if (!parts.length) return '';
          return parts.join(', ') + (d.postal ? ' ' + d.postal : '');
        },
        async function() {
          const r = await fetch('https://get.geojs.io/v1/ip/geo.json', { cache: 'no-store' });
          if (!r.ok) return '';
          const d = await r.json();
          const parts = [d.city, d.region].filter(Boolean);
          return parts.join(', ');
        },
        async function() {
          const r = await fetch('https://ipapi.co/json/', { cache: 'no-store' });
          if (!r.ok) return '';
          const d = await r.json();
          const parts = [d.city, d.region].filter(Boolean);
          if (!parts.length) return '';
          return parts.join(', ') + (d.postal ? ' ' + d.postal : '');
        }
      ];

      for (let i = 0; i < providers.length; i++) {
        try {
          const detected = woSanitizeText(await providers[i]()).slice(0, 80);
          if (detected && detected.length >= 3) {
            window.WO_DETECTED_LIVE_AREA = detected;
            try { sessionStorage.setItem('wo_live_visitor_area', detected); } catch (ex) {}
            window.woApplyLiveLocationToForms(false);
            return;
          }
        } catch (err) {}
      }

      // Fallback cleanly to page area if IP lookup was blocked
      window.woApplyLiveLocationToForms(false);
    };

    // Optional One-Click Exact Neighborhood/Locality Pinpoint via Browser GPS + Reverse Geocode
    window.woDetectExactGpsArea = function(inputId, btnEl) {
      const inp = document.getElementById(inputId);
      if (!inp) return;
      if (!navigator.geolocation) {
        if (btnEl) btnEl.innerHTML = '<i class="fa-solid fa-circle-info"></i> GPS unavailable';
        return;
      }
      const origHtml = btnEl ? btnEl.innerHTML : '';
      if (btnEl) {
        btnEl.disabled = true;
        btnEl.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Locating...';
      }
      navigator.geolocation.getCurrentPosition(
        async function(pos) {
          try {
            const lat = pos.coords.latitude;
            const lon = pos.coords.longitude;
            const res = await fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + encodeURIComponent(lat) + '&lon=' + encodeURIComponent(lon) + '&zoom=15&addressdetails=1', {
              headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            const addr = (data && data.address) || {};
            const locality = addr.suburb || addr.neighbourhood || addr.city_district || addr.town || addr.village || '';
            const city = addr.city || addr.state_district || addr.county || '';
            const state = addr.state || '';
            const pin = addr.postcode || '';
            const uniqueParts = [];
            [locality, city, state].forEach(function(p) {
              const clean = (p || '').trim();
              if (clean && !uniqueParts.some(u => u.toLowerCase() === clean.toLowerCase())) {
                uniqueParts.push(clean);
              }
            });
            const fullArea = woSanitizeText(uniqueParts.join(', ') + (pin ? ' ' + pin : '')).slice(0, 80);
            if (fullArea) {
              window.WO_DETECTED_LIVE_AREA = fullArea;
              try { sessionStorage.setItem('wo_live_visitor_area', fullArea); } catch (e) {}
              inp.dataset.woUserEdited = '1';
              inp.value = fullArea;
              window.woApplyLiveLocationToForms(false);
            }
          } catch (e) {}
          if (btnEl) {
            btnEl.disabled = false;
            btnEl.innerHTML = '<i class="fa-solid fa-check" style="color:#10b981;"></i> Area Updated';
            setTimeout(function() { btnEl.innerHTML = origHtml; }, 3000);
          }
        },
        function() {
          if (btnEl) {
            btnEl.disabled = false;
            btnEl.innerHTML = origHtml;
          }
        },
        { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
      );
    };

    // Automatically open the Popup Contact Form 18 seconds after page load (skipped on contact pages or once dismissed/submitted)
    window.addEventListener('load', function() {
      const pathLower = (window.location.pathname || '').toLowerCase();
      if (/\/(bangalore\/)?contact(-us)?\/?$/.test(pathLower)) return;
      setTimeout(function() {
        try {
          if (sessionStorage.getItem('wo_enquiry_submitted') === '1' || sessionStorage.getItem('wo_modal_dismissed') === '1') return;
        } catch (e) {}
        const modalEl = document.getElementById('inquiryModal');
        if (!modalEl || modalEl.classList.contains('show')) return;
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
          const popupInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
          popupInstance.show();
        }
      }, 18000);
    });
