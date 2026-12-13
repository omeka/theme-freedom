<?php
/**
 * Search result record - Single template part.
 */

$record = get_record_by_id($searchText['record_type'], $searchText['record_id']);
$recordType = $searchText['record_type'];
set_current_record($recordType, $record);

$isGrid = $isGrid ?? false;
$headingLevel = $headingLevel ?? 2;
$title = $searchText['title'] ? $searchText['title'] : '[Unknown]';
$recordImage = record_image($recordType, 'square_thumbnail');
$decoration = get_theme_option('image_decoration');
$decorationClass = '';

if ($decoration) {
    $decorationClass = $isGrid ? 'decoration' : 'decoration decoration--thumbnail';
}

$class = ['resource'];
$class[] = ($isGrid) ? '' : 'media-object';
$class[] = strtolower($filter->filter($recordType));
?>

<li class="<?php echo implode(' ', $class); ?>">
    <!-- Thumbnail and title -->
    <?php
    $linkContent = ($recordImage) ? '<div class="resource__thumbnail ' . $decorationClass . '">' . $recordImage . '</div>' : '';
    $linkContent .= '<h' . $headingLevel . ' class="resource__heading">' . $title . '</h' . $headingLevel . '>';
    echo link_to($record, 'show', $linkContent, array('class' => 'resource__link'));
    ?>

    <!-- Content -->
    <div class="resource__content">
        <?php echo freedom_record_tags($record); ?>
    </div>
</li>
