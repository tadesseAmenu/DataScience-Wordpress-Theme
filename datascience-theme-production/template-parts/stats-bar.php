<?php
/**
 * Stats Bar Template Part
 * @package DataScience
 */

$stats = [
    [
        'icon'   => 'award',
        'number' => ds_option( 'stat_1_number', '5+' ),
        'label'  => ds_option( 'stat_1_label', 'Years in Business' ),
    ],
    [
        'icon'   => 'code',
        'number' => ds_option( 'stat_2_number', '15+' ),
        'label'  => ds_option( 'stat_2_label', 'Software Products Built' ),
    ],
    [
        'icon'   => 'box',
        'number' => ds_option( 'stat_3_number', '600+' ),
        'label'  => ds_option( 'stat_3_label', 'Devices Delivered' ),
    ],
    [
        'icon'   => 'users',
        'number' => ds_option( 'stat_4_number', '500+' ),
        'label'  => ds_option( 'stat_4_label', 'Clients Served' ),
    ],
];
?>

<section class="stats-bar" aria-label="Statistics">
    <div class="container">
        <div class="stats-grid">
            <?php foreach ( $stats as $stat ) : ?>
                <div class="stat-item animate-on-scroll">
                    <div class="stat-icon">
                        <?php echo ds_icon( $stat['icon'] ); ?>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $stat['number'] ) ); ?>">
                            <?php echo esc_html( $stat['number'] ); ?>
                        </div>
                        <div class="stat-label"><?php echo esc_html( $stat['label'] ); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
