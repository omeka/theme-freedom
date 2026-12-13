<?php
/**
 * Item Single template part.
 */

$isGrid = $isGrid ?? false;
$headingLevel = $headingLevel ?? 2;
$excludeTag = $excludeTag ?? '';
$primary = $primary ?? false;
$primaryMedia = item_image('fullsize', [], 0, $item);
$title = metadata($item, 'rich_title', array('no_escape' => true));
$description = metadata($item, array('Dublin Core', 'Description'));
$truncateDesc = get_theme_option('truncate_body_property') ?? 'ellipsis';
$decoration = get_theme_option('image_decoration');
$decorationClass = '';
$style = '';

if ($decoration) {
    $decorationClass = $isGrid ? 'decoration' : 'decoration decoration--thumbnail';
}

if ($primary) {
    $style = 'background-image: url(' . record_image_url($item, 'fullsize') . ');';
    $truncateDesc = 'full';
}
?>

<li class="item resource <?php echo ($isGrid) ? '' : 'media-object'; ?>" style="<?php echo $style; ?>">
    <!-- Thumbnail and title -->
    <?php
    $linkContent = ($primaryMedia) ? '<div class="resource__thumbnail ' . $decorationClass . '">' . $primaryMedia . '</div>' : '';
    $linkContent .= '<h' . $headingLevel . ' class="resource__heading">' . $title . '</h' . $headingLevel . '>';
    echo link_to($item, 'show', $linkContent, array('class' => 'resource__link'));
    ?>

    <!-- Content -->
    <div class="resource__content">
        <?php echo freedom_record_tags($item, '', $excludeTag); ?>
        <?php if ($description) : ?>
            <!-- Metadata -->
            <div class="resource__meta <?php echo ($isGrid) ? '' : 'media-object-section'; ?>">
                <div class="description <?php echo $truncateDesc; ?>"><?php echo $description; ?></div>
            </div>
        <?php endif; ?>
    </div>
</li>
