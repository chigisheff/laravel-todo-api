jQuery(document).ready(function($) {
    $('#save-doctor-form').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: '/wp-admin/admin-ajax.php', 
            type: 'POST',
            data: {
                action: 'save_doctor', // Должно совпадать с именем хука в PHP
                nonce: $('#doctor_nonce').val(), // Поле nonce в форме
                name: $('#doctor_name').val(),
                experience: $('#doctor_experience').val(),
                price: $('#doctor_price').val(),
                rating: $('#doctor_rating').val(),
            },
            success: function(response) {
                if (response.success) {
                    alert('Доктор успешно сохранён! ID: ' + response.data.doctor_id);
                } else {
                    alert('Ошибка: ' + response.data);
                }
            },
            error: function(xhr) {
                console.log('Ошибка AJAX: ', xhr.responseText);
            }
        });
    });
});


