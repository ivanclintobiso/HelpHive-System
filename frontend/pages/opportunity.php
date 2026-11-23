<?php
$opportunityDetails = [
	'coastal-cleanup' => [
		'title' => 'Coastal Cleanup Drive', 'organization' => 'Blue Shores Initiative', 'cause' => 'Environment & Nature', 'cause_class' => 'environment',
		'type' => 'In person', 'location' => 'North Shore', 'date' => 'Saturday, December 5, 2026', 'time' => '9:00 AM - 12:00 PM',
		'duration' => '3 hours', 'volunteers' => '20 volunteers', 'skills' => 'Outdoor activity, teamwork', 'image' => 'coastal_cleanup.png',
		'description' => 'Help clean the shoreline and protect marine ecosystems through a community coastal cleanup.',
		'about' => 'Join neighbors for a hands-on morning caring for the coastline. The organizing team will provide cleanup supplies and a short safety briefing before the activity begins.',
		'tasks' => ['Collect litter along the marked shoreline route.', 'Sort collected materials for proper disposal.', 'Follow the site safety guidance from the organizing team.'],
	],
	'animal-shelter-assistant' => [
		'title' => 'Animal Shelter Assistant', 'organization' => 'Paws & Care Foundation', 'cause' => 'Animal Welfare', 'cause_class' => 'animal-welfare',
		'type' => 'In person', 'location' => 'Central Animal Shelter', 'date' => 'Tuesday, November 24, 2026', 'time' => '10:00 AM - 1:00 PM',
		'duration' => '3 hours', 'volunteers' => '8 volunteers', 'skills' => 'Animal care, cleaning, teamwork', 'image' => 'animal_shelter.png',
		'description' => 'Help care for rescued animals by preparing food, cleaning their spaces, and spending time with them.',
		'about' => 'Support the shelter team with daily care tasks in a calm, supervised environment. Volunteers will receive an orientation before working with animals.',
		'tasks' => ['Prepare food and refresh water stations.', 'Help tidy animal spaces with staff guidance.', 'Offer calm company to animals ready for interaction.'],
	],
	'community-care-companion' => [
		'title' => 'Community Care Companion', 'organization' => 'Kind Hearts Community', 'cause' => 'Community Support', 'cause_class' => 'community',
		'type' => 'In person', 'location' => 'Midtown Community Center', 'date' => 'Saturday, November 28, 2026', 'time' => '1:00 PM - 4:00 PM',
		'duration' => '3 hours', 'volunteers' => '10 volunteers', 'skills' => 'Conversation, listening, outreach', 'image' => 'community_care.png',
		'description' => 'Support older adults through friendly conversations, simple activities, and community outreach.',
		'about' => 'Spend an afternoon helping create a welcoming space for older adults at the community center. Activities are coordinated by the organization team.',
		'tasks' => ['Welcome attendees and help set up activities.', 'Join small-group conversations and games.', 'Share any support requests with the organization coordinator.'],
	],
	'weekend-reading-buddies' => [
		'title' => 'Weekend Reading Buddies', 'organization' => 'Bright Futures Foundation', 'cause' => 'Education & Youth', 'cause_class' => 'education',
		'type' => 'In person', 'location' => 'Westside Library', 'date' => 'Saturday, December 12, 2026', 'time' => '10:00 AM - 12:00 PM',
		'duration' => '2 hours', 'volunteers' => '12 volunteers', 'skills' => 'Reading, tutoring, working with children', 'image' => 'weekend_reading.png',
		'description' => 'Help children build reading confidence through storytelling and reading sessions.',
		'about' => 'Pair with a young reader for a supportive reading session. The foundation team will provide books and an orientation for volunteers.',
		'tasks' => ['Read together using age-appropriate books.', 'Encourage children as they practice reading aloud.', 'Return materials and share session notes with the coordinator.'],
	],
	'environmental-awareness-creator' => [
		'title' => 'Environmental Awareness Creator', 'organization' => 'Green Earth Network', 'cause' => 'Environment & Nature', 'cause_class' => 'environment',
		'type' => 'Remote', 'location' => 'Remote', 'date' => 'Tuesday, December 15, 2026', 'time' => 'Flexible schedule',
		'duration' => 'Ongoing', 'volunteers' => '5 volunteers', 'skills' => 'Writing, design, social media', 'image' => 'environmental_awareness.png',
		'description' => 'Create digital awareness content about recycling, pollution, and environmental protection.',
		'about' => 'Collaborate remotely with the Green Earth Network team to prepare accessible educational content for community channels.',
		'tasks' => ['Draft clear, accurate environmental awareness content.', 'Coordinate with the organization on review and publication.', 'Use approved assets and accessibility guidance.'],
	],
];

$opportunityId = $_GET['id'] ?? '';
$opportunity = is_string($opportunityId) ? ($opportunityDetails[$opportunityId] ?? null) : null;
if (!$opportunity) {
	http_response_code(404);
}
?>
<main class="content-page opportunity-page">
	<?php if ($opportunity): ?>
		<section class="search-toolbar-area" aria-label="Search and filter opportunities">
			<form class="search-controls" id="opportunity-search-form">
				<div class="opportunity-searchbar">
					<label class="search-field keyword-field" for="search-term">
						<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.6" /><path d="m16 16 4.4 4.4" /></svg>
						<input id="search-term" name="keyword" type="search" placeholder="Search by keyword, skill, or interest">
					</label>
					<label class="search-field location-field" for="search-location">
						<img src="frontend/assets/images/adress.png" alt="">
						<input id="search-location" name="location" type="search" placeholder="Cebu, Philippines">
					</label>
					<label class="search-field distance-field" for="search-distance">
						<img src="frontend/assets/images/distance.png" alt="">
						<select id="search-distance" name="distance" aria-label="Maximum distance">
							<option value="">Distance</option>
							<option value="5">Within 5 km</option>
							<option value="10">Within 10 km</option>
							<option value="25">Within 25 km</option>
							<option value="50">Within 50 km</option>
						</select>
						<img class="select-chevron" src="frontend/assets/images/arrow.png" alt="">
					</label>
					<button class="primary-link" type="submit">Search</button>
				</div>

				<div class="filter-bar" aria-label="Opportunity filters">
					<span class="filter-bar-label"><img src="frontend/assets/images/filter.png" alt="">Filters</span>
					<details class="filter-chip">
						<summary><img class="filter-icon" src="frontend/assets/images/locationType.png" alt="">Location Type<img class="filter-chevron" src="frontend/assets/images/arrow.png" alt=""></summary>
					</details>
					<details class="filter-chip">
						<summary><img class="filter-icon" src="frontend/assets/images/areas.png" alt="">Cause Areas<img class="filter-chevron" src="frontend/assets/images/arrow.png" alt=""></summary>
					</details>
					<details class="filter-chip">
						<summary><img class="filter-icon" src="frontend/assets/images/perPerson.png" alt="">Good For<img class="filter-chevron" src="frontend/assets/images/arrow.png" alt=""></summary>
					</details>
					<details class="filter-chip">
						<summary><img class="filter-icon" src="frontend/assets/images/duration.png" alt="">Duration<img class="filter-chevron" src="frontend/assets/images/arrow.png" alt=""></summary>
					</details>
					<details class="filter-chip date-filter-chip">
						<summary><img class="filter-icon" src="frontend/assets/images/date.png" alt="">Date<img class="filter-chevron" src="frontend/assets/images/arrow.png" alt=""></summary>
					</details>
					<details class="filter-chip">
						<summary><img class="filter-icon" src="frontend/assets/images/skills.png" alt="">Skills<img class="filter-chevron" src="frontend/assets/images/arrow.png" alt=""></summary>
					</details>
					<button class="filter-clear" type="reset" aria-label="Clear all filters" title="Clear all filters">&times;</button>
				</div>
			</form>
		</section>

		<div class="content-width opportunity-detail-shell">
			<div class="back-to-bar">
				<a class="opportunity-back-link" href="index.php?page=search">
					<img class="back-arrow" src="frontend/assets/images/arrow.png" alt="">
					<span>Back to opportunities</span>
				</a>
				<span class="detail-heading-badge">OPPORTUNITY DETAILS</span>
			</div>

			<section class="opportunity-detail-hero">
				<div class="opportunity-image-wrap">
					<img src="frontend/assets/images/<?php echo htmlspecialchars($opportunity['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
				</div>
				<div class="opportunity-details-panel">
					<div class="opportunity-card-heading">
						<div>
							<h1><?php echo htmlspecialchars($opportunity['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
							<p class="detail-organization"><?php echo htmlspecialchars($opportunity['organization'], ENT_QUOTES, 'UTF-8'); ?></p>
						</div>
						<button class="bookmark-button" type="button" data-bookmark-toggle data-opportunity-id="<?php echo htmlspecialchars($opportunityId, ENT_QUOTES, 'UTF-8'); ?>" data-opportunity-title="<?php echo htmlspecialchars($opportunity['title'], ENT_QUOTES, 'UTF-8'); ?>" aria-pressed="false" aria-label="Save <?php echo htmlspecialchars($opportunity['title'], ENT_QUOTES, 'UTF-8'); ?>" title="Save on this browser">
							<img src="frontend/assets/images/Bookmark.png" alt="">
							<svg class="bookmark-icon-active" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3.75h10A1.75 1.75 0 0 1 18.75 5.5V21L12 16.75 5.25 21V5.5A1.75 1.75 0 0 1 7 3.75Z" /></svg>
						</button>
					</div>
					<span class="cause-badge cause-<?php echo htmlspecialchars($opportunity['cause_class'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($opportunity['cause'], ENT_QUOTES, 'UTF-8'); ?></span>
					<div class="opportunity-divider"></div>
					<p class="detail-description"><?php echo htmlspecialchars($opportunity['description'], ENT_QUOTES, 'UTF-8'); ?></p>
					<div class="opportunity-meta">
						<span class="meta-chip meta-onsite"><i aria-hidden="true"></i><?php echo htmlspecialchars($opportunity['type'], ENT_QUOTES, 'UTF-8'); ?></span>
						<span class="meta-chip"><i class="meta-location" aria-hidden="true"></i><?php echo htmlspecialchars($opportunity['location'], ENT_QUOTES, 'UTF-8'); ?></span>
						<span class="meta-chip"><i class="meta-calendar" aria-hidden="true"></i><?php echo htmlspecialchars($opportunity['date'] . ' · ' . $opportunity['time'], ENT_QUOTES, 'UTF-8'); ?></span>
						<span class="meta-chip"><i class="meta-people" aria-hidden="true"></i><?php echo htmlspecialchars($opportunity['volunteers'], ENT_QUOTES, 'UTF-8'); ?></span>
						<span class="meta-chip"><i class="meta-duration" aria-hidden="true"></i><?php echo htmlspecialchars($opportunity['duration'], ENT_QUOTES, 'UTF-8'); ?></span>
					</div>
				</div>
			</section>

			<div class="detail-content-card">
			<section class="detail-summary-panel">
				<div class="info-item">
					<div class="info-icon"><img src="frontend/assets/images/date.png" alt=""></div>
					<div class="info-copy"><span class="info-label">Time</span><strong><?php echo htmlspecialchars($opportunity['date'] . ' · ' . $opportunity['time'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
				</div>
				<div class="info-item">
					<div class="info-icon"><img src="frontend/assets/images/duration.png" alt=""></div>
					<div class="info-copy"><span class="info-label">Duration</span><strong><?php echo htmlspecialchars($opportunity['duration'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
				</div>
				<div class="info-item">
					<div class="info-icon"><img src="frontend/assets/images/skills.png" alt=""></div>
					<div class="info-copy"><span class="info-label">Skills needed</span><strong>None</strong></div>
				</div>
				<div class="info-item">
					<div class="info-icon"><img src="frontend/assets/images/perPerson.png" alt=""></div>
					<div class="info-copy"><span class="info-label">Suitable for</span><strong>Groups</strong></div>
				</div>
			</section>

			<section class="detail-info-block">
				<h2>About this opportunity</h2>
				<p><?php echo htmlspecialchars($opportunity['about'], ENT_QUOTES, 'UTF-8'); ?></p>
				<h3>What you'll do</h3>
				<ul>
					<?php foreach ($opportunity['tasks'] as $task): ?>
						<li><?php echo htmlspecialchars($task, ENT_QUOTES, 'UTF-8'); ?></li>
					<?php endforeach; ?>
				</ul>
				<a class="register-now-button" href="#login-modal">Register Now</a>
			</section>

			<div class="after-activity-box">
				<div class="after-activity-inner">
					<div class="after-activity-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="4.5" width="14" height="17" rx="2" /><path d="M9 4.5V3h6v1.5M8 10h8M8 14h8M8 18h5" /></svg></div>
					<div class="after-activity-copy">
						<strong>After the activity</strong>
						<p>Your attendance and volunteer hours will be reviewed by the organization before they appear as verified hours in your HelpHive account.</p>
					</div>
				</div>
			</div>
			</div>
		</div>
	<?php else: ?>
		<div class="content-width opportunity-missing">
			<h1>Opportunity not found</h1>
			<p>This sample listing is unavailable. Browse current examples instead.</p>
			<a class="primary-link" href="index.php?page=search">Back to Opportunities</a>
		</div>
	<?php endif; ?>
</main>
<script src="frontend/assets/js/bookmark-toggle.js" defer></script>