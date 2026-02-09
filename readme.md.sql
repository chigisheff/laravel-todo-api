/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Other/SQLTemplate.sql to edit this template
 */
/**
 * Author:  andreych
 * Created: 22 янв. 2026 г.
 */

# Doctors Directory Plugin

Тема реализует кастомный тип записей "Доктора" для каталога врачей.

## Установка

1. Скачай/скопируй папку `doctors-directory` в `/wp-content/plugins/`
2. Активируй плагин в админке → Плагины
3. Обнови постоянные ссылки: Настройки → Постоянные ссылки → Сохранить изменения

## Что добавляет плагин

- CPT: doctors (slug: doctors)
- Таксономии:
  - specialization (иерархическая, как рубрики)
  - city (иерархическая)
- Мета-поля для доктора:
  - doctor_experience (стаж, число)
  - doctor_price_from (цена от, число)
  - doctor_rating (0–5, с шагом 0.1)
- Метабокс в админке (side)
- Шаблоны:
  - archive-doctors.php (список карточек, 9 на страницу, фильтры, пагинация)
  - single-doctors.php (одиночная страница доктора)
- Фильтры на архиве: ?specialization=slug&city=slug&sort=rating_desc|price_asc|experience_desc

## URL для проверки

- Архив всех докторов:          /doctors/
- Архив по специализации:       /specialization/хирург/
- Архив по городу:              /city/dusseldorf/
- Одиночная запись:             /doctors/имя-доктора/
- С фильтрами:                  /doctors/?specialization=terapevt&city=moskva&sort=rating_desc
- Вторая страница с фильтрами:  /doctors/page/2/?specialization=terapevt&city=moskva&sort=rating_desc

## Наполнение демо-данными

1. Зайди в Доктора → Добавить нового
2. Заполни:
   - Заголовок (ФИО)
   - Изображение записи (featured image)
   - Отрывок (excerpt)
   - Контент (биография)
   - Специализации (создай несколько вложенных)
   - Города (создай иерархию: Страна → Город)
   - Мета: стаж (например 12), цена от (5000), рейтинг (4.7)
3. Создай 15–20 докторов для теста пагинации/фильтров

## Технические заметки

- Использован `pre_get_posts` для фильтров/сортировки — модифицирует основной query архива, сохраняет пагинацию, SEO и производительность.
- Все входные данные санитизированы (`sanitize_text_field`, `intval`, `floatval`).
- Вывод экранирован (`esc_html`, `esc_attr`, `esc_url`).
- Nonce + проверки прав в метабоксах.
- Шаблоны берутся из плагина, но тема может их переопределить (стандарт WP).