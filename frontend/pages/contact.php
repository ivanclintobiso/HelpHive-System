<main class="content-page contact-page">
	<section class="contact-stage">
		<div class="contact-form-panel">
			<div class="contact-form-heading">
				<h1 id="contact-form-title">Send us a message</h1>
				<p>Fill out the form below, and let us know how we can help.</p>
			</div>
			<form>
				<fieldset>
					<label for="contact-name">Full Name <span aria-hidden="true">*</span></label>
					<input id="contact-name" name="full_name" autocomplete="name" placeholder="Enter your full name" required>

					<label for="contact-email">Email Address <span aria-hidden="true">*</span></label>
					<input id="contact-email" name="email" type="email" autocomplete="email" placeholder="Enter your email address" required>

					<label for="contact-subject">Subject <span aria-hidden="true">*</span></label>
					<input id="contact-subject" name="subject" placeholder="What is your message about?" required>

					<label for="contact-message">Message <span aria-hidden="true">*</span></label>
					<textarea id="contact-message" name="message" rows="4" minlength="10" maxlength="1000" aria-describedby="contact-message-limits" placeholder="Write your message here..." required></textarea>
					<p class="contact-message-limits" id="contact-message-limits">Message must be 10 to 1,000 characters.</p>

					<button class="contact-submit" type="submit">Send Message</button>
				</fieldset>
			</form>
			<p class="contact-form-status" role="status">Your message is ready, but online sending is not connected yet.</p>
		</div>
	</section>
</main>
<script src="frontend/assets/js/contact-form.js" defer></script>
