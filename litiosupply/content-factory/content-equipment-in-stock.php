<?php
$selected_items = $args['equipment_items'] ?? [];
$selected_ids = [];

foreach (is_array($selected_items) ? $selected_items : [$selected_items] as $selected_item) {
    if ($selected_item instanceof WP_Post) {
        $selected_item = $selected_item->ID;
    }

    if (is_numeric($selected_item) && (int) $selected_item > 0) {
        $selected_ids[] = (int) $selected_item;
    }
}

$equipment_query_args = [
    'post_type'      => 'equipment',
    'post_status'    => 'publish',
    'has_password'   => false,
    'posts_per_page' => 4,
    'no_found_rows'  => true,
];

if ($selected_ids) {
    $equipment_query_args['post__in'] = array_values(array_unique($selected_ids));
    $equipment_query_args['orderby'] = 'post__in';
} else {
    $equipment_query_args['tag'] = 'v-nalichii';
    $equipment_query_args['orderby'] = 'rand';
}

$equipment_query = new WP_Query($equipment_query_args);

if (!$equipment_query->posts) {
    return;
}

$section_title = trim((string) ($args['title'] ?? ''));
$default_title = $selected_ids ? 'Оборудование' : 'В наличии';
?>

<section class="cars2 section-padding" trucks>
    <div class="container">
        <h2 class="text-center mb-4"><?php echo esc_html($section_title ?: $default_title); ?></h2>

        <div class="row">
            <?php foreach ($equipment_query->posts as $equipment) : ?>
                <?php
                $equipment_id = $equipment->ID;
                $in_stock = has_tag('v-nalichii', $equipment_id);
                $title = get_field('sharing_title', $equipment_id) ?: get_the_title($equipment_id);
                $link = get_permalink($equipment_id);
                $photos = get_field('equipment_photos', $equipment_id) ?: [];
                $photo = ($photos[0]['photo'] ?? '') ?: get_field('sharing_image', $equipment_id);
                $price = (int) get_field('equipment_price_byn', $equipment_id);
                $specs = get_field('equipment_tech_info', $equipment_id) ?: [];
                ?>
                <article class="col-lg-6 col-md-12 mb-30 cars-stock-item">
                    <div class="item">
                        <?php if ($photo) : ?>
                            <figure class="equipment-card-photo">
                                <a href="<?php echo esc_url($link); ?>" class="d-block h-100">
                                    <?php if ($in_stock) : ?>
                                        <span class="equipment-stock-label">В наличии</span>
                                    <?php endif; ?>
                                    <img src="<?php echo esc_url($photo); ?>"
                                         alt="<?php echo esc_attr($title); ?>"
                                         class="img-fluid" loading="lazy" decoding="async">
                                </a>
                            </figure>
                        <?php elseif ($in_stock) : ?>
                            <div class="mb-3">
                                <span class="equipment-stock-label position-static">В наличии</span>
                            </div>
                        <?php endif; ?>

                        <div class="content">
                            <div class="cont">
                                <div class="stock-price">
                                    <h3>
                                        <a class="equipment-card-title" href="<?php echo esc_url($link); ?>"><?php echo esc_html($title); ?></a>
                                    </h3>
                                    <?php if ($price > 0) : ?>
                                        <div class="price-wrap">
                                            <i class="equipment-price-amount"><?php echo esc_html(number_format($price, 0, ',', ' ')); ?> руб.</i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="basic-options-list" list>
                                    <?php foreach ($specs as $spec) : ?>
                                        <?php if (!empty($spec['show'])) : ?>
                                            <div class="basic-options-row">
                                                <div><?php echo wp_kses_post($spec['label']); ?></div>
                                                <i></i>
                                                <div><?php echo wp_kses_post($spec['value']); ?></div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>

                                <div class="book mt-30 d-block">
                                    <a href="<?php echo esc_url($link); ?>" class="button-3 w-100">Подробнее</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
