
		<aside class="background_dark">
			<div>
				<div class="flow">
				<?php
					perch_blog_custom(array(
						'count'      => 1,
						'template'   => 'post_in_list_card_home.html',
						'sort'       => 'postDateTime',
						'sort-order' => 'DESC',
						'data' => [
							'section' => 'post'
						]
					));
				?>
				</div>
				<div class="flow">
					<h2>Product Development</h2>
					<p>Nature's Laboratory lead the way in the research and development of effective natural health products.</p>
				</div>
				<div class="flow">
					<h2>Innovative Technology</h2>
					<p>Our in-house team develops purpose-built technology, advancing &amp; improving the production of natural medicines.</p>
				</div>
				<div class="flow">
					<p><strong>Follow Us</strong></p>
					<ul class="social-links">
                        <li><a href="https://www.facebook.com/natureslaboratoryltd"><i class="fab fa-facebook fa-2xl"></i></a></li>
						<li><a href="https://www.instagram.com/natureslaboratoryuk/"><i class="fab fa-instagram fa-2xl"></i></a></li>
						<li><a href="https://www.linkedin.com/company/natures-laboratory/"><i class="fab fa-linkedin fa-2xl"></i></a></li>
					</ul>
				</div>
				<div class="form">
					<form
					  action="https://buttondown.email/api/emails/embed-subscribe/natureslab"
					  method="post"
					  target="popupwindow"
					  onsubmit="window.open('https://buttondown.email/natureslab', 'popupwindow')"
					  class="embeddable-buttondown-form"
					>
					  <label for="bd-email"><strong>Subscribe to our Mailing List</strong></label>
					  <input type="email" name="email" id="bd-email" placeholder="No spam, unsubscribe any time" />
					  <input type="submit" value="Subscribe" />
					</form>
				</div>
			</div>
		</aside>

	</main>
	
	<footer>
		<div>
			<p class="size_400">
				<strong>Nature's Laboratory &mdash; <span>Home of Three-Dimensional Health</span></strong><br />
				&copy; Nature's Laboratory Limited <?php echo date('Y'); ?><br />
				Company Reg. 04375564 | <a href="/privacy/">Privacy Policy</a> | <span>+44(0)1947 602346</span>
			</p>
			<ul>
				<li><a href="https://ecologi.com/natureslaboratory?r=61af6aa4f9550a84cf8be3d8" target="_blank" rel="noopener noreferrer" title="View our Ecologi profile"><img alt="We offset our carbon footprint via Ecologi" src="https://api.ecologi.com/badges/cpw/61af6aa4f9550a84cf8be3d8?black=true&landscape=true" /></a></li>
				<li><img src="/assets/images/living-wage.png" alt="Living Wage Employer" /></li>
				<li><img src="/assets/images/euorg.png" alt="Organic Supplier" /></li>
				<li><img src="/assets/images/bsi.jpg" alt="ISO2009:2015 Accredited" /></li>
				<li><img src="/assets/images/herbmark.svg" alt="HerbMark Accredited" /></li>
			</ul>
		</div>
	</footer>
	</body>
	<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
	<script>
		$('header nav button').click(function(){
			$('header nav').toggleClass('show');
		})
	</script>
	
	<!--
	  OPEN DAY MODAL — Nature's Laboratory
	  ------------------------------------
	  1. Paste the CSS block into /assets/css/styles.css (or keep the <style> tag as-is).
	  2. Paste the HTML block just before </main> (or anywhere inside <body>).
	  3. Paste the JS block before </body>, after the jQuery include.
	
	  Placeholders to replace:
		EVENTBRITE_URL  — the Eventbrite listing link
		Date / time / description copy in the <p> tags
	-->
	
	
	<!-- ============================================================
		 1. CSS
		 ============================================================ -->
	<style>
	.nl-modal-overlay {
	  position: fixed;
	  inset: 0;
	  background: rgba(0, 0, 0, 0.65);
	  display: none;
	  align-items: center;
	  justify-content: center;
	  padding: 1.5rem;
	  z-index: 9999;
	  overflow-y: auto;
	}
	
	.nl-modal-overlay.is-open {
	  display: flex;
	  animation: nl-fade 0.25s ease;
	}
	
	@keyframes nl-fade {
	  from { opacity: 0; }
	  to   { opacity: 1; }
	}
	
	.nl-modal {
	  position: relative;
	  background: #fff;
	  border-radius: 8px;
	  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
	  max-width: 560px;
	  width: 100%;
	  max-height: 90vh;
	  overflow-y: auto;
	  padding: 2.5rem 2rem 2rem;
	  text-align: center;
	  animation: nl-rise 0.3s ease;
	}
	
	@keyframes nl-rise {
	  from { transform: translateY(20px); opacity: 0; }
	  to   { transform: translateY(0); opacity: 1; }
	}
	
	/* Close (X) button */
	.nl-modal__close {
	  position: absolute;
	  top: 0.75rem;
	  right: 0.75rem;
	  width: 2.25rem;
	  height: 2.25rem;
	  border: 0;
	  background: transparent;
	  font-size: 1.5rem;
	  line-height: 1;
	  cursor: pointer;
	  color: #666;
	  border-radius: 50%;
	}
	
	.nl-modal__close:hover,
	.nl-modal__close:focus-visible {
	  background: #f0f0f0;
	  color: #000;
	}
	
	.nl-modal__logo {
	  max-width: 220px;
	  height: auto;
	  margin: 0 auto 1.5rem;
	  display: block;
	}
	
	.nl-modal h2 {
	  margin: 0 0 0.75rem;
	  font-size: clamp(1.75rem, 4vw, 2.25rem);
	}
	
	.nl-modal p {
	  margin: 0 0 1rem;
	  line-height: 1.5;
	}
	
	.nl-modal__meta {
	  font-weight: 700;
	}
	
	/* Uses the site's existing .button styles; these are safe extras */
	.nl-modal .nl-modal__cta {
	  display: inline-block;
	  margin: 0.5rem 0 1.5rem;
	}
	
	/* Social links */
	.nl-modal__social {
	  list-style: none;
	  margin: 0 0 1.75rem;
	  padding: 0;
	  display: flex;
	  justify-content: center;
	  gap: 1.25rem;
	}
	
	.nl-modal__social a {
	  color: inherit;
	  text-decoration: none;
	  font-size: 1.5rem;
	}
	
	.nl-modal__social a:hover {
	  opacity: 0.7;
	}
	
	/* Brand logos */
	.nl-modal__brands {
	  list-style: none;
	  margin: 0 0 1.5rem;
	  padding: 1.5rem 0 0;
	  border-top: 1px solid #e5e5e5;
	  display: grid;
	  grid-template-columns: repeat(4, 1fr);
	  gap: 1rem;
	  align-items: center;
	}
	
	.nl-modal__brands img {
	  width: 100%;
	  max-width: 80px;
	  height: auto;
	  margin: 0 auto;
	  display: block;
	  border-radius: 4px;
	}

	@media (max-width: 480px) {
	  .nl-modal { padding: 2rem 1.25rem 1.5rem; }
	  .nl-modal__brands { grid-template-columns: repeat(2, 1fr); }
	}
	
	@media (prefers-reduced-motion: reduce) {
	  .nl-modal-overlay.is-open,
	  .nl-modal { animation: none; }
	}
	</style>
	
	
	<!-- ============================================================
		 2. HTML — paste before </main>
		 ============================================================ -->
	<div class="nl-modal-overlay" id="nlOpenDayModal" role="dialog" aria-modal="true" aria-labelledby="nlOpenDayTitle" hidden>
	  <div class="nl-modal">
	
		<button type="button" class="nl-modal__close" data-nl-close aria-label="Close">&times;</button>
	
		<img src="/assets/images/guildhall.png"
			 alt="York Guildhall"
			 class="nl-modal__logo">
	
		<h2 id="nlOpenDayTitle">5th International Conference</h2>
	
		<p class="nl-modal__meta">28–30 May 2027</p>
	
		<p>Join us in York for an international gathering dedicated to propolis research, innovation and collaboration.</p>
	
		<a href="https://propolisconferenceyork-uk.com/" class="button nl-modal__cta" target="_blank">Learn more</a>
	
		<ul class="nl-modal__social">
		  <li><a href="https://www.facebook.com/natureslaboratoryltd" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook"></i></a></li>
		  <li><a href="https://www.instagram.com/natureslaboratoryuk/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a></li>
		  <li><a href="https://www.linkedin.com/company/natures-laboratory/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a></li>
		</ul>
	
		<!-- <ul class="nl-modal__brands">
		  <li><a href="https://herbalapothecaryuk.com" target="_blank" rel="noopener noreferrer"><img src="/perch/resources/herbalapothecary-1-w100pxh100px.jpg" alt="Herbal Apothecary"></a></li>
		  <li><a href="https://beevitalpropolis.com" target="_blank" rel="noopener noreferrer"><img src="/perch/resources/beevital-w100pxh100px.jpg" alt="BeeVital Propolis"></a></li>
		  <li><a href="https://sweetcecilys.com" target="_blank" rel="noopener noreferrer"><img src="/perch/resources/sweet-cecilys-c-logo-for-video-w100pxh100px.jpg" alt="Sweet Cecily's"></a></li>
		  <li><a href="https://herbalapothecaryuk.com/collections/herbal-tea" target="_blank" rel="noopener noreferrer"><img src="/perch/resources/whitby-tea-logo-w100pxh100px.jpg" alt="Whitby Tea"></a></li>
		</ul> -->
	
		<button type="button" class="nl-modal__dismiss" data-nl-close>No thanks, hide this for today</button>
	
	  </div>
	</div>
	
	
	<!-- ============================================================
		 3. JS — paste before </body>
		 ============================================================ -->
	<script>
	(function () {
	  var STORAGE_KEY = 'nlOpenDayHiddenUntil';
	  var HIDE_FOR_MS = 24 * 60 * 60 * 1000; // 24 hours
	  var SHOW_DELAY_MS = 1500;              // set to 0 to show immediately
	
	  var overlay = document.getElementById('nlOpenDayModal');
	  if (!overlay) return;
	
	  var lastFocused = null;
	
	  function isHidden() {
		try {
		  var until = parseInt(localStorage.getItem(STORAGE_KEY), 10);
		  return !!until && Date.now() < until;
		} catch (e) {
		  return false; // storage blocked — show the modal
		}
	  }
	
	  function open() {
		lastFocused = document.activeElement;
		overlay.hidden = false;
		overlay.classList.add('is-open');
		document.body.style.overflow = 'hidden';
		var closeBtn = overlay.querySelector('.nl-modal__close');
		if (closeBtn) closeBtn.focus();
	  }
	
	  function close() {
		overlay.classList.remove('is-open');
		overlay.hidden = true;
		document.body.style.overflow = '';
		try {
		  localStorage.setItem(STORAGE_KEY, String(Date.now() + HIDE_FOR_MS));
		} catch (e) {}
		if (lastFocused && lastFocused.focus) lastFocused.focus();
	  }
	
	  // Close buttons
	  overlay.addEventListener('click', function (e) {
		if (e.target.closest('[data-nl-close]')) {
		  e.preventDefault();
		  close();
		}
		// Click on the backdrop
		if (e.target === overlay) close();
	  });
	
	  // Escape key
	  document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && overlay.classList.contains('is-open')) close();
	  });
	
	  // Basic focus trap
	  overlay.addEventListener('keydown', function (e) {
		if (e.key !== 'Tab') return;
		var focusables = overlay.querySelectorAll('a[href], button:not([disabled])');
		if (!focusables.length) return;
		var first = focusables[0];
		var last = focusables[focusables.length - 1];
		if (e.shiftKey && document.activeElement === first) {
		  e.preventDefault();
		  last.focus();
		} else if (!e.shiftKey && document.activeElement === last) {
		  e.preventDefault();
		  first.focus();
		}
	  });
	
	  if (!isHidden()) {
		window.setTimeout(open, SHOW_DELAY_MS);
	  }
	})();
	</script>
	</html>