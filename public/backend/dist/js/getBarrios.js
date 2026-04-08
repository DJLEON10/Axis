$(document).ready(function() {
    $('#comuna').on('change', function() {
        var comunaId = this.value;
        $('#barrio').html('<option value="">Seleccione Barrio</option>');

        if (!comunaId) return;

        var getBarriosRoute = $('#barrio').data('route');

        $.ajax({
            url: getBarriosRoute + '?comuna_id=' + comunaId,
            type: 'GET',
            success: function(res) {
                $.each(res, function(key, value) {
                    $('#barrio').append(
                        '<option value="' + value.id + '">' + value.nombre + '</option>'
                    );
                });
            },
            error: function() {
                $('#barrio').html('<option value="">No hay barrios disponibles</option>');
            }
        });
    });
});