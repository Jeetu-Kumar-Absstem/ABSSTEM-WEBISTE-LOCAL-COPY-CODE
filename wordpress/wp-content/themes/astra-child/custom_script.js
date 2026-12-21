/* Add your JavaScript code here.

If you are using the jQuery library, then don't forget to wrap your code inside jQuery.ready() as follows:

jQuery(document).ready(function( $ ){
    // Your code in here
});

--

If you want to link a JavaScript file that resides on another server (similar to
<script src="https://example.com/your-js-file.js"></script>), then please use
the "Add HTML Code" page, as this is a HTML code that links a JavaScript file.

End of comment */ 
jQuery(document).ready(function ($) {

    $('.referral_Information_field_wrap input[type="hidden"]').addClass('referral_Information_field');
    $('.utm_source_wrap input[type="hidden"]').addClass('utm_source');
    $('.utm_medium_wrap input[type="hidden"]').addClass('utm_medium');
    $('.utm_campaign_wrap input[type="hidden"]').addClass('utm_campaign');

    function getParameterByName(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    }

    function createCookie(name, value, days) {
        let expires = "";
        if (days) {
            let date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + encodeURIComponent(value) + expires + "; path=/";
    }

    function readCookie(name) {
        let nameEQ = name + "=";
        let ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i].trim();
            if (c.indexOf(nameEQ) === 0) return decodeURIComponent(c.substring(nameEQ.length));
        }
        return null;
    }

    function setField(name, value) {
        $('input.' + name).val(value);
        createCookie(name, value, 180);
    }

    const searchEngines = ['google', 'bing', 'yahoo', 'duckduckgo', 'yandex', 'baidu', 'ecosia'];
    const socialMedia   = ['facebook', 'instagram', 'twitter', 'x.com', 'linkedin', 'pinterest', 'reddit', 'youtube', 't.co', 'whatsapp'];
    const aiTools       = ['chat.openai.com', 'chatgpt.com', 'gemini.google.com', 'bard.google.com', 'perplexity.ai', 'claude.ai', 'copilot.microsoft.com', 'poe.com', 'phind.com', 'you.com'];
    const aiKeywords    = ['chatgpt', 'openai', 'gemini', 'bard', 'perplexity', 'claude', 'copilot', 'poe', 'phind'];

    const ownHostname = window.location.hostname.replace(/^www\./, '');

    // -------------------------------------------------------
    // STEP 1: Read any previously stored cookies
    // -------------------------------------------------------
    let savedSource   = readCookie('utm_source');
    let savedMedium   = readCookie('utm_medium');
    let savedCampaign = readCookie('utm_campaign');

    // -------------------------------------------------------
    // STEP 2: Try to detect fresh source from current page
    // -------------------------------------------------------
    let utm_source   = getParameterByName('utm_source');
    let utm_medium   = getParameterByName('utm_medium');
    let utm_campaign = getParameterByName('utm_campaign');

    let freshSource   = null;
    let freshMedium   = null;
    let freshCampaign = utm_campaign || null;

    if (utm_source) {
        // UTM parameters present — highest priority
        freshSource = utm_source;
        if (utm_medium) {
            freshMedium = utm_medium;
        } else {
            const isAiSource = aiKeywords.some(k => utm_source.toLowerCase().includes(k));
            freshMedium = isAiSource ? "AI" : "Referral";
        }

    } else if (document.referrer !== "") {
        let referrerHostname = document.referrer
            .replace(/^https?:\/\//i, '')
            .split('/')[0]
            .toLowerCase()
            .replace(/^www\./, '');

        // Only process if it's NOT your own site
        if (referrerHostname !== ownHostname) {
            freshSource = referrerHostname;
            freshMedium = "Referral";

            // AI first (catches gemini.google.com before google match)
            if (aiTools.some(ai => referrerHostname.includes(ai))) {
                freshMedium = "AI";
            } else if (searchEngines.some(e => referrerHostname.includes(e))) {
                freshMedium = "Organic Search";
            } else if (socialMedia.some(s => referrerHostname.includes(s))) {
                freshMedium = "Social";
            }
        }
    }

    // -------------------------------------------------------
    // STEP 3: Decide final values
    // Priority: Fresh UTM > Fresh Referrer > Saved Cookie > Direct
    // -------------------------------------------------------
    let finalSource   = freshSource   || savedSource   || "Direct";
    let finalMedium   = freshMedium   || savedMedium   || "Direct";
    let finalCampaign = freshCampaign || savedCampaign || "none";

    // -------------------------------------------------------
    // STEP 4: Save & populate fields
    // -------------------------------------------------------
    setField('utm_source',   finalSource);
    setField('utm_medium',   finalMedium);
    setField('utm_campaign', finalCampaign);

    let info = "Visitor came from: " + finalSource + " via " + finalMedium;
    setField('referral_Information_field', info);

});

		document.addEventListener("DOMContentLoaded", function () {
  window.addEventListener("scroll", function () {
    var scroll = window.scrollY;
    var header = document.querySelector("#ast-desktop-header");
	var headerMobile = document.querySelector("#ast-mobile-header");

    if (scroll > 200) {
      header.classList.add("fixed");
	  headerMobile.classList.add("fixed");
    } else {
      header.classList.remove("fixed");
		headerMobile.classList.remove("fixed");
    }
  });
});
document.addEventListener('DOMContentLoaded', function () {
  // Limit characters for Name field
  const nameInput = document.querySelector('input[name="name-1"]');
  if (nameInput) {
    nameInput.setAttribute('maxlength', '30'); // Limit name to 30 characters
  }
 // Limit characters for Company Name field
  const cnameInput = document.querySelector('input[name="name-2"]');
  if (cnameInput) {
    cnameInput.setAttribute('maxlength', '30'); // Limit name to 30 characters
  }
  // Limit characters for Email field
  const emailInput = document.querySelector('input[name="email-1"]');
  if (emailInput) {
    emailInput.setAttribute('maxlength', '50'); // Limit email to 50 characters
  }
});
jQuery(document).ready(function(){
   if (jQuery('.partner_section_home').is(':visible')){
         jQuery('.partner_section_home .map_block').addClass("is-visible");
    }
});
 
// // Detect request animation frame
var scroll = window.requestAnimationFrame ||
function(callback){ window.setTimeout(callback, 1000/60)};
var elementsToShow = document.querySelectorAll('.show-on-scroll'); 
function loop() {
    Array.prototype.forEach.call(elementsToShow, function(element){
      if (isElementInViewport(element)) {
        element.classList.add('is-visible');
      } else {
        element.classList.remove('is-visible');
      }
    });
 
    scroll(loop);
}
 
loop();
function isElementInViewport(el) {
  if (typeof jQuery === "function" && el instanceof jQuery) {
    el = el[0];
  }
  var rect = el.getBoundingClientRect();
  return (
    (rect.top <= 0
&& rect.bottom >= 0)
    ||
    (rect.bottom >= (window.innerHeight || document.documentElement.clientHeight) &&
      rect.top <= (window.innerHeight || document.documentElement.clientHeight))
    ||
    (rect.top >= 0 &&
      rect.bottom <= (window.innerHeight || document.documentElement.clientHeight))
  );
}
// END Detect request animation frame

document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("customModal");
    const closeBtn = document.querySelector(".custom-close");

    closeBtn.addEventListener("click", function () {
      modal.style.display = "none";
    });
  });
  document.addEventListener("DOMContentLoaded", function () {
    const normalize = url => url.replace(/\/+$/, ""); // Remove trailing slash
    const currentURL = normalize(window.location.href);

    const section = document.querySelector("#custom-industry-sidemenu");

    if (section) {
      section.querySelectorAll(".elementor-icon-list-item a").forEach(link => {
        if (normalize(link.href) === currentURL) {
          link.classList.add("active");
        }
      });
    }
  });
const sections = document.querySelectorAll(".custom-product-section");
  const linkItems = document.querySelectorAll(".elementor-icon-list-item");

  function updateActiveLink() {
    let currentId = "";

    // Find the section currently in view
    sections.forEach((section) => {
      const rect = section.getBoundingClientRect();
      if (rect.top <= window.innerHeight / 2 && rect.bottom >= window.innerHeight / 2) {
        currentId = section.id;
      }
    });

    // If no section matched, default to the first
    if (!currentId && sections.length > 0) {
      currentId = sections[0].id;
    }

    // Update menu items
    linkItems.forEach((item) => {
      const anchor = item.querySelector("a");
      const href = anchor ? anchor.getAttribute("href") : "";

      if (href === `#${currentId}`) {
        item.classList.add("active");
      } else {
        item.classList.remove("active");
      }
    });
  }

  window.addEventListener("scroll", updateActiveLink);
  window.addEventListener("load", updateActiveLink); // Also runs once on page load

document.addEventListener('DOMContentLoaded', function () {

  console.log('✅ DOM Ready');

  let selectedPDF = '';
  let selectedFileName = '';

  // Step 1: Handle PDF selection
  document.querySelectorAll('.popup-btn a[data-pdf]').forEach(anchor => {

    anchor.addEventListener('click', function (e) {

      e.preventDefault();

      selectedPDF = this.getAttribute('data-pdf');
      selectedFileName = selectedPDF.split('/').pop();

      console.log('📄 PDF selected:', selectedFileName);

      const formSection = document.getElementById('customModal');

      if (formSection) {

        const pdfInputField = formSection.querySelector('input[name="text-2"]');

        if (pdfInputField) {
          pdfInputField.value = selectedFileName;

          pdfInputField.dispatchEvent(new Event('input', { bubbles: true }));
          pdfInputField.dispatchEvent(new Event('change', { bubbles: true }));

          console.log('✅ Text input set:', pdfInputField.value);
        }

        formSection.style.display = 'block';
        formSection.scrollIntoView({ behavior: 'smooth' });

      }

    });

  });


  // Step 2: Download only after successful Forminator submission
  jQuery(document).on('forminator:form:submit:success', function (event, response) {

    const form = document.querySelector('#customModal form.forminator-ui');

    if (!form || !selectedPDF) return;

    console.log('✅ Form submitted successfully');

    const link = document.createElement('a');

    link.href = selectedPDF;
    link.download = selectedFileName || '';

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    console.log('📥 PDF download triggered:', selectedFileName);

    // Reset selected PDF
    selectedPDF = '';
    selectedFileName = '';

  });

});

jQuery(function($){
  $('#show-form-btn a').on('click', function(e){
    e.preventDefault();
    $('#hidden-form').slideDown();
    $('#show-form-btn').hide();
  });
});
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    const targetId = this.getAttribute('href');
    const target = document.querySelector(targetId);

    if (target) {
      e.preventDefault();

      const header = document.querySelector('#masthead .fixed');
      const headerHeight = header ? header.offsetHeight : 0;

      const elementPosition = target.getBoundingClientRect().top + window.pageYOffset;
      const offsetPosition = elementPosition - headerHeight;

      window.scrollTo({
        top: offsetPosition,
        behavior: 'smooth'
      });
    }
  });
});
const vals = [
  { el: null, base: 95.4, unit: '%', dec: 1, key: 'O₂ PURITY' },
];
const monitorVals = document.querySelectorAll('.monitor-val');
setInterval(() => {
  // Subtly animate purity
  if (monitorVals[0]) {
    const v = (95.2 + Math.random() * 0.6).toFixed(1);
    monitorVals[0].textContent = v + '%';
  }
  // Subtly animate pressure
  if (monitorVals[1]) {
    const v = (4.75 + Math.random() * 0.1).toFixed(2);
    monitorVals[1].textContent = v + ' bar';
  }
}, 2500);
