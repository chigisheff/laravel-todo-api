<?php echo '<h1 style="color:red; background:yellow; text-align:center;">ЭТО МОЙ ARCHIVE-DOCTORS.PHP!!!</h1>'; ?>
<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */


/**
 * Template Name: Archive Doctors
 * Archive template for doctors custom post type
 */
get_header(); ?>

<main id="main" class="site-main archive-doctors">

    <header class="page-header">
        <h1 class="page-title"><?php post_type_archive_title(); ?></h1>
        <!-- Можно добавить описание архива или фильтры позже -->
    </header>

    <?php if ( have_posts() ) : ?>

        <div class="doctors-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; margin: 40px 0;">
            
            <?php while ( have_posts() ) : the_post(); ?>

                <article class="doctor-card" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    
                    <a href="<?php the_permalink(); ?>" class="doctor-link">
                        
                        <!-- Миниатюра -->
                        <?php if (has_post_thumbnail()) : ?>
                        <div class="doctor-photo">
                            <?php the_post_thumbnail('medium', ['class' => 'doctor-thumb', 'alt' => get_the_title()]); ?>
                        </div>
                    <?php else : ?>
                        <div class="doctor-photo placeholder">
                            <span>Фото отсутствует</span>
                        </div>
                    <?php endif; ?>

                        <!-- Имя -->
                        <h2 class="doctor-name"><?php the_title(); ?></h2>

                        <!-- Специализации (1–2, с запятой) -->
                        <div class="doctor-specializations">
                            <?php
                            $specializations = get_the_terms( get_the_ID(), 'specialization' );
                            if ( $specializations && ! is_wp_error( $specializations ) ) {
                                $specs = array_slice( $specializations, 0, 2 ); // только первые 2
                                $spec_names = wp_list_pluck( $specs, 'name' );
                                echo esc_html( implode( ', ', $spec_names ) );
                                if ( count( $specializations ) > 2 ) {
                                    echo ' + ещё';
                                }
                            } else {
                                echo 'Специализация не указана';
                            }
                            ?>
                        </div>

                        <!-- Мета-поля -->
                        <div class="doctor-info">
                            <?php
                            $experience = get_post_meta( get_the_ID(), 'doctor_experience', true );
                            if ( $experience ) {
                                echo '<div><strong>Стаж:</strong> ' . esc_html( $experience ) . ' лет</div>';
                            }

                            $price_from = get_post_meta( get_the_ID(), 'doctor_price_from', true );
                            if ( $price_from ) {
                                echo '<div><strong>Цена от:</strong> ' . esc_html( number_format( $price_from, 0, '', ' ' ) ) . ' ₽</div>';
                            }

                            $rating = get_post_meta( get_the_ID(), 'doctor_rating', true );
                            if ( $rating !== '' ) {
                                echo '<div><strong>Рейтинг:</strong> ' . esc_html( $rating ) . ' ★</div>';
                            }
                            ?>
                        </div>

                    </a>

                </article>

            <?php endwhile; ?>

        </div><!-- .doctors-grid -->

        <!-- Пагинация (9 на страницу, номера страниц) -->
        <?php
        the_posts_pagination( array(
            'mid_size'  => 2,               // сколько номеров показывать по бокам от текущей
            'prev_text' => __( '« Предыдущая', 'your-theme' ),
            'next_text' => __( 'Следующая »', 'your-theme' ),
            'screen_reader_text' => __( 'Навигация по страницам докторов', 'your-theme' ),
        ) );
        ?>

    <?php else : ?>

        <section class="no-results not-found">
            <h2 class="page-title"><?php esc_html_e( 'Доктора не найдены', 'your-theme' ); ?></h2>
            <p><?php esc_html_e( 'В данный момент нет доступных врачей по заданным критериям.', 'your-theme' ); ?></p>
        </section>

    <?php endif; ?>

</main>

<?php get_footer(); ?>