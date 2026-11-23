
<?php
$causeOptions = [
	'environment' => 'Environment & Nature',
	'education' => 'Education & Youth',
	'community' => 'Community Support',
	'animal-welfare' => 'Animal Welfare',
];
$selectedCause = $_GET['cause'] ?? '';
if (!is_string($selectedCause) || !isset($causeOptions[$selectedCause])) {
	$selectedCause = '';
}

// Checkbox filter groups. The array keys are the values the JS compares against
// each card's data attributes, so keep them in sync with the $opportunities data.
$filterGroups = [
	'location_type' => [
		'label' => 'Location Type',
		'icon' => 'locationType.png',
		'options' => ['in-person' => 'On-site', 'remote' => 'Remote'],
	],
	'cause' => [
		'label' => 'Cause Areas',
		'icon' => 'areas.png',
		'options' => $causeOptions,
	],
	'good_for' => [
		'label' => 'Good For',
		'icon' => 'perPerson.png',
		'options' => ['individuals' => 'Individuals', 'groups' => 'Groups'],
	],
	'duration' => [
		'label' => 'Duration',
		'icon' => 'duration.png',
		'options' => ['short' => 'One day', 'ongoing' => 'Ongoing'],
	],
	'skill' => [
		'label' => 'Skills',
		'icon' => 'skills.png',
		'options' => [
			'teamwork' => 'Teamwork',
			'cleanup' => 'Cleanup',
			'reading' => 'Reading',
			'tutoring' => 'Tutoring',
			'writing' => 'Writing',
		],
	],
];

$renderFilterChip = function (string $name, array $group, array $selected = []): void {
	$esc = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	?>
			<details class="filter-chip" data-filter-chip>
				<summary><img class="filter-icon" src="frontend/assets/images/<?php echo $esc($group['icon']); ?>" alt=""><?php echo $esc($group['label']); ?><img class="filter-chevron" src="frontend/assets/images/arrow.png" alt=""></summary>
				<div class="filter-popover" role="group" aria-label="<?php echo $esc($group['label']); ?>">
					<?php foreach ($group['options'] as $value => $label): ?>
						<label class="filter-option">
							<input type="checkbox" name="<?php echo $esc($name); ?>" value="<?php echo $esc($value); ?>"<?php echo in_array((string) $value, $selected, true) ? ' checked' : ''; ?>>
							<span class="filter-checkbox" aria-hidden="true"></span>
							<span><?php echo $esc($label); ?></span>
						</label>
					<?php endforeach; ?>
					<div class="filter-actions">
						<button type="button" data-filter-reset>Reset</button>
						<button type="button" data-filter-select-all>Select All</button>
					</div>
				</div>
			</details>
	<?php
};

$opportunities = [
	[
		'id' => 'coastal-cleanup', 'title' => 'Coastal Cleanup Drive', 'organization' => 'Blue Shores Initiative',
		'cause' => 'environment', 'cause_label' => $causeOptions['environment'], 'type' => 'in-person', 'type_label' => 'In person',
		'location' => 'Lapu-Lapu City', 'date' => '2026-12-05', 'date_label' => 'Sat, Dec 5, 2026', 'time' => '9:00 AM - 12:00 PM',
		'duration' => 'short', 'duration_label' => '3 hours', 'skills' => 'outdoors cleanup teamwork', 'good_for' => 'individuals groups',
		'good_for_label' => 'Good for groups', 'distance' => 8,
		'image' => 'frontend/assets/images/coastal_cleanup.png',
		'description' => 'Help clean the shoreline and protect marine ecosystems through a community coastal cleanup.',
	],
	[
		'id' => 'animal-shelter-assistant', 'title' => 'Animal Shelter Assistant', 'organization' => 'Paws & Care Foundation',
		'cause' => 'animal-welfare', 'cause_label' => $causeOptions['animal-welfare'], 'type' => 'in-person', 'type_label' => 'In person',
		'location' => 'Cebu City', 'date' => '2026-11-24', 'date_label' => 'Tue, Nov 24, 2026', 'time' => '10:00 AM - 1:00 PM',
		'duration' => 'short', 'duration_label' => '3 hours', 'skills' => 'animal-care cleaning teamwork', 'good_for' => 'individuals',
		'good_for_label' => 'Good for individuals', 'distance' => 5,
		'image' => 'frontend/assets/images/animal_shelter.png',
		'description' => 'Help care for rescued animals by preparing food, cleaning their spaces, and spending time with them.',
	],
	[
		'id' => 'community-care-companion', 'title' => 'Community Care Companion', 'organization' => 'Kind Hearts Community',
		'cause' => 'community', 'cause_label' => $causeOptions['community'], 'type' => 'in-person', 'type_label' => 'In person',
		'location' => 'Midtown Community Center', 'date' => '2026-11-28', 'date_label' => 'Sat, Nov 28, 2026', 'time' => '1:00 PM - 4:00 PM',
		'duration' => 'short', 'duration_label' => '3 hours', 'skills' => 'conversation listening outreach', 'good_for' => 'individuals groups',
		'good_for_label' => 'Good for individuals', 'distance' => 3,
		'image' => 'frontend/assets/images/community_care.png',
		'description' => 'Support older adults through friendly conversations, simple activities, and community outreach.',
	],
	[
		'id' => 'weekend-reading-buddies', 'title' => 'Weekend Reading Buddies', 'organization' => 'Bright Futures Foundation',
		'cause' => 'education', 'cause_label' => $causeOptions['education'], 'type' => 'in-person', 'type_label' => 'In person',
		'location' => 'Westside Library', 'date' => '2026-12-12', 'date_label' => 'Sat, Dec 12, 2026', 'time' => '10:00 AM - 12:00 PM',
		'duration' => 'short', 'duration_label' => '2 hours', 'skills' => 'reading tutoring children', 'good_for' => 'individuals groups',
		'good_for_label' => 'Good for groups', 'distance' => 6,
		'image' => 'frontend/assets/images/weekend_reading.png',
		'description' => 'Help children build reading confidence through storytelling and reading sessions.',
	],
	[
		'id' => 'environmental-awareness-creator', 'title' => 'Environmental Awareness Creator', 'organization' => 'Green Earth Network',
		'cause' => 'environment', 'cause_label' => $causeOptions['environment'], 'type' => 'remote', 'type_label' => 'Remote',
		'location' => 'Remote', 'date' => '2026-12-15', 'date_label' => 'Tue, Dec 15, 2026', 'time' => 'Flexible schedule',
		'duration' => 'ongoing', 'duration_label' => 'Ongoing', 'skills' => 'writing design social-media', 'good_for' => 'individuals',
		'good_for_label' => 'Good for individuals', 'distance' => 0,
		'image' => 'frontend/assets/images/environmental_awareness.png',
		'description' => 'Create digital awareness content about recycling, pollution, and environmental protection.',
	],
];
?>
<main class="content-page search-page">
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
				<button class="field-clear" type="button" data-clear-location aria-label="Clear location" hidden>
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
				</button>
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
			<?php $renderFilterChip('location_type', $filterGroups['location_type']); ?>
			<?php $renderFilterChip('cause', $filterGroups['cause'], $selectedCause !== '' ? [$selectedCause] : []); ?>
			<?php $renderFilterChip('good_for', $filterGroups['good_for']); ?>
			<?php $renderFilterChip('duration', $filterGroups['duration']); ?>
			<details class="filter-chip date-filter-chip" data-filter-chip>
				<summary><img class="filter-icon" src="frontend/assets/images/date.png" alt="">Date<img class="filter-chevron" src="frontend/assets/images/arrow.png" alt=""></summary>
				<div class="filter-popover date-filter-fields"><label>From<input name="date_from" type="date"></label><label>To<input name="date_to" type="date"></label></div>
			</details>
			<?php $renderFilterChip('skill', $filterGroups['skill']); ?>
			<button class="filter-clear" type="reset" aria-label="Clear all filters" title="Clear all filters">&times;</button>
		</div>
		</form>
	</section>

	<section class="search-results content-width" aria-label="Volunteer opportunities">
		<div class="results-heading">
			<p class="result-count"><span data-result-count><?php echo count($opportunities); ?></span>&nbsp;Opportunities</p>
		</div>
		<div class="opportunity-list" data-opportunity-list>
			<?php foreach ($opportunities as $opportunity): ?>
				<article class="opportunity-card" data-opportunity-card
					data-title="<?php echo htmlspecialchars(strtolower($opportunity['title'] . ' ' . $opportunity['organization'] . ' ' . $opportunity['description']), ENT_QUOTES, 'UTF-8'); ?>"
					data-location="<?php echo htmlspecialchars(strtolower($opportunity['location']), ENT_QUOTES, 'UTF-8'); ?>"
					data-location-type="<?php echo htmlspecialchars($opportunity['type'], ENT_QUOTES, 'UTF-8'); ?>"
					data-cause="<?php echo htmlspecialchars($opportunity['cause'], ENT_QUOTES, 'UTF-8'); ?>"
					data-good-for="<?php echo htmlspecialchars($opportunity['good_for'], ENT_QUOTES, 'UTF-8'); ?>"
					data-duration="<?php echo htmlspecialchars($opportunity['duration'], ENT_QUOTES, 'UTF-8'); ?>"
					data-date="<?php echo htmlspecialchars($opportunity['date'], ENT_QUOTES, 'UTF-8'); ?>"
					data-distance="<?php echo (int) $opportunity['distance']; ?>"
					data-skills="<?php echo htmlspecialchars($opportunity['skills'], ENT_QUOTES, 'UTF-8'); ?>">
					<a class="opportunity-image-link" href="index.php?page=opportunity&amp;id=<?php echo rawurlencode($opportunity['id']); ?>" tabindex="-1" aria-hidden="true">
						<img src="<?php echo htmlspecialchars($opportunity['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
					</a>
					<div class="opportunity-card-body">
						<div class="opportunity-card-heading">
							<div>
								<a class="opportunity-title-link" href="index.php?page=opportunity&amp;id=<?php echo rawurlencode($opportunity['id']); ?>"><h2><?php echo htmlspecialchars($opportunity['title'], ENT_QUOTES, 'UTF-8'); ?></h2></a>
								<p class="opportunity-organization"><?php echo htmlspecialchars($opportunity['organization'], ENT_QUOTES, 'UTF-8'); ?></p>
							</div>
							<button class="bookmark-button" type="button" data-bookmark-toggle data-opportunity-id="<?php echo htmlspecialchars($opportunity['id'], ENT_QUOTES, 'UTF-8'); ?>" data-opportunity-title="<?php echo htmlspecialchars($opportunity['title'], ENT_QUOTES, 'UTF-8'); ?>" aria-pressed="false" aria-label="Save <?php echo htmlspecialchars($opportunity['title'], ENT_QUOTES, 'UTF-8'); ?>" title="Save on this browser">
								<img src="frontend/assets/images/Bookmark.png" alt="">
								<svg class="bookmark-icon-active" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3.75h10A1.75 1.75 0 0 1 18.75 5.5V21L12 16.75 5.25 21V5.5A1.75 1.75 0 0 1 7 3.75Z" /></svg>
							</button>
						</div>
						<span class="cause-badge cause-<?php echo htmlspecialchars($opportunity['cause'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(str_replace(' & Youth', '', str_replace(' & Nature', '', $opportunity['cause_label'])), ENT_QUOTES, 'UTF-8'); ?></span>
						<div class="opportunity-divider"></div>
						<p class="opportunity-description"><?php echo htmlspecialchars($opportunity['description'], ENT_QUOTES, 'UTF-8'); ?></p>
						<div class="opportunity-meta">
							<span class="meta-chip meta-onsite"><i aria-hidden="true"></i><?php echo htmlspecialchars($opportunity['type'] === 'remote' ? 'Remote' : 'On-site', ENT_QUOTES, 'UTF-8'); ?></span>
							<span class="meta-chip"><i class="meta-location" aria-hidden="true"></i><?php echo htmlspecialchars($opportunity['location'], ENT_QUOTES, 'UTF-8'); ?></span>
							<span class="meta-chip"><i class="meta-calendar" aria-hidden="true"></i><?php echo htmlspecialchars($opportunity['date_label'] . ' · ' . $opportunity['time'], ENT_QUOTES, 'UTF-8'); ?></span>
							<span class="meta-chip"><i class="meta-people" aria-hidden="true"></i><?php echo htmlspecialchars($opportunity['good_for_label'], ENT_QUOTES, 'UTF-8'); ?></span>
							<span class="meta-chip"><i class="meta-duration" aria-hidden="true"></i><?php echo htmlspecialchars($opportunity['duration_label'], ENT_QUOTES, 'UTF-8'); ?></span>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="search-empty-state" data-empty-state hidden>No opportunities match these filters. Try broadening your search.</p>
		<nav class="search-pagination" data-pagination aria-label="Opportunity result pages" hidden>
			<button class="pagination-arrow pagination-previous" type="button" data-page-previous aria-label="Previous page" disabled><img src="frontend/assets/images/arrow.png" alt=""></button>
			<div class="search-pagination-pages" data-page-buttons></div>
			<button class="pagination-arrow pagination-next" type="button" data-page-next aria-label="Next page" disabled><img src="frontend/assets/images/arrow.png" alt=""></button>
		</nav>
	</section>
</main>
<script src="frontend/assets/js/search-filter.js" defer></script>
<script src="frontend/assets/js/bookmark-toggle.js" defer></script>
