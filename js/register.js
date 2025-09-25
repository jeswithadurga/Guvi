$(document).ready(function(){
  $('#registerForm').on('submit', function(e){
    e.preventDefault();
    $.ajax({
      url: 'php/register.php',
      type: 'POST',
      data: {
        email: $('#email').val(),
        password: $('#password').val()
      },
      success: function(response){
        $('#registerMsg').html(response);
      }
    });
  });
});