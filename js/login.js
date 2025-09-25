$(document).ready(function(){
  $('#loginForm').on('submit', function(e){
    e.preventDefault();
    $.ajax({
      url: 'php/login.php',
      type: 'POST',
      data: {
        email: $('#email').val(),
        password: $('#password').val()
      },
      success: function(response){
        if(response.includes('success')){
          localStorage.setItem('user', $('#email').val());
          window.location.href = 'profile.html';
        } else {
          $('#loginMsg').html(response);
        }
      }
    });
  });
});