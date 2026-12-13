<?php
/**
 * Timeline Single template part.
 */

$isGrid = $isGrid ?? false;
$headingLevel = $headingLevel ?? 2;
$title = metadata($timeline, 'title');
$description = metadata($timeline, 'description');
$featured = metadata($timeline, 'featured');
$truncateDesc = get_theme_option('truncate_body_property') ?? 'ellipsis';
?>

<li class="item resource <?php echo ($isGrid) ? '' : 'media-object'; ?>">
    <?php echo link_to($timeline, 'show', '<h' . $headingLevel . ' class="resource__heading">' . $title . '</h' . $headingLevel . '>', array('class' => 'resource__link')); ?>

    <?php if ($description) : ?>
        <div class="resource__content">
            <div class="resource__meta <?php echo ($isGrid) ? '' : 'media-object-section'; ?>">
                <div class="description <?php echo $truncateDesc; ?>"><?php echo $description; ?></div>
            </div>
        </div>
    <?php endif; ?>
</li>