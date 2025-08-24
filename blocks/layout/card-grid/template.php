<?php
/**
 * Card Grid Block Template
 *
 * @param array $block The block settings and attributes.
 * @param string $content The block inner HTML (empty).
 * @param bool $is_preview True during backend preview render.
 * @param int $post_id The post ID the block is rendering content against.
 */

$block_id = $block['id'] ?? '';
$class_name = 'card-grid';

if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

if ( ! empty( $block['align'] ) ) {
    $class_name .= ' align' . $block['align'];
}
?>

<div id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( $class_name ); ?>">
    <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
        <div class="card-item">
            <h3 class="card-title">Card <?php echo $i; ?></h3>
            <p class="card-description">This is a sample card in the grid layout. Each card can contain different content and will automatically adjust to the grid.</p>
        </div>
    <?php endfor; ?>
</div>