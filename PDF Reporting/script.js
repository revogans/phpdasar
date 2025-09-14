$(document).ready(function() {
   // event ketika di klik
   $('#keyword').on('keyup', function() {
        $('#container').load('mahasiswa.php?keyword=' + $('#keyword').val());
   });

});