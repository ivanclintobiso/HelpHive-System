
<?php $showOrganizationForm = ($_GET['mode'] ?? '') === 'form'; ?>
<?php if ($showOrganizationForm): ?>
<main class="content-page organization-register-page">
	<div class="organization-register-card">
		<form class="organization-register-form">
			<header class="organization-form-heading">
				<h1>Register Your Organization</h1>
				<p>Bring your organization to HelpHive and connect with volunteers who care about your cause.</p>
			</header>

			<section class="organization-form-section" aria-labelledby="organization-details-title">
				<h2 id="organization-details-title">Organization Information</h2>
				<p class="organization-section-description">Tell us about your organization and the work you do.</p>

				<label class="organization-field-label" for="organization-logo">Organization Logo</label>
				<label class="organization-upload" for="organization-logo">
					<img src="frontend/assets/images/image.png" alt="">
					<span>Upload an Opportunity Image</span>
					<small>Choose an image from your device<br>JPG, PNG · Recommended: landscape image</small>
					<input class="organization-upload-input" id="organization-logo" name="organization_image" type="file" accept="image/jpeg,image/png">
				</label>

				<label class="organization-field">Organization Name *
					<input name="organization_name" placeholder="e.g. Green Future Initiative" required>
				</label>

				<fieldset class="organization-choice-group organization-type-group" aria-required="true">
					<legend>Organization Type *</legend>
					<label><input type="radio" name="organization_type" value="nonprofit" required> Nonprofit Organization</label>
					<label><input type="radio" name="organization_type" value="community-group"> Community Group</label>
					<label><input type="radio" name="organization_type" value="school"> School / Educational Institution</label>
					<label><input type="radio" name="organization_type" value="government"> Government Organization</label>
					<label><input type="radio" name="organization_type" value="other"> Other</label>
				</fieldset>

				<label class="organization-field">About Your Organization *
					<textarea name="description" rows="4" placeholder="Describe your mission and how your organization helps the community." required></textarea>
				</label>

				<fieldset class="organization-choice-group organization-cause-group" aria-required="true">
					<legend>Cause Area *</legend>
					<label><input type="checkbox" name="causes[]" value="environment"> Environment</label>
					<label><input type="checkbox" name="causes[]" value="education"> Education</label>
					<label><input type="checkbox" name="causes[]" value="community"> Community Support</label>
					<label><input type="checkbox" name="causes[]" value="animal-welfare"> Animal Welfare</label>
				</fieldset>
			</section>

			<section class="organization-form-section" aria-labelledby="organization-location-title">
				<h2 id="organization-location-title">Location and Contact</h2>
				<p class="organization-section-description">Help volunteers learn where you're based and how to reach you.</p>

				<label class="organization-field">City / Province *
					<input name="city_province" autocomplete="address-level2" placeholder="e.g. Cebu City, Cebu" required>
				</label>
				<label class="organization-field">Street Address
					<input name="street_address" autocomplete="street-address" placeholder="Street, building, or office address (optional)">
				</label>
				<label class="organization-field">Organization Email *
					<input name="email" type="email" autocomplete="email" placeholder="contact@organization.org" required>
				</label>
				<label class="organization-field">Contact Number
					<input name="contact_number" type="tel" autocomplete="tel" placeholder="e.g. 09XX XXX XXXX">
				</label>
				<label class="organization-field">Website or Social Media Page
					<input name="website" type="url" placeholder="https://... (optional)">
				</label>
			</section>

			<section class="organization-form-section organization-representative-section" aria-labelledby="organization-representative-title">
				<h2 id="organization-representative-title">Organization Representative</h2>
				<p class="organization-section-description">Who will manage your organization's HelpHive account?</p>

				<label class="organization-field">Contact Person's Full Name *
					<input name="representative_name" autocomplete="name" placeholder="Enter full name" required>
				</label>
				<label class="organization-field">Position / Role *
					<input name="representative_role" placeholder="e.g. Volunteer Coordinator" required>
				</label>
			</section>

			<fieldset class="organization-submit-field" disabled>
				<button class="primary-link" type="submit">Submit Organization Registration</button>
			</fieldset>
			<p class="organization-form-status" role="status">Submission is unavailable until an organization registration handler is configured. New organizations are not automatically verified.</p>
			<p class="organization-form-legal">By submitting, you agree to HelpHive’s <a href="index.php?page=terms">Terms of Use</a> and acknowledge its <a href="index.php?page=privacy">Privacy Policy</a>.</p>
		</form>
	</div>
</main>
<?php else: ?>
<main class="organization-landing-page">
	<section class="organization-landing-hero">
		<div class="organization-hero-wrap">
			<article class="organization-hero-card">
				<img class="organization-hero-image" src="frontend/assets/images/Rectangle.png" alt="Illustration of community members supporting one another">
				<div class="organization-hero-copy">
					<h1>Bring your cause to the Hive.</h1>
					<p>Connect with passionate volunteers and turn your organization's mission into meaningful community action.</p>
					<a class="organization-outline-link" href="index.php?page=organization-register&amp;mode=form">Register your organization <span class="point-arrow" aria-hidden="true"></span></a>
				</div>
			</article>
		</div>
	</section>

	<section class="organization-benefits content-width" aria-labelledby="organization-benefits-title">
		<h2 id="organization-benefits-title">Why Join HelpHive?</h2>
		<div class="organization-benefit-grid">
			<article>
				<span class="organization-benefit-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><circle cx="19" cy="16" r="8" /><path d="M5 41c0-9 5-15 14-15 5 0 8 2 11 5" /><circle cx="34" cy="33" r="8" /><path d="m40 39 5 5" /></svg></span>
				<h3>Find Volunteers</h3>
				<p>Connect with people who care about your cause.</p>
			</article>
			<article>
				<span class="organization-benefit-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><rect x="6" y="13" width="36" height="27" rx="4" /><path d="m8 17 16 12 16-12M17 13V8h14v5" /></svg></span>
				<h3>Post Opportunities</h3>
				<p>Share activities and welcome new volunteers.</p>
			</article>
			<article>
				<span class="organization-benefit-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M7 40V24h9v16M20 40V13h9v27M33 40V6h9v34M4 42h41" /></svg></span>
				<h3>Track Impact</h3>
				<p>Manage participation and verified volunteer hours.</p>
			</article>
		</div>
	</section>

	<section class="organization-steps">
		<div class="content-width">
			<h2>Get Started in 3 Simple Steps</h2>
			<ol>
				<li><span>1</span><div><h3>Create an Account</h3><p>Sign up or log in to get started.</p></div></li>
				<li><span>2</span><div><h3>Register Your Organization</h3><p>Submit your organization's information for review.</p></div></li>
				<li><span>3</span><div><h3>Start Making an Impact</h3><p>Once approved, publish opportunities and manage volunteer participation.</p></div></li>
			</ol>
		</div>
	</section>

	<section class="organization-landing-cta">
		<div>
			<h2>Your Community Needs You.</h2>
			<p>Join HelpHive and bring more helping hands to your mission.</p>
			<a href="index.php?page=organization-register&amp;mode=form">Register your Organization</a>
		</div>
	</section>
</main>
<?php endif; ?>
