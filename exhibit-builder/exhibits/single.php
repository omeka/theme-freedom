<?php
/**
 * Exhibit Single template part.
 */

$isGrid = $isGrid ?? false;
$headingLevel = $headingLevel ?? 2;
$excludeTag = $excludeTag ?? '';
$primary = $primary ?? false;
$exhibitTitle = metadata($exhibit, 'title');
$exhibitImage = record_image($exhibit, 'fullsize');
$description = metadata($exhibit, 'description', array('no_escape' => true));
$truncateDesc = get_theme_option('truncate_body_property') ?? 'ellipsis';
$decoration = get_theme_option('image_decoration');
$decorationClass = '';
$style = '';

if ($decoration) {
    $decorationClass = $isGrid ? 'decoration' : 'decoration decoration--thumbnail';
}

if ($primary) {
    $style = 'background-image: url(' . record_image_url($exhibit, 'fullsize') . ');';
    $truncateDesc = 'full';
}
?>

<li class="exhibit resource <?php echo ($isGrid) ? '' : 'media-object'; ?>" style="<?php echo $style; ?>">
    <!-- Thumbnail and title -->
    <?php
    $linkContent = ($exhibitImage) ? '<div class="resource__thumbnail ' . $decorationClass . '">' . $exhibitImage . '</div>' : '';
    $linkContent .= '<h' . $headingLevel . ' class="resource__heading">' . $exhibitTitle . '</h' . $headingLevel . '>';
    echo exhibit_builder_link_to_exhibit($exhibit, $linkContent, array('class' => 'resource__link'));
    ?>

    <!-- Content -->
    <div class="resource__content">
        <?php echo freedom_record_tags($exhibit, '', $excludeTag); ?>
        <?php if ($description) : ?>
            <!-- Metadata -->
            <div class="resource__meta <?php echo ($isGrid) ? '' : 'media-object-section'; ?>">
                <div class="description <?php echo $truncateDesc; ?>"><?php echo $description; ?></div>
            </div>
        <?php endif; ?>
    </div>
</li>
