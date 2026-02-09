<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

/**
 * Template Name: Single Doctor
 * Template for single doctors post type
 */
get_header(); ?>

<main id="main" class="site-main single-doctor">

    <?php while ( have_posts() ) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <header class="entry-header">
                <h1 class="entry-title"><?php the_title(); ?></h1>

                <!-- Таксономии сверху (или можно ниже) -->
                <div class="doctor-taxonomies">
                    <?php
                    // Специализации (hierarchical, как категории)
                    $specializations = get_the_terms( get_the_ID(), 'specialization' );
                    if ( $specializations && ! is_wp_error( $specializations ) ) {
                        echo '<span class="tax-label">Специализации:</span> ';
                        $spec_links = [];
                        foreach ( $specializations as $term ) {
                            $spec_links[] = '<a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a>';
                        }
                        echo implode( ', ', $spec_links );
                    }

                    // Города (тоже hierarchical)
                    $cities = get_the_terms( get_the_ID(), 'city' );
                    if ( $cities && ! is_wp_error( $cities ) ) {
                        echo '<br><span class="tax-label">Город:</span> ';
                        $city_links = [];
                        foreach ( $cities as $term ) {
                            $city_links[] = '<a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a>';
                        }
                        echo implode( ' → ', $city_links ); // стрелочки для иерархии
                    }
                    ?>
                </div>
            </header>

            <div class="entry-content">

                <!-- Изображение (featured) -->
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="doctor-photo">
                        <?php the_post_thumbnail( 'large', [ 'class' => 'img-responsive', 'alt' => get_the_title() ] ); ?>
                    </div>
                <?php endif; ?>

                <!-- Краткое описание (excerpt) + основной контент -->
                <?php if ( has_excerpt() ) : ?>
                    <div class="doctor-excerpt">
                        <strong>Кратко о враче:</strong>
                        <?php the_excerpt(); ?>
                    </div>
                <?php endif; ?>

                <div class="doctor-content">
                    <?php the_content(); ?>
                </div>

                <!-- Мета-поля в красивом блоке -->
                <div class="doctor-meta">
                    <h3>Основная информация</h3>
                    <ul class="meta-list">
                        <?php
                        $experience = get_post_meta( get_the_ID(), 'doctor_experience', true );
                        if ( $experience ) {
                            echo '<li><strong>Стаж:</strong> ' . esc_html( $experience ) . ' лет</li>';
                        }

                        $price_from = get_post_meta( get_the_ID(), 'doctor_price_from', true );
                        if ( $price_from ) {
                            echo '<li><strong>Цена от:</strong> ' . esc_html( number_format( $price_from, 0, '', ' ' ) ) . ' ₽</li>'; // или €/$, подставь валюту
                        }

                        $rating = get_post_meta( get_the_ID(), 'doctor_rating', true );
                        if ( $rating !== '' ) {
                            $stars = round( $rating * 2 ) / 2; // для 0.5 шагов
                            echo '<li><strong>Рейтинг:</strong> ' . esc_html( $rating ) . ' ';
                            // Простые звёздочки (можно заменить на Font Awesome или SVG)
                            for ( $i = 1; $i <= 5; $i++ ) {
                                if ( $stars >= $i ) {
                                    echo '★';
                                } elseif ( $stars + 0.5 == $i ) {
                                    echo '½';
                                } else {
                                    echo '☆';
                                }
                            }
                            echo '</li>';
                        }
                        ?>
                    </ul>
                </div>

            </div><!-- .entry-content -->

            <footer class="entry-footer">
                <?php edit_post_link( __( 'Редактировать', 'your-theme' ), '<span class="edit-link">', '</span>' ); ?>
            </footer>

        </article>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
