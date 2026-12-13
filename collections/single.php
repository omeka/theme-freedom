<?php
/**
 * Collection Single template part.
 */

$isGrid = $isGrid ?? false;
$headingLevel = $headingLevel ?? 2;
$excludeTag = $excludeTag ?? '';
$primary = $primary ?? false;
$title = metadata($collection, 'display_title');
$collectionImage = record_image($collection, 'fullsize');
$description = metadata($collection, array('Dublin Core', 'Description'));
$contributor = $collection->hasContributor() ? metadata($collection, array('Dublin Core', 'Contributor'), array('all' => true, 'delimiter' => ', ')) : '';
$truncateDesc = get_theme_option('truncate_body_property') ?? 'ellipsis';
$decoration = get_theme_option('image_decoration');
$decorationClass = '';
$style = '';

if ($decoration) {
    $decorationClass = $isGrid ? 'decoration' : 'decoration decoration--thumbnail';
}

if ($primary) {
    $style = 'background-image: url(' . record_image_url($collection, 'fullsize') . ');';
    $truncateDesc = 'full';
}
?>

<li class="collection resource <?php echo ($isGrid) ? '' : 'media-object'; ?>" style="<?php echo $style; ?>">
    <!-- Thumbnail and title -->
    <?php
    $linkContent = ($collectionImage) ? '<div class="resource__thumbnail ' . $decorationClass . '">' . $collectionImage . '</div>' : '';
    $linkContent .= '<h' . $headingLevel . ' class="resource__heading">' . $title . '</h' . $headingLevel . '>';
    echo link_to($collection, 'show', $linkContent, array('class' => 'resource__link'));
    ?>

    <!-- Content -->
    <div class="resource__content">
        <?php echo freedom_record_tags($collection, '', $excludeTag); ?>
        <!-- Metadata -->
        <div class="resource__meta <?php echo ($isGrid) ? '' : 'media-object-section'; ?>">
            <?php if ($description) : ?>
                <p class="description <?php echo $truncateDesc; ?>"><?php echo $description; ?></p>
            <?php endif; ?>

            <?php if ($contributor) : ?>
                <p class="contributor"><strong><?php echo __('Contributors'); ?>: </strong><?php echo $contributor; ?></p>
            <?php endif; ?>

            <?php echo link_to_items_browse(__('View the items in %s', metadata($collection, 'rich_title', array('no_escape' => true))), array('collection' => metadata($collection, 'id')), array('class' => 'view-items-link')); ?>

            <?php fire_plugin_hook('public_collections_browse_each', array('view' => $this, 'collection' => $collection)); ?>
        </div>
    </div>
</li>
